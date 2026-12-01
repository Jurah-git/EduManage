<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE eleves_frais
                MODIFY statut ENUM('impaye', 'partiel', 'paye', 'annule')
                NOT NULL DEFAULT 'impaye'
            ");
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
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
    }
};