@extends('layouts.app')

@section('content')
    @php
        $import = session('diesel_karte_import');
        $originalName = $import['original_name'] ?? null;
        $rechnungsdatum = $import['rechnungsdatum'] ?? null;
        $zuordnung = $import['zuordnung'] ?? [];
        $nichtGefunden = $import['nicht_gefunden'] ?? [];
    @endphp

    <h1>Diesel-Karte-Import</h1>

    @if(session('erfolg'))
        <div class="meldung">{{ session('erfolg') }}</div>
    @endif

    @if($errors->any())
        <div class="fehler">
            <ul>
                @foreach($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('diesel-karte-import.preview') }}" enctype="multipart/form-data" style="margin-bottom: 24px;">
        @csrf

        <div style="margin-bottom: 14px;">
            <label for="datei"><strong>Diesel-Karte PDF</strong></label>
            <input type="file" name="datei" id="datei" accept=".pdf" required>
        </div>

        <button type="submit">Vorschau erstellen</button>
    </form>

    @if($originalName && $rechnungsdatum)
        <hr style="margin: 24px 0;">

        <h2>Vorschau</h2>
        <p><strong>Datei:</strong> {{ $originalName }}</p>
        <p><strong>Rechnungsdatum:</strong> {{ \Carbon\Carbon::parse($rechnungsdatum)->format('d.m.Y') }}</p>
        <p><strong>Gefundene Fahrzeug-Zuordnungen:</strong> {{ count($zuordnung) }}</p>
        <p><strong>Nicht gefundene Fahrzeuge:</strong> {{ count($nichtGefunden) }}</p>

        @if(count($zuordnung))
            <h3 style="margin-top: 24px;">Zuordnung zu Wocheneinträgen</h3>

            @foreach($zuordnung as $fahrzeug)
                <div style="border:1px solid #d9e1ea; border-radius:10px; padding:16px; margin-bottom:16px; background:#fff;">
                    <p><strong>Fahrzeugnummer:</strong> {{ $fahrzeug['fahrzeugnummer'] }}</p>
                    <p><strong>Bruttobetrag gesamt:</strong> {{ number_format($fahrzeug['bruttobetrag'], 2, ',', '.') }} €</p>
                    <p><strong>Anzahl Fahrer im passenden Zeitraum:</strong> {{ $fahrzeug['anzahl_fahrer'] }}</p>
                    <p><strong>Betrag pro Fahrer:</strong> {{ number_format($fahrzeug['betrag_pro_fahrer'], 2, ',', '.') }} €</p>

                    <div style="overflow-x:auto; margin-top:12px;">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fahrer</th>
                                    <th>Wochenbeginn</th>
                                    <th>Wochenende</th>
                                    <th>Diesel Karte alt</th>
                                    <th>Diesel Karte neu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fahrzeug['wocheneintraege'] as $eintrag)
                                    <tr>
                                        <td>{{ $eintrag['id'] }}</td>
                                        <td>{{ $eintrag['fahrer'] }}</td>
                                        <td>{{ $eintrag['wochenbeginn'] }}</td>
                                        <td>{{ $eintrag['wochenende'] }}</td>
                                        <td>{{ number_format($eintrag['diesel_karte_alt'], 2, ',', '.') }} €</td>
                                        <td>{{ number_format($eintrag['diesel_karte_neu'], 2, ',', '.') }} €</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endif

        @if(count($nichtGefunden))
            <h3 style="margin-top: 24px;">Nicht zuordenbare Fahrzeuge</h3>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Fahrzeugnummer</th>
                            <th>Bruttobetrag</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nichtGefunden as $eintrag)
                            <tr>
                                <td>{{ $eintrag['fahrzeugnummer'] }}</td>
                                <td>{{ number_format($eintrag['bruttobetrag'], 2, ',', '.') }} €</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if(count($zuordnung))
            <div style="margin-top: 24px; display:flex; gap:12px; flex-wrap:wrap;">
                <form method="POST" action="{{ route('diesel-karte-import.confirm') }}">
                    @csrf
                    <button type="submit">Import bestätigen</button>
                </form>

                <form method="POST" action="{{ route('diesel-karte-import.cancel') }}">
                    @csrf
                    <button type="submit">Abbrechen</button>
                </form>
            </div>
        @endif
    @endif

    <p style="margin-top: 24px;">
        <a href="{{ route('dashboard') }}">Zum Dashboard</a>
        <a href="{{ route('wochen-eintraege.index') }}">Zu den Wocheneinträgen</a>
    </p>
@endsection