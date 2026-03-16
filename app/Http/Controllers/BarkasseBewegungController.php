<?php

namespace App\Http\Controllers;

use App\Models\BarkasseBewegung;
use Illuminate\Http\Request;

class BarkasseBewegungController extends Controller
{
    public function index(Request $request)
{
    $monatFilter = $request->input('monat_filter');
    $von = $request->input('von');
    $bis = $request->input('bis');
    $kategorie = $request->input('kategorie');

    if ((!$von && !$bis) && $monatFilter) {
        $heute = now();

        if ($monatFilter === 'dieser_monat') {
            $von = $heute->copy()->startOfMonth()->toDateString();
            $bis = $heute->copy()->endOfMonth()->toDateString();
        }

        if ($monatFilter === 'letzter_monat') {
            $von = $heute->copy()->subMonthNoOverflow()->startOfMonth()->toDateString();
            $bis = $heute->copy()->subMonthNoOverflow()->endOfMonth()->toDateString();
        }

        if ($monatFilter === 'dieses_jahr') {
            $von = $heute->copy()->startOfYear()->toDateString();
            $bis = $heute->copy()->endOfYear()->toDateString();
        }
    }

    $query = BarkasseBewegung::query();

    if ($von) {
        $query->whereDate('datum', '>=', $von);
    }

    if ($bis) {
        $query->whereDate('datum', '<=', $bis);
    }

    if ($kategorie) {
        $query->where('kategorie', $kategorie);
    }

    $bewegungen = $query
        ->orderBy('datum')
        ->orderBy('id')
        ->get();

    $eingang = (clone $query)
        ->where('typ', 'eingang')
        ->sum('betrag');

    $ausgang = (clone $query)
        ->where('typ', 'ausgang')
        ->sum('betrag');

    $bewegungssaldo = $eingang - $ausgang;

    $anfangssaldo = 0;

    if ($von) {
        $vorherQuery = BarkasseBewegung::query()
            ->whereDate('datum', '<', $von);

        if ($kategorie) {
            $vorherQuery->where('kategorie', $kategorie);
        }

        $vorherEingang = (clone $vorherQuery)
            ->where('typ', 'eingang')
            ->sum('betrag');

        $vorherAusgang = (clone $vorherQuery)
            ->where('typ', 'ausgang')
            ->sum('betrag');

        $anfangssaldo = $vorherEingang - $vorherAusgang;
    }

    $endsaldo = $anfangssaldo + $bewegungssaldo;

    $laufenderSaldo = $anfangssaldo;

    foreach ($bewegungen as $bewegung) {
        if ($bewegung->typ === 'eingang') {
            $laufenderSaldo += (float) $bewegung->betrag;
        } else {
            $laufenderSaldo -= (float) $bewegung->betrag;
        }

        $bewegung->laufender_saldo = $laufenderSaldo;
    }

    $kategorien = BarkasseBewegung::select('kategorie')
        ->distinct()
        ->orderBy('kategorie')
        ->pluck('kategorie');

    return view('barkasse_bewegungen.index', compact(
        'bewegungen',
        'eingang',
        'ausgang',
        'bewegungssaldo',
        'anfangssaldo',
        'endsaldo',
        'von',
        'bis',
        'kategorie',
        'kategorien',
        'monatFilter'
    ));
}

    public function create()
    {
        return view('barkasse_bewegungen.create');
    }

    public function store(Request $request)
    {
        $daten = $request->validate([
            'datum' => ['required', 'date'],
            'typ' => ['required', 'in:eingang,ausgang'],
            'kategorie' => ['required', 'string', 'max:255'],
            'betrag' => ['required', 'numeric', 'min:0.01'],
            'beschreibung' => ['nullable', 'string'],
        ]);

        $daten['ist_manuell'] = true;
        $daten['wochen_eintrag_id'] = null;

        BarkasseBewegung::create($daten);

        return redirect()->route('barkasse-bewegungen.index')
            ->with('erfolg', 'Manuelle Barkassebewegung wurde gespeichert.');
    }

    public function edit(BarkasseBewegung $bewegung)
    {
return view('barkasse_bewegungen.edit', compact('bewegung'));

        return view('barkasse_bewegungen.edit', compact('bewegung'));
    }

    public function update(Request $request, BarkasseBewegung $bewegung)
    {


$daten = $request->validate([
    'datum' => ['required', 'date'],
    'beleg_nr' => ['nullable', 'string', 'max:255'],
    'typ' => ['required', 'in:eingang,ausgang'],
    'kategorie' => ['required', 'string', 'max:255'],
    'betrag' => ['required', 'numeric', 'min:0.01'],
    'beschreibung' => ['nullable', 'string'],
]);

        $bewegung->update($daten);

        return redirect()->route('barkasse-bewegungen.index')
            ->with('erfolg', 'Manuelle Barkassebewegung wurde aktualisiert.');
    }

    public function destroy(BarkasseBewegung $bewegung)
    {
        if (!$bewegung->ist_manuell) {
            return redirect()->route('barkasse-bewegungen.index');
        }

        $bewegung->delete();

        return redirect()->route('barkasse-bewegungen.index')
            ->with('erfolg', 'Manuelle Barkassebewegung wurde gelöscht.');
    }
}