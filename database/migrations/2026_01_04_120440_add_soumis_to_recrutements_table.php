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
        Schema::table('recrutements', function (Blueprint $table) {
            $table->boolean('soumis')->default(0)->after('dossier');
            $table->timestamp('date_soumission')->nullable()->after('soumis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recrutements', function (Blueprint $table) {
            $table->dropColumn(['soumis', 'date_soumission']);
        });
    }
};
