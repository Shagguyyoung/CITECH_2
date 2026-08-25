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
            // Ajouter le champ centre_regional après pays_naissance
            $table->string('centre_regional', 100)->nullable()->after('pays_naissance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auditeurs', function (Blueprint $table) {
            // Supprimer le champ centre_regional lors du rollback
            $table->dropColumn('centre_regional');
        });
    }
};
