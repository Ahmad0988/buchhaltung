<?php

namespace App\Http\Controllers;

use App\Models\Fahrer;
use App\Models\FahrerAbrechnung;
use App\Models\WochenEintrag;
use Illuminate\Http\Request;

class ZeitraumAbrechnungController extends Controller
{
    public function index(Request $request)
    {
        $von = $request->input('von');
        $bis = $request->input('bis');

        $fahrerDaten = collect();

        if ($von && $bis) {
            $fahrerListe = Fahrer::orderBy('vorname')->orderBy('nachname')->get();

            foreach ($fahrerListe as $fahrer) {
                $wochenEintraege = WochenEintrag::where('fahrer_id', $fahrer->id)
                    ->whereDate('wochenbeginn', '>=', $von)
                    ->whereDate('wochenende', '<=', $bis)
                    ->get();

                if ($wochenEintraege->isEmpty()) {
                    continue;
                }

                $umsatzPlusTrinkgeld = (float) $wochenEintraege->sum('umsatz');
                $trinkgeld = (float) $wochenEintraege->sum('trinkgeld');
                $umsatz = (float) $wochenEintraege->sum('umsatz_ohne_trinkgeld');
                $fahreranteil = (float) $wochenEintraege->sum('fahrer_anteil');
                $bar = (float) $wochenEintraege->sum('bar_eingenommen');
                $dieselKarte = (float) $wochenEintraege->sum('diesel_karte');
                $dieselBar = (float) $wochenEintraege->sum('diesel_bar');
                $dieselGesamt = $dieselKarte + $dieselBar;

                // Rest von Bar = Bar - Diesel Bar
                $restVonBar = $bar - $dieselBar;

                // gewünschte Formel:
                // Umsatz / 1,19 - Umsatz  => negativer Wert
                $mwst19 = 0;
                if ($umsatz != 0) {
                    $mwst19 = ($umsatz / 1.19) - $umsatz;
                }

                // gespeicherte Abrechnung exakt für dieselbe Periode suchen
                $abrechnung = FahrerAbrechnung::where('fahrer_id', $fahrer->id)
                    ->whereDate('von', $von)
                    ->whereDate('bis', $bis)
                    ->latest()
                    ->first();

                $lohnAbrechnung = $abrechnung ? (float) $abrechnung->lohn_abrechnung : 0.0;

                // gewünschte Formel:
                // Fahreranteil - Lohn Abrechnung
                $endeAbrechnung = $fahreranteil - $lohnAbrechnung;

                $fahrerDaten->push([
                    'fahrer' => $fahrer,
                    'umsatz_plus_trinkgeld' => $umsatzPlusTrinkgeld,
                    'trinkgeld' => $trinkgeld,
                    'umsatz' => $umsatz,
                    'fahreranteil' => $fahreranteil,
                    'lohn_abrechnung' => $lohnAbrechnung,
                    'ende_abrechnung' => $endeAbrechnung,
                    'bar' => $bar,
                    'rest_von_bar' => $restVonBar,
                    'mwst_19' => $mwst19,
                    'diesel' => $dieselGesamt,
                ]);
            }
        }

        $summeUmsatzPlusTrinkgeld = $fahrerDaten->sum('umsatz_plus_trinkgeld');
        $summeTrinkgeld = $fahrerDaten->sum('trinkgeld');
        $summeUmsatz = $fahrerDaten->sum('umsatz');
        $summeFahreranteil = $fahrerDaten->sum('fahreranteil');
        $summeLohnAbrechnung = $fahrerDaten->sum('lohn_abrechnung');
        $summeEndeAbrechnung = $fahrerDaten->sum('ende_abrechnung');
        $summeBar = $fahrerDaten->sum('bar');
        $summeRestVonBar = $fahrerDaten->sum('rest_von_bar');
        $summeMwst19 = $fahrerDaten->sum('mwst_19');
        $summeDiesel = $fahrerDaten->sum('diesel');

        return view('abrechnungen.zeitraum', compact(
            'von',
            'bis',
            'fahrerDaten',
            'summeUmsatzPlusTrinkgeld',
            'summeTrinkgeld',
            'summeUmsatz',
            'summeFahreranteil',
            'summeLohnAbrechnung',
            'summeEndeAbrechnung',
            'summeBar',
            'summeRestVonBar',
            'summeMwst19',
            'summeDiesel'
        ));
    }
}