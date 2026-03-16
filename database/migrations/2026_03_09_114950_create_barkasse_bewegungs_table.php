<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barkasse_bewegungen', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wochen_eintrag_id')
                ->nullable()
                ->constrained('wochen_eintraege')
                ->nullOnDelete();

            $table->date('datum');
            $table->string('typ'); // eingang | ausgang
            $table->string('kategorie'); // wochenabrechnung, diesel, korrektur ...
            $table->decimal('betrag', 12, 2)->default(0);
            $table->text('beschreibung')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barkasse_bewegungen');
    }
};