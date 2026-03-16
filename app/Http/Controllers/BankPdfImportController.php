<?php

namespace App\Http\Controllers;

use App\Models\BankBewegung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Session;

class BankPdfImportController extends Controller
{
    public function create()
    {
        return view('bank_pdf_import.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'datei' => ['required', 'file', 'mimes:pdf'],
        ]);

        $datei = $request->file('datei');

        $parser = new Parser();
        $pdf = $parser->parseFile($datei->getRealPath());
        $text = $pdf->getText();

        if (!$text) {
            return back()->withErrors([
                'datei' => 'Der PDF-Text konnte nicht gelesen werden.'
            ]);
        }

        $zeilen = preg_split('/\r\n|\r|\n/', $text);
        $zeilen = array_map(function ($zeile) {
            return trim((string) $zeile);
        }, $zeilen);

        $zeilen = array_values(array_filter($zeilen, function ($zeile) {
            return $zeile !== '';
        }));

        $bewegungen = [];
        $aktuell = null;

        foreach ($zeilen as $zeile) {
            // Start einer neuen Buchung:
            // Beispiel:
            // 02.02.2026Überweisung online
            // 02.02.2026Lastschrift
            // 02.02.2026Kartenzahlung
            if (preg_match('/^(\d{2}\.\d{2}\.\d{4})(.+)$/u', $zeile, $m)) {
                if ($aktuell && !empty($aktuell['betrag_raw'])) {
                    $bewegungen[] = $aktuell;
                }

                $datum = trim($m[1]);
                $startText = trim($m[2]);

                $aktuell = [
                    'datum' => $datum,
                    'beschreibung_teile' => [$startText],
                    'betrag_raw' => null,
                ];

                continue;
            }

            // Reine Betragszeile
            // Beispiele:
            // -3.155,92
            // 7.926,26
            if ($this->istBetragszeile($zeile)) {
                if ($aktuell && empty($aktuell['betrag_raw'])) {
                    $aktuell['betrag_raw'] = $zeile;
                }
                continue;
            }

          // Kopf-/Fußzeilen oder Seitenwechsel
if ($this->istZuIgnorieren($zeile)) {
    // Wenn aktuelle Buchung schon einen Betrag hat,
    // dann Buchung abschließen und nicht weiter mit Folgeseiten mischen
    if ($aktuell && !empty($aktuell['betrag_raw'])) {
        $bewegungen[] = $aktuell;
        $aktuell = null;
    }

    continue;
}

            // Sonst zur Beschreibung anhängen
            if ($aktuell) {
                $aktuell['beschreibung_teile'][] = $zeile;
            }
        }

        if ($aktuell && !empty($aktuell['betrag_raw'])) {
            $bewegungen[] = $aktuell;
        }

        if (empty($bewegungen)) {
            return back()->withErrors([
                'datei' => 'Es konnten keine Bankbewegungen im PDF erkannt werden.'
            ]);
        }

        DB::beginTransaction();

