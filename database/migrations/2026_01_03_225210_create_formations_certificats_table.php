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
        Schema::create('formations_certificats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('auditeur_id');
            $table->string('diplome');
            $table->string('institution');
            $table->string('annee_obtention');
            $table->string('attestation')->nullable();
            $table->timestamps();

            $table->foreign('auditeur_id')
                ->references('id_auditeur')
                ->on('auditeurs')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations_certificats');
    }
};
