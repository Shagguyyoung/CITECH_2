<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $tables = [
        'test_admi',
        'test_invitations',
        'test_passages',
        'versements',
        'user_role',
    ];

    /**
     * Rétablit l'AUTO_INCREMENT perdu sur la colonne id.
     */
    public function up(): void
    {
        if (!in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach ($this->tables as $table) {
            DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
        }
    }

    /**
     * Réparation : rien à annuler.
     */
    public function down(): void
    {
    }
};
