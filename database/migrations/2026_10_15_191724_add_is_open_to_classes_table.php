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
    Schema::table('classes', function (Blueprint $table) {
        $table->boolean('is_open')->default(true)->after('numero_classe');
    });
}

public function down()
{
    Schema::table('classes', function (Blueprint $table) {
        $table->dropColumn('is_open');
    });
}
};
