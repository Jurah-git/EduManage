<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('classe_matiere')) {
            Schema::create('classe_matiere', function (Blueprint $table) {
                $table->id();
                $table->foreignId('classe_id')->constrained()->onDelete('cascade');
                $table->foreignId('matiere_id')->constrained()->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // La table appartient a la premiere migration.
    }
};
