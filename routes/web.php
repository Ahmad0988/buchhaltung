<?php

use App\Http\Controllers\FahrerController;
use App\Http\Controllers\WochenEintragController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankBewegungController;
use App\Http\Controllers\BarkasseBewegungController;
use App\Http\Controllers\MonatsuebersichtController;
use App\Http\Controllers\CsvImportController;
use App\Http\Controllers\ZeitraumAbrechnungController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BankPdfImportController;
use App\Http\Controllers\GewinnVerlustController;
use App\Http\Controllers\KassenbuchController;
use App\Http\Controllers\DieselKarteImportController;



Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/ausgabe-speichern', [DashboardController::class, 'storeAusgabe'])
    ->name('dashboard.ausgabe.store');

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route::get('/', function () {
//     return redirect('/fahrer');
// });

Route::resource('fahrer', FahrerController::class);

Route::resource('wochen-eintraege', WochenEintragController::class)
    ->parameters([
        'wochen-eintraege' => 'wochenEintrag',
    ]);

Route::get('/bank-bewegungen', [BankBewegungController::class, 'index'])->name('bank-bewegungen.index');
Route::get('/barkasse-bewegungen', [BarkasseBewegungController::class, 'index'])->name('barkasse-bewegungen.index');

Route::get('/barkasse-bewegungen/create', [BarkasseBewegungController::class, 'create'])->name('barkasse-bewegungen.create');
Route::post('/barkasse-bewegungen', [BarkasseBewegungController::class, 'store'])->name('barkasse-bewegungen.store');

Route::get('/bank-bewegungen/create', [BankBewegungController::class, 'create'])->name('bank-bewegungen.create');
Route::post('/bank-bewegungen', [BankBewegungController::class, 'store'])->name('bank-bewegungen.store');

Route::get('/bank-bewegungen/{bewegung}/edit', [BankBewegungController::class, 'edit'])->name('bank-bewegungen.edit');
Route::put('/bank-bewegungen/{bewegung}', [BankBewegungController::class, 'update'])->name('bank-bewegungen.update');
Route::delete('/bank-bewegungen/{bewegung}', [BankBewegungController::class, 'destroy'])->name('bank-bewegungen.destroy');

Route::get('/barkasse-bewegungen/{bewegung}/edit', [BarkasseBewegungController::class, 'edit'])->name('barkasse-bewegungen.edit');
Route::put('/barkasse-bewegungen/{bewegung}', [BarkasseBewegungController::class, 'update'])->name('barkasse-bewegungen.update');
Route::delete('/barkasse-bewegungen/{bewegung}', [BarkasseBewegungController::class, 'destroy'])->name('barkasse-bewegungen.destroy');


Route::get('/monatsuebersicht', [MonatsuebersichtController::class, 'index'])
    ->name('monatsuebersicht.index');



Route::get('/csv-import', [CsvImportController::class, 'create'])->name('csv-import.create');
Route::post('/csv-import', [CsvImportController::class, 'store'])->name('csv-import.store');

Route::get('/fahrer/{fahrer}/abrechnung', [FahrerController::class, 'abrechnung'])
    ->name('fahrer.abrechnung');
use App\Http\Controllers\FahrerAbrechnungController;

Route::post('/fahrer/{fahrer}/abrechnung-speichern', [FahrerAbrechnungController::class, 'store'])
    ->name('fahrer.abrechnung.store');



Route::get('/zeitraum-abrechnung', [ZeitraumAbrechnungController::class, 'index'])
    ->name('zeitraum-abrechnung.index');


Route::get('/bank-pdf-import', [BankPdfImportController::class, 'create'])->name('bank-pdf-import.create');
Route::post('/bank-pdf-import', [BankPdfImportController::class, 'store'])->name('bank-pdf-import.store');
Route::post('/bank-pdf-import/preview', [BankPdfImportController::class, 'preview'])
    ->name('bank-pdf-import.preview');

Route::post('/bank-pdf-import/confirm', [BankPdfImportController::class, 'confirm'])
    ->name('bank-pdf-import.confirm');

Route::post('/bank-pdf-import/cancel', [BankPdfImportController::class, 'cancel'])
    ->name('bank-pdf-import.cancel');


Route::get('/gewinn-verlust', [GewinnVerlustController::class, 'index'])
    ->name('gewinn-verlust.index');

Route::get('/kassenbuch', [KassenbuchController::class, 'index'])
    ->name('kassenbuch.index');
    
Route::get('/kassenbuch/csv-sammelbearbeitung', [KassenbuchController::class, 'editCsvGruppe'])
    ->name('kassenbuch.csv.edit');

Route::put('/kassenbuch/csv-sammelbearbeitung', [KassenbuchController::class, 'updateCsvGruppe'])
    ->name('kassenbuch.csv.update');


Route::get('/diesel-karte-import', [DieselKarteImportController::class, 'create'])
    ->name('diesel-karte-import.create');

Route::post('/diesel-karte-import/preview', [DieselKarteImportController::class, 'preview'])
    ->name('diesel-karte-import.preview');

Route::post('/diesel-karte-import/confirm', [DieselKarteImportController::class, 'confirm'])
    ->name('diesel-karte-import.confirm');

Route::post('/diesel-karte-import/cancel', [DieselKarteImportController::class, 'cancel'])
    ->name('diesel-karte-import.cancel');

