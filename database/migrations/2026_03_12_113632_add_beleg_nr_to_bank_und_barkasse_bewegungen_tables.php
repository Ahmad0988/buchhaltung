<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barkasse_bewegungen', function (Blueprint $table) {
            $table->string('beleg_nr')->nullable()->after('datum');
        });

        Schema::table('bank_bewegungen', function (Blueprint $table) {
            $table->string('beleg_nr')->nullable()->after('datum');
        });
    }

    public function down(): void
    {
        Schema::table('barkasse_bewegungen', function (Blueprint $table) {
            $table->dropColumn('beleg_nr');
        });

        Schema::table('bank_bewegungen', function (Blueprint $table) {
            $table->dropColumn('beleg_nr');
        });
    }
};