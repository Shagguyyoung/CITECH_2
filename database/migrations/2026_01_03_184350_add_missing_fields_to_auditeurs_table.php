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
        Schema::table('auditeurs', function (Blueprint $table) {
            // Champs manquants pour le formulaire état civil
            $table->string('type_inscription', 50)->nullable()->after('centre');
            $table->string('centre_seminaire', 100)->nullable()->after('type_inscription');
            $table->string('nationalite', 100)->nullable()->after('pays_naissance');
            $table->text('adresse')->nullable()->after('ville_residence');
            $table->string('indicatif_whatsapp', 10)->nullable()->after('numero_whatsapp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auditeurs', function (Blueprint $table) {
            // Supprimer les champs ajoutés lors du rollback
            $table->dropColumn([
                'type_inscription',
                'centre_seminaire',
                'nationalite',
                'adresse',
                'indicatif_whatsapp'
            ]);
        });
    }
};
