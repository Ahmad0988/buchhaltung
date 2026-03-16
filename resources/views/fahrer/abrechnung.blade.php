@extends('layouts.app')

@section('content')
    <h1>Fahrer-Abrechnung</h1>

    @if(session('erfolg'))
        <div class="meldung">{{ session('erfolg') }}</div>
    @endif

    @if ($errors->any())
        <div class="fehler">
            <ul>
                @foreach ($errors->all() as $fehler)
                    <li>{{ $fehler }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>{{ $fahrer->vorname }} {{ $fahrer->nachname }}</h2>

    <p><strong>Fahrer-UUID:</strong> {{ $fahrer->fahrer_uuid }}</p>
    <p><strong>Fahrzeugnummer:</strong> {{ $fahrer->fahrzeugnummer ?: '-' }}</p>

    <form method="GET" action="{{ route('fahrer.abrechnung', $fahrer) }}" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
            <div>
                <label for="von">Von</label>
                <input type="date" name="von" id="von" value="{{ $von ?? '' }}">
            </div>

            <div>
                <label for="bis">Bis</label>
                <input type="date" name="bis" id="bis" value="{{ $bis ?? '' }}">
            </div>

            <div>
                <button type="submit">Filtern</button>
            </div>

            <div>
                <a href="{{ route('fahrer.abrechnung', $fahrer) }}">Filter zurücksetzen</a>
            </div>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>Von</th>
                <th>Bis</th>
                <th>Umsatz + Trinkgeld</th>
                <th>Bar</th>
                <th>Trinkgeld</th>
                <th>Umsatz</th>
                <th>Fahreranteil (40%)</th>
                <th>Diesel Karte</th>
                <th>Diesel Bar</th>
                <th>Diesel Gesamt</th>
            </tr>
        </thead>
        <tbody>
            @forelse($wochenEintraege as $eintrag)
                <tr>
                    <td>{{ $eintrag->wochenbeginn?->format('d.m.Y') ?? '-' }}</td>
                    <td>{{ $eintrag->wochenende?->format('d.m.Y') ?? '-' }}</td>
                    <td>{{ number_format($eintrag->umsatz, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->bar_eingenommen, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->trinkgeld, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->umsatz_ohne_trinkgeld, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->fahrer_anteil, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->diesel_karte, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->diesel_bar, 2, ',', '.') }} €</td>
                    <td>{{ number_format($eintrag->diesel_karte + $eintrag->diesel_bar, 2, ',', '.') }} €</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Keine Wocheneinträge vorhanden.</td>
                </tr>
            @endforelse
        </tbody>

        @if($wochenEintraege->count())
            <tfoot>
                <tr>
                    <th colspan="2">Summe</th>
                    <th>{{ number_format($summeUmsatz, 2, ',', '.') }} €</th>
                    <th>{{ number_format($summeBar, 2, ',', '.') }} €</th>
                    <th>{{ number_format($summeTrinkgeld, 2, ',', '.') }} €</th>
                    <th>{{ number_format($summeUmsatzOhneTrinkgeld, 2, ',', '.') }} €</th>
                    <th id="summe-fahreranteil">{{ number_format($summeFahreranteil, 2, ',', '.') }} €</th>
                    <th>{{ number_format($summeDieselKarte, 2, ',', '.') }} €</th>
                    <th>{{ number_format($summeDieselBar, 2, ',', '.') }} €</th>
                    <th>{{ number_format($summeDieselGesamt, 2, ',', '.') }} €</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <hr style="margin: 30px 0;">

    <h3>Lohn-Abrechnung speichern</h3>

    @if(!$von || !$bis)
        <p style="color: #b26a00; font-weight: bold;">
            Bitte zuerst einen Zeitraum auswählen, damit die Abrechnung korrekt gespeichert werden kann.
        </p>
    @endif

    <form action="{{ route('fahrer.abrechnung.store', $fahrer) }}" method="POST" style="max-width: 550px;">
        @csrf

        <input type="hidden" name="von" value="{{ $von }}">
        <input type="hidden" name="bis" value="{{ $bis }}">

        <div style="margin-bottom: 15px;">
            <label for="lohn_abrechnung"><strong>Lohn Abrechnung</strong></label>
            <input
                type="number"
                step="0.01"
                min="0"
                id="lohn_abrechnung"
                name="lohn_abrechnung"
                value="{{ old('lohn_abrechnung', 0) }}"
                required
                {{ (!$von || !$bis) ? 'disabled' : '' }}
            >
        </div>

        <div style="margin-bottom: 15px;">
            <label for="notizen"><strong>Notizen</strong></label>
            <textarea
                id="notizen"
                name="notizen"
                {{ (!$von || !$bis) ? 'disabled' : '' }}
            >{{ old('notizen') }}</textarea>
        </div>

        <p>
            <strong>Summe Fahreranteil:</strong>
            <span id="fahreranteil_anzeige">{{ number_format($summeFahreranteil, 2, ',', '.') }} €</span>
        </p>

        <p>
            <strong>Differenz (Fahreranteil - Lohn Abrechnung):</strong>
            <span id="differenz_anzeige">0,00 €</span>
        </p>

        <p id="differenz_status" style="font-weight: bold;"></p>

        <button type="submit" {{ (!$von || !$bis) ? 'disabled' : '' }}>
            Abrechnung speichern
        </button>
    </form>

    <hr style="margin: 30px 0;">

    <h3>Diesel-Auswertung</h3>
    <p><strong>Diesel mit Karte gesamt:</strong> {{ number_format($summeDieselKarte, 2, ',', '.') }} €</p>
    <p><strong>Diesel bar gesamt:</strong> {{ number_format($summeDieselBar, 2, ',', '.') }} €</p>
    <p><strong>Diesel gesamt im gewählten Zeitraum:</strong> {{ number_format($summeDieselGesamt, 2, ',', '.') }} €</p>

    <p style="margin-top: 20px;">
        <a href="{{ route('fahrer.index') }}">Zurück zur Fahrerübersicht</a>
    </p>

    <script>
        (function () {
            const lohnInput = document.getElementById('lohn_abrechnung');
            const differenzAnzeige = document.getElementById('differenz_anzeige');
            const differenzStatus = document.getElementById('differenz_status');

            const fahreranteilSumme = {{ (float) $summeFahreranteil }};

            function formatEuro(value) {
                return new Intl.NumberFormat('de-DE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(value) + ' €';
            }

            function berechneDifferenz() {
                if (!lohnInput) {
                    return;
                }

                const lohn = parseFloat(lohnInput.value || 0);

                // Gewünschte Formel:
                // Fahreranteil - Lohn Abrechnung
                const differenz = fahreranteilSumme - lohn;

                differenzAnzeige.textContent = formatEuro(differenz);

                if (differenz > 0) {
                    differenzStatus.textContent = 'Positiv: Es bleibt noch ein offener Betrag zugunsten des Fahrers.';
                    differenzStatus.style.color = 'green';
                } else if (differenz < 0) {
                    differenzStatus.textContent = 'Negativ: Die Lohn-Abrechnung ist höher als der Fahreranteil.';
                    differenzStatus.style.color = 'red';
                } else {
                    differenzStatus.textContent = 'Ausgeglichen: Fahreranteil und Lohn-Abrechnung sind gleich.';
                    differenzStatus.style.color = '#333';
                }
            }

            if (lohnInput) {
                lohnInput.addEventListener('input', berechneDifferenz);
                berechneDifferenz();
            }
        })();
    </script>
@endsection