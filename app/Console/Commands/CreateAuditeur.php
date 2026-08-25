<?php

namespace App\Console\Commands;

use App\Models\Auditeur;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class CreateAuditeur extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auditeur:create
                            {--nom= : Le nom de famille de l\'auditeur}
                            {--prenoms= : Les prénoms de l\'auditeur}
                            {--mail= : L\'adresse email de l\'auditeur}
                            {--password= : Le mot de passe (min 8 caractères)}
                            {--genre= : Le genre (M, F, Autre)}
                            {--genre-dossier= : Le type de dossier (VAP, Direct)}
                            {--pays-residence= : Le pays de résidence}
                            {--contact= : Le numéro de téléphone}
                            {--whatsapp= : Le numéro WhatsApp}
                            {--centre= : Le centre de formation}
                            {--interactive : Mode interactif pour saisir les informations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un nouvel auditeur';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('===========================================');
        $this->info('  CRÉATION D\'UN NOUVEL AUDITEUR');
        $this->info('===========================================');
        $this->newLine();

        // Mode interactif ou options
        if ($this->option('interactive') || !$this->option('nom')) {
            $data = $this->askForData();
        } else {
            $data = $this->getOptionsData();
        }

        // Valider les données
        $validator = Validator::make($data, [
            'nom' => 'required|string|max:100',
            'prenoms' => 'required|string|max:150',
            'mail' => 'required|email|max:100|unique:auditeurs,mail',
            'mot_de_passe' => 'required|string|min:8',
            'genre' => 'required|in:M,F,Autre',
            'genre_dossier' => 'required|in:VAP,Direct',
            'pays_residence' => 'required|string|max:50',
        ], [
            'nom.required' => 'Le nom est requis',
            'prenoms.required' => 'Les prénoms sont requis',
            'mail.required' => 'L\'email est requis',
            'mail.email' => 'L\'email doit être valide',
            'mail.unique' => 'Cet email est déjà utilisé',
            'mot_de_passe.required' => 'Le mot de passe est requis',
            'mot_de_passe.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'genre.required' => 'Le genre est requis',
            'genre.in' => 'Le genre doit être M, F ou Autre',
            'genre_dossier.required' => 'Le type de dossier est requis',
            'genre_dossier.in' => 'Le type de dossier doit être VAP ou Direct',
            'pays_residence.required' => 'Le pays de résidence est requis',
        ]);

        if ($validator->fails()) {
            $this->error('Erreurs de validation:');
            foreach ($validator->errors()->all() as $error) {
                $this->error('  - ' . $error);
            }
            return Command::FAILURE;
        }

        try {
            // Générer UUID et matricule
            $uuid = Str::uuid()->toString();
            $matricule = 'AUD-' . time() . '-' . rand(1000, 9999);

            // Préparer les données
            $auditeurData = [
                'nom' => $data['nom'],
                'prenoms' => $data['prenoms'],
                'mail' => $data['mail'],
                'mot_de_passe' => Hash::make($data['mot_de_passe']),
                'genre' => $data['genre'],
                'genre_dossier' => $data['genre_dossier'],
                'pays_residence' => $data['pays_residence'],
                'uuid' => $uuid,
                'matricule' => $matricule,
                'contact_tel' => $data['contact_tel'] ?? null,
                'numero_whatsapp' => $data['numero_whatsapp'] ?? null,
                'centre' => $data['centre'] ?? null,
                'indicatif_pays' => $data['indicatif_pays'] ?? null,
                'ville_naissance' => $data['ville_naissance'] ?? null,
                'pays_naissance' => $data['pays_naissance'] ?? null,
                'ville_residence' => $data['ville_residence'] ?? null,
            ];

            // Créer l'auditeur
            $auditeur = Auditeur::create($auditeurData);

            $this->newLine();
            $this->info('✅ Auditeur créé avec succès!');
            $this->newLine();

            // Afficher les informations de l'auditeur créé
            $this->table(
                ['Champ', 'Valeur'],
                [
                    ['ID', $auditeur->id_auditeur],
                    ['Matricule', $matricule],
                    ['UUID', $uuid],
                    ['Nom complet', $data['nom'] . ' ' . $data['prenoms']],
                    ['Email', $data['mail']],
                    ['Genre', $data['genre']],
                    ['Type de dossier', $data['genre_dossier']],
                    ['Pays de résidence', $data['pays_residence']],
                    ['Contact', $data['contact_tel'] ?? 'N/A'],
                    ['WhatsApp', $data['numero_whatsapp'] ?? 'N/A'],
                    ['Centre', $data['centre'] ?? 'N/A'],
                ]
            );

            $this->newLine();
            $this->info('🔑 Identifiants de connexion:');
            $this->line('   Email: ' . $data['mail']);
            $this->line('   Mot de passe: ' . $data['mot_de_passe']);
            $this->newLine();

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la création de l\'auditeur:');
            $this->error('   ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Demander les données en mode interactif
     */
    protected function askForData(): array
    {
        $this->info('📝 Mode interactif - Veuillez renseigner les informations:');
        $this->newLine();

        return [
            'nom' => $this->ask('Nom de famille', null),
            'prenoms' => $this->ask('Prénoms', null),
            'mail' => $this->ask('Email', null),
            'mot_de_passe' => $this->secret('Mot de passe (min 8 caractères)'),
            'genre' => $this->choice('Genre', ['M', 'F', 'Autre'], 0),
            'genre_dossier' => $this->choice('Type de dossier', ['VAP', 'Direct'], 0),
            'pays_residence' => $this->ask('Pays de résidence', null),
            'contact_tel' => $this->ask('Téléphone (optionnel)', null),
            'numero_whatsapp' => $this->ask('WhatsApp (optionnel)', null),
            'centre' => $this->ask('Centre (optionnel)', null),
            'indicatif_pays' => $this->ask('Indicatif pays (ex: +225) (optionnel)', null),
            'ville_naissance' => $this->ask('Ville de naissance (optionnel)', null),
            'pays_naissance' => $this->ask('Pays de naissance (optionnel)', null),
            'ville_residence' => $this->ask('Ville de résidence (optionnel)', null),
        ];
    }

    /**
     * Récupérer les données depuis les options
     */
    protected function getOptionsData(): array
    {
        return [
            'nom' => $this->option('nom'),
            'prenoms' => $this->option('prenoms'),
            'mail' => $this->option('mail'),
            'mot_de_passe' => $this->option('password'),
            'genre' => $this->option('genre'),
            'genre_dossier' => $this->option('genre-dossier'),
            'pays_residence' => $this->option('pays-residence'),
            'contact_tel' => $this->option('contact'),
            'numero_whatsapp' => $this->option('whatsapp'),
            'centre' => $this->option('centre'),
            'indicatif_pays' => null,
            'ville_naissance' => null,
            'pays_naissance' => null,
            'ville_residence' => null,
        ];
    }
}
