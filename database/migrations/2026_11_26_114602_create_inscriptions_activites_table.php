<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('inscriptions_activites')) {
            Schema::create('inscriptions_activites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('eleve_id')->constrained('eleves')->onDelete('cascade');
                $table->foreignId('activite_parascolaire_id')->constrained('activite_parascolaires')->onDelete('cascade');
                $table->foreignId('annee_scolaire_id')->constrained('annees_scolaires')->onDelete('cascade');
                $table->date('date_demande');
                $table->decimal('tarif_applique', 10, 2)->default(0);
                $table->string('statut')->default('en_attente');
                $table->text('observations')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions_activites');
    }
};