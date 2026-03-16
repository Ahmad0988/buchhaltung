<?php

namespace App\Http\Controllers;

use App\Models\BarkasseBewegung;
use App\Models\Fahrer;
use App\Models\WochenEintrag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CsvImportController extends Controller
{
    public function create()
    {
        return view('csv_import.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'datei' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $datei = $request->file('datei');
        $dateiname = $datei->getClientOriginalName();

        // Beispiel: 20260302-20260309-payments_driver-Aran_GmbH.csv
        if (!preg_match('/^(\d{8})-(\d{8})-/', $dateiname, $treffer)) {
            return back()->withErrors([
                'datei' => 'Der Dateiname hat nicht das erwartete Format.'
            ]);
        }

        $wochenbeginn = \Carbon\Carbon::createFromFormat('Ymd', $treffer[1])->toDateString();
        $wochenende = \Carbon\Carbon::createFromFormat('Ymd', $treffer[2])->toDateString();

        $pfad = $datei->getRealPath();
        $handle = fopen($pfad, 'r');

        if (!$handle) {
            return back()->withErrors([
                'datei' => 'Die Datei konnte nicht gelesen werden.'
            ]);
        }

        $kopfzeile = fgetcsv($handle, 0, ',');
        if (!$kopfzeile) {
            fclose($handle);

            return back()->withErrors([
                'datei' => 'Die CSV-Datei ist leer.'
            ]);
        }

        // Header bereinigen (BOM, Leerzeichen)
        $kopfzeile = array_map(function ($wert) {
            $wert = (string) $wert;
            $wert = preg_replace('/^\xEF\xBB\xBF/', '', $wert); // UTF-8 BOM entfernen
            return trim($wert);
        }, $kopfzeile);

        DB::beginTransaction();

        try {
            while (($zeile = fgetcsv($handle, 0, ',')) !== false) {
                if (count($zeile) !== count($kopfzeile)) {
                    continue;
                }

                $daten = array_combine($kopfzeile, $zeile);

                if ($daten === false) {
                    continue;
                }

                $fahrerUuid = $this->getCsvValue($daten, 'Fahrer-UUID');
                $vorname = $this->getCsvValue($daten, 'Vorname des Fahrers');
                $nachname = $this->getCsvValue($daten, 'Nachname des Fahrers');

                $gesamtumsaetze = $this->parseNumber($this->getCsvValue($daten, 'Gesamtumsätze'));
                $trinkgeld = $this->parseNumber($this->getCsvValue($daten, 'Gesamtumsätze:Trinkgeld'));

                $bankUeberweisung = abs(
                    $this->parseNumber($this->getCsvValue($daten, 'Auszahlungen : Auf Bankkonto überwiesen'))
                );

                $barEingenommen = abs(
                    $this->parseNumber($this->getCsvValue($daten, 'Auszahlungen : Eingenommenes Bargeld'))
                );

                // Khaled Hamo = Firmeninhaber / Firmenkonto
                // Khaled Hamo = Firmeninhaber
// Bei Option A wird keine Bankbewegung mehr aus CSV erzeugt
if (
    mb_strtolower($vorname) === 'khaled' &&
    mb_strtolower($nachname) === 'hamo'
) {
    continue;
}

                // Wenn kein UUID vorhanden ist, Fahrer überspringen
                // Falls du debuggen willst, ersetze temporär continue durch:
                // dd($daten, array_keys($daten));
                if (!$fahrerUuid) {
                    continue;
                }

                $fahrer = Fahrer::where('fahrer_uuid', $fahrerUuid)->first();

                if (!$fahrer) {
                    $fahrer = Fahrer::create([
                        'fahrer_uuid' => $fahrerUuid,
                        'vorname' => $vorname ?: 'Unbekannt',
                        'nachname' => $nachname ?: 'Unbekannt',
                        'fahrzeugnummer' => null,
                        'aktiv' => true,
                        'notizen' => 'Automatisch aus CSV importiert',
                    ]);
                }

                $umsatzOhneTrinkgeld = $gesamtumsaetze - $trinkgeld;
                $fahrerAnteil = $umsatzOhneTrinkgeld * 0.40;

                $wochenEintrag = WochenEintrag::updateOrCreate(
                    [
                        'fahrer_id' => $fahrer->id,
                        'wochenbeginn' => $wochenbeginn,
                        'wochenende' => $wochenende,
                    ],
                    [
                        'umsatz' => $gesamtumsaetze,
                        'trinkgeld' => $trinkgeld,
                        'umsatz_ohne_trinkgeld' => $umsatzOhneTrinkgeld,
                        'fahrer_anteil' => $fahrerAnteil,
                        'diesel_karte' => 0,
                        'diesel_bar' => 0,
                        'bank_ueberweisung' => $bankUeberweisung,
                        'bar_eingenommen' => $barEingenommen,
                        'notizen' => 'Importiert aus CSV: ' . $dateiname,
                    ]
                );

                // Bewegungen für diesen Wocheneintrag neu aufbauen
                BarkasseBewegung::where('wochen_eintrag_id', $wochenEintrag->id)->delete();


                if ($barEingenommen > 0) {
                    BarkasseBewegung::create([
                        'wochen_eintrag_id' => $wochenEintrag->id,
                        'ist_manuell' => false,
                        'quelle' => 'csv',
                        'datum' => $wochenende,
                        'typ' => 'eingang',
                        'kategorie' => 'wochenabrechnung',
                        'betrag' => $barEingenommen,
                        'beschreibung' => 'Bareinnahme aus CSV/Wocheneintrag #' . $wochenEintrag->id,
                    ]);
                }
            }

            fclose($handle);
            DB::commit();

            return redirect()->route('csv-import.create')
                ->with('erfolg', 'CSV wurde erfolgreich importiert.');
        } catch (\Throwable $e) {
            fclose($handle);
            DB::rollBack();

            return back()->withErrors([
                'datei' => 'Fehler beim Import: ' . $e->getMessage()
            ]);
        }
    }

    private function getCsvValue(array $daten, string $schluessel): string
    {
        foreach ($daten as $key => $wert) {
            if (trim((string) $key) === trim($schluessel)) {
                return trim((string) $wert);
            }
        }

        return '';
    }

    private function parseNumber(?string $wert): float
    {
        $wert = trim((string) $wert);

        if ($wert === '' || $wert === '-') {
            return 0;
        }

        $wert = str_replace(['€', ' '], '', $wert);

        // Deutsches Format wie 1.234,56
        if (str_contains($wert, ',') && str_contains($wert, '.')) {
            $wert = str_replace('.', '', $wert);
            $wert = str_replace(',', '.', $wert);
        }
        // Deutsches Dezimalformat wie 1234,56
        elseif (str_contains($wert, ',')) {
            $wert = str_replace(',', '.', $wert);
        }
        // Englisches/CSV-Format wie 1234.56 bleibt unverändert

        return (float) $wert;
    }
}