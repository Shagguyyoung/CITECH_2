<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MarkExistingMigrations extends Command
{
    protected $signature = 'migrate:mark-existing {--dry-run}';
    protected $description = 'Marque comme exécutées les migrations create_* dont les tables existent déjà';

    public function handle()
    {
        $ran   = DB::table('migrations')->pluck('migration')->all();
        $batch = (DB::table('migrations')->max('batch') ?? 0) + 1;

        $files = glob(database_path('migrations/*.php'));
        sort($files);

        foreach ($files as $file) {
            $name = basename($file, '.php');
            if (in_array($name, $ran)) {
                continue;
            }

            if (!preg_match_all("/Schema::create\(\s*['\"]([^'\"]+)['\"]/", file_get_contents($file), $m)) {
                continue;
            }

            if (collect($m[1])->every(fn ($t) => Schema::hasTable($t))) {
                $this->info("Marquée : $name");
                if (!$this->option('dry-run')) {
                    DB::table('migrations')->insert(['migration' => $name, 'batch' => $batch]);
                }
            } else {
                $this->warn("À exécuter : $name (table manquante : " . implode(', ', $m[1]) . ")");
            }
        }
    }
}