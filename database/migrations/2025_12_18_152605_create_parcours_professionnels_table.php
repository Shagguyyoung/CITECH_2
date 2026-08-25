<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('parcours_professionnels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('auditeur_id');

            $table->string('fonction_occupee');
            $table->string('nom_employeur');
            $table->string('adresse_employeur')->nullable();
            $table->string('email_employeur')->nullable();
            $table->string('indicatif_tel_bureau', 10)->nullable();
            $table->string('telephone_bureau', 30)->nullable();
            $table->unsignedInteger('annees_experience')->default(0);

            $table->timestamps();

            $table->foreign('auditeur_id')
                ->references('id_auditeur')
                ->on('auditeurs')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcours_professionnels');
    }
};

