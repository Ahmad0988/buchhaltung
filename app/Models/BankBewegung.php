<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankBewegung extends Model
{
    protected $table = 'bank_bewegungen';

    protected $fillable = [
        'wochen_eintrag_id',
        'ist_manuell',
        'datum',
        'beleg_nr',
        'typ',
        'kategorie',
        'betrag',
        'beschreibung',
    ];

    protected $casts = [
        'datum' => 'date',
        'betrag' => 'decimal:2',
        'ist_manuell' => 'boolean',
    ];

    public function wochenEintrag(): BelongsTo
    {
        return $this->belongsTo(WochenEintrag::class, 'wochen_eintrag_id');
    }
}