        try {
            foreach ($bewegungen as $eintrag) {
                $datum = \Carbon\Carbon::createFromFormat('d.m.Y', $eintrag['datum'])->toDateString();

                $beschreibung = trim(implode(' ', $eintrag['beschreibung_teile']));
                $beschreibung = preg_replace('/\s+/', ' ', $beschreibung);

                $betrag = $this->parseGermanAmount($eintrag['betrag_raw']);
                $typ = $betrag < 0 ? 'ausgang' : 'eingang';
                $betragAbs = abs($betrag);

                $kategorie = $this->bestimmeKategorie($beschreibung, $typ);

                // Deduplikation:
                // gleicher Tag + gleiche Beschreibung + gleicher Betrag
                BankBewegung::updateOrCreate(
                    [
                        'wochen_eintrag_id' => null,
                        'ist_manuell' => false,
                        'datum' => $datum,
                        'kategorie' => $kategorie,
                        'beschreibung' => $beschreibung,
                        'betrag' => $betragAbs,
                    ],
                    [
                        'typ' => $typ,
                    ]
                );
            }

            DB::commit();

            return redirect()
                ->route('bank-pdf-import.create')
                ->with('erfolg', 'Der Kontoauszug wurde erfolgreich importiert.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'datei' => 'Fehler beim PDF-Import: ' . $e->getMessage()
            ]);
        }
    }

    private function istBetragszeile(string $zeile): bool
    {
        return (bool) preg_match('/^-?\d{1,3}(?:\.\d{3})*,\d{2}$/', $zeile);
    }

    private function istZuIgnorieren(string $zeile): bool
{
    $ignorierenStartetMit = [
        'Sparkasse',
        'Hannover',
        'Kontoauszug',
        'GiroBusiness+',
        'Seite ',
        'Aran GmbH',
        'Frankenring',
        '30855',
        'Datum Erläuterung',
        'Kontostand am ',
        'Übertrag:',
        'Mit freundlichen Grüßen',
        'Ihre Sparkasse',
        'Der Kontostand kann',
        'Anzahl Anlagen',
        'Kundenmitteilungen',
        'Sehr geehrter Kunde',
        'nach den Bestimmungen des Geldwäschegesetzes',
        'Ferner bitten wir Sie',
        'Mehrstellige IBAN',
        'Diese Bitte',
    ];

    foreach ($ignorierenStartetMit as $text) {
        if (str_starts_with($zeile, $text)) {
            return true;
        }
    }

    if (str_contains($zeile, 'Sparkasse Hannover · Raschplatz')) {
        return true;
    }

    if (preg_match('/^Seite \d+ von \d+$/u', $zeile)) {
        return true;
    }

    if ($zeile === 'EUR') {
        return true;
    }

    return false;
}

    private function parseGermanAmount(string $wert): float
    {
        $wert = trim($wert);
        $wert = str_replace('.', '', $wert);
        $wert = str_replace(',', '.', $wert);
        $wert = str_replace(' ', '', $wert);

        return (float) $wert;
    }

    private function bestimmeKategorie(string $beschreibung, string $typ): string
    {
        $text = mb_strtolower($beschreibung);

        if (str_contains($text, 'gutschrift')) {
            return 'gutschrift';
        }

        if (str_contains($text, 'überweisung') || str_contains($text, 'uberweisung')) {
            return 'ueberweisung';
        }

        if (str_contains($text, 'lastschrift')) {
            return 'lastschrift';
        }

        if (str_contains($text, 'kartenzahlung')) {
            return 'kartenzahlung';
        }

        if (str_contains($text, 'gehalt')) {
            return 'gehalt';
        }

        if (str_contains($text, 'versicherung')) {
            return 'versicherung';
        }

        if (str_contains($text, 'werkstatt')) {
            return 'werkstatt';
        }

        if (str_contains($text, 'uber payments')) {
            return 'uber_payments';
        }

        if (str_contains($text, 'dak')) {
            return 'krankenkasse';
        }

        if (str_contains($text, 'santander')) {
            return 'kredit';
        }

        return $typ === 'eingang' ? 'eingang' : 'ausgang';
    }
