<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('memoire_auditeur', function (Blueprint $table) {
            $table->id();

            $table->foreignId('memoire_id')
                ->constrained('memoires')
                ->onDelete('cascade');

            $table->unsignedBigInteger('auditeur_id');

            $table->foreign('auditeur_id')
                ->references('id_auditeur')
                ->on('auditeurs')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('memoire_auditeur');
    }
};
