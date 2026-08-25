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
            $table->text('lettre_motivation')->nullable();
            $table->boolean('validation_candidature')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auditeurs', function (Blueprint $table) {
            $table->dropColumn(['lettre_motivation', 'validation_candidature']);
        });
    }
};
