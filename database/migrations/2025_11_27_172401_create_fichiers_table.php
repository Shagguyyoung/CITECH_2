<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFichiersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Table principale
        Schema::create('fichiers', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('texte')->nullable();
            $table->text('message')->nullable();
            $table->string('signature')->nullable();
            $table->date('date_affichage')->nullable();
            $table->date('date_suppression')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

        // Table pivot pour lier un fichier à plusieurs classes
        Schema::create('classe_fichier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fichier_id')->constrained('fichiers')->onDelete('cascade');
            $table->foreignId('classe_id')->constrained('classes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classe_fichier');
        Schema::dropIfExists('fichiers');
    }
}
