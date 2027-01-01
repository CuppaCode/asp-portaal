<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>Chauffeurskaart</title>
    <style>
        @page { margin: 28px 36px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10.5px; color: #1b2a3a; }
        h1 { font-size: 20px; margin: 0 0 2px 0; color: #2f4b9a; }
        h2 { font-size: 12px; margin: 14px 0 4px 0; color: #2f4b9a; border-bottom: 2px solid #4cc437; padding-bottom: 2px; }
        .sub { color: #66707b; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 4px 5px; vertical-align: bottom; }
        .label { width: 32%; color: #66707b; }
        .box { border-bottom: 1px solid #1b2a3a; height: 15px; }
        .known { font-weight: bold; }
        .fill { background: #fff7d6; }
        th { text-align: left; font-size: 9px; text-transform: uppercase; color: #66707b; border-bottom: 1px solid #c9ced4; }
        .docs td { border-bottom: 1px solid #e3e6ea; height: 20px; }
        .check { font-size: 13px; }
        .stop { border: 1px solid #c0392b; color: #c0392b; padding: 5px 7px; margin-top: 10px; }
        .note { margin-top: 8px; }
        .sign td { padding-top: 22px; }
        .page-break { page-break-after: always; }
        .need { border: 2px solid #c0392b; padding: 5px 8px; margin-bottom: 8px; }
        .na { width: 58px; font-size: 9px; white-space: nowrap; }
        .small { font-size: 9px; color: #66707b; }
    </style>
</head>
<body>
@foreach($pages as $page)
    @php
        $docs = $page['documents'];
        $isNa = fn (string $key) => in_array($key, $page['na'], true);
        // $empty rows get a "n.v.t." box to tick.
        $field = function (string $label, ?string $value, bool $na = false) {
            $class = ($value || $na) ? 'known' : 'fill';
            $box = (!$value && !$na) ? '<span class="check">☐</span> n.v.t.' : '';
            return '<tr><td class="label">' . e($label) . '</td><td class="box ' . $class . '">' . e($na ? 'n.v.t.' : ($value ?? '')) . '</td><td class="na">' . $box . '</td></tr>';
        };
        $document = fn (string $code, string $label) => $field($label, $docs[$code]['date'] ?? null, (bool) ($docs[$code]['not_applicable'] ?? false));
    @endphp
    <div class="{{ !$loop->last ? 'page-break' : '' }}">
        <h1>Chauffeurskaart</h1>
        <div class="sub">
            Check je papieren · ASP Academy · {{ $page['company'] }} · {{ $page['date'] }}
        </div>

        @if(!empty($page['missing']) || !empty($page['optional']))
            <div class="need">
                <strong>Nog nodig voor deze chauffeurskaart</strong><br>
                @if(!empty($page['missing']))
                    <strong>ONTBREEKT:</strong> {{ implode(', ', $page['missing']) }}<br>
                @endif
                @if(!empty($page['optional']))
                    <strong>AANVULLEN:</strong> {{ implode(', ', $page['optional']) }}
                @endif
            </div>
        @endif

        <p>
            Beste {{ $page['first_name'] ?: 'chauffeur' }},<br>
            Dit zijn de gegevens die wij van je hebben. Controleer ze en vul de gele vakjes in. Klopt iets niet?
            Streep het door en schrijf de juiste gegevens ernaast. Neem de datums over van je rijbewijs (kolom 11 en 12),
            je chauffeurspas (veld 4b) en Mijn CBR.
        </p>

        <h2>Persoon</h2>
        <table>
            {!! $field('Naam', $page['name']) !!}
            {!! $field('Functie', $page['function'], $isNa('function')) !!}
            {!! $field('Geboortedatum', $page['birthdate'], $isNa('birthdate')) !!}
            {!! $field('E-mailadres', $page['email'], $isNa('email')) !!}
            {!! $field('Telefoon', $page['phone'], $isNa('phone')) !!}
            {!! $field('Adres', $page['street'], $isNa('street')) !!}
            {!! $field('Postcode', $page['zipcode'], $isNa('zipcode')) !!}
            {!! $field('Plaats', $page['city'], $isNa('city')) !!}
        </table>

        <h2>Rijbewijs en chauffeurspas</h2>
        <table>
            {!! $field('Rijbewijsnummer', $page['license_number'], $isNa('driver_license_id')) !!}
            {!! $field('Rijbewijscategorieën', $page['license_categories'], $isNa('license_categories')) !!}
            {!! $document('rijbewijs', 'Rijbewijs geldig tot (kolom 11)') !!}
            {!! $document('code_95', 'Code 95 geldig tot (kolom 12)') !!}
            {!! $field('Code 95-uren behaald (Mijn CBR)', $page['code95_hours'], $isNa('code95_hours')) !!}
            {!! $field('Waarvan praktijkuren', $page['code95_practice_hours'], $isNa('code95_practice_hours')) !!}
            {!! $field('CBR-klantnummer', $page['cbr_customer_number'], $isNa('cbr_customer_number')) !!}
            {!! $field('Pasnummer chauffeurspas', $page['pass_number'], $isNa('driver_pass_number')) !!}
            {!! $document('chauffeurspas', 'Chauffeurspas geldig tot (veld 4b)') !!}
        </table>

        <h2>Certificaten</h2>
        <table class="docs">
            <thead>
                <tr>
                    <th style="width: 34%;">Certificaat</th>
                    <th style="width: 40%;">Geldig tot (dd-mm-jjjj) / behaald op</th>
                    <th>n.v.t.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($docs as $code => $doc)
                    @continue(in_array($code, ['rijbewijs', 'code_95', 'chauffeurspas'], true))
                    <tr>
                        <td>{{ $doc['name'] }} @if($doc['one_off'])<span class="small">(eenmalig: datum van behalen)</span>@endif</td>
                        <td class="{{ $doc['date'] || $doc['not_applicable'] ? 'known' : 'fill' }}">
                            {{ $doc['not_applicable'] ? 'n.v.t.' : $doc['date'] }}
                        </td>
                        <td class="check">{{ $doc['not_applicable'] ? 'n.v.t.' : ($doc['date'] ? '' : '☐') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($page['trainings']->isNotEmpty())
            <h2>Gevolgde trainingen</h2>
            <table class="docs">
                @foreach($page['trainings'] as $training)
                    <tr>
                        <td style="width: 18%;">{{ $training['date'] }}</td>
                        <td>{{ $training['name'] }}</td>
                        <td style="width: 22%;">{{ $training['code95'] }}</td>
                    </tr>
                @endforeach
            </table>
        @endif

        <div class="note">
            Stuur bij dit formulier een foto of scan van je rijbewijs (voorkant en achterkant) en van je chauffeurspas mee.
            <strong>Lak je BSN en je pasfoto op het rijbewijs af</strong> voordat je het verstuurt.
        </div>

        <div class="stop">
            <strong>STOP</strong> Vul op dit formulier geen BSN, nationaliteit of medische gegevens in.
        </div>

        <table class="sign">
            <tr>
                <td style="width: 55%;"><div class="box"></div><div class="small">Handtekening</div></td>
                <td style="width: 5%;"></td>
                <td><div class="box"></div><div class="small">Datum</div></td>
            </tr>
        </table>

        <div class="note small">
            Stuur het ingevulde formulier terug naar {{ $page['reply_to'] }} of lever het in bij je werkgever.
            Vragen? Bel ASP Academy: 085 – 0160 670.
        </div>
    </div>
@endforeach
</body>
</html>
