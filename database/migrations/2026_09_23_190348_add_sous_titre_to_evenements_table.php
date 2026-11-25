<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('evenements', function (Blueprint $table) {
        if (!Schema::hasColumn('evenements', 'sous_titre')) {
            $table->string('sous_titre')->nullable()->after('nom_eve');
        }
    });
}

public function down()
{
    Schema::table('evenements', function (Blueprint $table) {
        if (Schema::hasColumn('evenements', 'sous_titre')) {
            $table->dropColumn('sous_titre');
        }
    });
}
};
