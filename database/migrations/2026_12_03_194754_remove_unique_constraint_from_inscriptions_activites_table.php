<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inscriptions_activites', function (Blueprint $table) {
            // Conserver un index pour la clé étrangère eleve_id.
            $table->index(
                'eleve_id',
                'inscriptions_activites_eleve_id_index'
            );

            // Autoriser plusieurs demandes pour le même élève,
            // la même activité et la même année scolaire.
            $table->dropUnique(
                'inscriptions_activites_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('inscriptions_activites', function (Blueprint $table) {
            // Restaurer la contrainte UNIQUE d'origine.
            $table->unique(
                ['eleve_id', 'activite_parascolaire_id', 'annee_scolaire_id'],
                'inscriptions_activites_unique'
            );

            // L'index composite restauré suffit pour la clé étrangère.
            $table->dropIndex(
                'inscriptions_activites_eleve_id_index'
            );
        });
    }
};