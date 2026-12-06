<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('ecole_settings', 'image_fond_contenu')) {
            Schema::table('ecole_settings', function (Blueprint $table) {
                $table->string('image_fond_contenu')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('ecole_settings', 'image_fond_contenu')) {
            Schema::table('ecole_settings', function (Blueprint $table) {
                $table->dropColumn('image_fond_contenu');
            });
        }
    }
};