<?php

namespace App\Http\Controllers;

use App\Models\Fahrer;
use App\Models\WochenEintrag;
use Illuminate\Http\Request;
use App\Models\BankBewegung;
use App\Models\BarkasseBewegung;

class WochenEintragController extends Controller
{
    public function index()
    {
$wochenEintraege = WochenEintrag::with('fahrer')
    ->orderByDesc('wochenbeginn')
    ->paginate(20); 

        return view('wochen_eintraege.index', compact('wochenEintraege'));
    }

    public function create()
    {
        $fahrer = Fahrer::where('aktiv', true)
            ->orderBy('vorname')
            ->orderBy('nachname')
            ->get();

        return view('wochen_eintraege.create', compact('fahrer'));
    }

    public function store(Request $request)
{
    $daten = $request->validate([
        'fahrer_id' => ['required', 'exists:fahrer,id'],
        'wochenbeginn' => ['required', 'date'],
        'wochenende' => ['required', 'date', 'after_or_equal:wochenbeginn'],

        'umsatz' => ['required', 'numeric', 'min:0'],
        'trinkgeld' => ['required', 'numeric', 'min:0'],
        'diesel_karte' => ['nullable', 'numeric', 'min:0'],
        'diesel_bar' => ['nullable', 'numeric', 'min:0'],
        'bank_ueberweisung' => ['nullable', 'numeric', 'min:0'],
        'bar_eingenommen' => ['nullable', 'numeric', 'min:0'],
        'notizen' => ['nullable', 'string'],
    ]);

    $daten['diesel_karte'] = $daten['diesel_karte'] ?? 0;
    $daten['diesel_bar'] = $daten['diesel_bar'] ?? 0;
    $daten['bank_ueberweisung'] = $daten['bank_ueberweisung'] ?? 0;
    $daten['bar_eingenommen'] = $daten['bar_eingenommen'] ?? 0;

    $daten['umsatz_ohne_trinkgeld'] = $daten['umsatz'] - $daten['trinkgeld'];
    $daten['fahrer_anteil'] = $daten['umsatz_ohne_trinkgeld'] * 0.40;

    if ($daten['umsatz_ohne_trinkgeld'] < 0) {
        return back()
            ->withErrors(['trinkgeld' => 'Trinkgeld darf nicht größer als Umsatz sein.'])
            ->withInput();
    }

    $wochenEintrag = WochenEintrag::create($daten);


if ($daten['bar_eingenommen'] > 0) {
    BarkasseBewegung::create([
        'wochen_eintrag_id' => $wochenEintrag->id,
        'ist_manuell' => false,
        'quelle' => 'wocheneintrag',
        'datum' => $daten['wochenende'],
        'typ' => 'eingang',
        'kategorie' => 'wochenabrechnung',
        'betrag' => $daten['bar_eingenommen'],
        'beschreibung' => 'Bareinnahme aus Wocheneintrag #' . $wochenEintrag->id,
    ]);
}



    return redirect()->route('wochen-eintraege.index')
        ->with('erfolg', 'Wocheneintrag wurde erfolgreich gespeichert.');
}

public function show(WochenEintrag $wochenEintrag)
{
    $wochenEintrag->load('fahrer');

    return view('wochen_eintraege.show', compact('wochenEintrag'));
}

    public function edit(WochenEintrag $wochenEintrag)
    {
        $fahrer = Fahrer::where('aktiv', true)
            ->orWhere('id', $wochenEintrag->fahrer_id)
            ->orderBy('vorname')
            ->orderBy('nachname')
            ->get();

        return view('wochen_eintraege.edit', compact('wochenEintrag', 'fahrer'));
    }

    public function update(Request $request, WochenEintrag $wochenEintrag)
{
    $daten = $request->validate([
        'fahrer_id' => ['required', 'exists:fahrer,id'],
        'wochenbeginn' => ['required', 'date'],
        'wochenende' => ['required', 'date', 'after_or_equal:wochenbeginn'],

        'umsatz' => ['required', 'numeric', 'min:0'],
        'trinkgeld' => ['required', 'numeric', 'min:0'],
        'diesel_karte' => ['nullable', 'numeric', 'min:0'],
        'diesel_bar' => ['nullable', 'numeric', 'min:0'],
        'bank_ueberweisung' => ['nullable', 'numeric', 'min:0'],
        'bar_eingenommen' => ['nullable', 'numeric', 'min:0'],
        'notizen' => ['nullable', 'string'],
    ]);

    $daten['diesel_karte'] = $daten['diesel_karte'] ?? 0;
    $daten['diesel_bar'] = $daten['diesel_bar'] ?? 0;
    $daten['bank_ueberweisung'] = $daten['bank_ueberweisung'] ?? 0;
    $daten['bar_eingenommen'] = $daten['bar_eingenommen'] ?? 0;

    $daten['umsatz_ohne_trinkgeld'] = $daten['umsatz'] - $daten['trinkgeld'];
    $daten['fahrer_anteil'] = $daten['umsatz_ohne_trinkgeld'] * 0.40;

    if ($daten['umsatz_ohne_trinkgeld'] < 0) {
        return back()
            ->withErrors(['trinkgeld' => 'Trinkgeld darf nicht größer als Umsatz sein.'])
            ->withInput();
    }

    $wochenEintrag->update($daten);

  
$vorherigeBarkasseBewegung = BarkasseBewegung::where('wochen_eintrag_id', $wochenEintrag->id)->first();

$quelle = $vorherigeBarkasseBewegung?->quelle ?: 'wocheneintrag';

BarkasseBewegung::where('wochen_eintrag_id', $wochenEintrag->id)->delete();

if ($daten['bar_eingenommen'] > 0) {
    BarkasseBewegung::create([
        'wochen_eintrag_id' => $wochenEintrag->id,
        'ist_manuell' => false,
        'quelle' => $quelle,
        'datum' => $daten['wochenende'],
        'typ' => 'eingang',
        'kategorie' => 'wochenabrechnung',
        'betrag' => $daten['bar_eingenommen'],
        'beschreibung' => $quelle === 'csv'
            ? 'Bareinnahme aus CSV/Wocheneintrag #' . $wochenEintrag->id
            : 'Bareinnahme aus Wocheneintrag #' . $wochenEintrag->id,
    ]);
}



    return redirect()->route('wochen-eintraege.index')
        ->with('erfolg', 'Wocheneintrag wurde erfolgreich aktualisiert.');
}

    public function destroy(WochenEintrag $wochenEintrag)
    {
   
        BarkasseBewegung::where('wochen_eintrag_id', $wochenEintrag->id)->delete();
        $wochenEintrag->delete();

        return redirect()->route('wochen-eintraege.index')
            ->with('erfolg', 'Wocheneintrag wurde erfolgreich gelöscht.');
    }
}