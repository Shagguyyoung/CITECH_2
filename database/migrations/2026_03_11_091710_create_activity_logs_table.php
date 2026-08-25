<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {

            $table->id();

            // Informations utilisateur
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->string('role')->nullable();

            // Action
            $table->string('action');
            $table->text('description')->nullable();

            // Table concernée
            $table->string('table_name')->nullable();
            $table->unsignedBigInteger('record_id')->nullable();

            // Informations réseau
            $table->string('ip_address')->nullable();
            $table->string('location')->nullable();

            // Appareil / navigateur
            $table->text('user_agent')->nullable();
            $table->string('device')->nullable();

            // Requête HTTP
            $table->string('method',10)->nullable();
            $table->text('url')->nullable();

            // Statut
            $table->string('status')->default('success');

            // Historique modification
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            $table->timestamps();

            // index pour performance
            $table->index('user_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