public function preview(Request $request)
{
    $request->validate([
        'datei' => ['required', 'file', 'mimes:pdf'],
    ]);

    $datei = $request->file('datei');
    $dateiname = $datei->getClientOriginalName();

    $parser = new Parser();
    $pdf = $parser->parseFile($datei->getRealPath());
    $text = $pdf->getText();

    if (!$text) {
        return back()->withErrors([
            'datei' => 'Der PDF-Text konnte nicht gelesen werden.'
        ]);
    }

    $zeilen = preg_split('/\r\n|\r|\n/', $text);
    $zeilen = array_map(function ($zeile) {
        return trim((string) $zeile);
    }, $zeilen);

    $zeilen = array_values(array_filter($zeilen, function ($zeile) {
        return $zeile !== '';
    }));

    $bewegungen = [];
    $aktuell = null;

    foreach ($zeilen as $zeile) {
        if (preg_match('/^(\d{2}\.\d{2}\.\d{4})(.+)$/u', $zeile, $m)) {
            if ($aktuell && !empty($aktuell['betrag_raw'])) {
                $bewegungen[] = $aktuell;
            }

            $datum = trim($m[1]);
            $startText = trim($m[2]);

            $aktuell = [
                'datum' => $datum,
                'beschreibung_teile' => [$startText],
                'betrag_raw' => null,
            ];

            continue;
        }

        if ($this->istBetragszeile($zeile)) {
            if ($aktuell && empty($aktuell['betrag_raw'])) {
                $aktuell['betrag_raw'] = $zeile;
            }
            continue;
        }

        if ($this->istZuIgnorieren($zeile)) {
            if ($aktuell && !empty($aktuell['betrag_raw'])) {
                $bewegungen[] = $aktuell;
                $aktuell = null;
            }

            continue;
        }

        if ($aktuell) {
            $aktuell['beschreibung_teile'][] = $zeile;
        }
    }

    if ($aktuell && !empty($aktuell['betrag_raw'])) {
        $bewegungen[] = $aktuell;
    }

    if (empty($bewegungen)) {
        return back()->withErrors([
            'datei' => 'Es konnten keine Bankbewegungen im PDF erkannt werden.'
        ]);
    }

    $vorschau = [];

    foreach ($bewegungen as $eintrag) {
        $datum = \Carbon\Carbon::createFromFormat('d.m.Y', $eintrag['datum'])->toDateString();

        $beschreibung = trim(implode(' ', $eintrag['beschreibung_teile']));
        $beschreibung = preg_replace('/\s+/', ' ', $beschreibung);

        $betrag = $this->parseGermanAmount($eintrag['betrag_raw']);
        $typ = $betrag < 0 ? 'ausgang' : 'eingang';
        $betragAbs = abs($betrag);

        $kategorie = $this->bestimmeKategorie($beschreibung, $typ);

        $vorschau[] = [
            'datum' => $datum,
            'beschreibung' => $beschreibung,
            'typ' => $typ,
            'kategorie' => $kategorie,
            'betrag' => $betragAbs,
        ];
    }

    Session::put('bank_pdf_import', [
        'original_name' => $dateiname,
        'bewegungen' => $vorschau,
    ]);

    return redirect()->route('bank-pdf-import.create')
        ->with('erfolg', 'Vorschau wurde erfolgreich erstellt.');
}

public function confirm(Request $request)
{
    $pdfImport = Session::get('bank_pdf_import');

    if (!$pdfImport || empty($pdfImport['bewegungen'])) {
        return redirect()
            ->route('bank-pdf-import.create')
            ->withErrors([
                'datei' => 'Es gibt keine Vorschau zum Importieren.'
            ]);
    }

    $bewegungen = $pdfImport['bewegungen'];

    DB::beginTransaction();

    try {
        foreach ($bewegungen as $bewegung) {
            BankBewegung::updateOrCreate(
                [
                    'wochen_eintrag_id' => null,
                    'ist_manuell' => false,
                    'datum' => $bewegung['datum'],
                    'kategorie' => $bewegung['kategorie'],
                    'beschreibung' => $bewegung['beschreibung'],
                    'betrag' => $bewegung['betrag'],
                ],
                [
                    'typ' => $bewegung['typ'],
                ]
            );
        }

        DB::commit();

        Session::forget('bank_pdf_import');

        return redirect()
            ->route('bank-pdf-import.create')
            ->with('erfolg', 'Die Vorschau wurde erfolgreich importiert.');
    } catch (\Throwable $e) {
        DB::rollBack();

        return redirect()
            ->route('bank-pdf-import.create')
            ->withErrors([
                'datei' => 'Fehler beim endgültigen Import: ' . $e->getMessage()
            ]);
    }
}
public function cancel(Request $request)
{
    Session::forget('bank_pdf_import');

    return redirect()
        ->route('bank-pdf-import.create')
        ->with('erfolg', 'Die Vorschau wurde verworfen.');
}
}