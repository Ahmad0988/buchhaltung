<?php

namespace App\Http\Controllers;

use App\Models\Fahrer;
use Illuminate\Http\Request;
use App\Models\WochenEintrag;

class FahrerController extends Controller
{
    public function index()
    {
        $fahrer = Fahrer::orderBy('vorname')->paginate(15);
        return view('fahrer.index', compact('fahrer'));
    }

    public function create()
    {
        return view('fahrer.create');
    }

    public function store(Request $request)
    {
        $daten = $request->validate([
            'fahrer_uuid' => ['required', 'string', 'max:255', 'unique:fahrer,fahrer_uuid'],
            'vorname' => ['required', 'string', 'max:255'],
            'nachname' => ['required', 'string', 'max:255'],
            'fahrzeugnummer' => ['nullable', 'string', 'max:255'],
            'aktiv' => ['nullable', 'boolean'],
            'notizen' => ['nullable', 'string'],
        ]);

        $daten['aktiv'] = $request->boolean('aktiv');

        Fahrer::create($daten);

        return redirect()->route('fahrer.index')
            ->with('erfolg', 'Fahrer wurde erfolgreich angelegt.');
    }

    public function edit(Fahrer $fahrer)
    {
        return view('fahrer.edit', compact('fahrer'));
    }

    public function update(Request $request, Fahrer $fahrer)
    {
        $daten = $request->validate([
            'fahrer_uuid' => ['required', 'string', 'max:255', 'unique:fahrer,fahrer_uuid,' . $fahrer->id],
            'vorname' => ['required', 'string', 'max:255'],
            'nachname' => ['required', 'string', 'max:255'],
            'fahrzeugnummer' => ['nullable', 'string', 'max:255'],
            'aktiv' => ['nullable', 'boolean'],
            'notizen' => ['nullable', 'string'],
        ]);

        $daten['aktiv'] = $request->boolean('aktiv');

        $fahrer->update($daten);

        return redirect()->route('fahrer.index')
            ->with('erfolg', 'Fahrer wurde erfolgreich aktualisiert.');
    }

    public function destroy(Fahrer $fahrer)
    {
        $fahrer->delete();

        return redirect()->route('fahrer.index')
            ->with('erfolg', 'Fahrer wurde erfolgreich gelöscht.');
    }

public function abrechnung(Request $request, Fahrer $fahrer)
{
    $von = $request->input('von');
    $bis = $request->input('bis');

    $query = WochenEintrag::where('fahrer_id', $fahrer->id);

    if ($von) {
        $query->whereDate('wochenbeginn', '>=', $von);
    }

    if ($bis) {
        $query->whereDate('wochenende', '<=', $bis);
    }

    $wochenEintraege = $query
        ->orderBy('wochenbeginn')
        ->get();

    $summeUmsatz = $wochenEintraege->sum('umsatz');
    $summeBar = $wochenEintraege->sum('bar_eingenommen');
    $summeTrinkgeld = $wochenEintraege->sum('trinkgeld');
    $summeUmsatzOhneTrinkgeld = $wochenEintraege->sum('umsatz_ohne_trinkgeld');
    $summeFahreranteil = $wochenEintraege->sum('fahrer_anteil');
    $summeDieselKarte = $wochenEintraege->sum('diesel_karte');
    $summeDieselBar = $wochenEintraege->sum('diesel_bar');
    $summeDieselGesamt = $summeDieselKarte + $summeDieselBar;

    return view('fahrer.abrechnung', compact(
        'fahrer',
        'wochenEintraege',
        'von',
        'bis',
        'summeUmsatz',
        'summeBar',
        'summeTrinkgeld',
        'summeUmsatzOhneTrinkgeld',
        'summeFahreranteil',
        'summeDieselKarte',
        'summeDieselBar',
        'summeDieselGesamt'
    ));
}
}
