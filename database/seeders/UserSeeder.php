<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création de l'utilisateur SDI (Super Admin)
        $sdi = User::create([
            'nom' => 'Babo',
            'prenom' => 'Josué',
            'telephone' => '0102030405',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'statut' => 'actif',
            'remember_token' => Str::random(10),
        ]);

        $sdi->assignRole('SDI'); // assignation du rôle SDI

        
    }
}
