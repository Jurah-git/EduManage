<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Relier chaque type de frais à une activité parascolaire.
        Schema::table('types_frais', function (Blueprint $table) {
            $table->unsignedBigInteger('activite_parascolaire_id')
                ->nullable()
                ->after('id');

            $table->unique(
                'activite_parascolaire_id',
                'types_frais_activite_unique'
            );

            $table->foreign(
                'activite_parascolaire_id',
                'types_frais_activite_foreign'
            )
                ->references('id')
                ->on('activite_parascolaires')
                ->restrictOnDelete();
        });

        // Relier chaque créance à son inscription parascolaire.
        Schema::table('eleves_frais', function (Blueprint $table) {
            $table->unsignedBigInteger('inscription_activite_id')
                ->nullable()
                ->after('tarif_frais_id');

            $table->unique(
                'inscription_activite_id',
                'eleves_frais_inscription_activite_unique'
            );

            $table->foreign(
                'inscription_activite_id',
                'eleves_frais_inscription_activite_foreign'
            )
                ->references('id')
                ->on('inscriptions_activites')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('eleves_frais', function (Blueprint $table) {
            $table->dropForeign(
                'eleves_frais_inscription_activite_foreign'
            );

            $table->dropUnique(
                'eleves_frais_inscription_activite_unique'
            );

            $table->dropColumn('inscription_activite_id');
        });

        Schema::table('types_frais', function (Blueprint $table) {
            $table->dropForeign(
                'types_frais_activite_foreign'
            );

            $table->dropUnique(
                'types_frais_activite_unique'
            );

            $table->dropColumn('activite_parascolaire_id');
        });
    }
};