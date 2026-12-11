<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('ecole_settings', 'pointage_config')) {
            Schema::table('ecole_settings', function (Blueprint $table) {
                $table->json('pointage_config')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('ecole_settings', 'pointage_config')) {
            Schema::table('ecole_settings', function (Blueprint $table) {
                $table->dropColumn('pointage_config');
            });
        }
    }
};