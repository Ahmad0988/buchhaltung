<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fahrer_abrechnungen', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fahrer_id')->constrained('fahrer')->cascadeOnDelete();

            $table->date('von');
            $table->date('bis');

            $table->decimal('lohn_abrechnung', 12, 2)->default(0);
            $table->decimal('fahreranteil_summe', 12, 2)->default(0);
            $table->decimal('differenz', 12, 2)->default(0);

            $table->text('notizen')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fahrer_abrechnungen');
    }
};
