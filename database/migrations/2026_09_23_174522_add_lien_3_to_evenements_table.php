<?php

// database/migrations/2026_09_23_174522_add_lien_3_to_evenements_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('evenements', 'lien_3')) {
            Schema::table('evenements', function (Blueprint $table) {
                $table->string('lien_3')->nullable()->after('lien_2');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('evenements', 'lien_3')) {
            Schema::table('evenements', function (Blueprint $table) {
                $table->dropColumn('lien_3');
            });
        }
    }
};