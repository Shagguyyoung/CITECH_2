<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('eprojet_auditeur', function (Blueprint $table) {
            $table->id();

            $table->foreignId('eprojet_id')
                ->constrained('eprojets')
                ->onDelete('cascade');

            $table->unsignedBigInteger('auditeur_id');

            $table->foreign('auditeur_id')
                ->references('id_auditeur')
                ->on('auditeurs')
                ->onDelete('cascade');

            $table->timestamps();

            // Éviter les doublons
            $table->unique(['eprojet_id', 'auditeur_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('eprojet_auditeur');
    }
};
