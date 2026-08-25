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
           Schema::create('ecole_personnalite', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('ecole_id');
        $table->unsignedBigInteger('personnalite_id');

        $table->foreign('ecole_id')->references('id')->on('ecoles')->onDelete('cascade');
        $table->foreign('personnalite_id')->references('id')->on('personnalites')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ecole_personnalite');
    }
};
