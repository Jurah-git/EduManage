<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categorie_id')
                ->nullable()
                ->constrained('categories_livres')
                ->nullOnDelete();

            $table->string('titre', 255);
            $table->string('auteur', 255);
            $table->string('isbn', 30)->nullable()->unique();
            $table->string('editeur', 150)->nullable();
            $table->unsignedSmallInteger('annee_publication')->nullable();

            $table->text('description')->nullable();
            $table->string('emplacement', 100)->nullable();

            $table->unsignedInteger('quantite_totale')->default(0);
            $table->unsignedInteger('quantite_disponible')->default(0);

            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->index('titre');
            $table->index('auteur');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};