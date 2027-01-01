<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const BACKUP_CODE = 'M2-oud';

    public function up(): void
    {
        $template = DB::table('mail_templates')->where('code', 'M2')->whereNull('deleted_at')->first();

        if (!$template) {
            return;
        }

        // Keep the previous text so a rollback can restore it.
        $backup = (array) $template;
        unset($backup['id']);
        DB::table('mail_templates')->insert(array_merge($backup, [
            'code' => self::BACKUP_CODE,
            'name' => 'M2 (vorige versie)',
            'is_active' => false,
        ]));

        DB::table('mail_templates')->where('id', $template->id)->update([
            'subject' => 'Je Code 95 en rijbewijs: wil je je chauffeurskaart controleren?',
            'body' => implode("\n", [
                '<p>Beste [voornaam],</p>',
                '<p>Wij houden voor je werkgever bij of je rijbewijs, Code 95, chauffeurspas en certificaten op tijd worden verlengd. Als bijlage vind je jouw chauffeurskaart met de gegevens die wij van je hebben.</p>',
                '<p>Bovenaan de kaart staat het kader "Nog nodig voor deze chauffeurskaart". Wat we zeker nodig hebben is gemarkeerd met <strong>ONTBREEKT</strong>, de overige lege velden met <strong>AANVULLEN</strong>.</p>',
                '<p>Wil je binnen 5 werkdagen:</p>',
                '<ol>',
                '<li>de kaart controleren;</li>',
                '<li>de lege velden aanvullen, of n.v.t. aankruisen als iets niet op jou van toepassing is;</li>',
                '<li>de gevraagde documenten meesturen (lak op je rijbewijs je BSN en pasfoto weg);</li>',
                '<li>alles terugsturen naar academy@autoschadeplan.nl.</li>',
                '</ol>',
                '<p>Stuur ons nooit je BSN, pasfoto, nationaliteit of medische gegevens.</p>',
                '<p>Met vriendelijke groet,<br>ASP Academy<br>academy@autoschadeplan.nl<br>085 – 0160 670</p>',
            ]),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        $backup = DB::table('mail_templates')->where('code', self::BACKUP_CODE)->first();

        if (!$backup) {
            return;
        }

        DB::table('mail_templates')->where('code', 'M2')->whereNull('deleted_at')->update([
            'subject' => $backup->subject,
            'body' => $backup->body,
        ]);
        DB::table('mail_templates')->where('id', $backup->id)->delete();
    }
};
