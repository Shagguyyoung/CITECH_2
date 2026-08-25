<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('auditeur_id');

            $table->string('formation_certificat');
            $table->string('institution_delivrante');
            $table->year('annee');
            $table->string('image')->nullable();

            $table->timestamps();

            $table->foreign('auditeur_id')
                ->references('id_auditeur')
                ->on('auditeurs')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};

