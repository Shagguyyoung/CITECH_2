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
        Schema::create('images', function (Blueprint $table) {
            $table->id(); // id auto-increment
            $table->string('filename'); // nom du fichier enregistré
            $table->string('path'); // chemin complet sur le serveur
            $table->string('related_type', 50); // type de contenu lié (team, programme, article, etc.)
            $table->unsignedBigInteger('related_id'); // id de l'objet lié
            $table->string('alt_text')->nullable(); // texte alternatif
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
