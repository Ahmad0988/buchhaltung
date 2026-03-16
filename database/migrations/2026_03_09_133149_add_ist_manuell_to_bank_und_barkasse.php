<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_bewegungen', function (Blueprint $table) {
            $table->boolean('ist_manuell')->default(false)->after('wochen_eintrag_id');
        });

        Schema::table('barkasse_bewegungen', function (Blueprint $table) {
            $table->boolean('ist_manuell')->default(false)->after('wochen_eintrag_id');
        });
    }

    public function down(): void
    {
        Schema::table('bank_bewegungen', function (Blueprint $table) {
            $table->dropColumn('ist_manuell');
        });

        Schema::table('barkasse_bewegungen', function (Blueprint $table) {
            $table->dropColumn('ist_manuell');
        });
    }
};
