<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WochenEintrag extends Model
{
    protected $table = 'wochen_eintraege';

    protected $fillable = [
        'fahrer_id',
        'wochenbeginn',
        'wochenende',
        'umsatz',
        'trinkgeld',
        'umsatz_ohne_trinkgeld',
        'fahrer_anteil',
        'diesel_karte',
        'diesel_bar',
        'bank_ueberweisung',
        'bar_eingenommen',
        'notizen',
    ];

    protected $casts = [
        'wochenbeginn' => 'date',
        'wochenende' => 'date',
        'umsatz' => 'decimal:2',
        'trinkgeld' => 'decimal:2',
        'umsatz_ohne_trinkgeld' => 'decimal:2',
        'fahrer_anteil' => 'decimal:2',
        'diesel_karte' => 'decimal:2',
        'diesel_bar' => 'decimal:2',
        'bank_ueberweisung' => 'decimal:2',
        'bar_eingenommen' => 'decimal:2',
    ];

    public function fahrer(): BelongsTo
    {
        return $this->belongsTo(Fahrer::class, 'fahrer_id');
    }

public function bankBewegungen(): HasMany
{
    return $this->hasMany(BankBewegung::class, 'wochen_eintrag_id');
}

public function barkasseBewegungen(): HasMany
{
    return $this->hasMany(BarkasseBewegung::class, 'wochen_eintrag_id');
}
}