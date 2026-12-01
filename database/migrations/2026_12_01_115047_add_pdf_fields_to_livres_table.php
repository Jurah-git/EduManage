<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->string('fichier_pdf')->nullable();
            $table->unsignedInteger('nombre_pages')->nullable();
            $table->boolean('lecture_en_ligne')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn([
                'fichier_pdf',
                'nombre_pages',
                'lecture_en_ligne',
            ]);
        });
    }
};