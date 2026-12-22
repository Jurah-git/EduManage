<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('presence_seances')) {
            Schema::create('presence_seances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ecole_id')->constrained('ecoles')->restrictOnDelete();
                // References historiques : conserver les fiches meme si le planning change.
                $table->unsignedBigInteger('classe_id');
                $table->unsignedBigInteger('annee_scolaire_id');
                $table->unsignedBigInteger('creneau_id')->nullable();
                $table->date('date_cours');
                $table->time('heure_debut');
                $table->time('heure_fin');
                $table->string('classe_nom');
                $table->string('annee_nom');
                $table->string('matiere_nom');
                $table->string('enseignant_nom');
                $table->string('salle_nom')->nullable();
                $table->string('statut', 20)->default('brouillon');
                $table->unsignedInteger('version')->default(1);
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('saisi_par')->nullable();
                $table->string('saisi_nom')->nullable();
                $table->timestamp('validee_at')->nullable();
                $table->timestamp('annulee_at')->nullable();
                $table->timestamps();
                $table->unique(['ecole_id', 'classe_id', 'date_cours', 'heure_debut'], 'pres_seance_unique');
                $table->index(['ecole_id', 'date_cours', 'statut'], 'pres_seance_date');
            });
        }
        if (!Schema::hasTable('presence_lignes')) {
            Schema::create('presence_lignes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ecole_id')->constrained('ecoles')->restrictOnDelete();
                $table->foreignId('seance_id')->constrained('presence_seances')->restrictOnDelete();
                $table->unsignedBigInteger('eleve_id');
                $table->string('nom');
                $table->string('prenom');
                $table->string('matricule')->nullable();
                $table->unsignedInteger('ordre');
                $table->string('statut', 10)->nullable();
                $table->string('justification', 500)->nullable();
                $table->timestamps();
                $table->unique(['seance_id','eleve_id'], 'pres_ligne_unique');
                $table->index(['ecole_id','eleve_id']);
            });
        }
        foreach (['voir','imprimer','creer','modifier','supprimer','rapports'] as $action) {
            DB::table('permissions')->insertOrIgnore([
                'name' => 'presences.'.$action, 'guard_name' => 'web',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::dropIfExists('presence_lignes');
        Schema::dropIfExists('presence_seances');
        // Ne pas supprimer les permissions preexistantes ni les attributions des roles.
    }
};
