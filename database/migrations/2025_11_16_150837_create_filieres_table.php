<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFilieresTable extends Migration
{
    public function up()
    {
        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ecole_id')->constrained('ecoles')->onDelete('cascade');
            $table->string('nom');
            $table->string('abreviation', 20);
            $table->text('description')->nullable();
            $table->enum('niveau', ['Bachelor', 'Master', 'Doctorat']);
            $table->integer('nb_promo')->default(0);
            $table->boolean('actif')->default(1); // 0 = Non commencé, 1 = Commencé/Accepté

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('filieres');
    }
}
