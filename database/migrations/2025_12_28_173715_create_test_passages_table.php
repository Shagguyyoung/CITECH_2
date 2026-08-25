<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('test_passages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('test_id')->constrained()->cascadeOnDelete();
            $table->foreignId('auditeur_id')
                  ->references('id_auditeur')
                  ->on('auditeurs')
                  ->cascadeOnDelete();

            $table->timestamp('debut');
            $table->timestamp('fin')->nullable();

            $table->decimal('score_total', 6, 2)->default(0);
            $table->decimal('score_max', 6, 2)->default(0);
            $table->enum('statut', ['en_cours', 'termine', 'expire', 'abandonne'])
                  ->default('en_cours');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_passages');
    }
};

