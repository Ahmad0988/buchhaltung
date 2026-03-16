@extends('layouts.app')

@section('content')
    <style>
        .dashboard-header {
            margin-bottom: 24px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .dashboard-card {
            background: #ffffff;
            border: 1px solid #d9e1ea;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .dashboard-card h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #234;
        }

        .dashboard-number {
            font-size: 28px;
            font-weight: 700;
            color: #153d6b;
        }

        .dashboard-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .dashboard-actions a {
            display: inline-block;
            padding: 10px 14px;
            background: #153d6b;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }

        .dashboard-sections {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .dashboard-table-wrap {
            background: #fff;
            border: 1px solid #d9e1ea;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .dashboard-table-wrap h2 {
            margin-top: 0;
            margin-bottom: 14px;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dashboard-table th,
        .dashboard-table td {
            border: 1px solid #d9e1ea;
            padding: 10px;
            text-align: left;
        }

        .dashboard-table th {
            background: #f4f7fb;
        }

        .dashboard-muted {
            color: #666;
        }

        .dashboard-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }

        .dashboard-form-box {
            background: #fff;
            border: 1px solid #d9e1ea;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }

        .dashboard-form-box h2 {
            margin-top: 0;
            margin-bottom: 14px;
        }

        .dashboard-form-box input,
        .dashboard-form-box select,
        .dashboard-form-box textarea {
            width: 100%;
            box-sizing: border-box;
        }
    </style>

    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <p class="dashboard-muted">Zentrale Übersicht über Fahrer, Wocheneinträge, Bank, Barkasse und Abrechnungen.</p>
    </div>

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

    <div class="dashboard-actions">
        <a href="{{ route('fahrer.index') }}">Fahrer</a>
        <a href="{{ route('wochen-eintraege.index') }}">Wocheneinträge</a>
        <a href="{{ route('bank-bewegungen.index') }}">Bankbuch</a>
        <a href="{{ route('barkasse-bewegungen.index') }}">Barkasse</a>
        <a href="{{ route('monatsuebersicht.index') }}">Monatsübersicht</a>
        <a href="{{ route('zeitraum-abrechnung.index') }}">Zeitraum-Abrechnung</a>
        <a href="{{ route('csv-import.create') }}">CSV-Import</a>
        <a href="{{ route('bank-pdf-import.create') }}">Bank-PDF-Import</a>
        <a href="{{ route('gewinn-verlust.index') }}">Gewinn / Verlust</a>
        <a href="{{ route('kassenbuch.index') }}">Kassenbuch</a>
        <a href="{{ route('diesel-karte-import.create') }}">Diesel-Karte-Import</a>
    </div>

    <div class="dashboard-form-box">
        <h2>Schnelle Ausgabe erfassen</h2>

        <form action="{{ route('dashboard.ausgabe.store') }}" method="POST">
            @csrf

            <div class="dashboard-form-grid">
                <div>
                    <label for="konto_typ"><strong>Konto</strong></label>
                    <select name="konto_typ" id="konto_typ" required>
                        <option value="">Bitte wählen</option>
                        <option value="barkasse" @selected(old('konto_typ') === 'barkasse')>Barkasse</option>
                        <option value="bank" @selected(old('konto_typ') === 'bank')>Bank</option>
                    </select>
                </div>

                <div>
                    <label for="datum"><strong>Datum</strong></label>
                    <input type="date" name="datum" id="datum" value="{{ old('datum', now()->toDateString()) }}" required>
                </div>

                <div>
                    <label for="beleg_nr"><strong>Beleg Nr.</strong></label>
                    <input type="text" name="beleg_nr" id="beleg_nr" value="{{ old('beleg_nr') }}">
                </div>

                <div>
                    <label for="kategorie"><strong>Kategorie</strong></label>
                    <input type="text" name="kategorie" id="kategorie" value="{{ old('kategorie') }}" required>
                </div>

                <div>
                    <label for="betrag"><strong>Betrag</strong></label>
                    <input type="number" step="0.01" min="0.01" name="betrag" id="betrag" value="{{ old('betrag') }}" required>
                </div>
            </div>

            <div style="margin-top: 14px;">
                <label for="beschreibung"><strong>Beschreibung</strong></label>
                <textarea name="beschreibung" id="beschreibung" rows="3">{{ old('beschreibung') }}</textarea>
            </div>

            <div style="margin-top: 14px;">
                <button type="submit">Ausgabe speichern</button>
            </div>
        </form>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h3>Fahrer gesamt</h3>
            <div class="dashboard-number">{{ $anzahlFahrer }}</div>
        </div>

        <div class="dashboard-card">
            <h3>Aktive Fahrer</h3>
            <div class="dashboard-number">{{ $anzahlAktiveFahrer }}</div>
        </div>

        <div class="dashboard-card">
            <h3>Wocheneinträge gesamt</h3>
            <div class="dashboard-number">{{ $anzahlWocheneintraege }}</div>
        </div>

        <div class="dashboard-card">
            <h3>Kontostand Bank</h3>
            <div class="dashboard-number">{{ number_format($bankSaldo, 2, ',', '.') }} €</div>
        </div>

        <div class="dashboard-card">
            <h3>Kassenstand Barkasse</h3>
            <div class="dashboard-number">{{ number_format($barkasseSaldo, 2, ',', '.') }} €</div>
        </div>

        <div class="dashboard-card">
            <h3>Wocheneinträge im Monat</h3>
            <div class="dashboard-number">{{ $wochenEintraegeImMonat }}</div>
        </div>

        <div class="dashboard-card">
            <h3>Umsatz im Monat</h3>
            <div class="dashboard-number">{{ number_format($umsatzImMonat, 2, ',', '.') }} €</div>
        </div>

        <div class="dashboard-card">
            <h3>Fahreranteil im Monat</h3>
            <div class="dashboard-number">{{ number_format($fahreranteilImMonat, 2, ',', '.') }} €</div>
        </div>

        <div class="dashboard-card">
            <h3>Trinkgeld im Monat</h3>
            <div class="dashboard-number">{{ number_format($trinkgeldImMonat, 2, ',', '.') }} €</div>
        </div>
    </div>

    <div class="dashboard-sections">
        <div class="dashboard-table-wrap">
            <h2>Letzte Wocheneinträge</h2>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Fahrer</th>
                        <th>Wochenbeginn</th>
                        <th>Wochenende</th>
                        <th>Umsatz</th>
                        <th>Fahreranteil</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letzteWocheneintraege as $eintrag)
                        <tr>
                            <td>{{ $eintrag->fahrer?->vorname }} {{ $eintrag->fahrer?->nachname }}</td>
                            <td>{{ $eintrag->wochenbeginn?->format('d.m.Y') ?? '-' }}</td>
                            <td>{{ $eintrag->wochenende?->format('d.m.Y') ?? '-' }}</td>
                            <td>{{ number_format($eintrag->umsatz, 2, ',', '.') }} €</td>
                            <td>{{ number_format($eintrag->fahrer_anteil, 2, ',', '.') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Keine Wocheneinträge vorhanden.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dashboard-table-wrap">
            <h2>Letzte Bankbewegungen</h2>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Datum</th>
                        <th>Kategorie</th>
                        <th>Typ</th>
                        <th>Betrag</th>
                        <th>Herkunft</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letzteBankbewegungen as $bewegung)
                        <tr>
                            <td>{{ $bewegung->datum?->format('d.m.Y') ?? '-' }}</td>
                            <td>{{ $bewegung->kategorie }}</td>
                            <td>{{ $bewegung->typ }}</td>
                            <td>{{ number_format($bewegung->betrag, 2, ',', '.') }} €</td>
                            <td>{{ $bewegung->ist_manuell ? 'Manuell' : 'Automatisch' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Keine Bankbewegungen vorhanden.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dashboard-table-wrap">
            <h2>Letzte Barkassebewegungen</h2>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Datum</th>
                        <th>Kategorie</th>
                        <th>Typ</th>
                        <th>Betrag</th>
                        <th>Herkunft</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letzteBarkassebewegungen as $bewegung)
                        <tr>
                            <td>{{ $bewegung->datum?->format('d.m.Y') ?? '-' }}</td>
                            <td>{{ $bewegung->kategorie }}</td>
                            <td>{{ $bewegung->typ }}</td>
                            <td>{{ number_format($bewegung->betrag, 2, ',', '.') }} €</td>
                            <td>{{ $bewegung->ist_manuell ? 'Manuell' : 'Automatisch' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Keine Barkassebewegungen vorhanden.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection