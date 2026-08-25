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
        Schema::create('test_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained()->cascadeOnDelete();
            $table->foreignId('auditeur_id')
                  ->references('id_auditeur')
                  ->on('auditeurs')
                  ->cascadeOnDelete();

            $table->timestamp('date_invitation')->useCurrent();
            $table->timestamp('date_limite')->nullable(); // Date limite pour passer le test
            $table->enum('statut', ['invite', 'en_cours', 'termine', 'expire'])->default('invite');
            $table->text('message')->nullable(); // Message d'invitation personnalisé

            $table->timestamps();

            // Un auditeur ne peut avoir qu'une seule invitation par test
            $table->unique(['test_id', 'auditeur_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_invitations');
    }
};
