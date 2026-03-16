<?php

namespace App\Http\Controllers;

use App\Models\BankBewegung;
use App\Models\BarkasseBewegung;
use App\Models\WochenEintrag;
use Illuminate\Http\Request;

class MonatsuebersichtController extends Controller
{
    public function index(Request $request)
    {
        $monat = $request->input('monat', now()->format('Y-m'));

        $start = \Carbon\Carbon::createFromFormat('Y-m', $monat)->startOfMonth();
        $ende = \Carbon\Carbon::createFromFormat('Y-m', $monat)->endOfMonth();

        // Barkasse
        $barkasseVorherEingang = BarkasseBewegung::whereDate('datum', '<', $start->toDateString())
            ->where('typ', 'eingang')
            ->sum('betrag');

        $barkasseVorherAusgang = BarkasseBewegung::whereDate('datum', '<', $start->toDateString())
            ->where('typ', 'ausgang')
            ->sum('betrag');

        $barkasseAnfangssaldo = $barkasseVorherEingang - $barkasseVorherAusgang;

        $barkasseEingang = BarkasseBewegung::whereBetween('datum', [$start->toDateString(), $ende->toDateString()])
            ->where('typ', 'eingang')
            ->sum('betrag');

        $barkasseAusgang = BarkasseBewegung::whereBetween('datum', [$start->toDateString(), $ende->toDateString()])
            ->where('typ', 'ausgang')
            ->sum('betrag');

        $barkasseEndsaldo = $barkasseAnfangssaldo + $barkasseEingang - $barkasseAusgang;

        // Bank
        $bankVorherEingang = BankBewegung::whereDate('datum', '<', $start->toDateString())
            ->where('typ', 'eingang')
            ->sum('betrag');

        $bankVorherAusgang = BankBewegung::whereDate('datum', '<', $start->toDateString())
            ->where('typ', 'ausgang')
            ->sum('betrag');

        $bankAnfangssaldo = $bankVorherEingang - $bankVorherAusgang;

        $bankEingang = BankBewegung::whereBetween('datum', [$start->toDateString(), $ende->toDateString()])
            ->where('typ', 'eingang')
            ->sum('betrag');

        $bankAusgang = BankBewegung::whereBetween('datum', [$start->toDateString(), $ende->toDateString()])
            ->where('typ', 'ausgang')
            ->sum('betrag');

        $bankEndsaldo = $bankAnfangssaldo + $bankEingang - $bankAusgang;

        // Wocheneinträge
        $wochenEintraege = WochenEintrag::whereBetween('wochenende', [$start->toDateString(), $ende->toDateString()]);

        $anzahlWocheneintraege = (clone $wochenEintraege)->count();
        $umsatzGesamt = (clone $wochenEintraege)->sum('umsatz');
        $trinkgeldGesamt = (clone $wochenEintraege)->sum('trinkgeld');
        $umsatzOhneTrinkgeldGesamt = (clone $wochenEintraege)->sum('umsatz_ohne_trinkgeld');
        $fahreranteilGesamt = (clone $wochenEintraege)->sum('fahrer_anteil');
        $dieselKarteGesamt = (clone $wochenEintraege)->sum('diesel_karte');
        $dieselBarGesamt = (clone $wochenEintraege)->sum('diesel_bar');

        return view('monatsuebersicht.index', compact(
            'monat',
            'start',
            'ende',

            'barkasseAnfangssaldo',
            'barkasseEingang',
            'barkasseAusgang',
            'barkasseEndsaldo',

            'bankAnfangssaldo',
            'bankEingang',
            'bankAusgang',
            'bankEndsaldo',

            'anzahlWocheneintraege',
            'umsatzGesamt',
            'trinkgeldGesamt',
            'umsatzOhneTrinkgeldGesamt',
            'fahreranteilGesamt',
            'dieselKarteGesamt',
            'dieselBarGesamt'
        ));
    }
}