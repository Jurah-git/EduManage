<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('eleves', 'user_id')) {
            Schema::table('eleves', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->unique()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

   public function down(): void
{
    // Ne pas supprimer user_id : cette colonne existe déjà
    // dans le schéma local historique de l'application.
}
};