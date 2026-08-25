<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portail_public', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ecole_id')->constrained('ecoles')->onDelete('cascade'); // lien avec la table écoles
            $table->string('lien_youtube')->nullable(); // URL de la vidéo YouTube
            $table->text('texte_descriptif')->nullable(); // texte de présentation
            $table->text('texte_defilant')->nullable(); // texte défilant
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portail_public');
    }
};
