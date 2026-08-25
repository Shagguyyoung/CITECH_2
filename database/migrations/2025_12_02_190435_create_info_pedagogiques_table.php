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
        Schema::create('info_pedagogiques', function (Blueprint $table) {
            $table->id();

            // Relation avec la classe
            $table->foreignId('classe_id')
                  ->constrained('classes') // Assurez-vous que la table s'appelle bien 'classes'
                  ->cascadeOnDelete();

            // Dates Niveau 1
            $table->date('limite_candidature')->nullable();
            $table->date('limite_admission')->nullable();
            $table->date('rentree_pedagogique')->nullable();


            $table->text('extranet')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('info_pedagogiques');
    }
};
