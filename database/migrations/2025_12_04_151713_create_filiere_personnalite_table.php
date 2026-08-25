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
         Schema::create('filiere_personnalite', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('filiere_id');
        $table->unsignedBigInteger('personnalite_id');

        $table->foreign('filiere_id')->references('id')->on('filieres')->onDelete('cascade');
        $table->foreign('personnalite_id')->references('id')->on('personnalites')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filiere_personnalite');
    }
};
