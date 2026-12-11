<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annee_scolaires', function (Blueprint $table) {
            // Supprimer l'ancienne contrainte globale
            $table->dropUnique('annee_scolaires_nom_unique');

            // Autoriser le même nom dans plusieurs établissements,
            // mais empêcher les doublons dans un même établissement.
            $table->unique(
                ['ecole_id', 'nom'],
                'annee_scolaires_ecole_nom_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('annee_scolaires', function (Blueprint $table) {
            $table->dropUnique('annee_scolaires_ecole_nom_unique');

            $table->unique('nom', 'annee_scolaires_nom_unique');
        });
    }
};