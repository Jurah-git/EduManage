<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inscriptions_activites')) {
            return;
        }

        Schema::create('inscriptions_activites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('eleve_id')
                ->constrained('eleves')
                ->restrictOnDelete();

            $table->foreignId('activite_parascolaire_id')
                ->constrained('activite_parascolaires')
                ->restrictOnDelete();

            $table->foreignId('annee_scolaire_id')
                ->constrained('annee_scolaires')
                ->restrictOnDelete();

            $table->date('date_demande');
            $table->decimal('tarif_applique', 12, 2)->default(0);
            $table->string('statut', 30)->default('en_attente');
            $table->text('observations')->nullable();

            $table->timestamps();

            $table->unique(
                ['eleve_id', 'activite_parascolaire_id', 'annee_scolaire_id'],
                'inscriptions_activites_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions_activites');
    }
};