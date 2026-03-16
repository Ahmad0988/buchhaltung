<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wochen_eintraege', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fahrer_id')->constrained('fahrer')->cascadeOnDelete();

            $table->date('wochenbeginn');
            $table->date('wochenende');

            $table->decimal('umsatz', 12, 2)->default(0);
            $table->decimal('trinkgeld', 12, 2)->default(0);
            $table->decimal('umsatz_ohne_trinkgeld', 12, 2)->default(0);
            $table->decimal('fahrer_anteil', 12, 2)->default(0);

            $table->decimal('diesel_karte', 12, 2)->default(0);
            $table->decimal('diesel_bar', 12, 2)->default(0);

            $table->decimal('bank_ueberweisung', 12, 2)->default(0);
            $table->decimal('bar_eingenommen', 12, 2)->default(0);

            $table->text('notizen')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wochen_eintrags');
    }
};
