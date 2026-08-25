<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('memoires', function (Blueprint $table) {
            $table->id();

            // 🔗 liaison avec filiere
            $table->unsignedBigInteger('filiere_id');

            $table->string('theme');
            $table->text('description')->nullable();
            $table->string('lien')->nullable();
            $table->string('annee')->nullable();

            $table->timestamps();

            // clé étrangère
            $table->foreign('filiere_id')
                ->references('id')
                ->on('filieres')
                ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('memoires');
    }
};
