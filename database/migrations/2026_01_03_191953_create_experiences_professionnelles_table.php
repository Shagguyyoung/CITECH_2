<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('experiences_professionnelles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('auditeur_id');
            $table->string('institution', 255); // Institution / Employeur
            $table->string('periode', 100); // Ex: 2018 - 2022
            $table->string('fonction', 255); // Fonction occupée
            $table->integer('annees'); // Nombre d'années
            $table->string('certificat_travail')->nullable(); // Chemin du fichier
            $table->string('lettre_recommandation')->nullable(); // Chemin du fichier
            $table->timestamps();

            // Clé étrangère
            $table->foreign('auditeur_id')->references('id_auditeur')->on('auditeurs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences_professionnelles');
    }
};
