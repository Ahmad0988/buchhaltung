<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarkasseBewegung extends Model
{
    protected $table = 'barkasse_bewegungen';

    protected $fillable = [
        'wochen_eintrag_id',
        'ist_manuell',
        'quelle',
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