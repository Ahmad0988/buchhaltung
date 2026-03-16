@extends('layouts.app')

@section('content')
    @php
        $titelMonat = null;

        if ($von && $bis) {
            $start = \Carbon\Carbon::parse($von);
            $titelMonat = $start->locale('de')->translatedFormat('F Y');
        }
    @endphp

    <style>
        .abrechnung-wrapper {
            background: #ffffff;
            border: 1px solid #d7d7d7;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .abrechnung-topbar {
            background: #1f2d3d;
            color: #fff;
            padding: 18px 24px;
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .abrechnung-filter {
            padding: 20px 24px 10px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #d7d7d7;
        }

        .abrechnung-filter-grid {
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }

        .abrechnung-meta {
            padding: 16px 24px 8px 24px;
            background: #fff;
        }

        .abrechnung-meta p {
            margin: 4px 0;
        }

        .excel-table-wrap {
            overflow-x: auto;
            padding: 0 0 10px 0;
        }

        .excel-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1250px;
        }

        .excel-table th,
        .excel-table td {
            border: 1px solid #1f1f1f;
            padding: 10px 8px;
            text-align: center;
            vertical-align: middle;
            font-size: 15px;
        }

        .excel-table thead tr.top-head th {
            background: #24527f;
            color: #fff;
            font-weight: 700;
            font-size: 16px;
        }

        .excel-table thead tr.sub-head th {
            background: #e8ab7e;
            color: #111;
            font-weight: 700;
        }

        .excel-table tbody tr:nth-child(even) {
            background: #f8fbff;
        }

        .excel-table td.name-col {
            text-align: left;
            font-weight: 600;
            background: #aebccd;
        }

        .excel-table td.mwst-col {
            background: #f8d7df;
        }

        .excel-table td.diesel-col {
            background: #fff2b3;
        }

        .excel-table tfoot th,
        .excel-table tfoot td {
            background: #153d6b;
            color: #fff;
            font-weight: 700;
            font-size: 16px;
        }

        .zahl-negativ {
            color: #9b1c1c;
            font-weight: 700;
        }

        .zahl-positiv {
            color: #146c2e;
            font-weight: 700;
        }

        .hinweis-box {
            margin: 18px 24px 24px 24px;
            padding: 14px 16px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #dbe4ee;
        }

        .nav-links {
            padding: 0 24px 24px 24px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
    </style>

    <div class="abrechnung-wrapper">
        <div class="abrechnung-topbar">
            {{ $titelMonat ? ucfirst($titelMonat) : 'Zeitraum-Abrechnung' }}
        </div>

        <div class="abrechnung-filter">
            <form method="GET" action="{{ route('zeitraum-abrechnung.index') }}">
                <div class="abrechnung-filter-grid">
                    <div>
                        <label for="von"><strong>Von</strong></label>
                        <input type="date" name="von" id="von" value="{{ $von ?? '' }}" required>
                    </div>

                    <div>
                        <label for="bis"><strong>Bis</strong></label>
                        <input type="date" name="bis" id="bis" value="{{ $bis ?? '' }}" required>
                    </div>

                    <div>
                        <button type="submit">Anzeigen</button>
                    </div>

                    <div>
                        <a href="{{ route('zeitraum-abrechnung.index') }}">Zurücksetzen</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="abrechnung-meta">
            @if($von && $bis)
                <p><strong>Zeitraum:</strong> {{ \Carbon\Carbon::parse($von)->format('d.m.Y') }} bis {{ \Carbon\Carbon::parse($bis)->format('d.m.Y') }}</p>
                <p><strong>Monat:</strong> {{ $titelMonat ? ucfirst($titelMonat) : '-' }}</p>
            @else
                <p><strong>Bitte Zeitraum auswählen</strong></p>
            @endif
        </div>

        <div class="excel-table-wrap">
            <table class="excel-table">
                <thead>
                    <tr class="top-head">
                        <th>Name</th>
                        <th>Umsatz + Trinkgeld</th>
                        <th>Trinkgeld</th>
                        <th>Umsatz</th>
                        <th>Fahreranteil (40%)</th>
                        <th>Lohn Abrechnung</th>
                        <th>Ende Abrechnung</th>
                        <th>Bar</th>
                        <th>der Rest von Bar</th>
                        <th>19% von Umsatz</th>
                        <th>Diesel</th>
                    </tr>
                    <tr class="sub-head">
                        <th>Name / Fahrer</th>
                        <th>Gesamt</th>
                        <th>Tip</th>
                        <th>Ohne Trinkgeld</th>
                        <th>Anspruch</th>
                        <th>Gespeichert</th>
                        <th>Fahreranteil - Lohn</th>
                        <th>Bar eingenommen</th>
                        <th>Bar - Diesel Bar</th>
                        <th>Umsatz / 1,19 - Umsatz</th>
                        <th>Diesel gesamt</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($fahrerDaten as $eintrag)
                        @php
                            $ende = (float) $eintrag['ende_abrechnung'];
                            $mwst = (float) $eintrag['mwst_19'];
                        @endphp
                        <tr>
                            <td class="name-col">
                                {{ $eintrag['fahrer']->vorname }} {{ $eintrag['fahrer']->nachname }}
                            </td>
                            <td>{{ number_format($eintrag['umsatz_plus_trinkgeld'], 2, ',', '.') }} €</td>
                            <td>{{ number_format($eintrag['trinkgeld'], 2, ',', '.') }} €</td>
                            <td>{{ number_format($eintrag['umsatz'], 2, ',', '.') }} €</td>
                            <td>{{ number_format($eintrag['fahreranteil'], 2, ',', '.') }} €</td>
                            <td>{{ number_format($eintrag['lohn_abrechnung'], 2, ',', '.') }} €</td>
                            <td class="{{ $ende < 0 ? 'zahl-negativ' : 'zahl-positiv' }}">
                                {{ number_format($ende, 2, ',', '.') }} €
                            </td>
                            <td>{{ number_format($eintrag['bar'], 2, ',', '.') }} €</td>
                            <td>{{ number_format($eintrag['rest_von_bar'], 2, ',', '.') }} €</td>
                            <td class="mwst-col {{ $mwst < 0 ? 'zahl-negativ' : '' }}">
                                {{ number_format($mwst, 2, ',', '.') }} €
                            </td>
                            <td class="diesel-col">{{ number_format($eintrag['diesel'], 2, ',', '.') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">Keine Daten im gewählten Zeitraum vorhanden.</td>
                        </tr>
                    @endforelse
                </tbody>

                @if($fahrerDaten->count())
                    <tfoot>
                        <tr>
                            <th>Summe</th>
                            <td>{{ number_format($summeUmsatzPlusTrinkgeld, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeTrinkgeld, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeUmsatz, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeFahreranteil, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeLohnAbrechnung, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeEndeAbrechnung, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeBar, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeRestVonBar, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeMwst19, 2, ',', '.') }} €</td>
                            <td>{{ number_format($summeDiesel, 2, ',', '.') }} €</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <div class="hinweis-box">
            <p><strong>Hinweis:</strong></p>
            <p>
                <strong>19% von Umsatz</strong> wird aktuell so berechnet:
                <code>Umsatz / 1,19 - Umsatz</code>
            </p>
            <p>
                <strong>der Rest von Bar</strong> wird so berechnet:
                <code>Bar - Diesel Bar</code>
            </p>
            <p>
                <strong>Ende Abrechnung</strong> wird so berechnet:
                <code>Fahreranteil - Lohn Abrechnung</code>
            </p>
        </div>

        <div class="nav-links">
            <a href="{{ route('fahrer.index') }}">Zur Fahrerübersicht</a>
            <a href="{{ route('wochen-eintraege.index') }}">Zu den Wocheneinträgen</a>
            <a href="{{ route('monatsuebersicht.index') }}">Zur Monatsübersicht</a>
        </div>
    </div>
@endsection