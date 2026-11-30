<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inscriptions_activites', function (Blueprint $table) {
            $table->boolean('notification_parent_vue')
                ->default(true)
                ->after('notification_vue');
        });
    }

    public function down(): void
    {
        Schema::table('inscriptions_activites', function (Blueprint $table) {
            $table->dropColumn('notification_parent_vue');
        });
    }
};