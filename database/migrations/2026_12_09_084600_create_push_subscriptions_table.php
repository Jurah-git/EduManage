<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();

            // Utilisateur propriétaire de l'abonnement
            $table->unsignedBigInteger('user_id')->index();

            // Informations du navigateur
            $table->longText('endpoint');
            $table->char('endpoint_hash', 64)->unique();

            // Clés nécessaires au chiffrement Push
            $table->string('public_key', 255);
            $table->string('auth_token', 255);
            $table->string('content_encoding', 50)->default('aes128gcm');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');
    }
};