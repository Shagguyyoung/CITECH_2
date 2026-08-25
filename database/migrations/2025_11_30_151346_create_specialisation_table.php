<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialisations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filiere_id')->constrained()->onDelete('cascade');
            $table->string('nom');
            $table->string('abreviation')->nullable();
            $table->integer('nb_promo')->default(0);
            $table->boolean('actif')->default(1);
            $table->timestamps();

            $table->unique(['filiere_id',  'nom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specialisations');
    }
};
