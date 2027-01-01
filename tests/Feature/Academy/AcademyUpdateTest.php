<?php

namespace Tests\Feature\Academy;

use App\Models\AcademyCatalogTraining;
use App\Models\AcademyChecklistItem;
use App\Models\AcademyTraining;
use App\Models\Certificate;
use App\Models\Code95Course;
use App\Models\Mailing;
use App\Notifications\PlainMail;
use App\Services\Academy\AcademyChecklistService;
use App\Services\Academy\AcademyMonitoringService;
use App\Services\Academy\DriverCardFormService;
use App\Services\Academy\DriverCardService;
use App\Support\AcademyAccess;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AcademyUpdateTest extends TestCase
{
    use DatabaseTransactions, AcademyFixtures;

    private function actingAsAcademyUser()
    {
        $_SERVER['REMOTE_ADDR'] = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $user = $this->makeUser('Academy medewerker');

        $roleId = DB::table('roles')->insertGetId(['title' => 'Academy test', 'created_at' => now(), 'updated_at' => now()]);
        foreach (['academy_access', 'academy_manage'] as $title) {
            $permissionId = DB::table('permissions')->where('title', $title)->value('id')
                ?? DB::table('permissions')->insertGetId(['title' => $title, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('permission_role')->insert(['role_id' => $roleId, 'permission_id' => $permissionId]);
        }
        DB::table('role_user')->insert(['role_id' => $roleId, 'user_id' => $user->id]);

        $this->actingAs($user);

        return $user;
    }

    public function test_every_card_field_can_be_not_applicable_without_signals(): void
    {
        $user = $this->actingAsAcademyUser();
        $driver = $this->makeDriver($this->makeCompany(['name' => 'Bedrijf A']));

        $this->put(route('admin.academy.driver-cards.update', $driver->id), [
            'first_name' => 'Jan',
            'last_name' => 'Jansen',
            'in_service' => 1,
            'na' => ['', 'birthdate', 'scans_attached', 'phone', 'code95_hours'],
            'certificates' => [
                $this->category('rijbewijs')->id => ['not_applicable' => 1],
                $this->category('code_95')->id => ['not_applicable' => 1],
                $this->category('chauffeurspas')->id => ['not_applicable' => 1],
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $driver = $driver->fresh();
        $cards = app(DriverCardService::class);

        $this->assertSame([], $cards->missing($driver));
        $this->assertSame($user->id, $cards->notApplicableFields($driver)['birthdate']->user_id);
        $this->assertTrue($cards->notApplicableFields($driver)->has('document:rijbewijs'));

        foreach (['rijbewijs', 'code_95', 'chauffeurspas'] as $code) {
            $row = $cards->rows($driver)->first(fn ($row) => $row['category']->code === $code);
            $this->assertSame('na', $row['status']['status']);
        }

        $monitored = app(AcademyMonitoringService::class)->rows();
        $this->assertFalse($monitored->contains(fn ($row) => data_get($row, 'driver.id') === $driver->id));

        $form = app(DriverCardFormService::class)->data($driver);
        $this->assertContains('birthdate', $form['na']);
        $this->assertNotContains('Telefoon', $form['optional']);

        // Undo: the field is required again.
        $this->put(route('admin.academy.driver-cards.update', $driver->id), [
            'first_name' => 'Jan', 'last_name' => 'Jansen', 'in_service' => 1, 'na' => [''],
        ])->assertRedirect();

        $this->assertContains('geboortedatum', $cards->missing($driver->fresh()));
    }

    public function test_a_required_rule_can_be_not_applicable_and_undone(): void
    {
        $user = $this->actingAsAcademyUser();
        $company = $this->makeCompany(['name' => 'Bedrijf A']);
        $checklist = app(AcademyChecklistService::class);
        $checklist->refresh($company);

        $item = AcademyChecklistItem::where('subject_id', $company->id)->where('item_key', 'namenlijst')->firstOrFail();
        $this->post(route('admin.academy.items.na', $item->id))->assertSessionHasNoErrors();

        $item = $item->fresh();
        $this->assertTrue($item->not_applicable);
        $this->assertSame($user->id, $item->not_applicable_by_user_id);
        $this->assertNotNull($item->not_applicable_at);
        $this->assertNull($item->done_at);

        $checklist->refresh($company);
        $entry = collect($checklist->steps($company, [1])[1]['items'])->first(fn ($entry) => $entry['model']->id === $item->id);
        $this->assertFalse((bool) $entry['overdue']);

        foreach (['verwerkersovereenkomst', 'startmail', 'gegevensverzoek', 'chauffeurs_zonder_mail', 'herinnering_1', 'herinnering_2', 'f1_gecontroleerd', 'namen_gemeld'] as $key) {
            $other = AcademyChecklistItem::where('subject_id', $company->id)->where('item_key', $key)->firstOrFail();
            if (!$other->not_applicable) {
                $checklist->markNotApplicable($other, $user);
            }
        }
        $this->assertSame(AcademyChecklistService::STATE_DONE, $checklist->stepState($company, 1, $checklist->items($company)));

        $this->post(route('admin.academy.items.undo', $item->id));
        $this->assertFalse($item->fresh()->not_applicable);
        $this->assertNull($item->fresh()->not_applicable_by_user_id);
    }

    public function test_hours_only_exist_with_the_code_95_checkbox(): void
    {
        $this->actingAsAcademyUser();
        $company = $this->makeCompany(['name' => 'Bedrijf A']);
        $driver = $this->makeDriver($company);
        $route = route('admin.academy.driver-cards.courses.store', $driver->id);

        $this->post($route, ['course_date' => '2026-11-10', 'name' => 'BHV herhaling', 'type' => 'theory', 'hours' => 7, 'cbr_registered' => 1])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('code95_courses', ['name' => 'BHV herhaling', 'is_code95' => 0, 'hours' => null, 'cbr_registered' => 0]);

        $this->post($route, ['course_date' => '2026-11-10', 'name' => 'Module', 'type' => 'theory', 'is_code95' => 1])
            ->assertSessionHasErrors('hours');

        $this->post(route('admin.academy.trainings.store'), [
            'company_id' => $company->id,
            'name' => 'Rijvaardigheid',
            'training_date' => now()->subDay()->format('Y-m-d'),
            'provider_type' => 'asp',
            'code95_hours' => 7,
            'code95_type' => 'theory',
            'drivers' => [$driver->id],
        ])->assertSessionHasNoErrors();

        $training = AcademyTraining::where('company_id', $company->id)->firstOrFail();
        $this->assertNull($training->code95_hours);
        $this->assertFalse($training->hasCode95Module());

        $this->get(route('admin.academy.trainings.show', $training->id))->assertOk()->assertSee('geen Code 95-uren');

        // Without Code 95 the attended training still goes on the card, without hours.
        $participant = $training->participants()->firstOrFail();
        $this->patch(route('admin.academy.trainings.participants.update', [$training->id, $participant->id]), ['attended' => 1]);
        $this->assertDatabaseHas('code95_courses', ['academy_training_id' => $training->id, 'is_code95' => 0, 'hours' => null]);

        $this->get(route('admin.academy.driver-cards.edit', $driver->id))->assertOk()->assertSee('geen Code 95');

        $mailTags = (new \ReflectionMethod(\App\Services\Academy\AcademyMailService::class, 'commonTags'));
        $this->assertSame(1, substr_count(file_get_contents($mailTags->getFileName()), "'geen Code 95-uren'"));
    }

    public function test_the_catalogue_offers_code_95_and_hours_and_keeps_default_trainings(): void
    {
        $this->actingAsAcademyUser();

        $this->post(route('admin.academy.catalog.store'), ['name' => 'Testmodule A', 'cbr_code' => 'T-1', 'is_code95' => 1, 'hours' => 7])
            ->assertSessionHasNoErrors();
        $entry = AcademyCatalogTraining::where('name', 'Testmodule A')->firstOrFail();

        $this->get(route('admin.academy.trainings.create'))
            ->assertOk()
            ->assertSee('<option value="Testmodule A" data-code="T-1" data-code95="1" data-hours="7">', false);

        $this->put(route('admin.academy.catalog.update', $entry->id), ['name' => 'Testmodule B', 'hours' => 7])->assertSessionHasNoErrors();
        $this->assertNull($entry->fresh()->hours, 'no hours without Code 95');

        $this->post(route('admin.academy.catalog.toggle', $entry->id));
        $this->get(route('admin.academy.trainings.create'))->assertDontSee('Testmodule B');
        $this->get(route('admin.academy.catalog.index'))->assertOk()->assertSee('Testmodule B');

        $entry->update(['is_default' => true]);
        $this->delete(route('admin.academy.catalog.destroy', $entry->id))->assertForbidden();

        $entry->update(['is_default' => false]);
        $this->delete(route('admin.academy.catalog.destroy', $entry->id))->assertRedirect();
        $this->assertNull($entry->fresh());
    }

    public function test_m2_sends_every_driver_their_own_card_and_stays_within_the_employer(): void
    {
        $this->actingAsAcademyUser();
        Notification::fake();

        $companyA = $this->makeCompany(['name' => 'Bedrijf A']);
        $companyB = $this->makeCompany(['name' => 'Bedrijf B']);
        $jan = $this->makeDriver($companyA, ['email' => 'jan@example.com']);
        $piet = $this->makeDriver($companyA, ['first_name' => 'Piet', 'last_name' => 'Pieters', 'email' => 'piet@example.com']);
        $other = $this->makeDriver($companyB, ['first_name' => 'Bram', 'last_name' => 'Bakker', 'email' => 'bram@example.com']);
        app(AcademyChecklistService::class)->refresh($companyA);

        $item = AcademyChecklistItem::where('subject_id', $companyA->id)->where('item_key', 'gegevensverzoek')->firstOrFail();

        // attach_form is left out on purpose: M2 always carries the card.
        $this->post(route('admin.academy.mail.send'), [
            'template' => 'M2', 'context' => 'employer', 'id' => $companyA->id, 'item' => $item->id,
            'bulk' => 1,
            'drivers' => [$jan->id, $piet->id, $other->id],
            'subject' => 'Gegevens',
            'body' => '<p>Hoi [voornaam]</p>',
            'checks' => ['placeholders', 'recipients', 'attachment'],
        ])->assertSessionHasNoErrors();

        $files = Mailing::where('context_id', $companyA->id)->orderBy('id')->get()
            ->map(fn (Mailing $mailing) => $mailing->getMedia('attachments')->pluck('file_name')->all())
            ->all();

        $this->assertSame([['Chauffeurskaart-jan-jansen.pdf'], ['Chauffeurskaart-piet-pieters.pdf']], $files);

        $this->get(route('admin.academy.mail.compose', ['template' => 'M2', 'context' => 'employer', 'id' => $companyA->id, 'item' => $item->id]))
            ->assertOk()->assertSee('piet@example.com')->assertDontSee('bram@example.com');

        Mailing::where('context_id', $companyA->id)->get()->each->clearMediaCollection('attachments');
    }

    public function test_team_filter_is_only_dropped_for_academy_staff_on_academy_screens(): void
    {
        $this->actingAs($this->makeUser('Klant'));
        $this->assertFalse(AcademyAccess::shared(fn () => AcademyAccess::sharesData()));

        $this->actingAsAcademyUser();
        $this->assertFalse(AcademyAccess::sharesData(), 'not outside the Academy screens');
        $this->assertTrue(AcademyAccess::shared(fn () => AcademyAccess::sharesData()));
    }

    public function test_former_drivers_are_removed_after_twelve_months(): void
    {
        $company = $this->makeCompany(['name' => 'Bedrijf A']);
        $old = $this->makeDriver($company, ['email' => 'oud@example.com'], [
            'in_service' => false, 'out_of_service_at' => Carbon::today()->subMonths(12),
        ]);
        $recent = $this->makeDriver($company, ['first_name' => 'Piet'], [
            'in_service' => false, 'out_of_service_at' => Carbon::today()->subMonths(11),
        ]);

        $category = $this->category('code_95');
        $certificate = Certificate::create(['driver_id' => $old->id, 'category_id' => $category->id, 'name' => $category->name, 'expiry_date' => '2030-01-01']);
        $course = Code95Course::create(['certificate_id' => $certificate->id, 'course_date' => '2026-01-01', 'name' => 'Module', 'code' => '', 'type' => 'theory', 'hours' => 7]);
        $old->academyNa()->create(['field' => 'phone']);

        $this->artisan('academy:purge-former-drivers', ['--dry-run' => true])->assertSuccessful();
        $this->assertDatabaseHas('drivers', ['id' => $old->id]);

        $this->artisan('academy:purge-former-drivers')->assertSuccessful();

        $this->assertDatabaseMissing('drivers', ['id' => $old->id]);
        $this->assertDatabaseMissing('contacts', ['id' => $old->contact_id]);
        $this->assertDatabaseMissing('certificate', ['id' => $certificate->id]);
        $this->assertDatabaseMissing('code95_courses', ['id' => $course->id]);
        $this->assertDatabaseMissing('academy_driver_na', ['driver_id' => $old->id]);
        $this->assertDatabaseMissing('audit_logs', ['subject_type' => get_class($old) . '#' . $old->id]);
        $this->assertDatabaseHas('drivers', ['id' => $recent->id]);
    }
}
