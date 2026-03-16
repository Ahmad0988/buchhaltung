<?php

namespace App\Http\Controllers;

use App\Models\BankBewegung;
use App\Models\BarkasseBewegung;
use App\Models\WochenEintrag;
use Illuminate\Http\Request;

class GewinnVerlustController extends Controller
{
    public function index(Request $request)
    {
        $monat = $request->input('monat');
        $von = $request->input('von');
        $bis = $request->input('bis');

        if ((!$von || !$bis) && $monat) {
            $start = \Carbon\Carbon::createFromFormat('Y-m', $monat)->startOfMonth();
            $ende = \Carbon\Carbon::createFromFormat('Y-m', $monat)->endOfMonth();

            $von = $start->toDateString();
            $bis = $ende->toDateString();
        }

        $hatFilter = $von && $bis;

        $umsatzOhneTrinkgeld = 0;
        $trinkgeld = 0;
        $fahreranteil = 0;
        $dieselKarte = 0;
        $dieselBar = 0;
        $betriebsergebnisVorMwst = 0;
        $mwst19 = 0;
        $betriebsergebnisNachMwst = 0;

        $bankAusgaben = 0;
        $barkasseAusgaben = 0;
        $sonstigeAusgabenGesamt = 0;

        $gewinnVerlustFinal = 0;

        $bankEingaenge = 0;
        $bankAusgaenge = 0;
        $bankVeraenderung = 0;

        $barkasseEingaenge = 0;
        $barkasseAusgaenge = 0;
        $barkasseVeraenderung = 0;

        $liquiditaetsveraenderungGesamt = 0;

        if ($hatFilter) {
            $wochenQuery = WochenEintrag::query()
                ->whereDate('wochenbeginn', '>=', $von)
                ->whereDate('wochenende', '<=', $bis);

            $umsatzOhneTrinkgeld = (float) (clone $wochenQuery)->sum('umsatz_ohne_trinkgeld');
            $trinkgeld = (float) (clone $wochenQuery)->sum('trinkgeld');
            $fahreranteil = (float) (clone $wochenQuery)->sum('fahrer_anteil');
            $dieselKarte = (float) (clone $wochenQuery)->sum('diesel_karte');
            $dieselBar = (float) (clone $wochenQuery)->sum('diesel_bar');

            $betriebsergebnisVorMwst =
                $umsatzOhneTrinkgeld
                - $fahreranteil
                - $dieselKarte
                - $dieselBar;

            // gewünschte Formel:
            // Umsatz / 1,19 - Umsatz
            $mwst19 = $umsatzOhneTrinkgeld != 0
                ? (($umsatzOhneTrinkgeld / 1.19) - $umsatzOhneTrinkgeld)
                : 0;

            $betriebsergebnisNachMwst = $betriebsergebnisVorMwst + $mwst19;

            $bankAusgaben = (float) BankBewegung::whereDate('datum', '>=', $von)
                ->whereDate('datum', '<=', $bis)
                ->where('typ', 'ausgang')
                ->sum('betrag');

            $barkasseAusgaben = (float) BarkasseBewegung::whereDate('datum', '>=', $von)
                ->whereDate('datum', '<=', $bis)
                ->where('typ', 'ausgang')
                ->sum('betrag');

            $sonstigeAusgabenGesamt = $bankAusgaben + $barkasseAusgaben;

            $gewinnVerlustFinal = $betriebsergebnisNachMwst - $sonstigeAusgabenGesamt;

            $bankEingaenge = (float) BankBewegung::whereDate('datum', '>=', $von)
                ->whereDate('datum', '<=', $bis)
                ->where('typ', 'eingang')
                ->sum('betrag');

            $bankAusgaenge = $bankAusgaben;
            $bankVeraenderung = $bankEingaenge - $bankAusgaenge;

            $barkasseEingaenge = (float) BarkasseBewegung::whereDate('datum', '>=', $von)
                ->whereDate('datum', '<=', $bis)
                ->where('typ', 'eingang')
                ->sum('betrag');

            $barkasseAusgaenge = $barkasseAusgaben;
            $barkasseVeraenderung = $barkasseEingaenge - $barkasseAusgaenge;

            $liquiditaetsveraenderungGesamt = $bankVeraenderung + $barkasseVeraenderung;
        }

        return view('auswertungen.gewinn_verlust', compact(
            'monat',
            'von',
            'bis',
            'hatFilter',
            'umsatzOhneTrinkgeld',
            'trinkgeld',
            'fahreranteil',
            'dieselKarte',
            'dieselBar',
            'betriebsergebnisVorMwst',
            'mwst19',
            'betriebsergebnisNachMwst',
            'bankAusgaben',
            'barkasseAusgaben',
            'sonstigeAusgabenGesamt',
            'gewinnVerlustFinal',
            'bankEingaenge',
            'bankAusgaenge',
            'bankVeraenderung',
            'barkasseEingaenge',
            'barkasseAusgaenge',
            'barkasseVeraenderung',
            'liquiditaetsveraenderungGesamt'
        ));
    }
}