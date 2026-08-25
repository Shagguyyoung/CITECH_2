<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('eprojets', function (Blueprint $table) {
            $table->id();

            // 🔗 liaison avec filiere (comme mémoires)
            $table->unsignedBigInteger('filiere_id');

            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('annee')->nullable();
            $table->string('client')->nullable(); // Client/projet commanditaire
            $table->enum('statut', ['en_cours', 'termine', 'archive'])->default('termine');

            $table->timestamps();

            // clé étrangère
            $table->foreign('filiere_id')
                ->references('id')
                ->on('filieres')
                ->onDelete('cascade');

            // Index pour les recherches
            $table->index('statut');
            $table->index('annee');
        });
    }

    public function down(): void {
        Schema::dropIfExists('eprojets');
    }
};
