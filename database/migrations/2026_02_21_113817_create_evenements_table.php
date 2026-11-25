<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->string('nom_eve', 255);
            $table->string('contact', 255);
            $table->string('adresse', 255);
            $table->date('date');
            $table->string('lieu', 255);
            $table->string('lien_1', 255);
            $table->string('lien_2', 255);
            $table->string('lien_3', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
