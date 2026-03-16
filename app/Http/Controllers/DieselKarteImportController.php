<?php

namespace App\Http\Controllers;

use App\Models\WochenEintrag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Smalot\PdfParser\Parser;

class DieselKarteImportController extends Controller
{
    public function create()
    {
        return view('diesel_karte_import.create');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'datei' => ['required', 'file', 'mimes:pdf'],
        ]);

        $datei = $request->file('datei');
        $dateiname = $datei->getClientOriginalName();

        $parser = new Parser();
        $pdf = $parser->parseFile($datei->getRealPath());
        $text = $pdf->getText();

        if (!$text) {
            return back()->withErrors([
                'datei' => 'Der PDF-Text konnte nicht gelesen werden.'
            ]);
        }

        $zeilen = preg_split('/\r\n|\r|\n/', $text);
        $zeilen = array_map(fn($zeile) => trim((string) $zeile), $zeilen);
        $zeilen = array_values(array_filter($zeilen, fn($zeile) => $zeile !== ''));

        $rechnungsdatum = null;

        foreach ($zeilen as $zeile) {
            if (preg_match('/(\d{2}\/\d{2}\/\d{4})\s*Rechnungsdatum/u', $zeile, $m)) {
                $rechnungsdatum = \Carbon\Carbon::createFromFormat('d/m/Y', $m[1])->toDateString();
                break;
            }

            if (preg_match('/Rechnungsdatum\s*(\d{2}\/\d{2}\/\d{4})/u', $zeile, $m)) {
                $rechnungsdatum = \Carbon\Carbon::createFromFormat('d/m/Y', $m[1])->toDateString();
                break;
            }
        }

        if (!$rechnungsdatum) {
            return back()->withErrors([
                'datei' => 'Rechnungsdatum konnte im PDF nicht erkannt werden.'
            ]);
        }

        $fahrzeugeRoh = [];

        foreach ($zeilen as $zeile) {
            if (
                preg_match('/\b(HKA\s*\d{4})\b/i', $zeile, $kennzeichenMatch) &&
                preg_match('/Karte\s+Gesamt\s+([\d.]+)\s+([\d.]+)\s+([\d.]+)/iu', $zeile, $betragMatch)
            ) {
                $fahrzeugnummer = $this->normalizeKennzeichen($kennzeichenMatch[1]);
                $bruttobetrag = (float) $betragMatch[3];

                $fahrzeugeRoh[] = [
                    'fahrzeugnummer' => $fahrzeugnummer,
                    'bruttobetrag' => $bruttobetrag,
                    'zeile' => $zeile,
                ];
            }
        }

        if (empty($fahrzeugeRoh)) {
            return back()->withErrors([
                'datei' => 'Es konnten keine Fahrzeuge mit Karte Gesamt im PDF erkannt werden.'
            ]);
        }

        $fahrzeugeGruppiert = [];

        foreach ($fahrzeugeRoh as $eintrag) {
            $fahrzeugnummer = $eintrag['fahrzeugnummer'];

            if (!isset($fahrzeugeGruppiert[$fahrzeugnummer])) {
                $fahrzeugeGruppiert[$fahrzeugnummer] = [
                    'fahrzeugnummer' => $fahrzeugnummer,
                    'bruttobetrag' => 0,
                    'anzahl_zeilen' => 0,
                    'zeilen' => [],
                ];
            }

            $fahrzeugeGruppiert[$fahrzeugnummer]['bruttobetrag'] += $eintrag['bruttobetrag'];
            $fahrzeugeGruppiert[$fahrzeugnummer]['anzahl_zeilen']++;
            $fahrzeugeGruppiert[$fahrzeugnummer]['zeilen'][] = $eintrag['zeile'];
        }

        $fahrzeuge = array_values($fahrzeugeGruppiert);

        $zuordnung = [];
        $nichtGefunden = [];

        foreach ($fahrzeuge as $fahrzeug) {
            $passendeEintraege = WochenEintrag::with('fahrer')
                ->whereDate('wochenbeginn', '<=', $rechnungsdatum)
                ->whereDate('wochenende', '>=', $rechnungsdatum)
                ->whereHas('fahrer', function ($query) use ($fahrzeug) {
                    $query->whereRaw('REPLACE(fahrzeugnummer, " ", "") = ?', [$fahrzeug['fahrzeugnummer']]);
                })
                ->get();

            $anzahlFahrer = $passendeEintraege->count();

            if ($anzahlFahrer === 0) {
                $nichtGefunden[] = [
                    'fahrzeugnummer' => $fahrzeug['fahrzeugnummer'],
                    'bruttobetrag' => round($fahrzeug['bruttobetrag'], 2),
                ];
                continue;
            }

            $betragProFahrer = round($fahrzeug['bruttobetrag'] / $anzahlFahrer, 2);

            $zuordnung[] = [
                'fahrzeugnummer' => $fahrzeug['fahrzeugnummer'],
                'bruttobetrag' => round($fahrzeug['bruttobetrag'], 2),
                'anzahl_fahrer' => $anzahlFahrer,
                'betrag_pro_fahrer' => $betragProFahrer,
                'wocheneintraege' => $passendeEintraege->map(function ($eintrag) use ($betragProFahrer) {
                    return [
                        'id' => $eintrag->id,
                        'fahrer' => trim(($eintrag->fahrer->vorname ?? '') . ' ' . ($eintrag->fahrer->nachname ?? '')),
                        'wochenbeginn' => optional($eintrag->wochenbeginn)->format('d.m.Y'),
                        'wochenende' => optional($eintrag->wochenende)->format('d.m.Y'),
                        'diesel_karte_alt' => (float) $eintrag->diesel_karte,
                        'diesel_karte_neu' => $betragProFahrer,
                    ];
                })->values()->all(),
            ];
        }

        Session::put('diesel_karte_import', [
            'original_name' => $dateiname,
            'rechnungsdatum' => $rechnungsdatum,
            'zuordnung' => $zuordnung,
            'nicht_gefunden' => $nichtGefunden,
        ]);

        return redirect()
            ->route('diesel-karte-import.create')
            ->with('erfolg', 'Die Vorschau wurde erfolgreich erstellt.');
    }

    public function confirm(Request $request)
    {
        $import = Session::get('diesel_karte_import');

        if (!$import || empty($import['zuordnung'])) {
            return redirect()
                ->route('diesel-karte-import.create')
                ->withErrors([
                    'datei' => 'Es gibt keine Vorschau zum Importieren.'
                ]);
        }

        foreach ($import['zuordnung'] as $fahrzeug) {
            foreach ($fahrzeug['wocheneintraege'] as $eintrag) {
                WochenEintrag::where('id', $eintrag['id'])->update([
                    'diesel_karte' => $eintrag['diesel_karte_neu'],
                ]);
            }
        }

        Session::forget('diesel_karte_import');

        return redirect()
            ->route('diesel-karte-import.create')
            ->with('erfolg', 'Diesel-Karte wurde erfolgreich in die Wocheneinträge übernommen.');
    }

    public function cancel(Request $request)
    {
        Session::forget('diesel_karte_import');

        return redirect()
            ->route('diesel-karte-import.create')
            ->with('erfolg', 'Die Diesel-Vorschau wurde verworfen.');
    }

    private function normalizeKennzeichen(string $kennzeichen): string
    {
        $kennzeichen = strtoupper($kennzeichen);
        $kennzeichen = preg_replace('/\s+/', '', $kennzeichen);

        return $kennzeichen;
    }
}