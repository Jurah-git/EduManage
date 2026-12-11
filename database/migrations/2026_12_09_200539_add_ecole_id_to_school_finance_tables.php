<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'notes',
        'bulletins',
        'paiements',
        'details_paiements',
        'recus',
        'annulations_paiements',
        'eleves_frais',
        'inscriptions_activites',
        'emprunts',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('ecole_id')
                    ->nullable()
                    ->constrained('ecoles')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tables) as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('ecole_id');
            });
        }
    }
};