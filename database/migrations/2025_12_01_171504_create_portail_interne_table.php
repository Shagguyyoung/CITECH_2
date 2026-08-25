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
        Schema::create('portail_interne', function (Blueprint $table) {
            $table->id();

            // Relation avec la classe
            $table->foreignId('filiere_id')->constrained('filieres')->cascadeOnDelete();



            // Textes descriptifs
            $table->text('presentation')->nullable();
            $table->text('programme')->nullable();
            $table->text('modalite')->nullable();
            $table->text('equipe')->nullable();


            // Médias
            $table->string('image_path')->nullable();
            $table->string('video_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portail_interne');
    }
};
