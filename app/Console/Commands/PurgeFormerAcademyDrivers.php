<?php

namespace App\Console\Commands;

use App\Models\AcademyChecklistItem;
use App\Models\AcademyDriverNa;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Code95Course;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Driver;
use App\Models\Mailing;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * AVG: removes the data of Academy drivers who left the employer 12 months ago.
 * Rows are deleted quietly, so that no new log entries with personal data are written.
 */
class PurgeFormerAcademyDrivers extends Command
{
    private const MONTHS = 12;

    protected $signature = 'academy:purge-former-drivers {--dry-run : Only show which drivers would be removed}';

    protected $description = 'Delete the data of Academy drivers who are out of service for 12 months';

    public function handle(): int
    {
        $drivers = Driver::withoutGlobalScopes()
            ->where('in_service', false)
            ->whereNotNull('out_of_service_at')
            ->whereDate('out_of_service_at', '<=', Carbon::today()->subMonthsNoOverflow(self::MONTHS))
            ->whereIn('company_id', DB::table('companies')
                ->where(fn ($query) => $query->where('academy_enabled', true)->orWhereNotNull('academy_started_at'))
                ->select('id'))
            ->get();

        $purged = 0;

        foreach ($drivers as $driver) {
            // A driver linked to a claim stays; only the Academy data goes.
            $referenced = $this->isReferenced($driver->id);

            if ($referenced && !$this->hasAcademyData($driver)) {
                continue;
            }

            if ($this->option('dry-run')) {
                $this->line('Chauffeur #' . $driver->id . ($referenced ? ' (alleen Academy-gegevens)' : ''));
            } else {
                DB::transaction(fn () => $this->purge($driver, $referenced));
            }

            $purged++;
        }

        $this->info($purged . ' chauffeur(s) ' . ($this->option('dry-run') ? 'zouden worden verwijderd.' : 'verwijderd.'));

        return self::SUCCESS;
    }

    protected function isReferenced(int $driverId): bool
    {
        return DB::table('claims')
                ->where('driver_vehicle', $driverId)
                ->orWhere('driver_vehicle_2', $driverId)
                ->orWhere('driver_vehicle_opposite', $driverId)
                ->exists()
            || DB::table('driver_vehicle')->where('driver_id', $driverId)->exists()
            || DB::table('driver_vehicle_opposite')->where('driver_id', $driverId)->exists();
    }

    protected function hasAcademyData(Driver $driver): bool
    {
        return Certificate::where('driver_id', $driver->id)->exists()
            || DB::table('academy_training_participants')->where('driver_id', $driver->id)->exists()
            || $driver->street || $driver->zipcode || $driver->city
            || $driver->cbr_customer_number || $driver->driver_pass_number;
    }

    protected function purge(Driver $driver, bool $referenced): void
    {
        $contact = $driver->contact_id ? DB::table('contacts')->where('id', $driver->contact_id)->first() : null;
        $certificates = Certificate::where('driver_id', $driver->id)->get();
        $certificateIds = $certificates->pluck('id');

        $courseIds = DB::table('code95_courses')->whereIn('certificate_id', $certificateIds)->pluck('id');
        $this->forgetLogs(Code95Course::class, $courseIds);
        $this->forgetLogs(AcademyDriverNa::class, DB::table('academy_driver_na')->where('driver_id', $driver->id)->pluck('id'));

        $this->purgeMailings($driver, $contact, $certificateIds);

        DB::table('academy_checklist_items')
            ->where('subject_type', Certificate::class)
            ->whereIn('subject_id', $certificateIds)
            ->delete();

        // Deleting the model also removes the scans; courses, meta and signals cascade.
        $certificates->each->delete();

        DB::table('academy_training_participants')->where('driver_id', $driver->id)->delete();
        DB::table('academy_driver_na')->where('driver_id', $driver->id)->delete();

        $comments = DB::table('comments')->where('commentable_type', Driver::class)->where('commentable_id', $driver->id);
        $this->forgetLogs(Comment::class, $comments->pluck('id'));
        $comments->delete();

        $this->forgetLogs(Driver::class, collect([$driver->id]));

        if ($referenced) {
            DB::table('drivers')->where('id', $driver->id)->update([
                'street' => null,
                'zipcode' => null,
                'city' => null,
                'cbr_customer_number' => null,
                'driver_pass_number' => null,
                'scans_attached' => false,
            ]);
        } else {
            DB::table('drivers')->where('id', $driver->id)->delete();

            if ($contact && $this->isOnlyADriver($contact)) {
                $this->forgetLogs(Contact::class, collect([$contact->id]));
                DB::table('contacts')->where('id', $contact->id)->delete();
            }
        }

        AuditLog::create([
            'description' => 'academy:purged-former-driver',
            'subject_id' => $driver->id,
            'subject_type' => 'academy:driver#' . $driver->id,
            'user_id' => null,
            'properties' => ['reason' => self::MONTHS . ' maanden uit dienst'],
            'host' => null,
        ]);
    }

    protected function isOnlyADriver(object $contact): bool
    {
        return !$contact->user_id
            && !DB::table('companies')->where('contact_id', $contact->id)->exists()
            && !DB::table('drivers')->where('contact_id', $contact->id)->exists();
    }

    /**
     * Mails about this driver only, including their attachments.
     */
    protected function purgeMailings(Driver $driver, ?object $contact, Collection $certificateIds): void
    {
        $templates = DB::table('mail_templates')->where('trigger_type', 'ACADEMY')->pluck('code', 'id');

        // An address shared with another driver does not identify this one.
        $email = $contact?->email;
        if ($email && DB::table('contacts')->where('email', $email)->where('id', '!=', $contact->id)->exists()) {
            $email = null;
        }

        $mailings = Mailing::withoutGlobalScopes()
            ->whereIn('mail_template_id', $templates->keys())
            ->where(function ($query) use ($certificateIds, $email) {
                $query->where(fn ($query) => $query->where('context_type', Certificate::class)->whereIn('context_id', $certificateIds));

                if ($email) {
                    $query->orWhereJsonContains('recipients', $email);
                }
            })
            ->get()
            ->filter(fn (Mailing $mailing) => $mailing->context_type === Certificate::class || $mailing->recipients === [$email]);

        foreach ($mailings as $mailing) {
            $mailing->clearMediaCollection('attachments');
        }

        $this->forgetLogs(Mailing::class, $mailings->pluck('id'));
        DB::table('mailings')->whereIn('id', $mailings->pluck('id'))->delete();

        // M2b carries the forms of several drivers in one pdf.
        Mailing::withoutGlobalScopes()
            ->whereIn('mail_template_id', $templates->filter(fn ($code) => $code === 'M2b')->keys())
            ->where('context_type', \App\Models\Company::class)
            ->where('context_id', $driver->company_id)
            ->where('created_at', '<', Carbon::parse($driver->out_of_service_at)->addDay())
            ->get()
            ->each(fn (Mailing $mailing) => $mailing->clearMediaCollection('attachments'));
    }

    protected function forgetLogs(string $class, Collection $ids): void
    {
        foreach ($ids->chunk(500) as $chunk) {
            AuditLog::whereIn('subject_type', $chunk->map(fn ($id) => $class . '#' . $id))->delete();
        }
    }
}
