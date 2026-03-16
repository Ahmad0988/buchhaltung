<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fahrer extends Model
{
       protected $table = 'fahrer';

    protected $fillable = [
        'fahrer_uuid',
        'vorname',
        'nachname',
        'fahrzeugnummer',
        'aktiv',
        'notizen',
    ];

    protected $casts = [
        'aktiv' => 'boolean',
    ];

    public function wochenEintraege(): HasMany
    {
        return $this->hasMany(WochenEintrag::class, 'fahrer_id');
    }
    public function abrechnungen(): HasMany
{
    return $this->hasMany(FahrerAbrechnung::class, 'fahrer_id');
}
}
