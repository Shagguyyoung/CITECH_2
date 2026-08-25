<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('score_categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('test_passage_id')->constrained()->cascadeOnDelete();
            $table->foreignId('categorie_id')->constrained()->cascadeOnDelete();

            $table->decimal('score_obtenu', 6, 2);
            $table->decimal('score_max', 6, 2);

            $table->timestamps();

            $table->unique(['test_passage_id', 'categorie_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_categories');
    }
};

