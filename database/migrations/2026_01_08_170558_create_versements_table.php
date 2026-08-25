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
        Schema::create('versements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('auditeur_id');
            $table->enum('type_paiement', ['mobile_money', 'carte_bancaire', 'virement'])->default('mobile_money');
            $table->decimal('montant', 10, 2);

            // Champs spécifiques Mobile Money
            $table->enum('operateur', ['orange', 'mtn', 'moov', 'wave'])->nullable();
            $table->string('telephone', 20)->nullable();
            $table->string('reference_transaction')->nullable();

            // Champs spécifiques Virement Bancaire
            $table->string('bordereau')->nullable();
            $table->string('recu_path')->nullable();

            // Statut et suivi
            $table->enum('statut', ['en_attente', 'valide', 'refuse'])->default('en_attente');
            $table->timestamp('date_paiement')->useCurrent();
            $table->text('remarques')->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('auditeur_id')->references('id_auditeur')->on('auditeurs')->onDelete('cascade');

            // Index
            $table->index('auditeur_id');
            $table->index('statut');
            $table->index('type_paiement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('versements');
    }
};
