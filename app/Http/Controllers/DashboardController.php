<?php

namespace App\Http\Controllers;

use App\Models\BankBewegung;
use App\Models\BarkasseBewegung;
use App\Models\Fahrer;
use App\Models\WochenEintrag;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $heute = now();
        $monatStart = $heute->copy()->startOfMonth()->toDateString();
        $monatEnde = $heute->copy()->endOfMonth()->toDateString();

        $anzahlFahrer = Fahrer::count();
        $anzahlAktiveFahrer = Fahrer::where('aktiv', true)->count();
        $anzahlWocheneintraege = WochenEintrag::count();

        $bankEingang = BankBewegung::where('typ', 'eingang')->sum('betrag');
        $bankAusgang = BankBewegung::where('typ', 'ausgang')->sum('betrag');
        $bankSaldo = $bankEingang - $bankAusgang;

        $barkasseEingang = BarkasseBewegung::where('typ', 'eingang')->sum('betrag');
        $barkasseAusgang = BarkasseBewegung::where('typ', 'ausgang')->sum('betrag');
        $barkasseSaldo = $barkasseEingang - $barkasseAusgang;

        $wochenEintraegeImMonat = WochenEintrag::whereBetween('wochenende', [$monatStart, $monatEnde])->count();
        $umsatzImMonat = WochenEintrag::whereBetween('wochenende', [$monatStart, $monatEnde])->sum('umsatz');
        $fahreranteilImMonat = WochenEintrag::whereBetween('wochenende', [$monatStart, $monatEnde])->sum('fahrer_anteil');
        $trinkgeldImMonat = WochenEintrag::whereBetween('wochenende', [$monatStart, $monatEnde])->sum('trinkgeld');

        $letzteBankbewegungen = BankBewegung::orderByDesc('datum')->orderByDesc('id')->limit(5)->get();
        $letzteBarkassebewegungen = BarkasseBewegung::orderByDesc('datum')->orderByDesc('id')->limit(5)->get();
        $letzteWocheneintraege = WochenEintrag::with('fahrer')
            ->orderByDesc('wochenende')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'anzahlFahrer',
            'anzahlAktiveFahrer',
            'anzahlWocheneintraege',
            'bankSaldo',
            'barkasseSaldo',
            'wochenEintraegeImMonat',
            'umsatzImMonat',
            'fahreranteilImMonat',
            'trinkgeldImMonat',
            'letzteBankbewegungen',
            'letzteBarkassebewegungen',
            'letzteWocheneintraege'
        ));
    }

    public function storeAusgabe(Request $request)
    {
        $daten = $request->validate([
            'konto_typ' => ['required', 'in:bank,barkasse'],
            'datum' => ['required', 'date'],
            'beleg_nr' => ['nullable', 'string', 'max:255'],
            'kategorie' => ['required', 'string', 'max:255'],
            'betrag' => ['required', 'numeric', 'min:0.01'],
            'beschreibung' => ['nullable', 'string'],
        ]);

        $bewegungDaten = [
            'wochen_eintrag_id' => null,
            'ist_manuell' => true,
            'datum' => $daten['datum'],
            'beleg_nr' => $daten['beleg_nr'] ?? null,
            'typ' => 'ausgang',
            'kategorie' => $daten['kategorie'],
            'betrag' => $daten['betrag'],
            'beschreibung' => $daten['beschreibung'] ?? null,
        ];

        if ($daten['konto_typ'] === 'bank') {
            BankBewegung::create($bewegungDaten);
        } else {
            BarkasseBewegung::create($bewegungDaten);
        }

        return redirect()
            ->route('dashboard')
            ->with('erfolg', 'Die Ausgabe wurde erfolgreich gespeichert.');
    }
}