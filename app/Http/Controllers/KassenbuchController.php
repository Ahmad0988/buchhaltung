<?php

namespace App\Http\Controllers;

use App\Models\BarkasseBewegung;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class KassenbuchController extends Controller
{
    public function index(Request $request)
    {
        $von = $request->input('von');
        $bis = $request->input('bis');

        $query = BarkasseBewegung::query();

        if ($von) {
            $query->whereDate('datum', '>=', $von);
        }

        if ($bis) {
            $query->whereDate('datum', '<=', $bis);
        }

        $rohBewegungen = $query
            ->orderBy('datum')
            ->orderBy('id')
            ->get();

        $anfangsbestand = 0;

        if ($von) {
            $vorherQuery = BarkasseBewegung::whereDate('datum', '<', $von);

            $vorherEinnahmen = (clone $vorherQuery)
                ->where('typ', 'eingang')
                ->sum('betrag');

            $vorherAusgaben = (clone $vorherQuery)
                ->where('typ', 'ausgang')
                ->sum('betrag');

            $anfangsbestand = $vorherEinnahmen - $vorherAusgaben;
        }

        $bewegungen = $this->gruppiereFuerKassenbuch($rohBewegungen);

        $summeEinnahmen = $bewegungen->sum(function ($bewegung) {
            return $bewegung['typ'] === 'eingang' ? (float) $bewegung['betrag'] : 0;
        });

        $summeAusgaben = $bewegungen->sum(function ($bewegung) {
            return $bewegung['typ'] === 'ausgang' ? (float) $bewegung['betrag'] : 0;
        });

        $endbestand = $anfangsbestand + $summeEinnahmen - $summeAusgaben;

$laufenderBestand = $anfangsbestand;

$bewegungen = $bewegungen->map(function ($bewegung) use (&$laufenderBestand) {
    if ($bewegung['typ'] === 'eingang') {
        $laufenderBestand += (float) $bewegung['betrag'];
    } else {
        $laufenderBestand -= (float) $bewegung['betrag'];
    }

    $bewegung['laufender_bestand'] = $laufenderBestand;

    return $bewegung;
});

        return view('kassenbuch.index', compact(
            'bewegungen',
            'von',
            'bis',
            'anfangsbestand',
            'summeEinnahmen',
            'summeAusgaben',
            'endbestand'
        ));
    }

    private function gruppiereFuerKassenbuch(Collection $rohBewegungen): Collection
    {
        $gruppen = [];
        $einzeln = [];

        foreach ($rohBewegungen as $bewegung) {
            $istCsvSammelbar =
            $bewegung->typ === 'eingang'
            && $bewegung->kategorie === 'wochenabrechnung'
            && $bewegung->quelle === 'csv';

            if ($istCsvSammelbar) {
                $key = ($bewegung->datum?->format('Y-m-d') ?? 'kein-datum')
                    . '|'
                    . $bewegung->typ
                    . '|'
                    . $bewegung->kategorie
                    . '|csv';

                if (!isset($gruppen[$key])) {
$gruppen[$key] = [
    'original_id' => null,
    'ist_csv_gruppe' => true,
    'datum' => $bewegung->datum,
    'beleg_nr' => 'CSV',
    'text' => 'Bareinnahmen aus CSV',
    'typ' => 'eingang',
    'kategorie' => $bewegung->kategorie,
    'quelle' => $bewegung->quelle,
    'betrag' => 0,
    'herkunft' => 'Automatisch',
    'sort_datum' => $bewegung->datum?->format('Y-m-d') ?? '9999-12-31',
    'sort_id' => $bewegung->id,
    'anzahl' => 0,
];
                }

                $gruppen[$key]['betrag'] += (float) $bewegung->betrag;
                $gruppen[$key]['anzahl']++;

                continue;
            }

                $einzeln[] = [
                    'original_id' => $bewegung->id,
                    'ist_csv_gruppe' => false,
                    'datum' => $bewegung->datum,
                    'beleg_nr' => $bewegung->beleg_nr ?: '-',
                    'text' => trim(($bewegung->kategorie ?? '') . "\n" . ($bewegung->beschreibung ?? '-')),
                    'typ' => $bewegung->typ,
                    'kategorie' => $bewegung->kategorie,
                    'kategorie' => $bewegung->kategorie,
                    'betrag' => (float) $bewegung->betrag,
                    'herkunft' => $bewegung->ist_manuell ? 'Manuell' : 'Automatisch',
                    'sort_datum' => $bewegung->datum?->format('Y-m-d') ?? '9999-12-31',
                    'sort_id' => $bewegung->id,
                    'anzahl' => 1,
                ];
        }

        foreach ($gruppen as &$gruppe) {
            $gruppe['text'] .= ' (' . $gruppe['anzahl'] . ' Einträge)';
        }
        unset($gruppe);

        $bewegungen = array_merge(array_values($gruppen), $einzeln);

        usort($bewegungen, function ($a, $b) {
            if ($a['sort_datum'] === $b['sort_datum']) {
                return $a['sort_id'] <=> $b['sort_id'];
            }

            return strcmp($a['sort_datum'], $b['sort_datum']);
        });

        return collect($bewegungen);
    }

    public function editCsvGruppe(Request $request)
{
    $daten = $request->validate([
        'datum' => ['required', 'date'],
        'typ' => ['required', 'in:eingang,ausgang'],
        'kategorie' => ['required', 'string', 'max:255'],
        'quelle' => ['required', 'in:csv'],
    ]);

    $bewegungen = BarkasseBewegung::whereDate('datum', $daten['datum'])
        ->where('typ', $daten['typ'])
        ->where('kategorie', $daten['kategorie'])
        ->where('quelle', $daten['quelle'])
        ->orderBy('id')
        ->get();

    if ($bewegungen->isEmpty()) {
        return redirect()
            ->route('kassenbuch.index')
            ->withErrors([
                'datum' => 'Die CSV-Gruppe wurde nicht gefunden.'
            ]);
    }

    $aktuellesDatum = optional($bewegungen->first()->datum)->format('Y-m-d');
    $aktuellesBelegNr = $bewegungen->first()->beleg_nr;

    return view('kassenbuch.edit_csv_gruppe', [
        'bewegungen' => $bewegungen,
        'gruppenDatum' => $daten['datum'],
        'gruppenTyp' => $daten['typ'],
        'gruppenKategorie' => $daten['kategorie'],
        'gruppenQuelle' => $daten['quelle'],
        'aktuellesDatum' => $aktuellesDatum,
        'aktuellesBelegNr' => $aktuellesBelegNr,
    ]);
}

public function updateCsvGruppe(Request $request)
{
    $daten = $request->validate([
        'gruppen_datum' => ['required', 'date'],
        'gruppen_typ' => ['required', 'in:eingang,ausgang'],
        'gruppen_kategorie' => ['required', 'string', 'max:255'],
        'gruppen_quelle' => ['required', 'in:csv'],

        'datum' => ['required', 'date'],
        'beleg_nr' => ['nullable', 'string', 'max:255'],
    ]);

    $bewegungen = BarkasseBewegung::whereDate('datum', $daten['gruppen_datum'])
        ->where('typ', $daten['gruppen_typ'])
        ->where('kategorie', $daten['gruppen_kategorie'])
        ->where('quelle', $daten['gruppen_quelle'])
        ->get();

    if ($bewegungen->isEmpty()) {
        return redirect()
            ->route('kassenbuch.index')
            ->withErrors([
                'datum' => 'Die CSV-Gruppe wurde nicht gefunden oder existiert nicht mehr.'
            ]);
    }

    foreach ($bewegungen as $bewegung) {
        $bewegung->update([
            'datum' => $daten['datum'],
            'beleg_nr' => $daten['beleg_nr'] ?: null,
        ]);
    }

    return redirect()
        ->route('kassenbuch.index')
        ->with('erfolg', 'Die CSV-Sammelgruppe wurde erfolgreich aktualisiert.');
}
}