<?php

namespace App\Http\Controllers;

use App\Models\BankBewegung;
use Illuminate\Http\Request;

class BankBewegungController extends Controller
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

    $query = BankBewegung::query();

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
        $vorherQuery = BankBewegung::query()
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

    $kategorien = BankBewegung::select('kategorie')
        ->distinct()
        ->orderBy('kategorie')
        ->pluck('kategorie');

    return view('bank_bewegungen.index', compact(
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
        return view('bank_bewegungen.create');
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

        BankBewegung::create($daten);

        return redirect()->route('bank-bewegungen.index')
            ->with('erfolg', 'Manuelle Bankbewegung wurde gespeichert.');
    }

    public function edit(BankBewegung $bewegung)
    {
        if (!$bewegung->ist_manuell) {
            if ($bewegung->wochen_eintrag_id) {
                return redirect()->route('wochen-eintraege.edit', $bewegung->wochen_eintrag_id)
                    ->with('erfolg', 'Diese automatische Bewegung wird über den Wocheneintrag bearbeitet.');
            }

            return redirect()->route('bank-bewegungen.index');
        }

        return view('bank_bewegungen.edit', compact('bewegung'));
    }

    public function update(Request $request, BankBewegung $bewegung)
    {
        if (!$bewegung->ist_manuell) {
            return redirect()->route('bank-bewegungen.index');
        }

        $daten = $request->validate([
            'datum' => ['required', 'date'],
            'typ' => ['required', 'in:eingang,ausgang'],
            'kategorie' => ['required', 'string', 'max:255'],
            'betrag' => ['required', 'numeric', 'min:0.01'],
            'beschreibung' => ['nullable', 'string'],
        ]);

        $bewegung->update($daten);

        return redirect()->route('bank-bewegungen.index')
            ->with('erfolg', 'Manuelle Bankbewegung wurde aktualisiert.');
    }

    public function destroy(BankBewegung $bewegung)
    {
        if (!$bewegung->ist_manuell) {
            return redirect()->route('bank-bewegungen.index');
        }

        $bewegung->delete();

        return redirect()->route('bank-bewegungen.index')
            ->with('erfolg', 'Manuelle Bankbewegung wurde gelöscht.');
    }
}