<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();

            // 🔗 Lien vers l'échéancier
            $table->unsignedBigInteger('echeancier_id');

            // 🔗 Lien vers l'auditeur (optionnel mais cohérent)
            $table->unsignedBigInteger('auditeur_id');

            $table->decimal('montant', 10, 2);
            $table->dateTime('date_paiement')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->string('mode_paiement');
            $table->string('reference')->nullable();
            $table->string('img')->nullable();
            $table->string('type_versement')->nullable();
            $table->string('agence')->nullable();

            $table->unsignedTinyInteger('statut')->default(1);
            $table->timestamps();

            // 🔗 Foreign keys
            $table->foreign('echeancier_id')
                  ->references('id')
                  ->on('echeanciers')
                  ->onDelete('cascade');

            $table->foreign('auditeur_id')
                  ->references('id_auditeur')
                  ->on('auditeurs')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('paiements');
    }
};
