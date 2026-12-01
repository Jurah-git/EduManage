<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('livre_id')
                ->constrained('livres')
                ->restrictOnDelete();

            $table->foreignId('eleve_id')
                ->constrained('eleves')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('date_emprunt');
            $table->date('date_retour_prevue');
            $table->date('date_retour')->nullable();

            $table->string('statut', 30)->default('en_cours');
            $table->text('observations')->nullable();

            $table->timestamps();

            $table->index(['eleve_id', 'statut']);
            $table->index(['livre_id', 'statut']);
            $table->index('date_retour_prevue');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};