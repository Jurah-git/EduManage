<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->string('langue', 50)->nullable();
            $table->string('matiere', 100)->nullable();
            $table->string('niveau', 50)->nullable();
            $table->string('type_ouvrage', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn([
                'langue',
                'matiere',
                'niveau',
                'type_ouvrage',
            ]);
        });
    }
};