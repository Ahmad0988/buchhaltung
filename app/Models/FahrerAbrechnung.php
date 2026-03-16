<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FahrerAbrechnung extends Model
{
    protected $table = 'fahrer_abrechnungen';

    protected $fillable = [
        'fahrer_id',
        'von',
        'bis',
        'lohn_abrechnung',
        'fahreranteil_summe',
        'differenz',
        'notizen',
    ];

    protected $casts = [
        'von' => 'date',
        'bis' => 'date',
        'lohn_abrechnung' => 'decimal:2',
        'fahreranteil_summe' => 'decimal:2',
        'differenz' => 'decimal:2',
    ];

    public function fahrer(): BelongsTo
    {
        return $this->belongsTo(Fahrer::class, 'fahrer_id');
    }
}