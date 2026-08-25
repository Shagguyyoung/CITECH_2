<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Supprimer le cache des permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Liste des ressources principales
        $resources = [
            'users',
            'roles',
            'auditeurs',
            'admission',
            'mouvement',
            'recrutement',
            'test_admission',
            'versements',
            'report',
            'prospere',
            'promotions',
            'ecoles',
            'portail_interne',
            'portail_public',
            'personnalite',
            'fichiers',
            'reinscription',
            'abandon',
            'info_pedagogique',
            // Nouvelles permissions pour les éléments de la sidebar
            'dashboard',
            'evenements',
            'donnees',
            'site',
            'tests'
        ];

        // Actions standards
        $actions = ['create', 'view', 'edit', 'delete'];

        // Création des permissions
        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$resource}.{$action}",
                    'guard_name' => 'web'
                ]);
            }
        }

        // Permissions spécifiques supplémentaires
        $extraPermissions = [
            'accueil.view',
            'utilisateur.view',
            'auditeur.add.view',
            'fichier.upload.view',
            'fichier.list.view',
            'test.create.view',
            'test.answers.view',
            'school.management.view',
            'statistiques.view',
            'export.view',
            'sauvegarde.view'
        ];

        foreach ($extraPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        $this->command->info('Toutes les permissions ont été créées.');

        // Création des rôles
        $SDI = Role::firstOrCreate(['name' => 'SDI']); // Super Admin
        $SF  = Role::firstOrCreate(['name' => 'SF']);  // Rôle limité

        // SDI → toutes les permissions
        $SDI->givePermissionTo(Permission::all());

        // SF → permissions limitées
        $SF->givePermissionTo([
            // Dashboard
            'dashboard.view',
            'accueil.view',
            'users.view',
            'users.edit',
            'auditeurs.view',
            'auditeurs.edit',

            // Rôles
            'roles.view',
            'roles.edit',

            // Admission
            'admission.view',
            'admission.edit',

            // Recrutement
            'recrutement.view',
            'recrutement.edit',

            // Test d'admission
            'test_admission.view',
            'test_admission.edit',

            // Versements
            'versements.view',
            'versements.edit',

            // Report
            'report.view',

            // Prospère
            'prospere.view',

            // Mouvement
            'mouvement.view',

            // Promotions
            'promotions.view',
            'promotions.edit',

            // Écoles
            'ecoles.view',
            'ecoles.edit',

            // Portails
            'portail_interne.view',
            'portail_public.view',

            // Personnalités
            'personnalite.view',
            'personnalite.edit',

            // Fichiers
            'fichiers.view',
            'fichiers.edit',
            'fichier.upload.view',
            'fichier.list.view',

            // Réinscription
            'reinscription.view',
            'reinscription.edit',

            // Abandon
            'abandon.view',

            // Info pédagogique
            'info_pedagogique.view',
            'info_pedagogique.edit',

            // Données
            'donnees.view',

            // Événements
            'evenements.view',

            // Tests
            'tests.view',
            'test.create.view',
            'test.answers.view'
        ]);

        $this->command->info('Rôles SDI et SF créés et permissions assignées avec succès.');
    }
}
