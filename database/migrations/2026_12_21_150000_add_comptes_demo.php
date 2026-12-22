<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['demo_started_at', 'demo_expires_at', 'demo_seen_at', 'demo_converted_at'] as $column) {
            if (!Schema::hasColumn('ecoles', $column)) {
                Schema::table('ecoles', function (Blueprint $table) use ($column) {
                    $table->dateTime($column)->nullable();
                });
            }
        }

        if (!Schema::hasTable('demo_settings')) {
            Schema::create('demo_settings', function (Blueprint $table) {
                $table->unsignedInteger('id')->primary();
                $table->boolean('enabled')->default(false);
                $table->unsignedSmallInteger('hours')->default(48);
                $table->unsignedSmallInteger('max_active')->default(5);
                $table->unsignedSmallInteger('daily_limit')->default(10);
                $table->date('request_day')->nullable();
                $table->unsignedSmallInteger('sent_today')->default(0);
            });
        }
        DB::table('demo_settings')->insertOrIgnore(['id' => 1]);

        if (!Schema::hasTable('demo_requests')) {
            Schema::create('demo_requests', function (Blueprint $table) {
                $table->id();
                $table->string('email', 191)->unique();
                $table->string('name');
                $table->string('school');
                $table->string('phone', 30)->nullable();
                $table->string('token_hash', 64)->nullable()->unique();
                $table->dateTime('expires_at');
                $table->dateTime('activated_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Ne jamais retirer le verrou d'expiration d'essais existants.
        if (Schema::hasColumn('ecoles', 'demo_started_at') &&
            DB::table('ecoles')->whereNotNull('demo_started_at')->exists()) {
            throw new RuntimeException('Des comptes demo existent. Retour arrière interdit.');
        }
        Schema::dropIfExists('demo_requests');
        Schema::dropIfExists('demo_settings');
        Schema::table('ecoles', fn (Blueprint $table) => $table->dropColumn([
            'demo_started_at', 'demo_expires_at', 'demo_seen_at', 'demo_converted_at',
        ]));
    }
};
