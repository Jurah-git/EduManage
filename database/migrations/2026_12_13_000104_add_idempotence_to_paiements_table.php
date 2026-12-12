<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->uuid('cle_idempotence')->nullable();
            $table->string('empreinte_encaissement', 64)->nullable();

            $table->unique(
                ['ecole_id', 'cle_idempotence'],
                'paiements_ecole_idempotence_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropUnique('paiements_ecole_idempotence_unique');

            $table->dropColumn([
                'cle_idempotence',
                'empreinte_encaissement',
            ]);
        });
    }
};