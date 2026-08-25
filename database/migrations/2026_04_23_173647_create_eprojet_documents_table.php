<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('eprojet_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('eprojet_id')
                ->constrained('eprojets')
                ->onDelete('cascade');

            $table->string('chemin_fichier');
            $table->string('nom_original');
            $table->string('type_fichier'); // pdf, doc, docx, jpg, png, zip, etc.
            $table->unsignedBigInteger('taille'); // taille en octets
            $table->string('description')->nullable();

            $table->timestamps();

            $table->index('type_fichier');
        });
    }

    public function down(): void {
        Schema::dropIfExists('eprojet_documents');
    }
};
