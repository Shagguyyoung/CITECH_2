<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reponse_auditeur', function (Blueprint $table) {
            $table->id();

            $table->foreignId('test_passage_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reponse_id')->nullable()->constrained()->cascadeOnDelete();

            $table->text('reponse_texte')->nullable(); // Pour les questions de type texte
            $table->decimal('score_obtenu', 5, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponse_auditeur');
    }
};

