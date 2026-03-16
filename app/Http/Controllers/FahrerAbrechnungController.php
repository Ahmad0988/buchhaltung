<?php

namespace App\Http\Controllers;

use App\Models\Fahrer;
use App\Models\FahrerAbrechnung;
use App\Models\WochenEintrag;
use Illuminate\Http\Request;

class FahrerAbrechnungController extends Controller
{
    public function store(Request $request, Fahrer $fahrer)
    {
        $daten = $request->validate([
            'von' => ['required', 'date'],
            'bis' => ['required', 'date', 'after_or_equal:von'],
            'lohn_abrechnung' => ['required', 'numeric', 'min:0'],
            'notizen' => ['nullable', 'string'],
        ]);

        $wochenEintraege = WochenEintrag::where('fahrer_id', $fahrer->id)
            ->whereDate('wochenbeginn', '>=', $daten['von'])
            ->whereDate('wochenende', '<=', $daten['bis'])
            ->get();

        $fahreranteilSumme = (float) $wochenEintraege->sum('fahrer_anteil');

        // Neue gewünschte Formel:
        // Fahreranteil - Lohn Abrechnung
        $differenz = $fahreranteilSumme - (float) $daten['lohn_abrechnung'];

        FahrerAbrechnung::create([
            'fahrer_id' => $fahrer->id,
            'von' => $daten['von'],
            'bis' => $daten['bis'],
            'lohn_abrechnung' => $daten['lohn_abrechnung'],
            'fahreranteil_summe' => $fahreranteilSumme,
            'differenz' => $differenz,
            'notizen' => $daten['notizen'] ?? null,
        ]);

        return redirect()
            ->route('fahrer.abrechnung', [
                'fahrer' => $fahrer->id,
                'von' => $daten['von'],
                'bis' => $daten['bis'],
            ])
            ->with('erfolg', 'Die Fahrer-Abrechnung wurde gespeichert.');
    }
}