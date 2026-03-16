<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barkasse_bewegungen', function (Blueprint $table) {
            $table->string('quelle')->nullable()->after('ist_manuell');
        });
    }

    public function down(): void
    {
        Schema::table('barkasse_bewegungen', function (Blueprint $table) {
            $table->dropColumn('quelle');
        });
    }
};