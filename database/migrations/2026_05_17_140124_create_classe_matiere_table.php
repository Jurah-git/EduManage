<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Cette migration est conservee pour preserver
     * l'historique du projet.
     *
     * La table classe_matiere est deja creee par
     * une autre migration.
     */
    public function up(): void
    {
        // Aucune action : table deja creee.
    }

    /**
     * La premiere migration gere la suppression de la table.
     */
    public function down(): void
    {
        // Aucune action.
    }
};