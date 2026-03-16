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
        Schema::create('fahrer', function (Blueprint $table) {
            $table->id();
            $table->string('fahrer_uuid')->unique();
            $table->string('vorname');
            $table->string('nachname');
            $table->string('fahrzeugnummer')->nullable();
            $table->boolean('aktiv')->default(true);
            $table->text('notizen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fahrers');
    }
};
