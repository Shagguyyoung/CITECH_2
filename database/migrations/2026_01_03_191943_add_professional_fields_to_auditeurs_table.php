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
            // Champs pour les informations professionnelles actuelles
            $table->string('nom_employeur', 255)->nullable()->after('indicatif_whatsapp');
            $table->string('fonction', 255)->nullable()->after('nom_employeur');
            $table->text('adresse_employeur')->nullable()->after('fonction');
            $table->string('email_employeur', 255)->nullable()->after('adresse_employeur');
            $table->string('indicatif_bureau', 10)->nullable()->after('email_employeur');
            $table->string('tel_bureau', 20)->nullable()->after('indicatif_bureau');
            $table->integer('annees_experience')->nullable()->after('tel_bureau');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auditeurs', function (Blueprint $table) {
            $table->dropColumn([
                'nom_employeur',
                'fonction',
                'adresse_employeur',
                'email_employeur',
                'indicatif_bureau',
                'tel_bureau',
                'annees_experience'
            ]);
        });
    }
};
