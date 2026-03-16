@extends('layouts.app')

@section('content')
    <style>
        .gv-box {
            background: #fff;
            border: 1px solid #d9e1ea;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .gv-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
        }

        .gv-table {
            width: 100%;
            border-collapse: collapse;
        }

        .gv-table th,
        .gv-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 8px;
            text-align: left;
        }

        .gv-table th:last-child,
        .gv-table td:last-child {
            text-align: right;
        }

        .gv-result {
            font-size: 24px;
            font-weight: 700;
        }

        .gv-negative {
            color: #a61b1b;
        }

        .gv-positive {
            color: #166534;
        }
    </style>

    <h1>Gewinn / Verlust</h1>

    <div class="gv-box">
        <form method="GET" action="{{ route('gewinn-verlust.index') }}">
            <div style="display:flex; gap:15px; align-items:end; flex-wrap:wrap;">
                <div>
                    <label for="monat"><strong>Monat</strong></label>
                    <input type="month" name="monat" id="monat" value="{{ $monat ?? '' }}">
                </div>

                <div>
                    <label for="von"><strong>Von</strong></label>
                    <input type="date" name="von" id="von" value="{{ $von ?? '' }}">
                </div>

                <div>
                    <label for="bis"><strong>Bis</strong></label>
                    <input type="date" name="bis" id="bis" value="{{ $bis ?? '' }}">
                </div>

                <div>
                    <button type="submit">Anzeigen</button>
                </div>

                <div>
                    <a href="{{ route('gewinn-verlust.index') }}">Zurücksetzen</a>
                </div>
            </div>
        </form>

        @if($hatFilter)
            <p style="margin-top: 14px;">
                <strong>Zeitraum:</strong>
                {{ \Carbon\Carbon::parse($von)->format('d.m.Y') }}
                bis
                {{ \Carbon\Carbon::parse($bis)->format('d.m.Y') }}
            </p>
        @endif
    </div>

    @if($hatFilter)
        <div class="gv-grid">
            <div class="gv-box">
                <h2>Betriebsergebnis</h2>

                <table class="gv-table">
                    <tr>
                        <th>Umsatz ohne Trinkgeld</th>
                        <td>{{ number_format($umsatzOhneTrinkgeld, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th>Trinkgeld (nur Info)</th>
                        <td>{{ number_format($trinkgeld, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th>Fahreranteil</th>
                        <td>- {{ number_format($fahreranteil, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th>Diesel Karte</th>
                        <td>- {{ number_format($dieselKarte, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th>Diesel Bar</th>
                        <td>- {{ number_format($dieselBar, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th><strong>Betriebsergebnis vor MwSt</strong></th>
                        <td><strong>{{ number_format($betriebsergebnisVorMwst, 2, ',', '.') }} €</strong></td>
                    </tr>
                    <tr>
                        <th>19% von Umsatz</th>
                        <td>{{ number_format($mwst19, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th><strong>Betriebsergebnis nach MwSt</strong></th>
                        <td><strong>{{ number_format($betriebsergebnisNachMwst, 2, ',', '.') }} €</strong></td>
                    </tr>
                </table>
            </div>

            <div class="gv-box">
                <h2>Sonstige betriebliche Ausgaben</h2>

                <table class="gv-table">
                    <tr>
                        <th>Bank-Ausgaben</th>
                        <td>- {{ number_format($bankAusgaben, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th>Barkasse-Ausgaben</th>
                        <td>- {{ number_format($barkasseAusgaben, 2, ',', '.') }} €</td>
                    </tr>
                    <tr>
                        <th><strong>Gesamte sonstige Ausgaben</strong></th>
                        <td><strong>- {{ number_format($sonstigeAusgabenGesamt, 2, ',', '.') }} €</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="gv-box">
            <h2>Finales Ergebnis</h2>

            <p class="gv-result {{ $gewinnVerlustFinal < 0 ? 'gv-negative' : 'gv-positive' }}">
                {{ number_format($gewinnVerlustFinal, 2, ',', '.') }} €
            </p>

            <p>
                Formel:
                <strong>Betriebsergebnis nach MwSt - sonstige betriebliche Ausgaben</strong>
            </p>
        </div>

        <div class="gv-box">
            <h2>Liquiditätsübersicht</h2>

            <table class="gv-table">
                <tr>
                    <th>Bank Eingänge</th>
                    <td>{{ number_format($bankEingaenge, 2, ',', '.') }} €</td>
                </tr>
                <tr>
                    <th>Bank Ausgänge</th>
                    <td>- {{ number_format($bankAusgaenge, 2, ',', '.') }} €</td>
                </tr>
                <tr>
                    <th><strong>Veränderung Bank</strong></th>
                    <td><strong>{{ number_format($bankVeraenderung, 2, ',', '.') }} €</strong></td>
                </tr>
                <tr>
                    <th>Barkasse Eingänge</th>
                    <td>{{ number_format($barkasseEingaenge, 2, ',', '.') }} €</td>
                </tr>
                <tr>
                    <th>Barkasse Ausgänge</th>
                    <td>- {{ number_format($barkasseAusgaenge, 2, ',', '.') }} €</td>
                </tr>
                <tr>
                    <th><strong>Veränderung Barkasse</strong></th>
                    <td><strong>{{ number_format($barkasseVeraenderung, 2, ',', '.') }} €</strong></td>
                </tr>
                <tr>
                    <th><strong>Gesamte Liquiditätsveränderung</strong></th>
                    <td><strong>{{ number_format($liquiditaetsveraenderungGesamt, 2, ',', '.') }} €</strong></td>
                </tr>
            </table>
        </div>
    @else
        <div class="gv-box">
            <p>Bitte zuerst einen Monat oder einen Zeitraum auswählen.</p>
        </div>
    @endif
@endsection