<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abonnements_saas', function (Blueprint $table) {

            $table->id();

            $table->foreignId('ecole_id')
                ->constrained('ecoles')
                ->restrictOnDelete();

            $table->foreignId('super_admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('ancienne_expiration')->nullable();
            $table->date('nouvelle_expiration');

            $table->unsignedInteger('duree_mois')->default(12);

            $table->decimal('montant', 15, 2)->nullable();

            $table->string('mode_paiement', 100)->nullable();
            $table->string('reference_paiement')->nullable();
            $table->text('observation')->nullable();

            $table->timestamps();

            $table->index(['ecole_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abonnements_saas');
    }
};