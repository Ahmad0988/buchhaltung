@extends('layouts.app')

@section('content')
    @php
        $monatText = null;
        $jahrText = null;

        if ($von) {
            $start = \Carbon\Carbon::parse($von);
            $monatText = $start->locale('de')->translatedFormat('F');
            $jahrText = $start->format('Y');
        }
    @endphp

    <style>
        .kassenbuch-page {
            background: #fff;
            border: 1px solid #cfd8e3;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .kassenbuch-header {
            padding: 18px 22px;
            border-bottom: 1px solid #cfd8e3;
            background: #f8fbff;
        }

        .kassenbuch-title {
            font-size: 34px;
            font-weight: 300;
            color: #6f8fb5;
            margin: 0 0 10px 0;
        }

        .kassenbuch-topgrid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 14px;
            align-items: end;
        }

        .kassenbuch-line {
            border-bottom: 1px solid #8aa4c4;
            min-height: 28px;
            padding-bottom: 4px;
        }

        .kassenbuch-filter {
            padding: 18px 22px;
            border-bottom: 1px solid #cfd8e3;
            background: #fcfdff;
        }

        .kassenbuch-filter-grid {
            display: flex;
            gap: 14px;
            align-items: end;
            flex-wrap: wrap;
        }

        .kassenbuch-meta {
            padding: 14px 22px;
            border-bottom: 1px solid #cfd8e3;
            background: #fff;
        }

        .kassenbuch-meta p {
            margin: 5px 0;
        }

        .kassenbuch-table-wrap {
            overflow-x: auto;
        }

        .kassenbuch-table {
            width: 100%;
            min-width: 1200px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .kassenbuch-table th,
        .kassenbuch-table td {
            border: 1px solid #98aec9;
            padding: 8px 6px;
            font-size: 14px;
            vertical-align: top;
        }

        .kassenbuch-table thead th {
            background: #f7fbff;
            color: #506b8d;
            font-weight: 600;
            text-align: center;
        }

        .kassenbuch-table tbody td {
            min-height: 36px;
        }

        .kb-col-datum { width: 110px; }
        .kb-col-beleg { width: 90px; }
        .kb-col-text { width: 420px; }
        .kb-col-einnahmen { width: 120px; text-align: right; }
        .kb-col-ausgaben { width: 120px; text-align: right; }
        .kb-col-bestand { width: 120px; text-align: right; }
        .kb-col-herkunft { width: 120px; text-align: center; }
        .kb-col-aktion { width: 130px; text-align: center; }

        .kb-balance-row td {
            background: #f2f8ff;
            font-weight: 600;
        }

        .kb-empty-row td {
            height: 28px;
        }

        .kb-summe {
            background: #eef5fd;
            font-weight: 700;
        }

        .kb-footer {
            padding: 16px 22px 20px 22px;
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            border-top: 1px solid #cfd8e3;
            background: #fcfdff;
        }

        .kb-sign-line {
            min-width: 220px;
            border-top: 1px solid #8aa4c4;
            padding-top: 6px;
            text-align: center;
            color: #506b8d;
        }
        .kb-col-aktion a {
    white-space: nowrap;
}
    </style>

    <div class="kassenbuch-page">
        <div class="kassenbuch-header">
            <h1 class="kassenbuch-title">Kassenbuch</h1>

            <div class="kassenbuch-topgrid">
                <div>
                    <small>Name</small>
                    <div class="kassenbuch-line">Barkasse</div>
                </div>

                <div>
                    <small>Monat</small>
                    <div class="kassenbuch-line">{{ $monatText ? ucfirst($monatText) : '' }}</div>
                </div>

                <div>
                    <small>Jahr</small>
                    <div class="kassenbuch-line">{{ $jahrText ?? '' }}</div>
                </div>
            </div>
        </div>

        <div class="kassenbuch-filter">
            <form method="GET" action="{{ route('kassenbuch.index') }}">
                <div class="kassenbuch-filter-grid">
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
                        <a href="{{ route('kassenbuch.index') }}">Zurücksetzen</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="kassenbuch-meta">
            <p><strong>Anfangsbestand / Übertrag:</strong> {{ number_format($anfangsbestand, 2, ',', '.') }} €</p>

            @if($von || $bis)
                <p>
                    <strong>Zeitraum:</strong>
                    {{ $von ? \Carbon\Carbon::parse($von)->format('d.m.Y') : 'Anfang' }}
                    bis
                    {{ $bis ? \Carbon\Carbon::parse($bis)->format('d.m.Y') : 'Heute' }}
                </p>
            @endif
        </div>

        <div class="kassenbuch-table-wrap">
            <table class="kassenbuch-table">
                <thead>
                    <tr>
                        <th class="kb-col-datum">Datum</th>
                        <th class="kb-col-beleg">Beleg Nr.</th>
                        <th class="kb-col-text">Text</th>
                        <th class="kb-col-einnahmen">Einnahmen</th>
                        <th class="kb-col-ausgaben">Ausgaben</th>
                        <th class="kb-col-bestand">Bestand</th>
                        <th class="kb-col-herkunft">Herkunft</th>
                        <th class="kb-col-aktion">Aktion</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="kb-balance-row">
                        <td colspan="5">Anfangsbestand / Übertrag</td>
                        <td class="kb-col-bestand">{{ number_format($anfangsbestand, 2, ',', '.') }} €</td>
                        <td></td>
                        <td></td>
                    </tr>

                    @forelse($bewegungen as $bewegung)
                        <tr>
                            <td class="kb-col-datum">
                                {{ $bewegung['datum'] ? $bewegung['datum']->format('d.m.Y') : '-' }}
                            </td>

                            <td class="kb-col-beleg">
                                {{ $bewegung['beleg_nr'] }}
                            </td>

                            <td class="kb-col-text">
                                {!! nl2br(e($bewegung['text'])) !!}
                            </td>

                            <td class="kb-col-einnahmen">
                                @if($bewegung['typ'] === 'eingang')
                                    {{ number_format($bewegung['betrag'], 2, ',', '.') }} €
                                @endif
                            </td>

                            <td class="kb-col-ausgaben">
                                @if($bewegung['typ'] === 'ausgang')
                                    {{ number_format($bewegung['betrag'], 2, ',', '.') }} €
                                @endif
                            </td>

                            <td class="kb-col-bestand">
                                {{ number_format($bewegung['laufender_bestand'], 2, ',', '.') }} €
                            </td>

                            <td class="kb-col-herkunft">
                                {{ $bewegung['herkunft'] }}
                            </td>
<td class="kb-col-aktion">
    @if(!empty($bewegung['ist_csv_gruppe']))
        <a href="{{ route('kassenbuch.csv.edit', [
            'datum' => $bewegung['datum'] ? $bewegung['datum']->format('Y-m-d') : null,
            'typ' => $bewegung['typ'],
            'kategorie' => $bewegung['kategorie'],
            'quelle' => $bewegung['quelle'],
        ]) }}">
            Bearbeiten
        </a>
    @elseif(!empty($bewegung['original_id']))
        <a href="{{ route('barkasse-bewegungen.edit', $bewegung['original_id']) }}">Bearbeiten</a>
    @else
        -
    @endif
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Keine Kassenbewegungen im gewählten Zeitraum vorhanden.</td>
                        </tr>
                    @endforelse

                    @for($i = 0; $i < max(0, 12 - count($bewegungen)); $i++)
                        <tr class="kb-empty-row">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                             <td></td>
                        </tr>
                    @endfor
                </tbody>

                <tfoot>
                    <tr class="kb-summe">
                        <td colspan="3">Summen</td>
                        <td class="kb-col-einnahmen">{{ number_format($summeEinnahmen, 2, ',', '.') }} €</td>
                        <td class="kb-col-ausgaben">{{ number_format($summeAusgaben, 2, ',', '.') }} €</td>
                        <td class="kb-col-bestand">{{ number_format($endbestand, 2, ',', '.') }} €</td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="kb-footer">
            <div class="kb-sign-line">Kassenbuch / Prüfung</div>
            <div class="kb-sign-line">Unterschrift</div>
        </div>
    </div>
@endsection