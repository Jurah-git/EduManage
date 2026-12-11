<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activite_parascolaires', function (Blueprint $table) {
            $table->foreignId('ecole_id')
                ->nullable()
                ->constrained('ecoles')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('activite_parascolaires', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ecole_id');
        });
    }
};