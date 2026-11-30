<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE eleves_frais
            MODIFY statut ENUM('impaye', 'partiel', 'paye', 'annule')
            NOT NULL DEFAULT 'impaye'
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE eleves_frais
            SET statut = 'impaye'
            WHERE statut = 'annule'
        ");

        DB::statement("
            ALTER TABLE eleves_frais
            MODIFY statut ENUM('impaye', 'partiel', 'paye')
            NOT NULL DEFAULT 'impaye'
        ");
    }
};