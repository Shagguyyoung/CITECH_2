<?php
namespace App\Http\Controllers;
use App\Models\Auditeur;
use App\Models\Classe;
use App\Mail\TestAdmissionMail;
use App\Mail\AdmissionFavorableMail;
use App\Models\Recrutement;
use Illuminate\Http\Request;
use App\Models\TestAdmi;
use App\Models\Admission;
use App\Models\TestPassage;
use App\Models\Test;
use App\Models\Ecole;
use App\Models\Role;
use App\Models\Filiere;
use App\Models\Promotion;
use App\Models\Permission;
use App\Models\TestInvitation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Mail\AdmissionRepechageMail;
use Illuminate\Support\Facades\Schema;
use App\Models\MatriculeRotation;
use App\Models\Echeancier;
use App\Models\Echeance;
use Illuminate\Support\Str;
use App\Models\Fichier;
use App\Models\PortailPublic;
use App\Models\Specialisation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PortailInterne;
use Illuminate\Support\Facades\Storage;
use App\Models\InfoPedagogique;
use App\Models\ParcoursProfessionnel;
use App\Models\Personnalite;
use App\Models\Image;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Evenement;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Participant;
use App\Models\Categorie;
use App\Models\Question;
use App\Models\Reponse;
use App\Models\ReponseAuditeur;
use App\Models\ScoreCategorie;
use App\Models\Versement;
use App\Models\ActivityLog;
use App\Models\Memoire;
use App\Models\Eprojet;
use App\Models\EprojetDocument;
class dashboardController extends Controller
{
###################
public function Accueil(Request $request)
{
    $user = Auth::user();
    $userRole = $user->roles->first();
    // Récupérer l'ID de l'école depuis la requête, la session ou l'utilisateur
    $ecoleId = $request->query('ecole', session('ecole_id', $user->ecole_id));
    // Sauvegarder dans la session pour les requêtes suivantes
    if ($request->has('ecole')) {
        session(['ecole_id' => $ecoleId]);
    }
    $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
    // Récupérer l'intervalle de temps depuis la requête (défaut: mois)
    $interval = $request->query('interval', 'mois');
    $dateDebut = $this->getDateDebutInterval($interval);
    // Initialiser les variables
    $chartData = [];
    $tableData = [];
    $stats = [];
    $classes = [];
    $activities = null;
    $vue = 'default';
    // Récupérer uniquement les classes OUVERTES de promotions OUVERTES pour l'école sélectionnée
    // ➕ AJOUT 1 : chargement de la relation promotion + filtre is_open
    $classesQuery = Classe::with(['filiere', 'promotion'])
        ->where('is_open', true)
        ->whereHas('promotion', function ($q) {
            $q->where('is_open', true);
        });
    if ($ecoleId) {
        $classesQuery->whereHas('filiere', function ($q) use ($ecoleId) {
            $q->where('ecole_id', $ecoleId);
        });
    }
    $classes = $classesQuery->orderBy('nom')->get();
    // ➕ AJOUT 2 : classes regroupées par promotion (ouvertes d'abord, puis les plus récentes)
    $promotionsGroupes = $classes
        ->filter(fn($c) => $c->promotion)
        ->groupBy('promotion_id')
        ->map(fn($items) => [
            'promotion' => $items->first()->promotion,
            'classes'   => $items->sortBy('nom')->values(),
        ])
        ->sort(function ($a, $b) {
            return [(int) $b['promotion']->is_open, (string) $b['promotion']->annee_debut]
               <=> [(int) $a['promotion']->is_open, (string) $a['promotion']->annee_debut];
        })
        ->values();
    // Adapter l'affichage selon le rôle
    if ($userRole) {
        switch ($userRole->name) {
            case 'RAC':
                $resultats = $this->getDataForRAC($ecoleId, $dateDebut, $request, $classes);
                $chartData = $resultats['chartData'];
                $tableData = $resultats['tableData'];
                $stats = $resultats['stats'];
                $vue = 'rac';
                break;
            case 'SAFI':
                $resultats = $this->getDataForSAFI($ecoleId, $dateDebut, $request, $classes);
                $chartData = $resultats['chartData'];
                $tableData = $resultats['tableData'];
                $stats = $resultats['stats'];
                $vue = 'safi';
                break;
            case 'SDI':
                $resultatsRAC = $this->getDataForRAC($ecoleId, $dateDebut, $request, $classes);
                $resultatsSAFI = $this->getDataForSAFI($ecoleId, $dateDebut, $request, $classes);
                $chartData = $resultatsRAC['chartData'];
                $tableData = [
                    'preinscrits' => $resultatsRAC['tableData'],
                    'versements' => $resultatsSAFI['tableData']
                ];
                $stats = [
                    'preinscrits' => $resultatsRAC['stats'],
                    'versements' => $resultatsSAFI['stats']
                ];
                // Récupération des activités avec pagination 10 par page
                $activities = $this->getActivities($request);
                $vue = 'sdi';
                break;
            default:
                $vue = 'default';
                break;
        }
    }
    // Récupérer toutes les écoles pour le filtre
    $ecoles = Ecole::select('id', 'abreviation', 'nom')
        ->orderBy('abreviation')
        ->get();
    return view('dashboard.pages.index', compact(
        'userRole',
        'chartData',
        'tableData',
        'stats',
        'classes',
        'vue',
        'interval',
        'ecoles',
        'ecoleId',
        'ecoleChoisie',
        'activities',
        'promotionsGroupes' // ➕ AJOUT 3
    ));
}
public function profil()
{
    return view('dashboard/pages/profil');
}
public function updatePassword(Request $request)
{
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);
    $user = Auth::user();
    // ⚠️ MOT DE PASSE EN CLAIR (RISQUÉ)
    $user->password_confirm = $request->password;
    // 🔐 PASSWORD HASHÉ
    $user->password = Hash::make($request->password);
    // 🔥 compteur changement password
    $user->password_changed_count =
        ($user->password_changed_count ?? 0) + 1;
    $user->password_changed_at = now();
    $user->save();
    // 🔥 SUPPRIMER TOUTES LES SESSIONS DE CE USER
    DB::table('sessions')
        ->where('user_id', $user->id)
        ->delete();
    // 🔥 LOGOUT PROPRE
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()
        ->route('login')
        ->with('success', 'Mot de passe modifié. Veuillez vous reconnecter.');
}
    /**
     * Récupérer les activités avec filtres et pagination
     */
    private function getActivities(Request $request)
    {
        $query = ActivityLog::query();
        // Filtre de recherche textuelle
        if ($request->search_activity) {
            $query->where(function($q) use ($request) {
                $q->where('user_name', 'like', '%' . $request->search_activity . '%')
                  ->orWhere('description', 'like', '%' . $request->search_activity . '%')
                  ->orWhere('table_name', 'like', '%' . $request->search_activity . '%')
                  ->orWhere('ip_address', 'like', '%' . $request->search_activity . '%')
                  ->orWhere('role', 'like', '%' . $request->search_activity . '%')
                  ->orWhere('action', 'like', '%' . $request->search_activity . '%');
            });
        }
        // Filtre par action spécifique
        if ($request->action_activity) {
            $query->where('action', $request->action_activity);
        }
        // Filtre par rôle spécifique
        if ($request->role_activity) {
            $query->where('role', $request->role_activity);
        }
        // Filtre par date si nécessaire
        if ($request->date_debut_activity) {
            $query->whereDate('created_at', '>=', $request->date_debut_activity);
        }
        if ($request->date_fin_activity) {
            $query->whereDate('created_at', '<=', $request->date_fin_activity);
        }
        // Pagination 10 par page avec conservation des filtres
        return $query->latest()->paginate(10)->withQueryString();
    }
    /**
     * Données pour le rôle RAC (Préinscrits par classe)
     */
    private function getDataForRAC($ecoleId, $dateDebut, Request $request, $allClasses)
    {
        $search = $request->query('search_rac', $request->query('search'));
        $classeId = $request->query('classe_id_rac', $request->query('classe_id'));
        // Filtrer les classes par école si sélectionnée
        $classes = $allClasses;
        if ($classeId) {
            $classes = $classes->where('id', $classeId);
        }
        // Compter les préinscrits pour chaque classe
        $labels = [];
        $data = [];
        foreach ($classes as $classe) {
            $count = Auditeur::whereHas('classes', function ($q) use ($classe) {
                    $q->where('classes.id', $classe->id);
                })
                ->where('auditeurs.created_at', '>=', $dateDebut)
                ->count();
            $labels[] = $classe->nom;
            $data[] = $count;
        }
        $chartData = [
            'labels' => $labels,
            'data' => $data,
            'backgroundColor' => $this->generateColors(count($classes))
        ];
        // Récupérer les préinscrits récents pour le tableau
        $auditeursQuery = Auditeur::with(['classes.filiere.ecole'])
            ->where('auditeurs.created_at', '>=', $dateDebut);
        if ($ecoleId) {
            $auditeursQuery->whereHas('classes.filiere', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });
        }
        if ($classeId) {
            $auditeursQuery->whereHas('classes', function ($q) use ($classeId) {
                $q->where('classes.id', $classeId);
            });
        }
        if ($search) {
            $auditeursQuery->where(function ($q) use ($search) {
                $q->where('auditeurs.nom', 'like', "%{$search}%")
                  ->orWhere('auditeurs.prenoms', 'like', "%{$search}%")
                  ->orWhere('auditeurs.Matricule', 'like', "%{$search}%")
                  ->orWhere('auditeurs.mail', 'like', "%{$search}%");
            });
        }
        $auditeurs = $auditeursQuery->orderBy('auditeurs.created_at', 'desc')
            ->paginate(10)
            ->withQueryString();
        // Statistiques globales
        $totalPreinscrits = Auditeur::when($ecoleId, function ($q) use ($ecoleId) {
                $q->whereHas('classes.filiere', function ($sq) use ($ecoleId) {
                    $sq->where('ecole_id', $ecoleId);
                });
            })
            ->where('auditeurs.created_at', '>=', $dateDebut)
            ->count();
        $stats = [
            'total_preinscrits' => $totalPreinscrits,
            'total_classes' => $classes->count(),
            'moyenne_par_classe' => $classes->count() > 0 ? round(array_sum($data) / $classes->count(), 2) : 0,
            'classe_max' => !empty($labels) && !empty($data) ? $labels[array_search(max($data), $data)] ?? 'Aucune' : 'Aucune',
            'max_inscrits' => !empty($data) ? max($data) : 0
        ];
        return [
            'chartData' => $chartData,
            'tableData' => $auditeurs,
            'stats' => $stats
        ];
    }
    /**
     * Données pour le rôle SAFI (Retards de paiement et versements en attente)
     */
    private function getDataForSAFI($ecoleId, $dateDebut, Request $request, $allClasses)
{
    $search = $request->query('search_safi', $request->query('search'));
    $classeId = $request->query('classe_id_safi', $request->query('classe_id'));
    // Filtrer les classes
    $classes = $allClasses;
    if ($classeId) {
        $classes = $classes->where('id', $classeId);
    }
    // ========== OPTIMISATION : on calcule tout en peu de requêtes ==========
    // 1. Récupérer tous les auditeurs concernés (une seule fois)
    $auditeursQuery = Auditeur::query();
    if ($ecoleId) {
        $auditeursQuery->whereHas('classes.filiere', function ($q) use ($ecoleId) {
            $q->where('ecole_id', $ecoleId);
        });
    }
    if ($classeId) {
        $auditeursQuery->whereHas('classes', function ($q) use ($classeId) {
            $q->where('classes.id', $classeId);
        });
    }
    $auditeurs = $auditeursQuery->with('classes')->get();
    $auditeurIds = $auditeurs->pluck('id_auditeur')->toArray();
    // 2. Récupérer tous les échéanciers d’un coup
    $echeanciers = Echeancier::whereIn('auditeur_id', $auditeurIds)
        ->whereNotIn('Etat', [1, 2])
        ->get()
        ->keyBy('auditeur_id');
    // 3. Récupérer toutes les échéances échues d’un coup
    $echeancierIds = $echeanciers->pluck('id')->toArray();
    $echeancesEchues = Echeance::whereIn('echeancier_id', $echeancierIds)
        ->where('date_echeance', '<=', now())
        ->get()
        ->groupBy('echeancier_id');
    // 4. Récupérer tous les versements validés d’un coup
    $versementsValides = Versement::whereIn('auditeur_id', $auditeurIds)
        ->where('statut', 'valide')
        ->selectRaw('auditeur_id, SUM(montant) as total_paye')
        ->groupBy('auditeur_id')
        ->pluck('total_paye', 'auditeur_id');
    // 5. Calculer le statut pour chaque auditeur (en mémoire, très rapide)
    $auditeursEnRetard = [];
    $retardsParClasse = [];
    foreach ($auditeurs as $auditeur) {
        $echeancier = $echeanciers->get($auditeur->id_auditeur);
        if (!$echeancier) {
            continue; // pas d’échéancier → considéré à jour
        }
        $totalAttendu = $echeancesEchues->get($echeancier->id, collect())->sum('montant_attendu');
        $totalPaye = $versementsValides->get($auditeur->id_auditeur, 0);
        if ($totalPaye < $totalAttendu) {
            // Il est en retard
            $auditeursEnRetard[] = $auditeur->id_auditeur;
            // Compter par classe
            foreach ($auditeur->classes as $classe) {
                if (!$classeId || $classe->id == $classeId) {
                    $retardsParClasse[$classe->id] = ($retardsParClasse[$classe->id] ?? 0) + 1;
                }
            }
        }
    }
    // 6. Préparer les données du graphique
    $labels = [];
    $data = [];
    foreach ($classes as $classe) {
        $labels[] = $classe->nom;
        $data[] = $retardsParClasse[$classe->id] ?? 0;
    }
    $chartData = [
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => $this->generateColors(count($classes), 'warning')
    ];
    // ========== Tableau des versements en attente (inchangé) ==========
    $versementsQuery = Versement::with(['auditeur' => function ($q) {
            $q->with('classes.filiere.ecole');
        }])
        ->where('versements.statut', 'en_attente')
        ->where('versements.created_at', '>=', $dateDebut);
    if ($ecoleId) {
        $versementsQuery->whereHas('auditeur.classes.filiere', function ($q) use ($ecoleId) {
            $q->where('ecole_id', $ecoleId);
        });
    }
    if ($classeId) {
        $versementsQuery->whereHas('auditeur.classes', function ($q) use ($classeId) {
            $q->where('classes.id', $classeId);
        });
    }
    if ($search) {
        $versementsQuery->whereHas('auditeur', function ($q) use ($search) {
            $q->where('auditeurs.nom', 'like', "%{$search}%")
              ->orWhere('auditeurs.prenoms', 'like', "%{$search}%")
              ->orWhere('auditeurs.Matricule', 'like', "%{$search}%");
        });
    }
    $versements = $versementsQuery->orderBy('versements.created_at', 'desc')
        ->paginate(10)
        ->withQueryString();
    // ========== Statistiques ==========
    $stats = [
        'total_retards' => count($auditeursEnRetard),
        'total_versements_attente' => Versement::when($ecoleId, function ($q) use ($ecoleId) {
                $q->whereHas('auditeur.classes.filiere', function ($sq) use ($ecoleId) {
                    $sq->where('ecole_id', $ecoleId);
                });
            })
            ->where('versements.statut', 'en_attente')
            ->where('versements.created_at', '>=', $dateDebut)
            ->count(),
        'montant_total_attente' => Versement::when($ecoleId, function ($q) use ($ecoleId) {
                $q->whereHas('auditeur.classes.filiere', function ($sq) use ($ecoleId) {
                    $sq->where('ecole_id', $ecoleId);
                });
            })
            ->where('versements.statut', 'en_attente')
            ->where('versements.created_at', '>=', $dateDebut)
            ->sum('montant'),
        'classe_plus_retard' => !empty($labels) && !empty($data) ? $labels[array_search(max($data), $data)] ?? 'Aucune' : 'Aucune',
    ];
    return [
        'chartData' => $chartData,
        'tableData' => $versements,
        'stats' => $stats
    ];
}
    /**
     * Calculer le statut de paiement d'un auditeur
     * (À adapter selon votre logique métier existante)
     */
    /**
     * Résoudre la classe ouverte à utiliser pour une inscription.
     * Si $classeId pointe vers une classe fermée (ou promo fermée),
     * on bascule automatiquement vers la classe ouverte de la même filière
     * (même numero_classe si possible).
     */
    private function resolveOpenClasseId($classeId)
    {
        $classe = Classe::with('promotion')->find($classeId);
        if (!$classe) {
            return $classeId;
        }
        // Déjà ouverte + promo ouverte → OK
        if ($classe->is_open && optional($classe->promotion)->is_open) {
            return (int) $classe->id;
        }
        // Chercher une classe ouverte équivalente (même filière, même numéro de classe)
        $openClasse = Classe::where('filiere_id', $classe->filiere_id)
            ->where('numero_classe', $classe->numero_classe)
            ->where('is_open', true)
            ->whereHas('promotion', function ($q) {
                $q->where('is_open', true);
            })
            ->orderByDesc('id')
            ->first();
        // Sinon n'importe quelle classe ouverte de la même filière
        if (!$openClasse) {
            $openClasse = Classe::where('filiere_id', $classe->filiere_id)
                ->where('is_open', true)
                ->whereHas('promotion', function ($q) {
                    $q->where('is_open', true);
                })
                ->orderByDesc('id')
                ->first();
        }
        return $openClasse ? (int) $openClasse->id : (int) $classe->id;
    }
    /**
     * Générer des couleurs pour le graphique
     */
    private function generateColors($count, $type = 'primary')
    {
        $colors = [];
        $primaryColors = [
            'rgba(179, 28, 121, 0.8)',
            'rgba(219, 68, 145, 0.8)',
            'rgba(142, 68, 173, 0.8)',
            'rgba(41, 128, 185, 0.8)',
            'rgba(39, 174, 96, 0.8)',
            'rgba(241, 196, 15, 0.8)',
            'rgba(230, 126, 34, 0.8)',
            'rgba(231, 76, 60, 0.8)',
        ];
        $warningColors = [
            'rgba(241, 196, 15, 0.8)',
            'rgba(243, 156, 18, 0.8)',
            'rgba(230, 126, 34, 0.8)',
            'rgba(231, 76, 60, 0.8)',
            'rgba(192, 57, 43, 0.8)',
        ];
        $selectedColors = $type === 'warning' ? $warningColors : $primaryColors;
        for ($i = 0; $i < $count; $i++) {
            $colors[] = $selectedColors[$i % count($selectedColors)];
        }
        return $colors;
    }
    /**
     * Calculer la date de début selon l'intervalle
     */
    private function getDateDebutInterval($interval)
    {
        $now = Carbon::now();
        switch ($interval) {
            case 'semaine':
                return $now->subWeek();
            case 'mois':
                return $now->subMonth();
            case 'trimestre':
                return $now->subMonths(3);
            case 'annee':
                return $now->subYear();
            default:
                return $now->subMonth();
        }
    }
#####################
    ############
    // GESTION DES AUDITEURS
    ############
    // Afficher le formulaire d'ajout d'auditeur et la liste
    public function addAuditeur()
    {
        $auditeurs = Auditeur::orderBy('created_at', 'desc')->paginate(15);
        $totalAuditeurs = Auditeur::count();
        return view('dashboard.pages.add_auditeur', compact('auditeurs', 'totalAuditeurs'));
    }
    // Créer un nouvel auditeur
    public function storeAuditeur(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Informations de base
            'nom' => 'required|string|max:100',
            'prenoms' => 'required|string|max:150',
            'mail' => 'required|email|max:100|unique:auditeurs,mail',
            'mot_de_passe' => 'required|string|min:8|confirmed',
            'genre' => 'required|in:M,F',
            'genre_dossier' => 'required|in:VAP,Direct',
            'Matricule' => 'nullable|string|unique:auditeurs,Matricule',
            'centre_seminaire' => 'required|string|max:100',
            // Naissance
            'date_naissance' => 'required|date|before:today',
            'ville_naissance' => 'required|string|max:50',
            'pays_naissance' => 'required|string|max:50',
            'nationalite' => 'required|string|max:100',
            // Résidence et Contact
            'pays_residence' => 'required|string|max:50',
            'ville_residence' => 'required|string|max:50',
            'adresse' => 'required|string',
            'indicatif_pays' => 'required|string|max:10',
            'contact_tel' => 'required|string|max:20',
            'indicatif_whatsapp' => 'nullable|string|max:10',
            'numero_whatsapp' => 'nullable|string|max:20',
            'centre' => 'nullable|string|max:100',
            // Documents
            'photo' => 'required|image|mimes:jpeg,jpg|max:1024',
            'extrait' => 'required|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'carte_nationalite' => 'required|file|mimes:pdf,jpeg,png,jpg|max:2048',
            // Parcours professionnel (optionnel)
            'nom_employeur' => 'nullable|string|max:255',
            'fonction' => 'nullable|string|max:255',
            'annees_experience' => 'nullable|integer',
            'adresse_employeur' => 'nullable|string',
            'email_employeur' => 'nullable|email|max:255',
            'indicatif_bureau' => 'nullable|string|max:10',
            'tel_bureau' => 'nullable|string|max:20',
            // Parcours universitaire (optionnel)
            'lettre_motivation' => 'nullable|string',
            'validation_candidature' => 'nullable|boolean',
        ], [
            'nom.required' => 'Le nom est requis',
            'prenoms.required' => 'Les prénoms sont requis',
            'mail.required' => 'L\'email est requis',
            'mail.email' => 'L\'email doit être valide',
            'mail.unique' => 'Cet email est déjà utilisé',
            'mot_de_passe.required' => 'Le mot de passe est requis',
            'mot_de_passe.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'mot_de_passe.confirmed' => 'Les mots de passe ne correspondent pas',
            'genre.required' => 'Le genre est requis',
            'genre_dossier.required' => 'Le type de dossier est requis',
            'centre_seminaire.required' => 'Le centre de séminaire est requis',
            'date_naissance.required' => 'La date de naissance est requise',
            'date_naissance.before' => 'La date de naissance doit être antérieure à aujourd\'hui',
            'ville_naissance.required' => 'La ville de naissance est requise',
            'pays_naissance.required' => 'Le pays de naissance est requis',
            'nationalite.required' => 'La nationalité est requise',
            'pays_residence.required' => 'Le pays de résidence est requis',
            'ville_residence.required' => 'La ville de résidence est requise',
            'adresse.required' => 'L\'adresse est requise',
            'indicatif_pays.required' => 'L\'indicatif téléphonique est requis',
            'contact_tel.required' => 'Le numéro de téléphone est requis',
            'photo.required' => 'La photo d\'identité est requise',
            'photo.mimes' => 'La photo doit être au format JPEG',
            'extrait.required' => 'L\'extrait de naissance est requis',
            'carte_nationalite.required' => 'La carte de nationalité est requise',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            // Générer un UUID unique
            $uuid = Str::uuid()->toString();
            // Générer un matricule si non fourni
            $matricule = $request->Matricule ?? 'AUD-' . time() . '-' . rand(1000, 9999);
            // Préparer les données de base
            $data = [
                'nom' => $request->nom,
                'prenoms' => $request->prenoms,
                'mail' => $request->mail,
                'mot_de_passe' => Hash::make($request->mot_de_passe),
                'genre' => $request->genre,
                'genre_dossier' => $request->genre_dossier,
                'uuid' => $uuid,
                'Matricule' => $matricule,
                'centre_seminaire' => $request->centre_seminaire,
                // Naissance
                'date_naissance' => $request->date_naissance,
                'ville_naissance' => $request->ville_naissance,
                'pays_naissance' => $request->pays_naissance,
                'nationalite' => $request->nationalite,
                // Résidence et Contact
                'pays_residence' => $request->pays_residence,
                'ville_residence' => $request->ville_residence,
                'adresse' => $request->adresse,
                'indicatif_pays' => $request->indicatif_pays,
                'contact_tel' => $request->contact_tel,
                'indicatif_whatsapp' => $request->indicatif_whatsapp,
                'numero_whatsapp' => $request->numero_whatsapp,
                'centre' => $request->centre,
                // Parcours universitaire
                'lettre_motivation' => $request->lettre_motivation,
                'validation_candidature' => $request->has('validation_candidature') ? 1 : 0,
            ];
            // Gérer l'upload de la photo
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $photoName = 'photo_' . time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $photoPath = public_path('uploads/auditeurs/photos');
                // Créer le dossier s'il n'existe pas
                if (!file_exists($photoPath)) {
                    mkdir($photoPath, 0777, true);
                }
                $photo->move($photoPath, $photoName);
                $data['photo'] = 'uploads/auditeurs/photos/' . $photoName;
            }
            // Gérer l'upload de l'extrait de naissance
            if ($request->hasFile('extrait')) {
                $extrait = $request->file('extrait');
                $extraitName = 'extrait_' . time() . '_' . uniqid() . '.' . $extrait->getClientOriginalExtension();
                $extraitPath = public_path('uploads/auditeurs/extraits');
                // Créer le dossier s'il n'existe pas
                if (!file_exists($extraitPath)) {
                    mkdir($extraitPath, 0777, true);
                }
                $extrait->move($extraitPath, $extraitName);
                $data['extrait'] = 'uploads/auditeurs/extraits/' . $extraitName;
            }
            // Gérer l'upload de la carte de nationalité
            if ($request->hasFile('carte_nationalite')) {
                $carte = $request->file('carte_nationalite');
                $carteName = 'carte_' . time() . '_' . uniqid() . '.' . $carte->getClientOriginalExtension();
                $cartePath = public_path('uploads/auditeurs/cartes');
                // Créer le dossier s'il n'existe pas
                if (!file_exists($cartePath)) {
                    mkdir($cartePath, 0777, true);
                }
                $carte->move($cartePath, $carteName);
                $data['carte_nationalite'] = 'uploads/auditeurs/cartes/' . $carteName;
            }
            // Créer l'auditeur
            $auditeur = Auditeur::create($data);
            // Créer le parcours professionnel si renseigné
            if ($request->filled('nom_employeur')) {
                ParcoursProfessionnel::create([
                    'auditeur_id' => $auditeur->id_auditeur,
                    'nom_employeur' => $request->nom_employeur,
                    'fonction' => $request->fonction,
                    'annees_experience' => $request->annees_experience,
                    'adresse_employeur' => $request->adresse_employeur,
                    'email_employeur' => $request->email_employeur,
                    'indicatif_bureau' => $request->indicatif_bureau,
                    'tel_bureau' => $request->tel_bureau,
                ]);
            }
            return redirect()->route('auditeur.add')
                ->with('success', 'Auditeur ajouté avec succès ! Matricule: ' . $matricule);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout de l\'auditeur: ' . $e->getMessage())
                ->withInput();
        }
    }
    // Supprimer un auditeur
    public function destroyAuditeur($id)
    {
        try {
            $auditeur = Auditeur::findOrFail($id);
            // Supprimer les fichiers associés
            if ($auditeur->photo && File::exists(public_path($auditeur->photo))) {
                File::delete(public_path($auditeur->photo));
            }
            if ($auditeur->extrait && File::exists(public_path($auditeur->extrait))) {
                File::delete(public_path($auditeur->extrait));
            }
            if ($auditeur->carte_nationalite && File::exists(public_path($auditeur->carte_nationalite))) {
                File::delete(public_path($auditeur->carte_nationalite));
            }
            $auditeur->delete();
            return redirect()->route('auditeur.add')
                ->with('success', 'Auditeur supprimé avec succès');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de l\'auditeur: ' . $e->getMessage());
        }
    }
    ############
 // Afficher la liste des utilisateurs
     // Afficher la liste des utilisateurs
public function Utilisateur()
{
    $users = User::with('roles')->orderBy('created_at', 'desc')->paginate(10);
    $roles = Role::all(); // Récupérer tous les rôles disponibles
    return view('dashboard.pages.user_list', compact('users', 'roles'));
}
// Créer un nouvel utilisateur
// Créer un nouvel utilisateur
public function storeuser(Request $request)
{
    $validator = Validator::make($request->all(), [
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'telephone' => 'required|string|max:20',
        'password' => 'required|string|min:6',
        'statut' => 'required|in:actif,inactif',
        'roles' => 'nullable|array',
        'roles.*' => 'exists:roles,id',
    ], [
        'nom.required' => 'Le nom est requis',
        'prenom.required' => 'Le prénom est requis',
        'email.required' => 'L\'email est requis',
        'email.email' => 'L\'email doit être valide',
        'email.unique' => 'Cet email est déjà utilisé',
        'telephone.required' => 'Le téléphone est requis',
        'password.required' => 'Le mot de passe est requis',
        'password.min' => 'Le mot de passe doit contenir au moins 6 caractères',
        'roles.*.exists' => 'Un ou plusieurs rôles sélectionnés sont invalides',
    ]);
    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }
    try {
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'statut' => $request->statut ?? 'actif',
        ]);
        // Attacher les rôles sélectionnés
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        }
        // ===== AJOUT ACTIVITY LOG =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Création utilisateur',
            'description' => "Création de l'utilisateur : {$request->prenom} {$request->nom}",
            'table_name' => 'users',
            'record_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->route('Utilisateur')
            ->with('success', 'Utilisateur ajouté avec succès');
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Erreur lors de l\'ajout de l\'utilisateur: ' . $e->getMessage())
            ->withInput();
    }
}
// Récupérer les données d'un utilisateur pour modification
public function edituser($id)
{
    try {
        $user = User::with('roles')->findOrFail($id);
        return response()->json([
            'id' => $user->id,
            'nom' => $user->nom,
            'prenom' => $user->prenom,
            'email' => $user->email,
            'telephone' => $user->telephone,
            'statut' => $user->statut ?? 'actif',
            'hashed_password' => $user->password,
            'roles' => $user->roles->pluck('id')->toArray() // IDs des rôles
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Utilisateur non trouvé'], 404);
    }
}
// Mettre à jour un utilisateur
public function updateuser(Request $request, $id)
{
    $user = User::findOrFail($id);
    $validator = Validator::make($request->all(), [
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'telephone' => 'required|string|max:20',
        'password' => 'nullable|string|min:6',
        'statut' => 'required|in:actif,inactif',
        'roles' => 'nullable|array',
        'roles.*' => 'exists:roles,id',
    ], [
        'nom.required' => 'Le nom est requis',
        'prenom.required' => 'Le prénom est requis',
        'email.required' => 'L\'email est requis',
        'email.email' => 'L\'email doit être valide',
        'email.unique' => 'Cet email est déjà utilisé',
        'telephone.required' => 'Le téléphone est requis',
        'password.min' => 'Le mot de passe doit contenir au moins 6 caractères',
        'roles.*.exists' => 'Un ou plusieurs rôles sélectionnés sont invalides',
    ]);
    if ($validator->fails()) {
        return redirect()->route('Utilisateur')
            ->withErrors($validator)
            ->with('error', 'Erreur de validation des données');
    }
    try {
        // Récupérer les anciennes valeurs pour le log
        $oldValues = [
            'nom' => $user->nom,
            'prenom' => $user->prenom,
            'email' => $user->email,
            'telephone' => $user->telephone,
            'statut' => $user->statut,
        ];
        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->email = $request->email;
        $user->telephone = $request->telephone;
        $user->statut = $request->statut;
        // Mettre à jour le mot de passe uniquement s'il est fourni
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        // Synchroniser les rôles
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        } else {
            $user->roles()->detach(); // Retirer tous les rôles si aucun n'est sélectionné
        }
        // ===== AJOUT ACTIVITY LOG =====
        $newValues = [
            'nom' => $user->nom,
            'prenom' => $user->prenom,
            'email' => $user->email,
            'telephone' => $user->telephone,
            'statut' => $user->statut,
        ];
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Modification utilisateur',
            'description' => "Modification de l'utilisateur : {$request->prenom} {$request->nom}",
            'table_name' => 'users',
            'record_id' => $user->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->route('Utilisateur')
            ->with('success', 'Utilisateur modifié avec succès');
    } catch (\Exception $e) {
        return redirect()->route('Utilisateur')
            ->with('error', 'Erreur lors de la modification de l\'utilisateur: ' . $e->getMessage());
    }
}
// Supprimer un utilisateur
public function destroyuser($id)
{
    try {
        $user = User::findOrFail($id);
        // ===== AJOUT ACTIVITY LOG (avant suppression) =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Suppression utilisateur',
            'description' => "Suppression de l'utilisateur : {$user->prenom} {$user->nom}",
            'table_name' => 'users',
            'record_id' => $user->id,
            'old_values' => $user->toArray(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'method' => 'DELETE',
            'url' => request()->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        // Détacher les rôles avant de supprimer
        $user->roles()->detach();
        $user->delete();
        return redirect()->route('Utilisateur')
            ->with('success', 'Utilisateur supprimé avec succès');
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Erreur lors de la suppression de l\'utilisateur: ' . $e->getMessage());
    }
}
    ###########
public function redirect_interne()
{
    // Charger écoles + filières seulement
    $ecoles = Ecole::with(['filieres'])->orderBy('nom')->get();
    return view('dashboard.pages.redirect_interne', compact('ecoles'));
}
##############
        public function indexrole()
    {
        $roles = Role::with(['permissions', 'users'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        $permissions = Permission::all();
        return view('dashboard.pages.gestionrole', compact('roles', 'permissions'));
    }
    /**
     * Enregistrer un nouveau rôle
     */
   /**
 * Créer un nouveau rôle
 */
public function storerole(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:roles,name',
        'guard_name' => 'required|string|max:255',
        'permissions' => 'nullable|array',
        'permissions.*' => 'exists:permissions,id'
    ], [
        'name.required' => 'Le nom du rôle est obligatoire',
        'name.unique' => 'Ce nom de rôle existe déjà',
        'guard_name.required' => 'Le guard name est obligatoire'
    ]);
    try {
        DB::beginTransaction();
        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => $validated['guard_name']
        ]);
        // Attacher les permissions si sélectionnées
        if (!empty($validated['permissions'])) {
            $role->permissions()->attach($validated['permissions']);
        }
        DB::commit();
        // ===== AJOUT ACTIVITY LOG =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Création rôle',
            'description' => "Création du rôle : {$validated['name']}",
            'table_name' => 'roles',
            'record_id' => $role->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->route('roles.index')
            ->with('success', 'Rôle créé avec succès !');
    } catch (\Exception $e) {
        DB::rollBack();
        // ===== AJOUT ACTIVITY LOG ERREUR =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Création rôle (erreur)',
            'description' => "Erreur lors de la création du rôle : " . $e->getMessage(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'error',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->back()
            ->with('error', 'Erreur lors de la création du rôle : ' . $e->getMessage())
            ->withInput();
    }
}
/**
 * Mettre à jour un rôle existant
 */
public function updaterole(Request $request, $id)
{
    $role = Role::findOrFail($id);
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:roles,name,' . $id,
        'guard_name' => 'required|string|max:255',
        'permissions' => 'nullable|array',
        'permissions.*' => 'exists:permissions,id'
    ], [
        'name.required' => 'Le nom du rôle est obligatoire',
        'name.unique' => 'Ce nom de rôle existe déjà',
        'guard_name.required' => 'Le guard name est obligatoire'
    ]);
    try {
        // Récupérer les anciennes valeurs pour le log
        $oldValues = [
            'name' => $role->name,
            'guard_name' => $role->guard_name,
            'permissions' => $role->permissions->pluck('name')->toArray()
        ];
        DB::beginTransaction();
        $role->update([
            'name' => $validated['name'],
            'guard_name' => $validated['guard_name']
        ]);
        // Synchroniser les permissions
        if (isset($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        } else {
            $role->permissions()->detach();
        }
        DB::commit();
        // ===== AJOUT ACTIVITY LOG =====
        $newPermissions = [];
        if (isset($validated['permissions'])) {
            $newPermissions = \App\Models\Permission::whereIn('id', $validated['permissions'])
                ->pluck('name')->toArray();
        }
        $newValues = [
            'name' => $role->name,
            'guard_name' => $role->guard_name,
            'permissions' => $newPermissions
        ];
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Modification rôle',
            'description' => "Modification du rôle : {$validated['name']}",
            'table_name' => 'roles',
            'record_id' => $role->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->route('roles.index')
            ->with('success', 'Rôle modifié avec succès !');
    } catch (\Exception $e) {
        DB::rollBack();
        // ===== AJOUT ACTIVITY LOG ERREUR =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Modification rôle (erreur)',
            'description' => "Erreur lors de la modification du rôle {$validated['name']} : " . $e->getMessage(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'error',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->back()
            ->with('error', 'Erreur lors de la modification du rôle : ' . $e->getMessage())
            ->withInput();
    }
}
/**
 * Supprimer un rôle
 */
public function destroyrole($id)
{
    try {
        $role = Role::findOrFail($id);
        // Vérifier si le rôle est utilisé par des utilisateurs
        $usersCount = $role->users()->count();
        if ($usersCount > 0) {
            // ===== AJOUT ACTIVITY LOG (tentative échouée) =====
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Suppression rôle (refusée)',
                'description' => "Tentative de suppression du rôle {$role->name} impossible : utilisé par $usersCount utilisateur(s)",
                'table_name' => 'roles',
                'record_id' => $role->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'method' => 'DELETE',
                'url' => request()->fullUrl(),
                'status' => 'error',
            ]);
            // ===== FIN AJOUT =====
            return redirect()->back()
                ->with('error', 'Impossible de supprimer ce rôle car il est assigné à ' . $usersCount . ' utilisateur(s).');
        }
        DB::beginTransaction();
        // Récupérer les infos pour le log avant suppression
        $roleName = $role->name;
        $roleId = $role->id;
        $permissions = $role->permissions->pluck('name')->toArray();
        $oldValues = [
            'name' => $role->name,
            'guard_name' => $role->guard_name,
            'permissions' => $permissions
        ];
        // Détacher toutes les permissions
        $role->permissions()->detach();
        // Supprimer le rôle
        $role->delete();
        DB::commit();
        // ===== AJOUT ACTIVITY LOG =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Suppression rôle',
            'description' => "Suppression du rôle : {$roleName}",
            'table_name' => 'roles',
            'record_id' => $roleId,
            'old_values' => $oldValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'method' => 'DELETE',
            'url' => request()->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->route('roles.index')
            ->with('success', 'Rôle supprimé avec succès !');
    } catch (\Exception $e) {
        DB::rollBack();
        // ===== AJOUT ACTIVITY LOG ERREUR =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Suppression rôle (erreur)',
            'description' => "Erreur lors de la suppression : " . $e->getMessage(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'method' => 'DELETE',
            'url' => request()->fullUrl(),
            'status' => 'error',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->back()
            ->with('error', 'Erreur lors de la suppression du rôle : ' . $e->getMessage());
    }
}
/**
 * Afficher les détails d'un rôle
 */
public function showrole($id)
{
    $role = Role::with(['permissions', 'users'])->findOrFail($id);
    // ===== AJOUT ACTIVITY LOG (consultation) =====
    ActivityLog::create([
        'user_id' => Auth::id(),
        'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
        'role' => Auth::user()->roles->pluck('name')->implode(', '),
        'action' => 'Consultation rôle',
        'description' => "Consultation des détails du rôle : {$role->name}",
        'table_name' => 'roles',
        'record_id' => $role->id,
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
        'method' => 'GET',
        'url' => request()->fullUrl(),
        'status' => 'success',
    ]);
    // ===== FIN AJOUT =====
    return view('dashboard.pages.roles.show', compact('role'));
}
/**
 * Récupérer les données d'un rôle pour modification (AJAX)
 */
public function editrole($id)
{
    try {
        $role = Role::findOrFail($id);
        $permissions = $role->permissions->pluck('id')->toArray();
        return response()->json([
            'success' => true,
            'role' => $role,
            'permissions' => $permissions
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Rôle non trouvé'
        ], 404);
    }
}
########
public function portail_interne($filiereId)
{
    $filiere = Filiere::with(['portailInterne', 'classes.promotion'])->findOrFail($filiereId);
    $portail = $filiere->portailInterne ?? new PortailInterne();
    return view('dashboard.pages.portail_interne', compact('filiere', 'portail'));
}
public function store_interne(Request $request)
{
    $request->validate([
        'filiere_id'   => 'required|exists:filieres,id',
        'image_path'   => 'nullable|image|max:2048',
        'video_url'    => 'nullable|url',
        'presentation' => 'nullable|string',
        'programme'    => 'nullable|string',
        'modalite'     => 'nullable|string',
        'equipe'       => 'nullable|string',
    ]);
    $data = $request->only(['filiere_id','presentation','programme','modalite','equipe']);
    if ($request->hasFile('image_path')) {
        $imageName = time().'_'.$request->image_path->getClientOriginalName();
        $data['image_path'] = $request->image_path->storeAs(
            "media/filiere/".$request->filiere_id,
            $imageName,
            'public'
        );
    }
    $data['video_url'] = $request->video_url;
    PortailInterne::create($data);
    return back()->with('success', 'Portail interne enregistré avec succès !');
}
public function update_interne(Request $request, $id)
{
    $portail = PortailInterne::findOrFail($id);
    $request->validate([
        'image_path' => 'nullable|image|max:2048',
        'video_url'  => 'nullable|url',
    ]);
    $data = $request->only(['presentation','programme','modalite','equipe']);
    if ($request->hasFile('image_path')) {
        if ($portail->image_path) {
            Storage::disk('public')->delete($portail->image_path);
        }
        $imageName = time().'_'.$request->image_path->getClientOriginalName();
        $data['image_path'] = $request->image_path->storeAs(
            "media/filiere/".$portail->filiere_id,
            $imageName,
            'public'
        );
    }
    $data['video_url'] = $request->video_url ?? $portail->video_url;
    $portail->update($data);
    return back()->with('success', 'Portail interne mis à jour avec succès !');
}
public function upload(Request $request)
{
    if($request->hasFile('upload')) {
        $file = $request->file('upload');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);
        $url = asset('uploads/' . $filename);
        return response()->json([
            "uploaded" => 1,
            "fileName" => $filename,
            "url" => $url
        ]);
    }
}
public function redirect_public(Request $request)
{
    $ecoles = Ecole::all();
    $query = PortailPublic::with('ecole');
    // Filtrer par école si un id est passé
    if ($request->has('ecole_id') && $request->ecole_id != '') {
        $query->where('ecole_id', $request->ecole_id);
    }
    $portails = $query->get();
    return view('dashboard/pages/redirect_public', compact('portails', 'ecoles'));
}
public function portail_public(Request $request)
{
    $ecoles = Ecole::all();
    $ecole_id = $request->ecole_id ?? null;
    $portail = $ecole_id ? PortailPublic::where('ecole_id', $ecole_id)->first() : null;
    $images = $ecole_id
        ? Image::where('related_type', 'Ecole')
               ->where('related_id', $ecole_id)
               ->get()
        : collect();
    return view('dashboard.pages.portail_public', compact('ecoles', 'portail', 'ecole_id', 'images'));
}
public function store_public(Request $request)
{
    $request->validate([
        'ecole_id' => 'required|exists:ecoles,id',
        'lien_youtube' => 'nullable|url',
        'texte_descriptif' => 'nullable|string',
        'texte_defilant' => 'nullable|string',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        'images_new.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
    ]);
    $ecole_id = $request->ecole_id;
    $portail = PortailPublic::updateOrCreate(
        ['ecole_id' => $ecole_id],
        [
            'lien_youtube' => $request->lien_youtube,
            'texte_descriptif' => $request->texte_descriptif,
            'texte_defilant' => $request->texte_defilant,
        ]
    );
    // Remplacer les images existantes
    if ($request->has('images')) {
        foreach ($request->file('images') as $id => $file) {
            if ($file) {
                $img = Image::find($id);
                if ($img) {
                    if (file_exists(public_path($img->path))) {
                        unlink(public_path($img->path));
                    }
                    $filename = $ecole_id . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('medias'), $filename);
                    $img->update([
                        'filename' => $filename,
                        'path' => 'medias/' . $filename,
                    ]);
                }
            }
        }
    }
    // Ajouter de nouvelles images
    if ($request->hasFile('images_new')) {
        foreach ($request->file('images_new') as $file) {
            $filename = $ecole_id . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('medias'), $filename);
            Image::create([
                'filename' => $filename,
                'path' => 'medias/' . $filename,
                'related_type' => 'Ecole',
                'related_id' => $ecole_id,
                'alt_text' => 'Image portail école ' . $ecole_id,
            ]);
        }
    }
    return redirect()->back()->with('success', 'Contenu et images enregistrés avec succès.');
}
public function deleteImage($id)
{
    $img = Image::findOrFail($id);
    if (file_exists(public_path($img->path))) {
        unlink(public_path($img->path));
    }
    $img->delete();
    return back()->with('success', 'Image supprimée avec succès.');
}
  public function details_portail_interne($classeId)
{
    $classe = Classe::with('InfoPedagogique')->findOrFail($classeId);
    $infoPedagogique = $classe->InfoPedagogique ?? new InfoPedagogique(['classe_id' => $classe->id]);
    return view('dashboard.pages.details_portail_interne', compact('classe', 'infoPedagogique'));
}
public function storeInfoPedagogique(Request $request)
{
    $request->validate([
        'classe_id' => 'required|exists:classes,id',
        'limite_candidature' => 'nullable|date',
        'limite_admission' => 'nullable|date',
        'rentree_pedagogique' => 'nullable|date',
        'extranet' => 'nullable|string',
    ]);
    InfoPedagogique::create($request->all());
    return back()->with('success', 'Informations pédagogiques enregistrées.');
}
public function updateInfoPedagogique(Request $request, InfoPedagogique $infoPedagogique)
{
    $request->validate([
        'limite_candidature' => 'nullable|date',
        'limite_admission' => 'nullable|date',
        'rentree_pedagogique' => 'nullable|date',
        'extranet' => 'nullable|string',
    ]);
    $infoPedagogique->update($request->all());
    return back()->with('success', 'Informations pédagogiques mises à jour.');
}
public function Admission(Request $request)
{
    $ecoleId        = $request->query('ecole');
    $search         = $request->query('search');
    $classeId       = $request->query('classe_id');
    $sortField      = $request->query('sort_field', 'nom');
    $sortDirection  = $request->query('sort_direction', 'asc');
    $period         = $request->query('period');         // week | month | trimestre
    $decisionFilter = $request->query('decision');       // '' | 0 | 1 | 2 | 3 | 4
    $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
    $ecoles       = Ecole::select('id', 'abreviation')->orderBy('abreviation')->get();
    // ── Créer les admissions manquantes ───────────────────────────────────────
    $testPassages = TestPassage::where('statut', 'termine')
        ->get()
        ->groupBy('auditeur_id');
    foreach ($testPassages as $auditeurId => $passages) {
        if (!Admission::where('auditeur_id', $auditeurId)->exists()) {
            Admission::create([
                'auditeur_id' => $auditeurId,
                'decision'    => 0,
                'centre'      => 1,
                'Dec_co'      => 0,
            ]);
        }
    }
    // ── Uniquement les classes OUVERTES de la promotion OUVERTE ───────────────
    // ── Classes ───────────────────────────────────────────────────────────────
$toutesLesClasses = Classe::with(['filiere', 'promotion'])->get();
$classesEcole = $ecoleChoisie
    ? $toutesLesClasses->filter(fn($c) => optional($c->filiere)->ecole_id === (int) $ecoleChoisie->id)
    : $toutesLesClasses;

// Classes ouvertes (utilisées pour le filtre par défaut de la requête)
$classesPromoOuverte = $classesEcole->filter(
    fn($c) => optional($c->promotion)->is_open == true && $c->is_open == true
);

// Pour le filtre Blade : TOUTES les classes (ouvertes + fermées)
$classes = $classesEcole->sortBy('nom')->values();
    // ── Requête principale ────────────────────────────────────────────────────
    $query = Admission::with([
        'auditeur' => function ($q) {
            $q->with([
                'classes.filiere.ecole',
                'recrutement',
                'parcours_professionnel',
                'experiences_professionnelles',
                'parcours_universitaires',
                'formations_certificats',
            ]);
        },
    ])->whereHas('auditeur.testPassages', function ($q) {
        $q->where('statut', 'termine');
    });
    // ── FILTRE : EXCLURE LES AUDITEURS DONT etape == 1 ────────────────────────
    $query->whereHas('auditeur', function ($q) {
        $q->where('etape', '!=', 1)
          ->orWhereNull('etape');
    });
    // ── Filtre : uniquement résultats publiés (Dec_co = 1 ou 2)
    //    OU decision = 1 (favorable) même si Dec_co non publié ─────────────────
    $query->where(function ($q) {
        $q->whereIn('Dec_co', [1, 2])
          ->orWhere('decision', 1);
    });
    // ── Filtre par école ───────────────────────────────────────────────────────
    if ($ecoleId) {
        $query->whereHas('auditeur.classes.filiere', function ($q) use ($ecoleId) {
            $q->where('ecole_id', $ecoleId);
        });
    }
   // ── Filtre par classe ─────────────────────────────────────────────────────
if (!$classeId) {
    // Par défaut : uniquement les classes de la promotion ouverte
    $classeIdsPromoOuverte = $classesPromoOuverte->pluck('id')->toArray();
    if (!empty($classeIdsPromoOuverte)) {
        $query->whereHas('auditeur.classes', function ($q) use ($classeIdsPromoOuverte) {
            $q->whereIn('classes.id', $classeIdsPromoOuverte);
        });
    } else {
        $query->whereRaw('1 = 0');
    }
} else {
    // Classe sélectionnée (ouverte OU fermée) → on l’autorise
    $query->whereHas('auditeur.classes', function ($q) use ($classeId) {
        $q->where('classes.id', $classeId);
    });
}
    // ── Filtre période (sur created_at de l'auditeur) ─────────────────────────
    if ($period) {
        $from = match ($period) {
            'week'      => now()->subWeek(),
            'month'     => now()->subMonth(),
            'trimestre' => now()->subMonths(3),
            default     => null,
        };
        if ($from) {
            $query->whereHas('auditeur', function ($q) use ($from) {
                $q->where('created_at', '>=', $from);
            });
        }
    }
    // ── Filtre par décision ────────────────────────────────────────────────────
    // Valeurs : '' = tous | 0 = aucune | 1 = favorable | 2 = abandon
    //           3 = repêchage | 4 = défavorable
    if ($decisionFilter !== null && $decisionFilter !== '') {
        $query->where('decision', (int) $decisionFilter);
    }
    // ── Filtre recherche texte ─────────────────────────────────────────────────
    if ($search) {
        $query->whereHas('auditeur', function ($q) use ($search) {
            $q->where('nom',          'like', "%{$search}%")
              ->orWhere('prenoms',    'like', "%{$search}%")
              ->orWhere('Matricule',  'like', "%{$search}%")
              ->orWhere('mail',       'like', "%{$search}%")
              ->orWhere('contact_tel','like', "%{$search}%");
        });
    }
    // ── Tri ────────────────────────────────────────────────────────────────────
    $auditeurSub = fn(string $col) => Auditeur::select($col)
        ->whereColumn('auditeurs.id_auditeur', 'admissions.auditeur_id');
    switch ($sortField) {
        case 'matricule': $query->orderBy($auditeurSub('Matricule'),        $sortDirection); break;
        case 'prenom':    $query->orderBy($auditeurSub('prenoms'),          $sortDirection); break;
        case 'telephone': $query->orderBy($auditeurSub('contact_tel'),      $sortDirection); break;
        case 'email':     $query->orderBy($auditeurSub('mail'),             $sortDirection); break;
        case 'acces':     $query->orderBy($auditeurSub('genre_dossier'),    $sortDirection); break;
        case 'centre':    $query->orderBy($auditeurSub('centre_seminaire'), $sortDirection); break;
        case 'date':      $query->orderBy('created_at',                     $sortDirection); break;
        case 'decision':  $query->orderBy('decision',                       $sortDirection); break;
        case 'score':
            $query->orderBy(
                TestPassage::select('score_total')
                    ->whereColumn('test_passages.auditeur_id', 'admissions.auditeur_id')
                    ->where('statut', 'termine')
                    ->latest()
                    ->limit(1),
                $sortDirection
            );
            break;
        default:
            $query->orderBy($auditeurSub('nom'), $sortDirection);
    }
    // ── Pagination ─────────────────────────────────────────────────────────────
    $perPage    = $classeId ? 10000 : 50;
    $admissions = $query->paginate($perPage)->withQueryString();
    // ── Enrichir avec le dernier test terminé ──────────────────────────────────
    $admissions->getCollection()->transform(function ($admission) {
        $dernierTest = $admission->auditeur->testPassages()
            ->where('statut', 'termine')
            ->latest()
            ->first();
        $admission->decCo           = $admission->Dec_co;
        $admission->test_scoreFinal = $dernierTest ? $dernierTest->score_final : 0;
        $admission->test_scoreMax   = $dernierTest ? $dernierTest->score_max   : 0;
        $admission->test_bonus      = $dernierTest ? $dernierTest->bonus       : 0;
        $admission->test_total      = $dernierTest ? $dernierTest->score_total : 0;
        $admission->test_percentage = ($dernierTest && $dernierTest->score_max > 0)
            ? round(($dernierTest->score_total / $dernierTest->score_max) * 100)
            : 0;
        $admission->test_date       = $dernierTest ? $dernierTest->fin : null;
        return $admission;
    });
    return view('dashboard.pages.admission', compact(
        'admissions',
        'classes',
        'ecoles',
        'ecoleId',
        'ecoleChoisie',
        'sortField',
        'sortDirection',
        'classeId',
        'period',
        'decisionFilter'
    ));
}
public function updateDecision(Request $request)
{
    $request->validate([
        'auditeur_id' => 'required|exists:auditeurs,id_auditeur',
        'decision' => 'required|integer|in:0,1,2,3,4',
        'centre_seminaire' => 'nullable|string|max:255'
    ]);
    // Récupérer l'auditeur pour les logs
    $auditeur = Auditeur::where('id_auditeur', $request->auditeur_id)->first();
    // Mise à jour du centre séminaire dans la table auditeurs
    $oldCentreSeminaire = $auditeur->centre_seminaire;
    if ($request->filled('centre_seminaire')) {
        Auditeur::where('id_auditeur', $request->auditeur_id)
            ->update(['centre_seminaire' => $request->centre_seminaire]);
        // ===== ACTIVITY LOG POUR CENTRE SÉMINAIRE =====
        if ($oldCentreSeminaire !== $request->centre_seminaire) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Mise à jour centre séminaire',
                'description' => "Modification du centre séminaire pour l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule}) : '{$oldCentreSeminaire}' → '{$request->centre_seminaire}'",
                'table_name' => 'auditeurs',
                'record_id' => $auditeur->id_auditeur,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'success',
            ]);
        }
    }
    // Gestion de l'admission
    $admission = Admission::firstOrCreate(
        ['auditeur_id' => $request->auditeur_id],
        ['decision' => 0, 'centre' => 1]
    );
    $oldDecision = $admission->decision;
    $newDecision = (int) $request->decision;
    // Labels des décisions pour les logs
    $decisionLabels = [
        0 => 'En attente',
        1 => 'Favorable',
        2 => 'Défavorable',
        3 => 'Repêchage',
        4 => 'Liste d\'attente'
    ];
    // Vérifier si la décision a changé
    if ($oldDecision !== $newDecision) {
        $admission->decision = $newDecision;
        $admission->save();
        // ===== ACTIVITY LOG POUR DÉCISION =====
        $oldLabel = $decisionLabels[$oldDecision] ?? $oldDecision;
        $newLabel = $decisionLabels[$newDecision] ?? $newDecision;
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Mise à jour décision admission',
            'description' => "Modification de la décision pour l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule}) : {$oldLabel} → {$newLabel}" .
                            ($request->filled('centre_seminaire') ? " - Centre séminaire: {$request->centre_seminaire}" : ""),
            'table_name' => 'admissions',
            'record_id' => $admission->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // Envoi des emails uniquement si la décision a changé
        if ($auditeur && $auditeur->mail) {
            try {
                if ($newDecision === 1) {
                    Mail::to($auditeur->mail)
                        ->cc([
                            'safi@caf-blearn.net',
                            'ismparis@caf-blearn.net',
                            'scolarite@caf-blearn.net'
                        ])
                        ->send(new AdmissionFavorableMail($auditeur));
                    // ===== ACTIVITY LOG POUR EMAIL FAVORABLE =====
                    ActivityLog::create([
                        'user_id' => Auth::id(),
                        'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                        'role' => Auth::user()->roles->pluck('name')->implode(', '),
                        'action' => 'Envoi email admission favorable',
                        'description' => "Email d'admission favorable envoyé à l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule})",
                        'table_name' => 'admissions',
                        'record_id' => $admission->id,
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'method' => $request->method(),
                        'url' => $request->fullUrl(),
                        'status' => 'success',
                    ]);
                }
                if ($newDecision === 3) {
                    Mail::to($auditeur->mail)
                        ->cc([
                            'safi@caf-blearn.net',
                            'ismparis@caf-blearn.net',
                            'scolarite@caf-blearn.net'
                        ])
                        ->send(new AdmissionRepechageMail($auditeur));
                    // ===== ACTIVITY LOG POUR EMAIL REPÊCHAGE =====
                    ActivityLog::create([
                        'user_id' => Auth::id(),
                        'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                        'role' => Auth::user()->roles->pluck('name')->implode(', '),
                        'action' => 'Envoi email admission repêchage',
                        'description' => "Email d'admission en repêchage envoyé à l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule})",
                        'table_name' => 'admissions',
                        'record_id' => $admission->id,
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'method' => $request->method(),
                        'url' => $request->fullUrl(),
                        'status' => 'success',
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error("Erreur envoi mail décision {$newDecision} : " . $e->getMessage());
                // ===== ACTIVITY LOG POUR ERREUR EMAIL =====
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                    'role' => Auth::user()->roles->pluck('name')->implode(', '),
                    'action' => 'Envoi email - Erreur',
                    'description' => "Erreur lors de l'envoi de l'email à l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule}) pour la décision {$newLabel} : " . $e->getMessage(),
                    'table_name' => 'admissions',
                    'record_id' => $admission->id,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'method' => $request->method(),
                    'url' => $request->fullUrl(),
                    'status' => 'error',
                ]);
            }
        }
    } else {
        // Si seule le centre séminaire a changé mais pas la décision
        if ($request->filled('centre_seminaire') && $oldCentreSeminaire !== $request->centre_seminaire) {
            // Le log a déjà été créé plus haut
        } else {
            // ===== ACTIVITY LOG POUR AUCUN CHANGEMENT =====
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Mise à jour admission - Sans changement',
                'description' => "Tentative de mise à jour sans changement pour l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule})",
                'table_name' => 'admissions',
                'record_id' => $admission->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'info',
            ]);
        }
    }
    return response()->json([
        'success' => true,
        'message' => 'Mise à jour effectuée avec succès',
        'centre_seminaire' => $request->centre_seminaire,
        'decision' => $newDecision
    ]);
}
public function updateCentre(Request $request)
{
    $admission = Admission::firstOrCreate(
        ['auditeur_id' => $request->auditeur_id],
        ['decision' => 0, 'centre' => 1]
    );
    $admission->centre = $request->centre;
    $admission->save();
    return response()->json(['success' => true]);
}
public function Mouvement(Request $request)
{
    $ecoleId = $request->ecole;
    $ecoleName = \App\Models\Ecole::find($ecoleId)?->abreviation ?? '';
    return view('dashboard/pages/mouvements', compact('ecoleName'));
}
public function recrutement(Request $request)
{
    $ecoleId        = $request->query('ecole');
    $search         = $request->query('search');
    $classeId       = $request->query('classe_id');
    $sortField      = $request->query('sort_field', 'nom');
    $sortDirection  = $request->query('sort_direction', 'asc');
    $period         = $request->query('period');         // week | month | trimestre
    $dossierStatus  = $request->query('dossier_status'); // 0,1,2,3,4,5 ou '' = tous
    $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
    $query = Auditeur::with([
        'recrutement',
        'classes.filiere.ecole',
        'parcours_professionnel',
        'experiences_professionnelles',
        'parcours_universitaires',
        'formations_certificats'
    ]);
    // ── FILTRE : EXCLURE LES AUDITEURS DONT etape == 1 ────────────────────────
    $query->where(function ($q) {
        $q->whereDoesntHave('recrutement')
          ->orWhereHas('recrutement', function ($q) {
              $q->where('etape', '!=', 1);
          });
    });
    // ── Uniquement les classes OUVERTES de la promotion OUVERTE ───────────────
    $toutesLesClasses = Classe::with(['filiere', 'promotion'])->get();
    $classesEcole = $ecoleChoisie
        ? $toutesLesClasses->filter(fn($c) => optional($c->filiere)->ecole_id === (int) $ecoleChoisie->id)
        : $toutesLesClasses;
    // Isoler les classes ouvertes appartenant à la promotion ouverte
    $classesPromoOuverte = $classesEcole->filter(
        fn($c) => optional($c->promotion)->is_open == true && $c->is_open == true
    );
    // ── Filtre par école (pour la requête auditeurs) ───────────────────────────
    if ($ecoleId) {
        $query->whereHas('classes.filiere', function ($q) use ($ecoleId) {
            $q->where('ecole_id', $ecoleId);
        });
    }
    // ── Filtre par classe (uniquement classes ouvertes) ───────────────────────
    if (!$classeId) {
        // Pas de classe sélectionnée → restreindre aux classes de la promo ouverte
        $classeIdsPromoOuverte = $classesPromoOuverte->pluck('id')->toArray();
        if (!empty($classeIdsPromoOuverte)) {
            $query->whereHas('classes', function ($q) use ($classeIdsPromoOuverte) {
                $q->whereIn('classes.id', $classeIdsPromoOuverte);
            });
        } else {
            // Aucune classe ouverte → ne rien afficher
            $query->whereRaw('1 = 0');
        }
    } else {
        // Classe choisie dans la liste : ouverte OU fermée (anciennes promotions, classes sans promotion),
        // tant qu'elle appartient à l'école sélectionnée
        $classeDemandee = $classesEcole->firstWhere('id', (int) $classeId);
        if (!$classeDemandee) {
            $query->whereRaw('1 = 0'); // classe inconnue ou d'une autre école → rien
        } else {
            $query->whereHas('classes', function ($q) use ($classeId) {
                $q->where('classes.id', $classeId);
            });
        }
    }
    // ── Filtre recherche texte ────────────────────────────────────────────────
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('nom',        'like', "%{$search}%")
              ->orWhere('prenoms',   'like', "%{$search}%")
              ->orWhere('Matricule', 'like', "%{$search}%")
              ->orWhere('mail',      'like', "%{$search}%")
              ->orWhere('contact_tel','like',"%{$search}%");
        });
    }
    // ── Filtre période d'inscription ──────────────────────────────────────────
    if ($period) {
        $from = match($period) {
            'week'      => now()->subWeek(),
            'month'     => now()->subMonth(),
            'trimestre' => now()->subMonths(3),
            default     => null,
        };
        if ($from) {
            $query->where('created_at', '>=', $from);
        }
    }
    // ── Filtre état du dossier ────────────────────────────────────────────────
    if ($dossierStatus !== null && $dossierStatus !== '') {
        if ($dossierStatus == -1) {
            // Cas spécial : "Non soumis" = pas d'enregistrement recrutement
            $query->whereDoesntHave('recrutement');
        } else {
            $query->whereHas('recrutement', function ($q) use ($dossierStatus) {
                $q->where('dossier', (int) $dossierStatus);
            });
        }
    }
    // ── Tri ───────────────────────────────────────────────────────────────────
    switch ($sortField) {
        case 'date':
            $query->orderBy('created_at', $sortDirection);
            break;
        case 'matricule':
            $query->orderBy('Matricule', $sortDirection);
            break;
        case 'centre':
            $query->orderBy('centre', $sortDirection);
            break;
        case 'prenom':
            $query->orderBy('prenoms', $sortDirection);
            break;
        case 'pays':
            $query->orderBy('pays_residence', $sortDirection);
            break;
        case 'telephone':
            $query->orderBy('contact_tel', $sortDirection);
            break;
        case 'email':
            $query->orderBy('mail', $sortDirection);
            break;
        case 'ajout':
            $query->orderBy('statut', $sortDirection);
            break;
        case 'recu':
            $query->orderBy(
                Recrutement::select('recu')
                    ->whereColumn('recrutements.auditeur_id', 'auditeurs.id_auditeur'),
                $sortDirection
            );
            break;
        case 'dossier':
            $query->orderBy(
                Recrutement::select('dossier')
                    ->whereColumn('recrutements.auditeur_id', 'auditeurs.id_auditeur'),
                $sortDirection
            );
            break;
        default: // nom
            $query->orderBy('nom', $sortDirection);
    }
    // ── Pagination ────────────────────────────────────────────────────────────
    $perPage  = $request->query('classe_id') ? 10000 : 10;
    $auditeurs = $query->paginate($perPage)->withQueryString();
    // ── Données annexes : TOUTES les classes de l’école (ouvertes + fermées) ─────
$classes = $classesEcole->sortBy('nom')->values();   // ← plus de filtre is_open ici

$ecoles  = Ecole::select('id', 'abreviation')->orderBy('abreviation')->get();

return view('dashboard.pages.recrutement', compact(
    'auditeurs',
    'classes',          // maintenant toutes les classes
    'ecoles',
    'ecoleId',
    'ecoleChoisie',
    'sortField',
    'sortDirection',
    'classeId',
    'period',
    'dossierStatus'
));
}
public function update(Request $request, $ecole, $auditeur)
{
    $auditeurModel = Auditeur::find($auditeur);
    if (!$auditeurModel) {
        return back()->with('error', 'Auditeur introuvable ❌');
    }
    $recrutement = Recrutement::firstOrCreate([
        'auditeur_id' => $auditeur
    ]);
    // Sauvegarder les anciennes valeurs pour le log
    $oldValues = [
        'recu' => $recrutement->recu,
        'refus' => $recrutement->refus,
        'prospere' => $recrutement->prospere,
        'dossier' => $recrutement->dossier,
        'soumis' => $recrutement->soumis,
    ];
    $changes = [];
    $actionType = 'Modification dossier';
    if ($request->has('recu')) {
        $recrutement->recu = $request->recu;
        $changes[] = 'reçu: ' . ($request->recu ? '✅' : '❌');
    }
    if ($request->has('refus')) {
        $recrutement->refus = $request->refus;
        $changes[] = 'refus: ' . ($request->refus ? '✅' : '❌');
    }
    if ($request->has('prospere')) {
        $recrutement->prospere = $request->prospere;
        $changes[] = 'prospère: ' . ($request->prospere ? '✅' : '❌');
    }
    if ($request->has('dossier')) {
        $oldDossier = $recrutement->dossier;
        $recrutement->dossier = $request->dossier;
        // Mapping des statuts pour une description plus claire
        $statusMap = [
            1 => 'Dossier Incomplet',
            2 => 'Dossier Rempli',
            3 => 'Dossier Forcé',
            4 => 'Dossier Validé',
        ];
        $oldStatus = $statusMap[$oldDossier] ?? 'Inconnu';
        $newStatus = $statusMap[$request->dossier] ?? 'Inconnu';
        $changes[] = "dossier: {$oldStatus} → {$newStatus}";
        // logique métier claire
        if ($request->dossier == 1) {
            $recrutement->soumis = 0;
            $actionType = 'Dossier marqué incomplet';
        } elseif ($request->dossier == 4) {
            $actionType = 'Dossier validé';
        } elseif ($request->dossier == 3) {
            $actionType = 'Dossier forcé';
        } elseif ($request->dossier == 2) {
            $actionType = 'Dossier rempli';
        }
    }
    $recrutement->save();
    // ===== AJOUT ACTIVITY LOG =====
    $changesText = implode(', ', $changes);
    $description = "Modification du dossier de (Matricule: {$auditeurModel->Matricule})  {$auditeurModel->Matricule} {$auditeurModel->prenom} {$auditeurModel->nom} ";
    if (!empty($changesText)) {
        $description .= " | Changements: " . $changesText;
    }
    ActivityLog::create([
        'user_id' => Auth::id(),
        'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
        'role' => Auth::user()->roles->pluck('name')->implode(', '),
        'action' => $actionType,
        'description' => $description,
        'table_name' => 'recrutements',
        'record_id' => $recrutement->id,
        'old_values' => $oldValues,
        'new_values' => [
            'recu' => $recrutement->recu,
            'refus' => $recrutement->refus,
            'prospere' => $recrutement->prospere,
            'dossier' => $recrutement->dossier,
            'soumis' => $recrutement->soumis,
        ],
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'method' => $request->method(),
        'url' => $request->fullUrl(),
        'status' => 'success',
    ]);
    // ===== FIN AJOUT =====
    return back()->with('success', 'Recrutement mis à jour ✅');
}
public function destroy($ecole, Auditeur $auditeur)
{
    $auditeur->delete();
    return response()->json([
        'success' => true,
        'message' => 'Auditeur supprimé avec succès'
    ]);
}
############
public function getAuditeurVersements($auditeurId)
{
    $auditeur = \App\Models\Auditeur::with('classes')->findOrFail($auditeurId);
    // Récupérer l'échéancier de l'auditeur
    $echeancier = Echeancier::where('auditeur_id', $auditeurId)->first();
    // Récupérer tous les versements de l'auditeur
    $versements = \App\Models\Versement::where('auditeur_id', $auditeurId)
        ->orderBy('created_at', 'desc')
        ->get();
    // Calculer le total payé (uniquement les versements validés)
    $totalPaye = $versements->where('statut', 'valide')->sum('montant');
    // Récupérer le total de la scolarité
    $totalScolarite = $echeancier ? $echeancier->montant_total : 0;
    return response()->json([
        'auditeur_id' => $auditeurId,
        'nom' => $auditeur->nom,
        'prenoms' => $auditeur->prenoms,
        'matricule' => $auditeur->Matricule,
        'total_scolarite' => $totalScolarite,
        'total_paye' => $totalPaye,
        'reste_a_payer' => max(0, $totalScolarite - $totalPaye),
        'versements' => $versements->map(function($v) {
            return [
                'id' => $v->id,
                'montant' => $v->montant,
                'type_paiement' => $v->type_paiement,
                'reference' => $v->reference,
                'statut' => $v->statut,
                'remarques' => $v->remarques,
                'created_at' => $v->created_at,
                'updated_at' => $v->updated_at,
            ];
        })
    ]);
}
 public function Versement(Request $request)
    {
        // ─── École ────────────────────────────────────────────────────────────
        $ecoleId     = $request->query('ecole');
        $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
        // ─── Classes & Écoles pour le menu ────────────────────────────────────
        $classes = Classe::with('filiere')->get();
        $ecoles  = Ecole::select('id', 'abreviation')->orderBy('abreviation')->get();
        // ─── Tri ──────────────────────────────────────────────────────────────
        $sortField     = $request->query('sort_field', 'nom');
        $sortDirection = $request->query('sort_direction', 'asc');
        $allowedSortFields = [
            'matricule'    => 'auditeurs.Matricule',
            'nom'          => 'auditeurs.nom',
            'prenoms'      => 'auditeurs.prenoms',
            'centre'       => 'auditeurs.centre',
            'statut_ajout' => 'auditeurs.statut',
            'contact'      => 'auditeurs.contact_tel',
            'scolarite'    => 'echeanciers.montant_total',
            'montant_paye' => 'echeanciers.montant_total',
            'reste'        => 'echeanciers.montant_total',
            'engagement'   => 'echeanciers.Engagement',
            'etat'         => 'echeanciers.Etat',
            'created_at'   => 'echeanciers.created_at',
        ];
        $dbSortField     = $allowedSortFields[$sortField] ?? 'auditeurs.nom';
        $dbSortDirection = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'asc';
        // ─── Synchronisation admissions / échéanciers ─────────────────────────
       $auditeursAdmisIds = Admission::where('decision', 1)
    ->orWhere('decision', 3)
    ->pluck('auditeur_id')
    ->toArray();
        // Supprimer les échéanciers des non-admis
        Echeancier::whereNotIn('auditeur_id', $auditeursAdmisIds)->delete();
        // Créer les échéanciers manquants
        foreach ($auditeursAdmisIds as $auditeurId) {
            if (Echeancier::where('auditeur_id', $auditeurId)->exists()) {
                continue;
            }
            $auditeur = \App\Models\Auditeur::with('classes')->find($auditeurId);
            if (!$auditeur || $auditeur->classes->isEmpty()) {
                continue;
            }
            $classe = $auditeur->classes->first();
            if ((int) $classe->numero_classe === 1) {
                $montantTotal = 940000;
            } elseif ((int) $classe->numero_classe === 2) {
                $montantTotal = 1820000;
            } else {
                $montantTotal = 0;
            }
            Echeancier::create([
                'auditeur_id'   => $auditeurId,
                'montant_total' => $montantTotal,
                'date_debut'    => now(),
                'date_fin'      => now()->addMonths(3),
                'Engagement'    => 0,
                'statut'        => 1,
                'Etat'          => 0,
            ]);
        }
        // ─── Paramètres de filtre ─────────────────────────────────────────────
        $search           = $request->query('search');
        $classeId         = $request->query('classe_id');
        $period           = $request->query('period');           // week | month | trimestre
        $echeancierStatus = $request->query('echeancier_status'); // en_retard | a_jour
        // ─── Requête principale Échéanciers ───────────────────────────────────
        $queryEcheanciers = Echeancier::with([
                'auditeur.classes.filiere.ecole',
                'auditeur.parcoursProfessionnels',
                'auditeur.parcoursUniversitaires',
                'auditeur.formations',
                'echeances',
            ])
            ->join('auditeurs', 'echeanciers.auditeur_id', '=', 'auditeurs.id_auditeur')
            ->select('echeanciers.*')
            // Filtre école
            ->when($ecoleId, function ($query) use ($ecoleId) {
                $query->whereHas('auditeur.classes.filiere', function ($q) use ($ecoleId) {
                    $q->where('ecole_id', $ecoleId);
                });
            })
            // Filtre classe
            ->when($classeId, function ($q) use ($classeId) {
                $q->whereHas('auditeur.classes', function ($qc) use ($classeId) {
                    $qc->where('classes.id', $classeId);
                });
            })
            // Filtre recherche
            ->when($search, function ($q) use ($search) {
                $q->whereHas('auditeur', function ($qa) use ($search) {
                    $qa->where('nom',       'like', "%{$search}%")
                       ->orWhere('prenoms',  'like', "%{$search}%")
                       ->orWhere('Matricule','like', "%{$search}%");
                });
            })
            // Exclure Abandon (1) et Report (2)
            ->whereNotIn('echeanciers.Etat', [1, 2])
            // ── Filtre PÉRIODE : basé sur la date de création de l'échéancier ──
            ->when($period, function ($q) use ($period) {
                $now = now();
                if ($period === 'week') {
                    $q->whereBetween('echeanciers.created_at', [
                        $now->copy()->startOfWeek(),
                        $now->copy()->endOfWeek(),
                    ]);
                } elseif ($period === 'month') {
                    $q->whereBetween('echeanciers.created_at', [
                        $now->copy()->startOfMonth(),
                        $now->copy()->endOfMonth(),
                    ]);
                } elseif ($period === 'trimestre') {
                    $q->whereBetween('echeanciers.created_at', [
                        $now->copy()->startOfQuarter(),
                        $now->copy()->endOfQuarter(),
                    ]);
                }
            })
            // ── Filtre STATUT ÉCHÉANCIER : en retard / à jour ────────────────
            // Un auditeur est "en retard" s'il a au moins une échéance
            // avec statut 'en_retard' OU dont la date est passée et non payée.
            // On se base sur la relation echeances pour filtrer côté DB.
            ->when($echeancierStatus === 'en_retard', function ($q) {
                $q->whereHas('echeances', function ($qe) {
                    $qe->where(function ($sub) {
                        $sub->where('statut', 'en_retard')
                            ->orWhere(function ($sub2) {
                                $sub2->where('date_echeance', '<', now())
                                     ->whereNotIn('statut', ['paye']);
                            });
                    });
                });
            })
            ->when($echeancierStatus === 'a_jour', function ($q) {
                // À jour = aucune échéance en retard / dépassée non payée
                $q->whereDoesntHave('echeances', function ($qe) {
                    $qe->where(function ($sub) {
                        $sub->where('statut', 'en_retard')
                            ->orWhere(function ($sub2) {
                                $sub2->where('date_echeance', '<', now())
                                     ->whereNotIn('statut', ['paye']);
                            });
                    });
                });
            })
            ->orderBy($dbSortField, $dbSortDirection);
        $perPage     = $request->query('classe_id') ? 10000 : 50;
        $echeanciers = $queryEcheanciers->paginate($perPage, ['*'], 'page_echeanciers')->withQueryString();
        // ─── Enrichissement de chaque échéancier ──────────────────────────────
        $echeanciers->getCollection()->transform(function ($echeancier) {
            $echeancier->paiements = \App\Models\Paiement::where('auditeur_id', $echeancier->auditeur_id)
                ->orderBy('date_paiement', 'desc')
                ->get();
            $echeancier->montant_paye = $echeancier->paiements
                ->where('statut', 'Validé')
                ->sum('montant');
            $statutPaiement = $this->calculerStatutPaiement($echeancier->auditeur_id);
            $echeancier->statut_paiement = $statutPaiement['statut'];
            $echeancier->total_attendu   = $statutPaiement['totalAttendu'];
            $echeancier->total_paye      = $statutPaiement['totalPaye'];
            $echeancier->reste_a_payer   = $statutPaiement['reste'];
            $echeancier->versements = \App\Models\Versement::where('auditeur_id', $echeancier->auditeur_id)
                ->orderBy('created_at', 'desc')
                ->get();
            $echeancier->total_paye_valide = \App\Models\Versement::where('auditeur_id', $echeancier->auditeur_id)
                ->where('statut', 'valide')
                ->sum('montant');
            $echeancier->montant_restant = max(
                0,
                $echeancier->montant_total - $echeancier->total_paye_valide
            );
            return $echeancier;
        });
        // ─── Versements ───────────────────────────────────────────────────────
        $queryVersements = \App\Models\Versement::with('auditeur');
        if ($ecoleId) {
            $queryVersements->whereHas('auditeur.classes.filiere', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });
        }
        if ($classeId) {
            $queryVersements->whereHas('auditeur.classes', function ($q) use ($classeId) {
                $q->where('classes.id', $classeId);
            });
        }
        if ($request->has('statut') && $request->statut !== '') {
            $queryVersements->where('statut', $request->statut);
        }
        if ($request->has('type_paiement') && $request->type_paiement !== '') {
            $queryVersements->where('type_paiement', $request->type_paiement);
        }
        if ($request->has('search_versement') && $request->search_versement !== '') {
            $searchVersement = $request->search_versement;
            $queryVersements->whereHas('auditeur', function ($q) use ($searchVersement) {
                $q->where('nom',        'like', "%{$searchVersement}%")
                  ->orWhere('prenoms',   'like', "%{$searchVersement}%")
                  ->orWhere('Matricule', 'like', "%{$searchVersement}%");
            });
        }
        $versements = $queryVersements
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        // ─── Statistiques versements ──────────────────────────────────────────
        $statsQuery = \App\Models\Versement::query();
        if ($ecoleId) {
            $statsQuery->whereHas('auditeur.classes.filiere', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });
        }
        $stats = [
            'total'      => (clone $statsQuery)->count(),
            'en_attente' => (clone $statsQuery)->where('statut', 'en_attente')->count(),
            'valide'     => (clone $statsQuery)->where('statut', 'valide')->count(),
            'refuse'     => (clone $statsQuery)->where('statut', 'refuse')->count(),
        ];
        return view('dashboard.pages.versement', compact(
            'ecoles',
            'ecoleId',
            'ecoleChoisie',
            'classes',
            'echeanciers',
            'versements',
            'stats',
            'sortField',
            'sortDirection'
        ));
    }
public function updateEligible(Request $request, $id)
{
    $request->validate([
        'eligible' => 'required|in:0,1',
    ]);
    $echeancier = Echeancier::findOrFail($id);
    $echeancier->update([
        'eligible' => $request->eligible
    ]);
    return back()->with('success', 'Statut EDE mis à jour.');
}
#########################
public function getEcheances(int $id): \Illuminate\Http\JsonResponse
{
    $echeancier = \App\Models\Echeancier::with([
        'auditeur:id_auditeur,nom,prenoms,Matricule',
        'echeances' => fn($q) => $q->orderBy('date_echeance'),
    ])->findOrFail($id);
    return response()->json([
        'success'       => true,
        'montant_total' => (float) $echeancier->montant_total,
        'echeances'     => $echeancier->echeances->map(fn($e) => [
            'id'             => $e->id,
            'date_echeance'  => $e->date_echeance?->format('Y-m-d'),
            'montant_attendu'=> (float) $e->montant_attendu,
            'statut'         => $e->statut,
        ])->values(),
    ]);
}
/**
 * POST /admin/echeancier/{id}/echeances
 * Supprime toutes les échéances existantes et recrée les nouvelles
 *
 * Body JSON : { "echeances": [ { "date_echeance": "2025-01-01", "montant_attendu": 200000, "statut": "en_attente" }, ... ] }
 */
public function saveEcheances(Request $request, int $id): \Illuminate\Http\JsonResponse
{
    try {
        $request->validate([
            'echeances' => ['required', 'array'],
            'echeances.*.date_echeance' => ['required', 'date'],
            'echeances.*.montant_attendu' => ['required', 'numeric', 'min:1'],
            // PLUS DE STATUT
        ]);
        $echeancier = \App\Models\Echeancier::with('auditeur:id_auditeur,nom,prenoms,Matricule')
            ->findOrFail($id);
        \DB::beginTransaction();
        try {
            // Supprimer toutes les échéances existantes
            $echeancier->echeances()->delete();
            // Recréer les nouvelles (SANS STATUT)
            $nouvelles = collect($request->input('echeances'))->map(fn($e) => [
                'echeancier_id' => $echeancier->id,
                'montant_attendu' => $e['montant_attendu'],
                'date_echeance' => $e['date_echeance'],
                // 'statut' SUPPRIMÉ
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray();
            \App\Models\Echeance::insert($nouvelles);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }
        // Recharger pour retourner les données fraîches
        $echeancier->load(['echeances' => fn($q) => $q->orderBy('date_echeance')]);
        return response()->json([
            'success' => true,
            'message' => 'Échéances mises à jour avec succès.',
            'montant_total' => (float) $echeancier->montant_total,
            'echeances' => $echeancier->echeances->map(fn($e) => [
                'id' => $e->id,
                'date_echeance' => $e->date_echeance?->format('Y-m-d'),
                'montant_attendu' => (float) $e->montant_attendu,
                // PLUS DE STATUT
            ])->values(),
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur de validation',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()
        ], 500);
    }
}
/**
 * Valider l'engagement d'un échéancier (Admin valide la proposition de l'auditeur)
 */
public function validerEngagement(Request $request)
{
    try {
        $request->validate([
            'echeancier_id' => 'required|exists:echeanciers,id'
        ]);
        $echeancier = Echeancier::findOrFail($request->echeancier_id);
        // Vérifier qu'il y a des échéances définies
        $nombreEcheances = \App\Models\Echeance::where('echeancier_id', $echeancier->id)->count();
        if ($nombreEcheances === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de valider : aucune échéance n\'a été définie pour cet échéancier.'
            ], 400);
        }
        // Vérifier que la somme des échéances correspond EXACTEMENT au montant total
        $sommeEcheances = \App\Models\Echeance::where('echeancier_id', $echeancier->id)
            ->sum('montant_attendu');
        if ($sommeEcheances != $echeancier->montant_total) {
            $difference = $echeancier->montant_total - $sommeEcheances;
            $message = $difference > 0
                ? "La somme des échéances (" . number_format($sommeEcheances, 0, ',', ' ') . " FCFA) est inférieure au montant total requis (" . number_format($echeancier->montant_total, 0, ',', ' ') . " FCFA). Il manque " . number_format($difference, 0, ',', ' ') . " FCFA."
                : "La somme des échéances (" . number_format($sommeEcheances, 0, ',', ' ') . " FCFA) dépasse le montant total requis (" . number_format($echeancier->montant_total, 0, ',', ' ') . " FCFA). Vous avez " . number_format(abs($difference), 0, ',', ' ') . " FCFA en trop.";
            return response()->json([
                'success' => false,
                'message' => $message
            ], 400);
        }
        // Déterminer la date de fin (dernière échéance)
        $dateFin = \App\Models\Echeance::where('echeancier_id', $echeancier->id)
            ->max('date_echeance');
        // Valider l'échéancier
        $echeancier->Engagement = 1;  // Engagement validé
        $echeancier->statut = 1;      // Actif
        $echeancier->Etat = 1;        // Validé par admin
        $echeancier->date_fin = $dateFin ? \Carbon\Carbon::parse($dateFin) : $echeancier->date_fin;
        $echeancier->save();
        // Log de l'action
        \Log::info("Échéancier #{$echeancier->id} validé par l'admin pour l'auditeur #{$echeancier->auditeur_id}");
        return response()->json([
            'success' => true,
            'message' => 'Engagement validé avec succès. L\'échéancier est maintenant actif et l\'auditeur peut effectuer ses versements.'
        ]);
    } catch (\Exception $e) {
        \Log::error("Erreur validation engagement : " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la validation : ' . $e->getMessage()
        ], 500);
    }
}
/**
 * Refuser l'engagement d'un échéancier (Admin refuse la proposition)
 */
public function refuserEngagement(Request $request)
{
    try {
        $request->validate([
            'echeancier_id' => 'required|exists:echeanciers,id',
            'motif' => 'nullable|string|max:500'
        ]);
        $echeancier = Echeancier::findOrFail($request->echeancier_id);
        // Refuser l'engagement
        $echeancier->Engagement = 0;  // Engagement non validé
        $echeancier->statut = 0;      // Inactif
        $echeancier->Etat = 2;        // Refusé par admin
        $echeancier->save();
        // Optionnel : Supprimer les échéances si refusé
        // \App\Models\Echeance::where('echeancier_id', $echeancier->id)->delete();
        // Log de l'action avec motif
        $motif = $request->motif ?? 'Aucun motif fourni';
        \Log::info("Échéancier #{$echeancier->id} refusé par l'admin pour l'auditeur #{$echeancier->auditeur_id}. Motif : {$motif}");
        return response()->json([
            'success' => true,
            'message' => 'Engagement refusé. L\'auditeur devra soumettre une nouvelle proposition d\'échéancier.'
        ]);
    } catch (\Exception $e) {
        \Log::error("Erreur refus engagement : " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du refus : ' . $e->getMessage()
        ], 500);
    }
}
/**
 * Réinitialiser l'engagement (Remettre en attente de validation)
 */
public function reinitialiserEngagement(Request $request)
{
    try {
        $request->validate([
            'echeancier_id' => 'required|exists:echeanciers,id'
        ]);
        $echeancier = Echeancier::findOrFail($request->echeancier_id);
        // Remettre en attente de validation
        $echeancier->Engagement = 0;  // En attente
        $echeancier->statut = 2;      // En attente validation admin
        $echeancier->Etat = 0;        // Proposé (en attente)
        $echeancier->save();
        \Log::info("Échéancier #{$echeancier->id} remis en attente pour l'auditeur #{$echeancier->auditeur_id}");
        return response()->json([
            'success' => true,
            'message' => 'L\'échéancier a été remis en attente de validation.'
        ]);
    } catch (\Exception $e) {
        \Log::error("Erreur réinitialisation engagement : " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la réinitialisation : ' . $e->getMessage()
        ], 500);
    }
}
public function remplacerEcheances(Request $request)
{
    try {
        $request->validate([
            'echeancier_id' => 'required|exists:echeanciers,id',
            'echeances' => 'required|array|min:1',
            'echeances.*.date_echeance' => 'required|date',
            'echeances.*.montant_attendu' => 'required|numeric|min:0'
        ]);
        $echeancier = Echeancier::findOrFail($request->echeancier_id);
        // Vérifier que la somme est correcte
        $sommeNouvelles = collect($request->echeances)->sum('montant_attendu');
        if ($sommeNouvelles != $echeancier->montant_total) {
            return response()->json([
                'success' => false,
                'message' => 'La somme des échéances ne correspond pas au montant total.'
            ], 400);
        }
        DB::beginTransaction();
        // 1️⃣ Supprimer les anciennes échéances
        Echeance::where('echeancier_id', $echeancier->id)->delete();
        // 2️⃣ Créer les nouvelles échéances
        foreach ($request->echeances as $echeance) {
            Echeance::create([
                'echeancier_id' => $echeancier->id,
                'date_echeance' => $echeance['date_echeance'],
                'montant_attendu' => $echeance['montant_attendu'],
                'statut' => 0 // Non payée
            ]);
        }
        // 3️⃣ Mettre Engagement = 1
        $echeancier->Engagement = 1;
        $echeancier->statut = 1;
        $echeancier->save();
        DB::commit();
        return response()->json([
            'success' => true,
            'message' => 'Échéances remplacées avec succès. Engagement validé.'
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("Erreur remplacement échéances : " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur : ' . $e->getMessage()
        ], 500);
    }
}
/**
 * Enregistrer/Modifier les échéances d'un échéancier
 */
public function storeversement(Request $request)
{
    try {
        // Validation des données
        $request->validate([
            'echeancier_id' => 'required|exists:echeanciers,id',
            'dates' => 'required|array|min:1',
            'dates.*' => 'required|date',
            'montants' => 'required|array|min:1',
            'montants.*' => 'required|numeric|min:0',
        ]);
        $echeancier = Echeancier::findOrFail($request->echeancier_id);
        // Vérifier que la somme des montants correspond EXACTEMENT au montant total
        $sommeMontants = array_sum($request->montants);
        if ($sommeMontants != $echeancier->montant_total) {
            $difference = $echeancier->montant_total - $sommeMontants;
            $message = $difference > 0
                ? "La somme des échéances (" . number_format($sommeMontants, 0, ',', ' ') . " FCFA) est inférieure au montant total requis (" . number_format($echeancier->montant_total, 0, ',', ' ') . " FCFA). Il manque " . number_format($difference, 0, ',', ' ') . " FCFA."
                : "La somme des échéances (" . number_format($sommeMontants, 0, ',', ' ') . " FCFA) dépasse le montant total requis (" . number_format($echeancier->montant_total, 0, ',', ' ') . " FCFA). Vous avez " . number_format(abs($difference), 0, ',', ' ') . " FCFA en trop.";
            return back()->with('error', $message);
        }
        // Supprimer les anciennes échéances de cet échéancier
        \App\Models\Echeance::where('echeancier_id', $echeancier->id)->delete();
        // Créer les nouvelles échéances
        foreach ($request->dates as $index => $date) {
            \App\Models\Echeance::create([
                'echeancier_id' => $echeancier->id,
                'date_echeance' => \Carbon\Carbon::parse($date),
                'montant_attendu' => $request->montants[$index],
                'montant_paye' => 0,
                'statut' => 1, // 1 = En attente de paiement
            ]);
        }
        // Mettre à jour la date de fin de l'échéancier (dernière échéance)
        $dateFin = max($request->dates);
        $echeancier->date_fin = \Carbon\Carbon::parse($dateFin);
        // Marquer comme validé (Engagement = 1) puisque c'est l'administration qui définit les dates
        $echeancier->Engagement = 1;
        $echeancier->statut = 1; // Actif
        $echeancier->Etat = 1;   // Validé
        $echeancier->save();
        \Log::info("Échéances mises à jour pour l'échéancier #{$echeancier->id}");
        return back()->with('success', 'Les échéances ont été enregistrées avec succès. Vous pouvez maintenant valider l\'engagement si tout est correct.');
    } catch (\Exception $e) {
        \Log::error("Erreur enregistrement échéances : " . $e->getMessage());
        return back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
    }
}
/**
 * Refuser l'engagement d'un échéancier
 */
/**
 * Réinitialiser l'engageme nt (remettre en attente)
 */
    /**
     * Mettre à jour l'état d'un échéancier
     */
public function updateEtat(Request $request)
{
    $request->validate([
        'echeancier_id' => 'required|exists:echeanciers,id',
        'Etat' => 'required|in:0,1,2,3',
    ]);
    $echeancier = Echeancier::find($request->echeancier_id);
    // Récupérer l'auditeur associé à cet échéancier pour les logs
    $auditeur = Auditeur::find($echeancier->auditeur_id);
    $oldEtat = $echeancier->Etat;
    $newEtat = $request->input('Etat');
    // Labels des états pour les logs
    $etatLabels = [
        0 => 'Inscrits',
        1 => 'Abandon',
        2 => 'Report',
        3 => 'Suspension',
        4 => 'Specialite'
    ];
    $oldLabel = $etatLabels[$oldEtat] ?? $oldEtat;
    $newLabel = $etatLabels[$newEtat] ?? $newEtat;
    $echeancier->Etat = $newEtat;
    $echeancier->save();
    // ===== ACTIVITY LOG POUR MISE À JOUR ÉTAT =====
    ActivityLog::create([
        'user_id' => Auth::id(),
        'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
        'role' => Auth::user()->roles->pluck('name')->implode(', '),
        'action' => 'Mise à jour état échéancier',
        'description' => "Modification de l'état de l'échéancier pour l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule}) : {$oldLabel} → {$newLabel}",
        'table_name' => 'echeanciers',
        'record_id' => $echeancier->id,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'method' => $request->method(),
        'url' => $request->fullUrl(),
        'status' => 'success',
    ]);
    // ===== FIN AJOUT =====
    return back()->with('success', 'État mis à jour.');
}
public function Abandon(Request $request)
{
    $ecoleId = $request->query('ecole');
    $search = $request->query('search');
    $classeId = $request->query('classe_id');
    $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
    $query = Auditeur::with(['classes.filiere.ecole'])
        ->whereHas('echeanciers', function ($q) {
            $q->where('etat', 1); // Garder le filtre sur etat=1 pour l'affichage
        });
    if ($ecoleId) {
        $query->whereHas('classes.filiere', function ($q) use ($ecoleId) {
            $q->where('ecole_id', $ecoleId);
        });
    }
    if ($classeId) {
        $query->whereHas('classes', function ($q) use ($classeId) {
            $q->where('classes.id', $classeId);
        });
    }
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('nom', 'like', "%{$search}%")
              ->orWhere('prenoms', 'like', "%{$search}%")
              ->orWhere('Matricule', 'like', "%{$search}%");
        });
    }
    $perPage = $request->query('classe_id') ? 10000 : 50;
    $auditeurs = $query->orderBy('nom')->paginate($perPage)->withQueryString();
    // Uniquement classes ouvertes pour le sélecteur d'inscription
    $classes = Classe::with(['filiere', 'promotion'])
        ->where('is_open', true)
        ->whereHas('promotion', fn($q) => $q->where('is_open', true))
        ->orderBy('nom')
        ->get();
    // Pour le filtre (banderole) : TOUTES les classes, anciennes promotions comprises,
    // avec le nombre d'auditeurs en abandon de chaque classe
    $classesFiltre = Classe::with(['filiere', 'promotion'])
        ->withCount(['auditeurs as abandons_count' => function ($q) {
            $q->whereHas('echeanciers', fn($e) => $e->where('Etat', 1));
        }])
        ->orderBy('nom')
        ->get();
    $ecoles = Ecole::select('id', 'abreviation')->orderBy('abreviation')->get();
    return view('dashboard/pages/abandon', compact('classes', 'classesFiltre', 'ecoles', 'ecoleId', 'ecoleChoisie', 'auditeurs'));
}
public function abandonAuditeur(Request $request, $id)
{
    $request->validate([
        'classe_id' => 'required|exists:classes,id'
    ]);
    DB::beginTransaction();
    try {
        \App\Models\Auditeur::$ignoreHooks = true;
        $auditeur = Auditeur::findOrFail($id);
        $ancienMatricule = $auditeur->Matricule;
        $mailOriginal    = $auditeur->mail;
        $uuidOriginal    = $auditeur->uuid;
        $centreOriginal  = $auditeur->centre;
        $auditeurData    = $auditeur->toArray();
        $classeId = (int) $request->classe_id; // classe choisie telle quelle (ouverte ou fermée)
        $classe = Classe::with('filiere.ecole')->find($classeId);
        $ecole  = $classe->filiere->ecole;
        // Génération du nouveau matricule
        $prefix = $ecole->abreviation . $classe->nom;
        $reportPrefix = '9';
        $matriculesExistants = Auditeur::where('matricule', 'like', $prefix . $reportPrefix . '%')
            ->pluck('matricule')
            ->toArray();
        $lastNumber = 0;
        foreach ($matriculesExistants as $matricule) {
            if (preg_match('/' . $reportPrefix . '(\d+)$/', $matricule, $matches)) {
                $num = (int) $matches[1];
                if ($num > $lastNumber) $lastNumber = $num;
            }
        }
        $numero = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        $nouveauMatricule = $prefix . strtoupper($centreOriginal) . $reportPrefix . $numero;
        // Génération du nouveau matricule pour la specialite
        $prefix = $ecole->abreviation . $classe->nom;
        $specialitetPrefix = '8';
        $matriculesExistants = Auditeur::where('matricule', 'like', $prefix . $specialitePrefix . '%')
            ->pluck('matricule')
            ->toArray();
        $lastNumber = 0;
        foreach ($matriculesExistants as $matricule) {
            if (preg_match('/' . $specialitePrefix . '(\d+)$/', $matricule, $matches)) {
                $num = (int) $matches[1];
                if ($num > $lastNumber) $lastNumber = $num;
            }
        }
        $numero = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        $nouveauMatricule = $prefix . strtoupper($centreOriginal) . $specialitePrefix . $numero;
        // 🔹 Génération d'un nouveau mot de passe aléatoire
        $nouveauMotDePasseClair = $this->genererMotDePasse();
        // Création du nouvel auditeur
        $newAuditeur = Auditeur::create([
            'matricule'         => $nouveauMatricule,
            'nom'               => $auditeurData['nom'],
            'prenoms'           => $auditeurData['prenoms'],
            'mail'              => $mailOriginal,
            'pays_residence'    => $auditeurData['pays_residence'],
            'indicatif_pays'    => $auditeurData['indicatif_pays'],
            'contact_tel'       => $auditeurData['contact_tel'],
            'numero_whatsapp'   => $auditeurData['numero_whatsapp'],
            'mot_de_passe'      => bcrypt($nouveauMotDePasseClair), // 🔑 mot de passe sécurisé
            'centre'            => $centreOriginal,
            'ville_naissance'   => $auditeurData['ville_naissance'],
            'pays_naissance'    => $auditeurData['pays_naissance'],
            'ville_residence'   => $auditeurData['ville_residence'],
            'genre'             => $auditeurData['genre'],
            'genre_dossier'     => $auditeurData['genre_dossier'],
            'extrait'           => $auditeurData['extrait'],
            'carte_nationalite' => $auditeurData['carte_nationalite'],
            'photo'             => $auditeurData['photo'],
            'uuid'              => $uuidOriginal,
        ]);
        \App\Models\Auditeur::$ignoreHooks = false;
        // Attacher la classe (classe choisie, ouverte ou fermée)
        $newAuditeur->classes()->attach($classeId);
        // Copier les parcours professionnels
        foreach ($auditeur->parcoursProfessionnels as $parcours) {
            $newAuditeur->parcoursProfessionnels()->create($parcours->replicate()->toArray());
        }
        // Copier les expériences professionnelles
        foreach ($auditeur->experiences_professionnelles as $exp) {
            $newAuditeur->experiences_professionnelles()->create($exp->replicate()->toArray());
        }
        // Copier les parcours universitaires
        foreach ($auditeur->parcoursUniversitaires as $parcoursUni) {
            $newAuditeur->parcoursUniversitaires()->create($parcoursUni->replicate()->toArray());
        }
        // Copier les formations
        foreach ($auditeur->formations as $formation) {
            $newAuditeur->formations()->create($formation->replicate()->toArray());
        }
        // Copier les certificats
        foreach ($auditeur->formations_certificats as $certificat) {
            $newAuditeur->formations_certificats()->create($certificat->replicate()->toArray());
        }
        // Tracer rotation de matricule
        \App\Models\MatriculeRotation::create([
            'ancien_matricule'  => $ancienMatricule,
            'nouveau_matricule' => $nouveauMatricule,
            'description'       => "Abandon_Report"
        ]);
        // Créer Echéancier
        \App\Models\Echeancier::create([
            'auditeur_id'    => $newAuditeur->id_auditeur,
            'montant_total'  => 300000,
            'date_debut'     => now(),
            'date_fin'       => now()->addMonths(3),
            'Engagement'     => 0,
            'statut'         => 1,
            'Etat'           => 0,
        ]);
        // Recrutement
        \App\Models\Recrutement::firstOrCreate(
            ['auditeur_id' => $newAuditeur->id_auditeur],
            ['dossier' => 4, 'recu' => 0, 'refus' => 0, 'prospere' => 0]
        );
        // TestAdmi
        \App\Models\TestAdmi::updateOrCreate(
            ['auditeur_id' => $newAuditeur->id_auditeur],
            ['etat_test' => 1, 'nb_mess' => 0]
        );
        // Admission
        \App\Models\Admission::updateOrCreate(
            ['auditeur_id' => $newAuditeur->id_auditeur],
            ['decision' => 1, 'centre' => $centreOriginal]
        );
        // 🔹 Envoi email notification
        try {
            Mail::to($mailOriginal)->send(new \App\Mail\AbandonNotification([
                'nom' => $auditeurData['nom'],
                'prenoms' => $auditeurData['prenoms'],
                'ancien_matricule' => $ancienMatricule,
                'nouveau_matricule' => $nouveauMatricule,
                'mot_de_passe' => $nouveauMotDePasseClair,
                'classe' => $classe->nom,
                'ecole' => $ecole->abreviation,
                'email' => $mailOriginal
            ]));
            $messageSuccess = "Auditeur abandonné et reporté avec succès. Email envoyé à $mailOriginal";
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email abandon: ' . $e->getMessage());
            $messageSuccess = "Auditeur abandonné et reporté. ⚠️ Erreur lors de l'envoi de l'email.";
        }
        DB::commit();
        return redirect()->back()->with('success', $messageSuccess);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Erreur abandon auditeur: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Erreur lors de l’abandon. Veuillez réessayer.');
    }
}
/**
 * Génère un mot de passe aléatoire sécurisé
 */
public function Reinscrit(Request $request)
{
    try {
        $ecoleId      = $request->query('ecole');
        $search       = $request->query('search');
        $classeId     = $request->query('classe_id');
        $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;

        // ── Base query ────────────────────────────────────────────────────────
        $query = Auditeur::with(['classes.filiere.ecole', 'classes.promotion']);

        // ── Logique centrale identique à Versement :
        //    Un auditeur doit avoir un échéancier dont l'Etat n'est ni 1 (Abandon) ni 2 (Report)
        $query->whereHas('echeanciers', function ($q) {
            $q->whereNotIn('echeanciers.Etat', [1, 2]);
        });

        // ── Filtre par classe (optionnel) ─────────────────────────────────────
        if ($classeId) {
            $query->whereHas('classes', function ($q) use ($classeId) {
                $q->where('classes.id', $classeId);
            });
        }

        // ── Filtre école ──────────────────────────────────────────────────────
        if ($ecoleId) {
            $query->whereHas('classes.filiere', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });
        }

        // ── Filtre recherche ──────────────────────────────────────────────────
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom',          'like', "%{$search}%")
                  ->orWhere('prenoms',    'like', "%{$search}%")
                  ->orWhere('Matricule',  'like', "%{$search}%")
                  ->orWhere('mail',       'like', "%{$search}%")
                  ->orWhere('contact_tel','like', "%{$search}%");
            });
        }

        // ── Pagination : désactivée (tout charger) quand une classe est choisie
        $perPage   = $classeId ? 10000 : 50;
        $auditeurs = $query->orderBy('nom')
                           ->paginate($perPage)
                           ->withQueryString();

        // ── TOUTES les classes (ouvertes + fermées) pour le filtre Blade ─────
        $classes = Classe::with(['filiere.ecole', 'promotion'])
                         ->orderBy('nom')
                         ->get();
        
        $ecoles  = Ecole::select('id', 'nom', 'abreviation')
                        ->orderBy('abreviation')
                        ->get();
        // Alias pour le select de réinscription
        $classesReinscription = $classes;

        return view('dashboard.pages.reinscription', compact(
            'classes',
            'classesReinscription',
            'ecoles',
            'ecoleId',
            'ecoleChoisie',
            'auditeurs'
        ));
    } catch (\Exception $e) {
        \Log::error('Erreur dans Reinscrit: ' . $e->getMessage());
        return back()->with('error', 'Erreur lors du chargement de la page');
    }
}
    /**
     * Génère un mot de passe aléatoire
     */
    private function genererMotDePasse($longueur = 8)
    {
        $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $motDePasse = '';
        for ($i = 0; $i < $longueur; $i++) {
            $motDePasse .= $caracteres[rand(0, strlen($caracteres) - 1)];
        }
        return $motDePasse;
    }
    /**
     * Traite la réinscription d'un auditeur
     */
/**
 * Réinscrit un auditeur dans une nouvelle classe en créant une copie avec un nouveau matricule
 */
public function ReinscritAuditeur(Request $request, $id)
{
    try {
        $request->validate([
            'classe_id' => 'required|exists:classes,id'
        ]);
        DB::beginTransaction();
        // Désactiver les hooks si nécessaire
        if (property_exists(\App\Models\Auditeur::class, 'ignoreHooks')) {
            \App\Models\Auditeur::$ignoreHooks = true;
        }
        // Récupérer l'auditeur original avec toutes ses relations
        $auditeur = Auditeur::with([
            'parcoursProfessionnels',
            'experiences_professionnelles',
            'parcoursUniversitaires',
            'formations',
            'formations_certificats'
        ])->findOrFail($id);
        // Sauvegarder les informations importantes
        $ancienMatricule = $auditeur->Matricule;
        $mailOriginal    = $auditeur->mail;
        $uuidOriginal    = $auditeur->uuid ?? (string) Str::uuid();
        $centreOriginal  = strtoupper($auditeur->centre ?? '');
        // Générer un nouveau mot de passe
        $nouveauMotDePasseClair = $this->genererMotDePasse();
        // Récupérer la classe choisie (ouverte ou fermée) et l'école pour générer le nouveau matricule
        $classeId = (int) $request->classe_id; // classe choisie telle quelle (ouverte ou fermée)
        $classe = Classe::with('filiere.ecole')->findOrFail($classeId);
        $ecole  = $classe->filiere->ecole;
        // Génération du nouveau matricule avec préfixe 700 (sans doublon)
        $prefix = strtoupper($ecole->abreviation . $classe->nom . $centreOriginal);
        $prefix = preg_replace('/[^A-Z0-9]/', '', $prefix);
        // Récupérer tous les matricules existants avec ce préfixe
        $existingMatricules = Auditeur::where('Matricule', 'like', $prefix . '%')
            ->pluck('Matricule')
            ->toArray();
        // Extraire les numéros existants
        $existingNumbers = [];
        foreach ($existingMatricules as $matricule) {
            $numberPart = substr($matricule, strlen($prefix));
            if (is_numeric($numberPart)) {
                $existingNumbers[] = intval($numberPart);
            }
        }
        // Trouver le prochain numéro disponible à partir de 700
        $nextNumber  = 700;
        $maxAttempts = 1000;
        $attempts    = 0;
        do {
            $candidateMatricule = $prefix . $nextNumber;
            $attempts++;
            $exists = Auditeur::where('Matricule', $candidateMatricule)->exists();
            if (!$exists) {
                $nouveauMatricule = $candidateMatricule;
                break;
            }
            $nextNumber++;
            if ($attempts >= $maxAttempts) {
                throw new \Exception("Impossible de générer un matricule unique après $maxAttempts tentatives");
            }
        } while (true);
        // Création du nouvel auditeur (copie de l'original)
        $auditeurData = $auditeur->toArray();
        $newAuditeur = Auditeur::create([
            'Matricule'         => $nouveauMatricule,
            'nom'               => $auditeurData['nom'] ?? null,
            'prenoms'           => $auditeurData['prenoms'] ?? null,
            'mail'              => $mailOriginal,
            'pays_residence'    => $auditeurData['pays_residence'] ?? null,
            'indicatif_pays'    => $auditeurData['indicatif_pays'] ?? null,
            'contact_tel'       => $auditeurData['contact_tel'] ?? null,
            'numero_whatsapp'   => $auditeurData['numero_whatsapp'] ?? null,
            'mot_de_passe'      => Hash::make($nouveauMotDePasseClair),
            'centre'            => $centreOriginal,
            'ville_naissance'   => $auditeurData['ville_naissance'] ?? null,
            'pays_naissance'    => $auditeurData['pays_naissance'] ?? null,
            'ville_residence'   => $auditeurData['ville_residence'] ?? null,
            'genre'             => $auditeurData['genre'] ?? null,
            'genre_dossier'     => $auditeurData['genre_dossier'] ?? null,
            'extrait'           => $auditeurData['extrait'] ?? null,
            'carte_nationalite' => $auditeurData['carte_nationalite'] ?? null,
            'photo'             => $auditeurData['photo'] ?? null,
            'uuid'              => $uuidOriginal,
         	'etape'             => 1,
        ]);
        // Réactiver les hooks
        if (property_exists(\App\Models\Auditeur::class, 'ignoreHooks')) {
            \App\Models\Auditeur::$ignoreHooks = false;
        }
        // ✅ Définition des variables utilisées dans les blocs suivants
        $auditeurId = $newAuditeur->id_auditeur;
        $ville      = $auditeurData['ville_residence'] ?? null;
        $testId     = \App\Models\Test::latest()->value('id');
        // Attacher la nouvelle classe (classe choisie, ouverte ou fermée)
        $newAuditeur->classes()->attach($classeId, [
            'created_at' => now(),
            'updated_at' => now()
        ]);
        // Copier toutes les relations
        foreach ($auditeur->parcoursProfessionnels as $parcours) {
            $newAuditeur->parcoursProfessionnels()->create($parcours->replicate()->toArray());
        }
        foreach ($auditeur->experiences_professionnelles as $experience) {
            $newAuditeur->experiences_professionnelles()->create($experience->replicate()->toArray());
        }
        foreach ($auditeur->parcoursUniversitaires as $parcoursUni) {
            $newAuditeur->parcoursUniversitaires()->create($parcoursUni->replicate()->toArray());
        }
        foreach ($auditeur->formations as $formation) {
            $newAuditeur->formations()->create($formation->replicate()->toArray());
        }
        foreach ($auditeur->formations_certificats as $certificat) {
            $newAuditeur->formations_certificats()->create($certificat->replicate()->toArray());
        }
        // Tracer la rotation de matricule
        if (class_exists('App\Models\MatriculeRotation')) {
            MatriculeRotation::create([
                'ancien_matricule'  => $ancienMatricule,
                'nouveau_matricule' => $nouveauMatricule,
                'description'       => "Réinscription - Copie de l'auditeur avec nouveau matricule",
                'created_at'        => now(),
                'updated_at'        => now()
            ]);
        }
        // Invitation et passage au test
        if ($testId) {
            TestInvitation::firstOrCreate(
                [
                    'test_id'     => $testId,
                    'auditeur_id' => $auditeurId,
                ],
                [
                    'date_invitation' => now(),
                    'date_limite'     => now()->addDays(7),
                    'statut'          => 'termine',
                    'message'         => 'Invitation au test d\'admission',
                ]
            );
            TestPassage::firstOrCreate(
                [
                    'test_id'     => $testId,
                    'auditeur_id' => $auditeurId,
                ],
                [
                    'statut'      => 'termine',
                    'score_total' => 100,
                    'score_max'   => 100,
                    'debut'       => null,
                    'fin'         => null,
                ]
            );
        }
        // Admission (décision initiale)
        Admission::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'decision'        => 1,
                'ville_residence' => $ville,
            ]
        );
        // Créer un nouvel échéancier
        if (class_exists('App\Models\Echeancier')) {
            Echeancier::create([
                'auditeur_id'   => $auditeurId,
                'montant_total' => 1800000,
                'date_debut'    => now(),
                'date_fin'      => now()->addMonths(3),
                'Engagement'    => 0,
                'statut'        => 1,
                'Etat'          => 0,
                'created_at'    => now(),
                'updated_at'    => now()
            ]);
        }
        // Créer l'entrée de recrutement
        if (class_exists('App\Models\Recrutement')) {
            Recrutement::firstOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'dossier'    => 4,
                    'recu'       => 0,
                    'refus'      => 0,
                    'prospere'   => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
        // Créer l'entrée de test
        if (class_exists('App\Models\TestAdmi')) {
            TestAdmi::updateOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'etat_test'  => 1,
                    'nb_mess'    => 0,
                    'updated_at' => now()
                ]
            );
        }
        // Créer l'entrée d'admission (nouvel auditeur)
        if (class_exists('App\Models\Admission')) {
            Admission::updateOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'decision'   => 1,
                    'centre'     => $centreOriginal,
                    'updated_at' => now()
                ]
            );
        }
        // Envoi de l'email de notification
        $messageSuccess = "Auditeur réinscrit avec succès. Nouveau matricule : $nouveauMatricule";
        try {
            if (class_exists('App\Mail\ReinscriptionNotification')) {
                Mail::to($mailOriginal)->send(new \App\Mail\ReinscriptionNotification([
                    'nom'               => $auditeurData['nom'] ?? '',
                    'prenoms'           => $auditeurData['prenoms'] ?? '',
                    'ancien_matricule'  => $ancienMatricule,
                    'nouveau_matricule' => $nouveauMatricule,
                    'mot_de_passe'      => $nouveauMotDePasseClair,
                    'classe'            => $classe->nom ?? '',
                    'ecole'             => $ecole->abreviation ?? '',
                    'email'             => $mailOriginal
                ]));
                $messageSuccess .= ". Email envoyé à $mailOriginal";
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email réinscription: ' . $e->getMessage());
            $messageSuccess .= ". ⚠️ Erreur lors de l'envoi de l'email.";
        }
        DB::commit();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $messageSuccess,
                'data'    => [
                    'nouveau_matricule' => $nouveauMatricule,
                    'ancien_matricule'  => $ancienMatricule
                ]
            ]);
        }
        return redirect()->back()->with('success', $messageSuccess);
    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $e->errors()
            ], 422);
        }
        return back()->withErrors($e->errors())->withInput();
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        DB::rollBack();
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Auditeur non trouvé'
            ], 404);
        }
        return back()->with('error', 'Auditeur non trouvé');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Erreur réinscription auditeur: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinscription. Veuillez réessayer.'
            ], 500);
        }
        return back()->with('error', 'Erreur lors de la réinscription. Veuillez réessayer.');
    }
}
public function Report(Request $request)
    {
        try {
            $ecoleId    = $request->query('ecole');
            $search     = $request->query('search');
            $classeId   = $request->query('classe_id');
            $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
            // Requête principale pour les auditeurs
            $query = Auditeur::with(['classes.filiere.ecole', 'classes.promotion'])
                ->whereHas('echeanciers', function ($q) {
                    $q->where('Etat', 2);
                });
            if ($classeId) {
                $query->whereHas('classes', function ($q) use ($classeId) {
                    $q->where('classes.id', $classeId);
                });
            }
            if ($ecoleId) {
                $query->whereHas('classes.filiere', function ($q) use ($ecoleId) {
                    $q->where('ecole_id', $ecoleId);
                });
            }
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nom',           'like', "%{$search}%")
                      ->orWhere('prenoms',     'like', "%{$search}%")
                      ->orWhere('Matricule',   'like', "%{$search}%")
                      ->orWhere('mail',        'like', "%{$search}%")
                      ->orWhere('contact_tel', 'like', "%{$search}%");
                });
            }
            $perPage   = $classeId ? 10000 : 50;
            $auditeurs = $query->distinct()->orderBy('nom')->paginate($perPage)->withQueryString();
            // Récupérer toutes les classes
            $classes = Classe::with(['filiere.ecole', 'promotion'])->orderBy('nom')->get();
            // Calculer le nombre d'auditeurs en report pour CHAQUE classe
            foreach ($classes as $classe) {
                $classe->auditeurs_en_report = $classe->auditeurs()
                    ->whereHas('echeanciers', function($q) {
                        $q->where('Etat', 2);
                    })
                    ->count();
            }
            // Pour les requêtes AJAX, retourner uniquement les parties nécessaires
            if ($request->ajax()) {
                $counterHtml = view('dashboard.pages.report_components.counter', compact('auditeurs', 'classes'))->render();
                $tableHtml = view('dashboard.pages.report_components.table', compact('auditeurs', 'classes'))->render();
                $paginationHtml = view('dashboard.pages.report_components.pagination', compact('auditeurs'))->render();
                return response()->json([
                    'counter' => $counterHtml,
                    'table' => $tableHtml,
                    'pagination' => $paginationHtml,
                    'auditeurs' => $auditeurs->items()
                ]);
            }
            $ecoles = Ecole::select('id', 'nom', 'abreviation')->orderBy('abreviation')->get();
            return view('dashboard.pages.report', compact(
                'classes', 'ecoles', 'ecoleId', 'ecoleChoisie', 'auditeurs'
            ));
        } catch (\Exception $e) {
            Log::error('Erreur dans Report: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Erreur lors du chargement de la page');
        }
    }
//* */
// founction pour la specialite ***/
//** */
public function specialite(Request $request)
{
    try {
        $ecoleId  = $request->query('ecole');
        $search   = $request->query('search');
        $classeId = $request->query('classe_id');
        $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;

        // ============================================================
        // REQUÊTE : AUDITEURS
        // Conditions : Etat = 0 (sans condition d'éligibilité)
        // ============================================================
        $query = Auditeur::with([
                'classes.filiere.ecole',
                'classes.promotion'
            ])
            ->whereHas('echeanciers', function ($q) {
                $q->where('Etat', 0);
            });

        // Filtres
        if ($classeId) {
            $query->whereHas('classes', function ($q) use ($classeId) {
                $q->where('classes.id', $classeId);
            });
        }

        if ($ecoleId) {
            $query->whereHas('classes.filiere', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenoms', 'like', "%{$search}%")
                  ->orWhere('Matricule', 'like', "%{$search}%")
                  ->orWhere('mail', 'like', "%{$search}%")
                  ->orWhere('contact_tel', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $classeId ? 10000 : 50;
        $auditeurs = $query->distinct()->orderBy('nom')->paginate($perPage)->withQueryString();

        // ── TOUTES les classes (ouvertes + fermées) pour le filtre Blade ──
        $classes = Classe::with(['filiere.ecole', 'promotion'])
            ->orderBy('nom')
            ->get();

        // ── Comptage des auditeurs par classe ──
        foreach ($classes as $classe) {
            $classe->auditeurs_en_specialite = $classe->auditeurs()
                ->whereHas('echeanciers', function ($q) {
                    $q->where('Etat', 0);
                })
                ->count();
        }

        // ── Écoles ──
        $ecoles = Ecole::select('id', 'nom', 'abreviation')
            ->orderBy('abreviation')
            ->get();

        return view('dashboard.pages.specialite', compact(
            'classes',
            'ecoles',
            'ecoleId',
            'ecoleChoisie',
            'auditeurs'
        ));
    } catch (\Exception $e) {
        Log::error('Erreur dans Specialite: ' . $e->getMessage());
        return back()->with('error', 'Erreur lors du chargement de la page');
    }
}
/**
     * Traite la specialite d'un auditeur
     */
public function specialiteAuditeur(Request $request, $id)
{
    try {
        $request->validate([
            'classe_id' => 'required|exists:classes,id'
        ]);
        DB::beginTransaction();
        // Désactiver les hooks si nécessaire
        if (property_exists(\App\Models\Auditeur::class, 'ignoreHooks')) {
            \App\Models\Auditeur::$ignoreHooks = true;
        }
        // Récupérer l'auditeur original avec toutes ses relations
        $auditeur = Auditeur::with([
            'parcoursProfessionnels',
            'experiences_professionnelles',
            'parcoursUniversitaires',
            'formations',
            'formations_certificats'
        ])->findOrFail($id);
        // Sauvegarder les informations importantes
        $ancienMatricule = $auditeur->Matricule;
        $mailOriginal    = $auditeur->mail;
        $uuidOriginal    = $auditeur->uuid ?? (string) Str::uuid();
        $centreOriginal  = strtoupper($auditeur->centre ?? '');
        // Générer un nouveau mot de passe
        $nouveauMotDePasseClair = $this->genererMotDePasse();
        // Récupérer la classe choisie (ouverte ou fermée) et l'école pour générer le nouveau matricule
        $classeId = (int) $request->classe_id; // classe choisie telle quelle (ouverte ou fermée)
        $classe = Classe::with('filiere.ecole')->findOrFail($classeId);
        $ecole  = $classe->filiere->ecole;
        // Génération du nouveau matricule avec préfixe 700 (sans doublon)
        $prefix = strtoupper($ecole->abreviation . $classe->nom . $centreOriginal);
        $prefix = preg_replace('/[^A-Z0-9]/', '', $prefix);
        // Récupérer tous les matricules existants avec ce préfixe
        $existingMatricules = Auditeur::where('Matricule', 'like', $prefix . '%')
            ->pluck('Matricule')
            ->toArray();
        // Extraire les numéros existants
        $existingNumbers = [];
        foreach ($existingMatricules as $matricule) {
            $numberPart = substr($matricule, strlen($prefix));
            if (is_numeric($numberPart)) {
                $existingNumbers[] = intval($numberPart);
            }
        }
        // Trouver le prochain numéro disponible à partir de 700
        $nextNumber  = 800;
        $maxAttempts = 899;
        $attempts    = 0;
        do {
            $candidateMatricule = $prefix . $nextNumber;
            $attempts++;
            $exists = Auditeur::where('Matricule', $candidateMatricule)->exists();
            if (!$exists) {
                $nouveauMatricule = $candidateMatricule;
                break;
            }
            $nextNumber++;
            if ($attempts >= $maxAttempts) {
                throw new \Exception("Impossible de générer un matricule unique après $maxAttempts tentatives");
            }
        } while (true);
        // Création du nouvel auditeur (copie de l'original)
        $auditeurData = $auditeur->toArray();
        $newAuditeur = Auditeur::create([
            'Matricule'         => $nouveauMatricule,
            'nom'               => $auditeurData['nom'] ?? null,
            'prenoms'           => $auditeurData['prenoms'] ?? null,
            'mail'              => $mailOriginal,
            'pays_residence'    => $auditeurData['pays_residence'] ?? null,
            'indicatif_pays'    => $auditeurData['indicatif_pays'] ?? null,
            'contact_tel'       => $auditeurData['contact_tel'] ?? null,
            'numero_whatsapp'   => $auditeurData['numero_whatsapp'] ?? null,
            'mot_de_passe'      => Hash::make($nouveauMotDePasseClair),
            'centre'            => $centreOriginal,
            'ville_naissance'   => $auditeurData['ville_naissance'] ?? null,
            'pays_naissance'    => $auditeurData['pays_naissance'] ?? null,
            'ville_residence'   => $auditeurData['ville_residence'] ?? null,
            'genre'             => $auditeurData['genre'] ?? null,
            'genre_dossier'     => $auditeurData['genre_dossier'] ?? null,
            'extrait'           => $auditeurData['extrait'] ?? null,
            'carte_nationalite' => $auditeurData['carte_nationalite'] ?? null,
            'photo'             => $auditeurData['photo'] ?? null,
            'uuid'              => $uuidOriginal,
         	'etape'             => 1,
        ]);
        // Réactiver les hooks
        if (property_exists(\App\Models\Auditeur::class, 'ignoreHooks')) {
            \App\Models\Auditeur::$ignoreHooks = false;
        }
        // ✅ Définition des variables utilisées dans les blocs suivants
        $auditeurId = $newAuditeur->id_auditeur;
        $ville      = $auditeurData['ville_residence'] ?? null;
        $testId     = \App\Models\Test::latest()->value('id');
        // Attacher la nouvelle classe (classe choisie, ouverte ou fermée)
        $newAuditeur->classes()->attach($classeId, [
            'created_at' => now(),
            'updated_at' => now()
        ]);
        // Copier toutes les relations
        foreach ($auditeur->parcoursProfessionnels as $parcours) {
            $newAuditeur->parcoursProfessionnels()->create($parcours->replicate()->toArray());
        }
        foreach ($auditeur->experiences_professionnelles as $experience) {
            $newAuditeur->experiences_professionnelles()->create($experience->replicate()->toArray());
        }
        foreach ($auditeur->parcoursUniversitaires as $parcoursUni) {
            $newAuditeur->parcoursUniversitaires()->create($parcoursUni->replicate()->toArray());
        }
        foreach ($auditeur->formations as $formation) {
            $newAuditeur->formations()->create($formation->replicate()->toArray());
        }
        foreach ($auditeur->formations_certificats as $certificat) {
            $newAuditeur->formations_certificats()->create($certificat->replicate()->toArray());
        }
        // Tracer la rotation de matricule
        if (class_exists('App\Models\MatriculeRotation')) {
            MatriculeRotation::create([
                'ancien_matricule'  => $ancienMatricule,
                'nouveau_matricule' => $nouveauMatricule,
                'description'       => "Réinscription - Copie de l'auditeur avec nouveau matricule",
                'created_at'        => now(),
                'updated_at'        => now()
            ]);
        }
        // Invitation et passage au test
        if ($testId) {
            TestInvitation::firstOrCreate(
                [
                    'test_id'     => $testId,
                    'auditeur_id' => $auditeurId,
                ],
                [
                    'date_invitation' => now(),
                    'date_limite'     => now()->addDays(7),
                    'statut'          => 'termine',
                    'message'         => 'Invitation au test d\'admission',
                ]
            );
            TestPassage::firstOrCreate(
                [
                    'test_id'     => $testId,
                    'auditeur_id' => $auditeurId,
                ],
                [
                    'statut'      => 'termine',
                    'score_total' => 100,
                    'score_max'   => 100,
                    'debut'       => null,
                    'fin'         => null,
                ]
            );
        }
        // Admission (décision initiale)
        Admission::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'decision'        => 1,
                'ville_residence' => $ville,
            ]
        );
        // Créer un nouvel échéancier
        if (class_exists('App\Models\Echeancier')) {
            Echeancier::create([
                'auditeur_id'   => $auditeurId,
                'montant_total' => 800000,
                'date_debut'    => now(),
                'date_fin'      => now()->addMonths(3),
                'Engagement'    => 0,
                'statut'        => 1,
                'Etat'          => 0,
                'created_at'    => now(),
                'updated_at'    => now()
            ]);
        }
        // Créer l'entrée de recrutement
        if (class_exists('App\Models\Recrutement')) {
            Recrutement::firstOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'dossier'    => 4,
                    'recu'       => 0,
                    'refus'      => 0,
                    'prospere'   => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
        // Créer l'entrée de test
        if (class_exists('App\Models\TestAdmi')) {
            TestAdmi::updateOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'etat_test'  => 1,
                    'nb_mess'    => 0,
                    'updated_at' => now()
                ]
            );
        }
        // Créer l'entrée d'admission (nouvel auditeur)
        if (class_exists('App\Models\Admission')) {
            Admission::updateOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'decision'   => 1,
                    'centre'     => $centreOriginal,
                    'updated_at' => now()
                ]
            );
        }
        // Envoi de l'email de notification
        $messageSuccess = "Auditeur specialisé avec succès. Nouveau matricule : $nouveauMatricule";
        try {
            if (class_exists('App\Mail\ReinscriptionNotification')) {
                Mail::to($mailOriginal)->send(new \App\Mail\ReinscriptionNotification([
                    'nom'               => $auditeurData['nom'] ?? '',
                    'prenoms'           => $auditeurData['prenoms'] ?? '',
                    'ancien_matricule'  => $ancienMatricule,
                    'nouveau_matricule' => $nouveauMatricule,
                    'mot_de_passe'      => $nouveauMotDePasseClair,
                    'classe'            => $classe->nom ?? '',
                    'ecole'             => $ecole->abreviation ?? '',
                    'email'             => $mailOriginal
                ]));
                $messageSuccess .= ". Email envoyé à $mailOriginal";
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email réinscription: ' . $e->getMessage());
            $messageSuccess .= ". ⚠️ Erreur lors de l'envoi de l'email.";
        }
        DB::commit();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $messageSuccess,
                'data'    => [
                    'nouveau_matricule' => $nouveauMatricule,
                    'ancien_matricule'  => $ancienMatricule
                ]
            ]);
        }
        return redirect()->back()->with('success', $messageSuccess);
    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $e->errors()
            ], 422);
        }
        return back()->withErrors($e->errors())->withInput();
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        DB::rollBack();
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Auditeur non trouvé'
            ], 404);
        }
        return back()->with('error', 'Auditeur non trouvé');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Erreur réinscription auditeur: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinscription. Veuillez réessayer.'
            ], 500);
        }
        return back()->with('error', 'Erreur lors de la réinscription. Veuillez réessayer.');
    }
}
    /**
     * Traite le report d'un auditeur
     */
public function reportAuditeur(Request $request, $id)
{
    try {
        $request->validate([
            'classe_id' => 'required|exists:classes,id'
        ]);
        $nouveauMatricule = null;
        $auditeurData = null;
        $ancienMatricule = null;
        $classeNom = null;
        $ecoleAbreviation = null;
        $mailOriginal = null;
        $nomAuditeur = null;
        $prenomsAuditeur = null;
        DB::transaction(function () use ($request, $id, &$nouveauMatricule, &$auditeurData, &$ancienMatricule, &$classeNom, &$ecoleAbreviation, &$mailOriginal, &$nomAuditeur, &$prenomsAuditeur) {
            // ?? D�sactiver hooks si existants
            if (property_exists(\App\Models\Auditeur::class, 'ignoreHooks')) {
                \App\Models\Auditeur::$ignoreHooks = true;
            }
            // ?? Auditeur
            $auditeur = Auditeur::findOrFail($id);
            $ancienMatricule = $auditeur->Matricule;
            $centre = strtoupper($auditeur->centre ?? '');
            $mailOriginal = $auditeur->mail;
            $nomAuditeur = $auditeur->nom;
            $prenomsAuditeur = $auditeur->prenoms;
            // Classe ouverte + école
            $classeId = (int) $request->classe_id; // classe choisie telle quelle (même fermée)
            $classe = Classe::with('filiere.ecole')->findOrFail($classeId);
            $ecole  = $classe->filiere->ecole;
            $classeNom = $classe->nom;
            $ecoleAbreviation = $ecole->abreviation;
            // ?? Pr�fixe matricule
            $prefix = strtoupper($ecole->abreviation . $classe->nom . $centre);
            $prefix = preg_replace('/[^A-Z0-9]/', '', $prefix);
            // ?? Dernier matricule de la M�ME classe
            $lastMatricule = $classe->auditeurs()
                ->where('Matricule', 'like', $prefix . '%')
                ->orderByRaw(
                    'CAST(SUBSTRING(Matricule, LENGTH(?) + 1) AS UNSIGNED) DESC',
                    [$prefix]
                )
                ->value('Matricule');
            // ?? Calcul du prochain num�ro (>= 900 OBLIGATOIRE)
            if ($lastMatricule) {
                preg_match('/(\d+)$/', $lastMatricule, $matches);
                $lastNumber = (int) ($matches[1] ?? 0);
                if ($lastNumber < 900) {
                    $nextNumber = 900;
                } else {
                    $nextNumber = $lastNumber + 1;
                }
            } else {
                $nextNumber = 900;
            }
            // ?? S�curit� anti-doublon
            do {
                $exists = Auditeur::where('Matricule', $prefix . $nextNumber)->exists();
                if ($exists) {
                    $nextNumber++;
                }
            } while ($exists);
            // ?? Nouveau matricule final
            $nouveauMatricule = $prefix . $nextNumber;
            // ?? Mise � jour matricule
            $auditeur->update([
                'Matricule' => $nouveauMatricule,
                'etape'     => 1
            ]);
            // Changement de classe (classe choisie, ouverte ou fermée)
            $auditeur->classes()->sync([$classeId]);
            // ?? R�initialiser �ch�ancier
            \App\Models\Echeancier::where('auditeur_id', $auditeur->id_auditeur)
                ->update([
                    'Etat' => 0,
                    'updated_at' => now()
                ]);
            // ?? Historique matricule
            \App\Models\MatriculeRotation::create([
                'ancien_matricule'  => $ancienMatricule,
                'nouveau_matricule' => $nouveauMatricule,
                'description'       => 'Report / changement de classe',
                'created_at'        => now(),
                'updated_at'        => now()
            ]);
            // Sauvegarder les donn�es pour l'email
            $auditeurData = $auditeur->toArray();
            // ?? R�activer hooks
            if (property_exists(\App\Models\Auditeur::class, 'ignoreHooks')) {
                \App\Models\Auditeur::$ignoreHooks = false;
            }
        });
        // ?? Envoi de l'email de notification apr�s la transaction
        $messageSuccess = "Report effectu�. Nouveau matricule : $nouveauMatricule";
        try {
            if (class_exists('App\Mail\ReportNotification')) {
                Mail::to($mailOriginal)->send(new \App\Mail\ReportNotification([
                    'nom' => $nomAuditeur,
                    'prenoms' => $prenomsAuditeur,
                    'ancien_matricule' => $ancienMatricule,
                    'nouveau_matricule' => $nouveauMatricule,
                    'classe' => $classeNom,
                    'ecole' => $ecoleAbreviation,
                    'email' => $mailOriginal
                ]));
                $messageSuccess .= ". Email envoy� � $mailOriginal";
            } else {
                \Log::warning('La classe ReportNotification n\'existe pas');
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email report: ' . $e->getMessage());
            $messageSuccess .= ". ?? Erreur lors de l'envoi de l'email.";
        }
        return $request->ajax() || $request->wantsJson()
            ? response()->json([
                'success' => true,
                'message' => $messageSuccess,
                'data' => [
                    'nouveau_matricule' => $nouveauMatricule,
                    'ancien_matricule' => $ancienMatricule
                ]
            ])
            : redirect()->back()->with(
                'success',
                $messageSuccess
            );
    } catch (\Exception $e) {
        \Log::error('Erreur report auditeur : ' . $e->getMessage());
        return $request->ajax()
            ? response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500)
            : back()->with('error', $e->getMessage());
    }
}
public function prospere(Request $request)
{
    $ecoleId = $request->query('ecole');
    $search = $request->query('search');
    $classeId = $request->query('classe_id');
    $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
    // Filtrer directement sur auditeurs.prospere == 1
    $query = Auditeur::with(['classes.filiere.ecole'])
        ->where('prospere', 1);
    if ($ecoleId) {
        $query->whereHas('classes.filiere', function ($q) use ($ecoleId) {
            $q->where('ecole_id', $ecoleId);
        });
    }
    if ($classeId) {
        $query->whereHas('classes', function ($q) use ($classeId) {
            $q->where('classes.id', $classeId);
        });
    }
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('nom', 'like', "%{$search}%")
              ->orWhere('prenoms', 'like', "%{$search}%")
              ->orWhere('Matricule', 'like', "%{$search}%")
              ->orWhere('mail', 'like', "%{$search}%")
              ->orWhere('contact_tel', 'like', "%{$search}%");
        });
    }
    $perPage = $classeId ? 10000 : 50;
    $auditeurs = $query->orderBy('nom')->paginate($perPage)->withQueryString();
    // Classes ouvertes uniquement (cible d'inscription des prospects)
    $classes = Classe::with(['filiere', 'promotion'])
        ->where('is_open', true)
        ->whereHas('promotion', fn($q) => $q->where('is_open', true))
        ->withCount(['auditeurs' => function ($q) {
            $q->where('prospere', 1); // Ne compter que les prospects
        }])
        ->orderBy('nom')
        ->get();
    $ecoles = Ecole::select('id', 'abreviation')->orderBy('abreviation')->get();
    return view('dashboard.pages.prospere', compact(
        'auditeurs', 'classes', 'ecoles', 'ecoleId', 'ecoleChoisie'
    ));
}
public function ProspereAuditeur(Request $request, $id)
{
    // 🔹 Validation
    $request->validate([
        'classe_id' => 'required|exists:classes,id'
    ]);
    // 🔹 Auditeur original
    $auditeur = Auditeur::findOrFail($id);
    // 🔹 Conserver toutes les données avant suppression
    $ancienMatricule = $auditeur->Matricule;
    $mailOriginal    = $auditeur->mail;
    $uuidOriginal    = $auditeur->uuid;
    $centreOriginal  = $auditeur->centre;
    $auditeurData = $auditeur->toArray();
    // 🔹 Supprimer l'ancien auditeur
    $auditeur->delete();
    // 🔹 Classe OUVERTE + école
    $classeId = $this->resolveOpenClasseId($request->classe_id);
    $classe = Classe::with('filiere.ecole')->find($classeId);
    $ecole  = $classe->filiere->ecole;
    // 🔹 Calculer numéro unique dans la classe
    $count  = \DB::table('auditeur_classe')
        ->where('classe_id', $classe->id)
        ->count() + 1;
    $numero = str_pad($count, 3, '0', STR_PAD_LEFT);
    // 🔹 Générer matricule unique
    $nouveauMatricule = $ecole->abreviation
                      . $classe->nom
                      . strtoupper($centreOriginal)
                      . $numero;
    // 🔹 Créer le nouvel auditeur avec les mêmes infos
    $newAuditeur = Auditeur::create([
        'matricule'         => $nouveauMatricule,
        'nom'               => $auditeurData['nom'],
        'prenoms'           => $auditeurData['prenoms'],
        'mail'              => $mailOriginal,
        'pays_residence'    => $auditeurData['pays_residence'],
        'indicatif_pays'    => $auditeurData['indicatif_pays'],
        'contact_tel'       => $auditeurData['contact_tel'],
        'numero_whatsapp'   => $auditeurData['numero_whatsapp'],
        'mot_de_passe'      => $auditeurData['mot_de_passe'],
        'centre'            => $centreOriginal,
        'ville_naissance'   => $auditeurData['ville_naissance'],
        'pays_naissance'    => $auditeurData['pays_naissance'],
        'ville_residence'   => $auditeurData['ville_residence'],
        'genre'             => $auditeurData['genre'],
        'genre_dossier'     => $auditeurData['genre_dossier'],
        'extrait'           => $auditeurData['extrait'],
        'carte_nationalite' => $auditeurData['carte_nationalite'],
        'photo'             => $auditeurData['photo'],
        'uuid'              => $uuidOriginal,
    ]);
    // 🔹 Attacher à la classe ouverte
    $newAuditeur->classes()->attach($classeId);
    // 🔹 Enregistrer la rotation de matricule
    \App\Models\MatriculeRotation::create([
        'ancien_matricule'  => $ancienMatricule,
        'nouveau_matricule' => $nouveauMatricule,
        'description'       => "Réinscription "
    ]);
    // 🔹 Retourner sur la page précédente avec un message
    return redirect()->back()->with('success', "Auditeur réinscrit avec succès. Nouveau matricule : $nouveauMatricule");
}
      public function Add_files()
    {
$ecoles = Ecole::with('filieres.classes')->get();
        return view('dashboard/pages/add_file', compact('ecoles'));
    }
public function files_store(Request $request)
{
    try {
        // Validation
        $request->validate([
            'ecole_id' => 'required|exists:ecoles,id',
            'classe_ids' => 'required|array|min:1',
            'classe_ids.*' => 'exists:classes,id',
            'titre' => 'required|string|max:255',
            'texte' => 'nullable|string',
            'message' => 'nullable|string',
            'signature' => 'nullable|string',
            'date_affichage' => 'nullable|date',
            'date_suppression' => 'nullable|date|after_or_equal:date_affichage',
            'file_path' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:10240'
        ], [
            'ecole_id.required' => 'Veuillez sélectionner une école.',
            'ecole_id.exists' => 'L\'école sélectionnée n\'existe pas.',
            'classe_ids.required' => 'Veuillez sélectionner au moins une classe.',
            'classe_ids.array' => 'Le format des classes sélectionnées est invalide.',
            'classe_ids.min' => 'Vous devez sélectionner au moins une classe.',
            'classe_ids.*.exists' => 'Une des classes sélectionnées n\'existe pas.',
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'date_affichage.date' => 'La date d\'affichage n\'est pas valide.',
            'date_suppression.date' => 'La date de suppression n\'est pas valide.',
            'date_suppression.after_or_equal' => 'La date de suppression doit être postérieure ou égale à la date d\'affichage.',
            'file_path.required' => 'Le fichier est obligatoire.',
            'file_path.file' => 'Le fichier uploadé n\'est pas valide.',
            'file_path.mimes' => 'Le fichier doit être au format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX ou ZIP.',
            'file_path.max' => 'Le fichier ne peut pas dépasser 10 MB.',
        ]);
        // Log pour débuggage
        Log::info('Début de création du fichier', [
            'titre' => $request->titre,
            'classe_ids' => $request->classe_ids,
            'has_file' => $request->hasFile('file_path')
        ]);
        // Création du fichier **sans le chemin du fichier** pour obtenir l'ID
        $fichier = Fichier::create([
            'titre' => $request->titre,
            'texte' => $request->texte,
            'message' => $request->message,
            'signature' => $request->signature,
            'date_affichage' => $request->date_affichage,
            'date_suppression' => $request->date_suppression,
            'file_path' => null
        ]);
        Log::info('Fichier créé avec ID: ' . $fichier->id);
        $fileName = null;
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            // Création du dossier public/fichiers s'il n'existe pas
            $folder = public_path('fichiers');
            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }
            // Utiliser l'ID comme nom de fichier
            $extension = $file->getClientOriginalExtension();
            $fileName = $fichier->id . '.' . $extension;
            // Déplacer le fichier dans le dossier
            $file->move($folder, $fileName);
            // Mettre à jour le chemin du fichier dans la base
            $fichier->update(['file_path' => $fileName]);
            Log::info('Fichier uploadé: ' . $fileName);
        }
        // Association avec les classes sélectionnées
        $fichier->classes()->sync($request->classe_ids);
        Log::info('Classes associées', ['classe_ids' => $request->classe_ids]);
        return redirect()->back()->with('success', 'Fichier enregistré avec succès. ID: ' . $fichier->id);
    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Erreur de validation', ['errors' => $e->errors()]);
        return redirect()->back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        Log::error('Erreur lors de l\'enregistrement du fichier', [
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ]);
        return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage())->withInput();
    }
}
/**
 * Afficher tous les fichiers de la messagerie
 */
public function see_file()
{
    // Récupérer tous les fichiers avec leurs classes associées
    $fichiers = Fichier::with('classes.filiere')
        ->orderBy('created_at', 'desc')
        ->get();
    return view('dashboard.pages.see_file', compact('fichiers'));
}
################ ecole
 public function add_school()
{
    $ecoles = Ecole::with(['filieres.specialisations'])->get();
    return view('dashboard.pages.add_school', compact('ecoles'));
}
public function storeschool(Request $request)
{
    $validated = $this->validateSchoolData($request);
    DB::beginTransaction();
    try {
        $ecole = Ecole::create([
            'nom' => $validated['nom'],
            'abreviation' => $validated['abreviation'],
            'telephone' => $validated['telephone'] ?? null,
            'adresse' => $validated['adresse'] ?? null,
            'lien_site' => $validated['lien_site'] ?? null,
        ]);
        $this->saveFilieres($ecole, $request);
        DB::commit();
        return redirect()->route('dashboard.add_school')
            ->with('success', 'École ajoutée avec succès !');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()])->withInput();
    }
}
public function updateSchool(Request $request, $id)
{
    $ecole = Ecole::findOrFail($id);
    $validated = $this->validateSchoolData($request);
    DB::beginTransaction();
    try {
        $ecole->update([
            'nom' => $validated['nom'],
            'abreviation' => $validated['abreviation'],
            'telephone' => $validated['telephone'] ?? null,
            'adresse' => $validated['adresse'] ?? null,
            'lien_site' => $validated['lien_site'] ?? null,
        ]);
        $this->updateFilieres($ecole, $request);
        DB::commit();
        return redirect()->route('dashboard.add_school')
            ->with('success', 'École modifiée avec succès !');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()])->withInput();
    }
}
public function destroyschool(Ecole $ecole)
{
    DB::beginTransaction();
    try {
        // Supprimer toutes les relations
        foreach ($ecole->filieres as $filiere) {
            $filiere->specialisations()->delete();
        }
        $ecole->filieres()->delete();
        $ecole->delete();
        DB::commit();
        return redirect()->route('dashboard.add_school')
            ->with('success', 'École supprimée avec succès !');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()]);
    }
}
// ================= MÉTHODES PRIVÉES =================
private function validateSchoolData(Request $request)
{
    return $request->validate([
        'nom' => 'required|string|max:255',
        'abreviation' => 'required|string|max:20',
        'telephone' => 'nullable|string|max:20',
        'adresse' => 'nullable|string|max:255',
        'lien_site' => 'nullable|url|max:255',
        'nom_filiere' => 'nullable|array',
        'nom_filiere.*' => 'required|string|max:255',
        'abreviation_filiere' => 'nullable|array',
        'abreviation_filiere.*' => 'required|string|max:20',
        'description_filiere' => 'nullable|array',
        'description_filiere.*' => 'nullable|string',
        'niveau_filiere' => 'nullable|array',
        'niveau_filiere.*' => 'required|in:Bachelor,Master,Doctorat',
        'filiere_id' => 'nullable|array',
        'specialisation_nom' => 'nullable|array',
        'specialisation_abreviation' => 'nullable|array',
        'specialisation_filiere_id' => 'nullable|array',
        'specialisation_id' => 'nullable|array',
    ]);
}
private function saveFilieres(Ecole $ecole, Request $request)
{
    $noms = $request->input('nom_filiere', []);
    $abrevs = $request->input('abreviation_filiere', []);
    $descs = $request->input('description_filiere', []);
    $niveaux = $request->input('niveau_filiere', []);
    foreach ($noms as $index => $nom) {
        if (empty(trim($nom))) continue;
        $filiere = Filiere::create([
            'ecole_id' => $ecole->id,
            'nom' => trim($nom),
            'abreviation' => trim($abrevs[$index] ?? ''),
            'description' => trim($descs[$index] ?? '') ?: null,
            'niveau' => $niveaux[$index],
            'nb_promo' => 0,
        ]);
        if ($niveaux[$index] === "Master") {
            $this->saveSpecialisations($filiere, $request, $index);
        }
    }
}
private function saveSpecialisations(Filiere $filiere, Request $request, $filiereIndex)
{
    $noms = $request->input('specialisation_nom', []);
    $abrevs = $request->input('specialisation_abreviation', []);
    $filiereIds = $request->input('specialisation_filiere_id', []);
    $filiereKey = "filiere_{$filiereIndex}";
    foreach ($noms as $index => $nom) {
        if (($filiereIds[$index] ?? null) !== $filiereKey) continue;
        if (empty(trim($nom))) continue;
        Specialisation::create([
            'nom' => trim($nom),
            'abreviation' => trim($abrevs[$index] ?? '') ?: null,
            'filiere_id' => $filiere->id,
        ]);
    }
}
// ✅ VERSION SIMPLIFIÉE de updateFilieres
private function updateFilieres(Ecole $ecole, Request $request)
{
    $noms = $request->input('nom_filiere', []);
    $abrevs = $request->input('abreviation_filiere', []);
    $descs = $request->input('description_filiere', []);
    $niveaux = $request->input('niveau_filiere', []);
    $ids = $request->input('filiere_id', []);
    $idsTraites = [];
    foreach ($noms as $index => $nom) {
        if (empty(trim($nom))) continue;
        $id = $ids[$index] ?? null;
        // Mise à jour ou création
        if ($id && $filiere = Filiere::find($id)) {
            // MAJ filière existante
            $filiere->update([
                'nom' => trim($nom),
                'abreviation' => trim($abrevs[$index] ?? ''),
                'description' => trim($descs[$index] ?? '') ?: null,
                'niveau' => $niveaux[$index],
            ]);
            $idsTraites[] = $id;
            // MAJ spécialisations
            if ($niveaux[$index] === "Master") {
                $this->updateSpecialisations($filiere, $request, $index);
            } else {
                $filiere->specialisations()->delete();
            }
        } else {
            // Nouvelle filière
            $filiere = Filiere::create([
                'ecole_id' => $ecole->id,
                'nom' => trim($nom),
                'abreviation' => trim($abrevs[$index] ?? ''),
                'description' => trim($descs[$index] ?? '') ?: null,
                'niveau' => $niveaux[$index],
                'nb_promo' => 0,
            ]);
            $idsTraites[] = $filiere->id;
            if ($niveaux[$index] === "Master") {
                $this->saveSpecialisations($filiere, $request, $index);
            }
        }
    }
    // Supprimer les filières non utilisées (sauf si elles ont des classes)
    $ecole->filieres()
        ->whereNotIn('id', $idsTraites)
        ->whereDoesntHave('classes')
        ->delete();
}
// ✅ VERSION SIMPLIFIÉE de updateSpecialisations
private function updateSpecialisations(Filiere $filiere, Request $request, $filiereIndex)
{
    $noms = $request->input('specialisation_nom', []);
    $abrevs = $request->input('specialisation_abreviation', []);
    $filiereIds = $request->input('specialisation_filiere_id', []);
    $ids = $request->input('specialisation_id', []);
    $filiereKey = "filiere_{$filiereIndex}";
    $idsTraites = [];
    foreach ($noms as $index => $nom) {
        if (($filiereIds[$index] ?? null) !== $filiereKey) continue;
        if (empty(trim($nom))) continue;
        $id = $ids[$index] ?? null;
        if ($id && $spec = Specialisation::find($id)) {
            // MAJ spécialisation existante
            $spec->update([
                'nom' => trim($nom),
                'abreviation' => trim($abrevs[$index] ?? '') ?: null,
            ]);
            $idsTraites[] = $id;
        } else {
            // Nouvelle spécialisation
            $spec = Specialisation::create([
                'nom' => trim($nom),
                'abreviation' => trim($abrevs[$index] ?? '') ?: null,
                'filiere_id' => $filiere->id,
            ]);
            $idsTraites[] = $spec->id;
        }
    }
    // Supprimer les specs non utilisées (sauf si elles ont des classes)
    $filiere->specialisations()
        ->whereNotIn('id', $idsTraites)
        ->whereDoesntHave('classes')
        ->delete();
}
##################Promotion
// Afficher le formulaire + liste
public function add_promo()
{
    $ecoles = Ecole::with('filieres')->get(); // on charge aussi les filières
    $promotions = Promotion::with(['ecole', 'classes'])->latest()->get();
    return view('dashboard/pages/add_promo', compact('ecoles', 'promotions'));
}
public function storepromo(Request $request)
{
    $request->validate([
        'ecole_id' => 'required|exists:ecoles,id',
        'nom' => 'required|string',
        'annee_debut' => 'required|date',
        'annee_fin' => 'required|date|after_or_equal:annee_debut',
        'type_rentree' => 'required|in:normale,decalee',
        'filieres' => 'nullable|array',
        'filieres.*' => 'exists:filieres,id',
    ]);
    $promotion = Promotion::create($request->only([
        'ecole_id', 'nom', 'annee_debut', 'annee_fin', 'type_rentree'
    ]));
    $filieresSelectionnees = $request->filieres ?? Filiere::where('ecole_id', $promotion->ecole_id)
        ->where('actif', 1)
        ->pluck('id')
        ->toArray();
    $filieres = Filiere::whereIn('id', $filieresSelectionnees)
        ->where('actif', 1)
        ->get();
    foreach ($filieres as $filiere) {
        /* ============================================================
         |  Incrémenter d’abord la filière
         ============================================================ */
        $filiere->increment('nb_promo');
        $numeroFiliere = $filiere->nb_promo;
        /* =======================
         | Bachelor & Doctorat
         ======================= */
        if (in_array($filiere->niveau, ['Bachelor', 'Doctorat'])) {
            Classe::create([
                'promotion_id'      => $promotion->id,
                'filiere_id'        => $filiere->id,
                'niveau'            => $filiere->niveau,
                'numero_classe'     => 1,
                'nom'               => $filiere->abreviation .  $numeroFiliere,
                'specialisation_id' => 0,
                'is_open'           => true,
            ]);
        }
        /* =======================
         | MASTER
         ======================= */
        elseif (strtoupper($filiere->niveau) === 'MASTER') {
            /* ---- Master 1 ---- */
            if (strtoupper($filiere->nom) !== 'COMPLEXITE') {
                Classe::create([
                    'promotion_id'      => $promotion->id,
                    'filiere_id'        => $filiere->id,
                    'niveau'            => 'Master',
                    'numero_classe'     => 1,
                    'nom'               => $filiere->abreviation . '1' . $numeroFiliere,
                    'specialisation_id' => 0,
                    'is_open'           => true,
                ]);
            }
            /* ---- Master 2 ---- */
            $specialisations = $filiere->specialisations;
            if ($specialisations->count() > 0) {
                foreach ($specialisations as $spec) {
                    // ✅ Incrémenter d’abord la spécialisation
                    $spec->increment('nb_promo');
                    $numeroSpec = $spec->nb_promo;
                    Classe::create([
                        'promotion_id'      => $promotion->id,
                        'filiere_id'        => $filiere->id,
                        'niveau'            => 'Master',
                        'numero_classe'     => 2,
                        'nom'               => $spec->abreviation . '2' . $numeroSpec,
                        'specialisation_id' => $spec->id,
                        'is_open'           => true,
                    ]);
                }
            } else {
                Classe::create([
                    'promotion_id'      => $promotion->id,
                    'filiere_id'        => $filiere->id,
                    'niveau'            => 'Master',
                    'numero_classe'     => 2,
                    'nom'               => $filiere->abreviation . '2' . $numeroFiliere,
                    'specialisation_id' => 0,
                    'is_open'           => true,
                ]);
            }
        }
    }
    return redirect()->back()->with('success', 'Promotion créée avec succès !');
}
// Toggle ouverture/fermeture d'une promotion
public function togglePromotion(Request $request, $id)
{
    $promo = Promotion::findOrFail($id);
    // IDs des auditeurs rattachés aux classes de CETTE promotion uniquement
    $auditeursIds = \DB::table('auditeur_classe')
        ->join('classes', 'auditeur_classe.classe_id', '=', 'classes.id')
        ->where('classes.promotion_id', $promo->id)
        ->pluck('auditeur_classe.auditeur_id');
    DB::beginTransaction();
    try {
        if ($promo->is_open) {
            // ── FERMETURE de cette promotion seulement ──
            // Les auditeurs sans échéancier passent en "prospère"
            if ($auditeursIds->isNotEmpty()) {
                \DB::table('auditeurs')
                    ->whereIn('id_auditeur', $auditeursIds)
                    ->whereNotExists(function ($q) {
                        $q->select(\DB::raw(1))
                          ->from('echeanciers')
                          ->whereColumn('auditeurs.id_auditeur', 'echeanciers.auditeur_id');
                    })
                    ->update(['prospere' => 1]);
            }
            $promo->is_open = false;
            $promo->closed_at = now();
            // Fermer aussi toutes les classes de cette promotion
            Classe::where('promotion_id', $promo->id)->update(['is_open' => false]);
        } else {
            // ── OUVERTURE de cette promotion seulement ──
            // Les autres promotions ne sont pas touchées
            if ($auditeursIds->isNotEmpty()) {
                \DB::table('auditeurs')
                    ->whereIn('id_auditeur', $auditeursIds)
                    ->update(['prospere' => 0]);
            }
            $promo->is_open = true;
            // Ouvrir aussi toutes les classes de cette promotion
            Classe::where('promotion_id', $promo->id)->update(['is_open' => true]);
        }
        $promo->save();
        DB::commit();
        return response()->json([
            'success' => true,
            'is_open' => $promo->is_open,
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Erreur togglePromotion: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur : ' . $e->getMessage(),
        ], 500);
    }
}
// Toggle ouverture/fermeture de classe
public function toggleClasse(Request $request, $id)
{
    $classe = Classe::with('promotion')->findOrFail($id);
    // Impossible d'ouvrir une classe dont la promotion est fermée
    if (!$classe->is_open && !optional($classe->promotion)->is_open) {
        return response()->json([
            'success' => false,
            'message' => "Ouvrez d'abord la promotion de cette classe.",
        ], 422);
    }
    $auditeursIds = \DB::table('auditeur_classe')
        ->where('classe_id', $classe->id)
        ->pluck('auditeur_id');
    DB::beginTransaction();
    try {
        if ($classe->is_open) {
            // ── FERMETURE de cette classe seulement ──
            if ($auditeursIds->isNotEmpty()) {
                \DB::table('auditeurs')
                    ->whereIn('id_auditeur', $auditeursIds)
                    ->whereNotExists(function ($q) {
                        $q->select(\DB::raw(1))
                          ->from('echeanciers')
                          ->whereColumn('auditeurs.id_auditeur', 'echeanciers.auditeur_id');
                    })
                    ->update(['prospere' => 1]);
            }
            $classe->is_open = false;
        } else {
            // ── OUVERTURE de cette classe seulement ──
            if ($auditeursIds->isNotEmpty()) {
                \DB::table('auditeurs')
                    ->whereIn('id_auditeur', $auditeursIds)
                    ->update(['prospere' => 0]);
            }
            $classe->is_open = true;
        }
        $classe->save();
        DB::commit();
        return response()->json([
            'success' => true,
            'is_open' => $classe->is_open,
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Erreur toggleClasse: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur : ' . $e->getMessage(),
        ], 500);
    }
}
public function destroy_files($id)
{
    // Récupérer le fichier
    $fichier = Fichier::findOrFail($id);
    // Supprimer le fichier physique si il existe
    if ($fichier->file_path && file_exists(public_path($fichier->file_path))) {
        unlink(public_path($fichier->file_path));
    }
    // Supprimer les relations many-to-many avec les classes
    $fichier->classes()->detach();
    // Supprimer le fichier de la base de données
    $fichier->delete();
    return redirect()->back()->with('success', 'Fichier supprimé avec succès.');
}
##########test
    // Affiche le formulaire
   public function test1()
{
    // Charger les écoles avec leurs filières et classes
    $ecoles = Ecole::with('filieres.classes')->get();
    // Retourner la vue en passant les données
    return view('test.test1', compact('ecoles'));
}
    // Traite le formulaire
       // Traite le formulaire
public function storeTest1(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenoms' => 'required|string|max:255',
        'mail' => 'required|email',
        'extrait' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'carte_nationalite' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'mot_de_passe' => 'required|string|min:6',
        'genre' => 'required|string',
        'genre_dossier' => 'required|string',
        'classe_id' => 'required|exists:classes,id',
    ]);
    // 🔹 Récupérer classe OUVERTE et école
    $classeId = $this->resolveOpenClasseId($request->classe_id);
    $classe = Classe::with('filiere.ecole')->find($classeId);
    $ecole = $classe->filiere->ecole;
    // 🔹 Calculer numéro dans la classe
    $count = $classe->auditeurs()->count() + 1;
    $numero = str_pad($count, 3, '0', STR_PAD_LEFT);
    // 🔹 Générer matricule
    $matricule = $ecole->abreviation . $classe->nom . strtoupper($request->centre) . $numero;
    // 🔹 Générer un "UUID humain" : mélange lettres + chiffres + tirets
    function generateHumanUUID($length = 8) {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $part1 = substr(str_shuffle($chars), 0, 3);
        $part2 = substr(str_shuffle($chars), 0, 3);
        $part3 = substr(str_shuffle($chars), 0, 2);
        return "$part1-$part2$part3"; // ex : A22-AZA12
    }
    $humanUUID = generateHumanUUID();
    // 🔹 Créer auditeur
    $auditeur = Auditeur::create([
        'matricule' => $matricule,
        'uuid' => $humanUUID,
        'nom' => $request->nom,
        'prenoms' => $request->prenoms,
        'mail' => $request->mail,
        'pays_residence' => $request->pays_residence,
        'indicatif_pays' => $request->indicatif_pays,
        'contact_tel' => $request->contact_tel,
        'numero_whatsapp' => $request->numero_whatsapp,
        'mot_de_passe' => $request->mot_de_passe,
        'centre' => $request->centre,
        'ville_naissance' => $request->ville_naissance,
        'pays_naissance' => $request->pays_naissance,
        'ville_residence' => $request->ville_residence,
        'genre' => $request->genre,
        'genre_dossier' => $request->genre_dossier,
    ]);
    // 🔹 Gestion fichiers avec le "UUID humain"
    foreach(['extrait','photo','carte_nationalite'] as $file) {
        if ($request->hasFile($file)) {
            $uploaded = $request->file($file);
            $folder = match($file) {
                'photo' => 'photos',
                'extrait' => 'extraits',
                'carte_nationalite' => 'cartes',
            };
            $pathFolder = public_path($folder);
            if(!file_exists($pathFolder)) mkdir($pathFolder, 0777, true);
            $fileName = $humanUUID . '_' . $file . '.' . $uploaded->getClientOriginalExtension();
            $uploaded->move($pathFolder, $fileName);
            $auditeur->$file = "$folder/$fileName";
        }
    }
    $auditeur->save();
    // 🔹 Lier à la classe ouverte
    $auditeur->classes()->attach($classeId);
    return redirect()->route('test1')
        ->with('success', "Auditeur enregistré avec succès ! Matricule : $matricule");
}
#########
  public function Error404(Request $request)
    {
        // Récupère l'URL précédente et la passe à la vue (sécurisé)
        $previous = url()->previous();
        return response()->view('errors.404', ['previousUrl' => $previous], 404);
    }
    public function Error403(Request $request)
    {
        // Récupère l'URL précédente et la passe à la vue (sécurisé)
        $previous = url()->previous();
        return response()->view('errors.403', ['previousUrl' => $previous], 403);
    }
     public function Error504(Request $request)
    {
        // Récupère l'URL précédente et la passe à la vue (sécurisé)
        $previous = url()->previous();
        return response()->view('errors.504', ['previousUrl' => $previous], 504);
    }
##########test d'admission
public function Test_admission(Request $request)
{
    $ecoleId       = $request->query('ecole');
    $search        = $request->query('search');
    $classeId      = $request->query('classe_id');
    $sortField     = $request->query('sort_field', 'nom');
    $sortDirection = $request->query('sort_direction', 'asc');
    $period        = $request->query('period');    // week | month | trimestre
    $etatTest      = $request->query('etat_test'); // '' | '0' | '1' | 'invite' | 'en_cours' | 'expire' | 'non_invite'
    $ecoleChoisie = $ecoleId ? Ecole::find($ecoleId) : null;
    // ── 1. Base query ──────────────────────────────────────────────────────────
    $query = Recrutement::where('refus', 0)
        ->whereIn('dossier', [3, 4])
        ->whereHas('auditeur.classes.filiere', function ($q) use ($ecoleId) {
            if ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            }
        })
        // ── FILTRE : EXCLURE LES AUDITEURS DONT etape == 1 ────────────────────
        ->whereHas('auditeur', function ($q) {
            $q->where('etape', '!=', 1)
              ->orWhereNull('etape');
        })
        ->with([
            'auditeur' => function ($q) {
                $q->select(
                    'id_auditeur', 'nom', 'prenoms', 'mail', 'contact_tel',
                    'Matricule', 'photo', 'extrait', 'carte_nationalite',
                    'date_naissance', 'nationalite', 'pays_residence',
                    'ville_residence', 'adresse', 'indicatif_pays',
                    'indicatif_whatsapp', 'numero_whatsapp', 'centre',
                    'centre_seminaire', 'type_inscription', 'statut',
                    'lettre_motivation', 'created_at', 'etape'
                );
            },
            'auditeur.classes.filiere.ecole',
            'auditeur.testInvitations' => function ($q) {
                $q->with('test')->latest();
            },
            'auditeur.parcours_professionnel',
            'auditeur.experiences_professionnelles',
            'auditeur.parcours_universitaires',
            'auditeur.formations_certificats',
            'testAdmi',
        ]);
    // ── 2. Filtre classe / promotion ouverte ──────────────────────────────────
    if ($classeId) {
        $query->whereHas('auditeur.classes', function ($q) use ($classeId) {
            $q->where('classes.id', $classeId);
        });
    } else {
        $toutesLesClasses = Classe::with(['filiere', 'promotion'])->get();
        $classesEcole = $ecoleId
            ? $toutesLesClasses->filter(
                fn($c) => optional($c->filiere)->ecole_id === (int) $ecoleId
              )
            : $toutesLesClasses;
        $classeIdsPromoOuverte = $classesEcole
            ->filter(fn($c) => optional($c->promotion)->is_open == true && $c->is_open)
            ->pluck('id')
            ->toArray();
        if (!empty($classeIdsPromoOuverte)) {
            $query->whereHas('auditeur.classes', function ($q) use ($classeIdsPromoOuverte) {
                $q->whereIn('classes.id', $classeIdsPromoOuverte);
            });
        }
    }
    // ── 3. Filtre recherche texte ─────────────────────────────────────────────
    if ($search) {
        $query->whereHas('auditeur', function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('nom',          'like', "%{$search}%")
                    ->orWhere('prenoms',     'like', "%{$search}%")
                    ->orWhere('Matricule',   'like', "%{$search}%")
                    ->orWhere('mail',        'like', "%{$search}%")
                    ->orWhere('contact_tel', 'like', "%{$search}%");
            });
        });
    }
    // ── 4. Filtre période (sur created_at de l'auditeur) ──────────────────────
    if ($period) {
        $from = match ($period) {
            'week'      => now()->subWeek(),
            'month'     => now()->subMonth(),
            'trimestre' => now()->subMonths(3),
            default     => null,
        };
        if ($from) {
            $query->whereHas('auditeur', function ($q) use ($from) {
                $q->where('created_at', '>=', $from);
            });
        }
    }
    // ── 5. Filtre état test ───────────────────────────────────────────────────
    if ($etatTest !== null && $etatTest !== '') {
        switch ($etatTest) {
            case 'non_invite':
                $query->whereHas('auditeur', fn($q) => $q->doesntHave('testInvitations'));
                break;
            case 'invite':
                $query->whereHas('auditeur.testInvitations');
                break;
            case '1':
                $query->whereHas('testAdmi', fn($q) => $q->where('etat_test', 1));
                break;
        }
    }
    // ── 6. Tri ────────────────────────────────────────────────────────────────
    $auditeurSubquery = fn(string $col) => Auditeur::select($col)
        ->whereColumn('auditeurs.id_auditeur', 'recrutements.auditeur_id');
    switch ($sortField) {
        case 'date':
            $query->orderBy(
                Auditeur::select('created_at')
                    ->whereColumn('auditeurs.id_auditeur', 'recrutements.auditeur_id'),
                $sortDirection
            );
            break;
        case 'matricule':
            $query->orderBy($auditeurSubquery('Matricule'), $sortDirection);
            break;
        case 'prenom':
            $query->orderBy($auditeurSubquery('prenoms'), $sortDirection);
            break;
        case 'email':
            $query->orderBy($auditeurSubquery('mail'), $sortDirection);
            break;
        case 'telephone':
            $query->orderBy($auditeurSubquery('contact_tel'), $sortDirection);
            break;
        default: // nom
            $query->orderBy($auditeurSubquery('nom'), $sortDirection);
    }
    // ── 7. Pagination ─────────────────────────────────────────────────────────
    $perPage      = $classeId ? 10000 : 10;
    $recrutements = $query->paginate($perPage)->withQueryString();
    // ── 8. Créer les test_admi manquants ──────────────────────────────────────
    $needsReload = false;
    foreach ($recrutements as $recrutement) {
        if (!$recrutement->testAdmi) {
            TestAdmi::create([
                'auditeur_id' => $recrutement->auditeur_id,
                'nb_mess'     => 0,
                'etat_test'   => 0,
            ]);
            $needsReload = true;
        }
    }
    if ($needsReload) {
        $recrutements = $query->paginate($perPage)->withQueryString();
    }
    // ── 9. Données annexes ────────────────────────────────────────────────────
    $classes = Classe::with(['filiere', 'promotion'])->orderBy('nom')->get();
    $ecoles  = Ecole::select('id', 'abreviation')->orderBy('abreviation')->get();
    $correcteurs = User::where('role', 'correcteur')
        ->where('statut', 'actif')
        ->select((new User)->getKeyName(), 'nom', 'prenom', 'email')
        ->get()
        ->map(fn($u) => ['id' => $u->getKey(), 'nom' => $u->nom . ' ' . $u->prenom, 'email' => $u->email]);
    $jurys = User::where('role', 'jury')
        ->where('statut', 'actif')
        ->select((new User)->getKeyName(), 'nom', 'prenom', 'email')
        ->get()
        ->map(fn($u) => ['id' => $u->getKey(), 'nom' => $u->nom . ' ' . $u->prenom, 'email' => $u->email]);
    $testsActifs = Test::where('actif', true)->with('filiere')->get();
    return view('dashboard.pages.test_admission', compact(
        'recrutements',
        'ecoles',
        'ecoleId',
        'ecoleChoisie',
        'classes',
        'correcteurs',
        'jurys',
        'testsActifs',
        'sortField',
        'sortDirection',
        'period',
        'etatTest'
    ));
}
public function envoyerMessageTest(Request $request)
{
    try {
        // Log pour debug
        \Log::info('📥 Données reçues:', $request->all());
        // Validation (correcteurs et jury OPTIONNELS)
        $request->validate([
            'id_auditeur' => 'required|integer',
            'email' => 'required|email',
            'message' => 'required|string',
            'correcteur1' => 'nullable|email',
            'correcteur2' => 'nullable|email',
            'jury' => 'nullable|email',
        ], [
            'id_auditeur.required' => 'L\'ID de l\'auditeur est requis',
            'id_auditeur.integer' => 'L\'ID de l\'auditeur doit être un nombre',
            'email.required' => 'L\'email du destinataire est requis',
            'email.email' => 'L\'email n\'est pas valide',
            'message.required' => 'Le message est requis',
        ]);
        \Log::info('✅ Validation passée');
        // Récupérer l'auditeur
        $auditeur = Auditeur::where('id_auditeur', $request->id_auditeur)->firstOrFail();
        \Log::info('✅ Auditeur trouvé:', [
            'id' => $auditeur->id_auditeur,
            'nom' => $auditeur->nom
        ]);
        // Préparer les CC (FILTRER les valeurs vides)
        $cc = array_filter([
            $request->correcteur1,
            $request->correcteur2,
            $request->jury
        ]);
        \Log::info('📧 Destinataires CC:', $cc);
        // Envoyer l'email
        $mail = new TestAdmissionMail($request->message, $auditeur->nom);
        $mailInstance = Mail::to($request->email);
        // Ajouter les CC seulement s'il y en a
        if (!empty($cc)) {
            $mailInstance->cc($cc);
            \Log::info('✅ CC ajoutés');
        } else {
            \Log::info('ℹ️ Aucun CC');
        }
        $mailInstance->send($mail);
        \Log::info('✅ Email envoyé');
        // Incrémenter nb_mess (ne pas toucher à etat_test)
        $test = TestAdmi::firstOrCreate(
            ['auditeur_id' => $request->id_auditeur],
            ['nb_mess' => 0, 'etat_test' => 0]
        );
        $test->increment('nb_mess');
        \Log::info('✅ nb_mess incrémenté:', ['nb_mess' => $test->nb_mess]);
        // ===== AJOUT ACTIVITY LOG =====
        $ccListe = !empty($cc) ? implode(', ', $cc) : 'Aucun CC';
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Envoi message test',
            'description' => "Envoi d'un message test à l'auditeur : {$auditeur->Matricule} ({$request->email})" . ($ccListe !== 'Aucun CC' ? " - CC: {$ccListe}" : ""),
            'table_name' => 'test_admis',
            'record_id' => $test->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        // Redirection avec message de succès
        return redirect()->route('Test_admission', ['ecole' => request()->query('ecole')])
                       ->with('success', '✅ Message envoyé avec succès à ' . $auditeur->nom . ' (' . $request->email . ')');
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        \Log::error('❌ Auditeur non trouvé', [
            'id_auditeur' => $request->id_auditeur ?? 'N/A'
        ]);
        // ===== AJOUT ACTIVITY LOG (ERREUR) =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Envoi message test - Erreur',
                'description' => "Tentative d'envoi de message échouée : Auditeur introuvable (ID: " . ($request->id_auditeur ?? 'N/A') . ")",
                'table_name' => 'test_admis',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()
                       ->with('error', '❌ Auditeur introuvable avec l\'ID : ' . ($request->id_auditeur ?? 'N/A'))
                       ->withInput();
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('❌ Erreur de validation', [
            'errors' => $e->errors()
        ]);
        // ===== AJOUT ACTIVITY LOG (ERREUR VALIDATION) =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Envoi message test - Erreur validation',
                'description' => "Erreur de validation lors de l'envoi de message : " . json_encode($e->errors()),
                'table_name' => 'test_admis',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()
                       ->withErrors($e->validator)
                       ->withInput();
    } catch (\Exception $e) {
        \Log::error('❌ Erreur générale envoi email', [
            'error' => $e->getMessage(),
            'id_auditeur' => $request->id_auditeur ?? 'N/A',
            'trace' => $e->getTraceAsString()
        ]);
        // ===== AJOUT ACTIVITY LOG (ERREUR GENERALE) =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Envoi message test - Erreur générale',
                'description' => "Erreur générale lors de l'envoi de message : " . $e->getMessage(),
                'table_name' => 'test_admis',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()
                       ->with('error', '❌ Erreur lors de l\'envoi : ' . $e->getMessage())
                       ->withInput();
    }
}
/**
 * Envoyer une invitation pour un test d'admission
 */
/**
 * Envoyer une invitation pour un test d'admission
 */
public function envoyerInvitationTest(Request $request)
{
    try {
        // Validation
        $validated = $request->validate([
            'test_id' => 'required|exists:tests,id',
            'auditeur_id' => 'required|integer',
            'date_limite' => 'nullable|date|after:now',
            'message' => 'nullable|string'
        ], [
            'test_id.required' => 'Le test est requis',
            'test_id.exists' => 'Le test sélectionné n\'existe pas',
            'auditeur_id.required' => 'L\'auditeur est requis',
            'date_limite.after' => 'La date limite doit être dans le futur'
        ]);
        // Récupérer l'auditeur
        $auditeur = Auditeur::where('id_auditeur', $validated['auditeur_id'])->firstOrFail();
        // Récupérer le test
        $test = Test::findOrFail($validated['test_id']);
        // Vérifier si une invitation existe déjà
        $invitationExistante = \App\Models\TestInvitation::where('test_id', $validated['test_id'])
            ->where('auditeur_id', $validated['auditeur_id'])
            ->first();
        if ($invitationExistante) {
            // ===== AJOUT ACTIVITY LOG (DOUBLON) =====
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Envoi invitation test - Doublon',
                'description' => "Tentative d'envoi d'invitation pour l'auditeur {$auditeur->Matricule} au test \"{$test->titre}\" - C'est la 2ème fois que cet auditeur est invité à ce test",
                'table_name' => 'test_invitations',
                'record_id' => $invitationExistante->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'warning',
            ]);
            // ===== FIN AJOUT =====
            return redirect()->back()
                ->with('error', 'Cet auditeur a déjà été invité pour ce test.')
                ->withInput();
        }
        // Créer l'invitation - CORRECTION: utilisation de $validated au lieu de $request
        $invitation = \App\Models\TestInvitation::create([
            'test_id' => $validated['test_id'],
            'auditeur_id' => $validated['auditeur_id'],
            'date_invitation' => now(),
            'date_limite' => $validated['date_limite'] ?? null, // CORRECTION: utilisation de ?? null
            'statut' => 'invite',
            'message' => $validated['message'] ?? null // CORRECTION: utilisation de ?? null
        ]);
        // Envoyer l'email avec la classe Mailable - CORRECTION: utilisation de ?? null
        $mail = new \App\Mail\TestInvitationMail(
            $test,
            $auditeur,
            $validated['message'] ?? null,
            $validated['date_limite'] ?? null
        );
        Mail::to($auditeur->mail)->send($mail);
        \Log::info('✅ Invitation test envoyée', [
            'test_id' => $validated['test_id'],
            'auditeur_id' => $validated['auditeur_id']
        ]);
        // ===== AJOUT ACTIVITY LOG (SUCCÈS) =====
        // CORRECTION: vérification sécurisée de date_limite
        $dateLimite = isset($validated['date_limite']) && $validated['date_limite']
            ? date('d/m/Y H:i', strtotime($validated['date_limite']))
            : 'Non définie';
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Envoi invitation test',
            'description' => "Invitation envoyée à l'auditeur {$auditeur->Matricule} pour le test \"{$test->titre}\" - Date limite: {$dateLimite}",
            'table_name' => 'test_invitations',
            'record_id' => $invitation->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->back()
            ->with('success', "Invitation envoyée avec succès à {$auditeur->nom} pour le test \"{$test->titre}\"");
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        \Log::error('❌ Auditeur ou test non trouvé', [
            'error' => $e->getMessage()
        ]);
        // ===== AJOUT ACTIVITY LOG (ERREUR) =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Envoi invitation test - Erreur',
                'description' => "Tentative d'envoi d'invitation échouée : Auditeur ou test introuvable",
                'table_name' => 'test_invitations',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()
            ->with('error', 'Auditeur ou test introuvable')
            ->withInput();
    } catch (\Illuminate\Validation\ValidationException $e) {
        // ===== AJOUT ACTIVITY LOG (ERREUR VALIDATION) =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Envoi invitation test - Erreur validation',
                'description' => "Erreur de validation lors de l'envoi d'invitation : " . json_encode($e->errors()),
                'table_name' => 'test_invitations',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()
            ->withErrors($e->validator)
            ->withInput();
    } catch (\Exception $e) {
        \Log::error('❌ Erreur lors de l\'envoi de l\'invitation test', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        // ===== AJOUT ACTIVITY LOG (ERREUR GENERALE) =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Envoi invitation test - Erreur générale',
                'description' => "Erreur générale lors de l'envoi d'invitation : " . $e->getMessage(),
                'table_name' => 'test_invitations',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()
            ->with('error', 'Erreur lors de l\'envoi de l\'invitation : ' . $e->getMessage())
            ->withInput();
    }
}

// foncion de mise à jour de test

public function updateTest(Request $request, $id)
{
    $test = Test::with(['categories.questions.reponses'])->findOrFail($id);

    // 1. Mise à jour des informations principales du test
    $test->update([
        'titre'          => $request->input('titre'),
        'description'    => $request->input('description'),
        'duree_minutes'  => $request->input('duree_minutes'),
    ]);

    // 2. Mise à jour des catégories + questions + réponses
    if ($request->has('categories')) {
        foreach ($request->input('categories') as $categorieId => $categorieData) {

            $categorie = $test->categories()->find($categorieId);
            if (!$categorie) continue;

            // Mise à jour du nom de la catégorie
            $categorie->update([
                'nom' => $categorieData['nom'] ?? $categorie->nom,
            ]);

            // Mise à jour des questions
            if (isset($categorieData['questions'])) {
                foreach ($categorieData['questions'] as $questionId => $questionData) {

                    $question = $categorie->questions()->find($questionId);
                    if (!$question) continue;

                    $question->update([
                        'libelle' => $questionData['libelle'] ?? $question->libelle,
                        'type'    => $questionData['type'] ?? $question->type,
                        'score'   => $questionData['score'] ?? $question->score,
                    ]);

                    // Mise à jour des réponses
                    if (isset($questionData['reponses'])) {
                        foreach ($questionData['reponses'] as $reponseId => $reponseData) {

                            $reponse = $question->reponses()->find($reponseId);
                            if (!$reponse) continue;

                            $reponse->update([
                                'libelle'      => $reponseData['libelle'] ?? $reponse->libelle,
                                'score'        => $reponseData['score'] ?? $reponse->score,
                                'est_correcte' => isset($reponseData['est_correcte']) ? 1 : 0,
                            ]);
                        }
                    }
                }
            }
        }
    }

    return redirect()
        ->route('test.preview', $test->id)
        ->with('success', 'Le test a été mis à jour avec succès.');
}

 public function ckeditor_upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $allowedExtensions = ['jpg','jpeg','png','gif','mp4','webm','ogg'];
            $extension = strtolower($file->getClientOriginalExtension());
            if(!in_array($extension, $allowedExtensions)) {
                return response()->json([
                    'uploaded' => 0,
                    'error' => ['message' => 'Fichier non autorisé']
                ], 400);
            }
            $folder = public_path('medias');
            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move($folder, $filename);
            $url = asset('medias/'.$filename);
            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url
            ]);
        }
        return response()->json([
            'uploaded' => 0,
            'error' => ['message' => 'Aucun fichier reçu']
        ]);
    }
 // Affichage des personnalités
 // Affichage des personnalités
    public function Personnalite()
    {
        $personnalites = Personnalite::with(['filieres', 'ecoles'])->get(); // on charge filieres et ecoles
        $filieres = Filiere::all();
        $ecoles = Ecole::all();
        return view('dashboard.pages.personnalite', compact('personnalites', 'filieres', 'ecoles'));
    }
    // Stockage d'une nouvelle personnalité
    public function storePersonnalite(Request $request)
    {
        // Validation
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'metier' => 'required|string|max:255',
            'niveau' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'filieres' => 'nullable|array',
            'filieres.*' => 'exists:filieres,id',
            'ecoles' => 'nullable|array',
            'ecoles.*' => 'exists:ecoles,id',
        ]);
        // Création de la personnalité
        $personnalite = Personnalite::create([
            'nom' => $data['nom'],
            'metier' => $data['metier'],
            'niveau' => $data['niveau'] ?? null,
            'description' => $data['description'] ?? null,
            'photo' => null, // On va mettre à jour après upload
        ]);
        // Gestion des filières (pivot)
        if (!empty($data['filieres'])) {
            $personnalite->filieres()->sync($data['filieres']);
        }
        // Gestion des écoles (pivot)
        if (!empty($data['ecoles'])) {
            $personnalite->ecoles()->sync($data['ecoles']);
        }
        // Gestion de l'image
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            // Dossier cible
            $destinationPath = public_path('personnalites');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            // Nom du fichier = id de la personnalité + extension
            $fileName = $personnalite->id . '.' . $photo->getClientOriginalExtension();
            // Déplacement
            $photo->move($destinationPath, $fileName);
            // Mise à jour du chemin de la photo dans la DB
            $personnalite->photo = 'personnalites/' . $fileName;
            $personnalite->save();
        }
        return redirect()->route('personnalite.index')->with('success', 'Personnalité ajoutée avec succès !');
    }
    // Suppression d'une personnalité
    public function deletePersonnalite($id)
    {
        $personnalite = Personnalite::findOrFail($id);
        // Supprimer la photo si elle existe
        if ($personnalite->photo && File::exists(public_path($personnalite->photo))) {
            File::delete(public_path($personnalite->photo));
        }
        // Détacher les filières et écoles
        $personnalite->filieres()->detach();
        $personnalite->ecoles()->detach();
        // Supprimer la personnalité
        $personnalite->delete();
        return redirect()->route('personnalite.index')->with('success', 'Personnalité supprimée avec succès !');
    }
// Afficher le formulaire d'édition
public function editPersonnalite($id)
{
    $personnalite = Personnalite::with(['filieres', 'ecoles'])->findOrFail($id);
    $filieres = Filiere::all();
    $ecoles = Ecole::all();
    return view('dashboard.pages.personnalite-edit', compact('personnalite', 'filieres', 'ecoles'));
}
// Mettre à jour la personnalité
public function updatePersonnalite(Request $request, $id)
{
    $personnalite = Personnalite::findOrFail($id);
    // Validation
    $data = $request->validate([
        'nom' => 'required|string|max:255',
        'metier' => 'required|string|max:255',
        'niveau' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'filieres' => 'nullable|array',
        'filieres.*' => 'exists:filieres,id',
        'ecoles' => 'nullable|array',
        'ecoles.*' => 'exists:ecoles,id',
    ]);
    // Mise à jour des informations de base
    $personnalite->nom = $data['nom'];
    $personnalite->metier = $data['metier'];
    $personnalite->niveau = $data['niveau'] ?? null;
    $personnalite->description = $data['description'] ?? null;
    // Gestion de la nouvelle photo
    if ($request->hasFile('photo')) {
        // Supprimer l'ancienne photo si elle existe
        if ($personnalite->photo && File::exists(public_path($personnalite->photo))) {
            File::delete(public_path($personnalite->photo));
        }
        $photo = $request->file('photo');
        $destinationPath = public_path('personnalites');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }
        $fileName = $personnalite->id . '.' . $photo->getClientOriginalExtension();
        $photo->move($destinationPath, $fileName);
        $personnalite->photo = 'personnalites/' . $fileName;
    }
    $personnalite->save();
    // Synchroniser les filières
    if (isset($data['filieres'])) {
        $personnalite->filieres()->sync($data['filieres']);
    } else {
        $personnalite->filieres()->detach();
    }
    // Synchroniser les écoles
    if (isset($data['ecoles'])) {
        $personnalite->ecoles()->sync($data['ecoles']);
    } else {
        $personnalite->ecoles()->detach();
    }
    return redirect()->route('personnalite.index')->with('success', '✅ Personnalité modifiée avec succès !');
}
###########################
 public function add_test()
    {
        return view('dashboard.pages.add_test', [
            'filieres' => Filiere::where('actif', true)->get(),
            'tests' => Test::with(['filiere', 'categories'])->latest()->get()
        ]);
    }
    /**
     * Enregistrer un nouveau test
     */
    public function storeTEST(Request $request)
    {
        // Validation
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'titre' => 'required|string|max:255',
            'duree_minutes' => 'required|integer|min:1',
            'categories' => 'required|array|min:1',
            'categories.*.nom' => 'required|string|max:255',
            'categories.*.questions' => 'nullable|array',
            'categories.*.questions.*.libelle' => 'required|string',
            'categories.*.questions.*.type' => 'required|in:qcm_unique,qcm_multiple,vrai_faux,texte',
            'categories.*.questions.*.score' => 'required|numeric|min:0',
            'categories.*.questions.*.reponses' => 'nullable|array',
            'categories.*.questions.*.reponses.*.libelle' => 'required|string',
            'categories.*.questions.*.reponses.*.score' => 'nullable|numeric|min:0',
        ]);
        DB::beginTransaction();
        try {
            // Créer le test
            $test = Test::create([
                'filiere_id' => $request->filiere_id,
                'titre' => $request->titre,
                'description' => $request->description,
                'duree_minutes' => $request->duree_minutes,
                'actif' => $request->has('actif')
            ]);
            // Créer les catégories
            foreach ($request->categories as $categorieData) {
                $categorie = $test->categories()->create([
                    'nom' => $categorieData['nom'],
                    'ordre' => $categorieData['ordre'] ?? 0
                ]);
                // Créer les questions (si présentes)
                if (isset($categorieData['questions']) && is_array($categorieData['questions'])) {
                    foreach ($categorieData['questions'] as $questionData) {
                        $question = $categorie->questions()->create([
                            'libelle' => $questionData['libelle'],
                            'type' => $questionData['type'],
                            'score' => $questionData['score']
                        ]);
                        // Créer les réponses (si présentes)
                        if (isset($questionData['reponses']) && is_array($questionData['reponses'])) {
                            foreach ($questionData['reponses'] as $reponseData) {
                                $question->reponses()->create([
                                    'libelle' => $reponseData['libelle'],
                                    'score' => $reponseData['score'] ?? 0,
                                    'est_correcte' => isset($reponseData['est_correcte']) ? true : false
                                ]);
                            }
                        }
                    }
                }
            }
            DB::commit();
            return redirect()->route('add_test')->with('success', 'Test créé avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la création du test: ' . $e->getMessage()])->withInput();
        }
    }
    /**
     * Récupérer toutes les catégories templates
     */
    public function getCategoriesTemplates()
    {
        $categories = \App\Models\CategorieTemplate::orderBy('nom')->get();
        return response()->json($categories);
    }
    /**
     * Créer une nouvelle catégorie template
     */
    public function storeCategorieTemplate(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:categories_templates,nom',
            'description' => 'nullable|string'
        ]);
        $categorie = \App\Models\CategorieTemplate::create($request->only(['nom', 'description']));
        return response()->json([
            'success' => true,
            'categorie' => $categorie,
            'message' => 'Catégorie créée avec succès'
        ]);
    }
    /**
     * Afficher les résultats des tests
     */
public function see_test(Request $request)
{
    $classes  = Classe::with(['filiere.ecole', 'promotion'])->orderBy('nom')->get();
    $classeId = $request->query('classe_id');
    $period   = $request->query('period');    // week | month | trimestre
    $decCo    = $request->query('dec_co');    // '' | 0 | 1 | 2
    $passages = null;
    if ($classeId) {
        $query = TestPassage::with([
            'test',
            'auditeur.admission',
            'auditeur.classes.filiere.ecole',
            'auditeur.classes.promotion',
            'reponses.question.categorie',
            'reponses.question.reponses',
            'reponses.reponse',
            'scoresCategories.categorie',
        ])
        ->whereHas('auditeur.classes', function ($q) use ($classeId) {
            $q->where('classes.id', $classeId);
        })
        ->where('statut', 'termine');
        // ── FILTRE : EXCLURE LES AUDITEURS DONT etape == 1 ────────────────────
        $query->whereHas('auditeur', function ($q) {
            $q->where('etape', '!=', 1)
              ->orWhereNull('etape');
        });
        // ── Filtre période (sur debut du passage) ─────────────────────────────
        if ($period) {
            $from = match ($period) {
                'week'      => now()->subWeek(),
                'month'     => now()->subMonth(),
                'trimestre' => now()->subMonths(3),
                default     => null,
            };
            if ($from) {
                $query->where('debut', '>=', $from);
            }
        }
        // ── Filtre Dec_co (décision corrective sur l'admission) ───────────────
        // Dec_co : 0 = aucun | 1 = favorable | 2 = défavorable
        if ($decCo !== null && $decCo !== '') {
            $query->whereHas('auditeur.admission', function ($q) use ($decCo) {
                $q->where('Dec_co', (int) $decCo);
            });
        }
        $passages = $query->latest()->get();
    }
    return view('dashboard.pages.see_test', compact(
        'classes',
        'classeId',
        'passages',
        'period',
        'decCo'
    ));
}
    /**
     * Prévisualiser un test
     */
    public function previewTest($id)
    {
        $test = Test::with([
            'filiere',
            'categories' => function($query) {
                $query->orderBy('ordre');
            },
            'categories.questions.reponses'
        ])->findOrFail($id);
        return view('dashboard.pages.preview_test', compact('test'));
    }

    /**
     * Simuler le passage d'un test (admin) : formulaire identique à celui de l'auditeur.
     */
    public function simulerTest($id)
    {
        $test = $this->chargerTestPourSimulation($id);
        $resultat = null;
        return view('dashboard.pages.simuler_test', compact('test', 'resultat'));
    }

    /**
     * Calculer le résultat d'une simulation avec la même règle que le vrai passage
     * auditeur (App\Services\CalculScoreTest). Rien n'est enregistré en base.
     */
    public function resultatSimulationTest(Request $request, $id)
    {
        $test = $this->chargerTestPourSimulation($id);
        $resultat = \App\Services\CalculScoreTest::calculer($test, (array) $request->input('reponses', []));

        return view('dashboard.pages.simuler_test', compact('test', 'resultat'));
    }

    private function chargerTestPourSimulation($id)
    {
        return Test::with([
            'filiere',
            'categories' => fn ($query) => $query->orderBy('ordre'),
            'categories.questions.reponses',
        ])->findOrFail($id);
    }
    /**
     * Démarrer un test (pour un auditeur)
     */
    public function startTest(Request $request, $testId)
    {
        $request->validate([
            'auditeur_id' => 'required|exists:auditeurs,id_auditeur'
        ]);
        $test = Test::with('categories.questions.reponses')->findOrFail($testId);
        // Créer le passage
        $passage = TestPassage::create([
            'test_id' => $test->id,
            'auditeur_id' => $request->auditeur_id,
            'debut' => now(),
            'statut' => 'en_cours'
        ]);
        return response()->json([
            'success' => true,
            'passage_id' => $passage->id,
            'test' => $test,
            'fin_prevue' => now()->addMinutes($test->duree_minutes)->format('Y-m-d H:i:s')
        ]);
    }
    /**
     * Soumettre les réponses et calculer le score
     */
    public function submitTest(Request $request, $passageId)
    {
        $passage = TestPassage::with('test.categories.questions.reponses')->findOrFail($passageId);
        // Vérifier que le test n'est pas déjà terminé
        if ($passage->statut === 'termine') {
            return response()->json(['error' => 'Ce test est déjà terminé'], 400);
        }
        // Vérifier la limite de temps
        $tempsEcoule = now()->diffInMinutes($passage->debut);
        if ($tempsEcoule > $passage->test->duree_minutes) {
            $passage->update(['statut' => 'abandonne']);
            return response()->json(['error' => 'Temps écoulé'], 400);
        }
        DB::beginTransaction();
        try {
            $scoreTotal = 0;
            $scoresByCategorie = [];
            // Traiter chaque réponse
            foreach ($request->reponses as $reponseData) {
                $question = Question::with('reponses')->find($reponseData['question_id']);
                if (!$question) continue;
                $scoreObtenu = 0;
                // Calculer le score selon le type de question
                if ($question->type === 'texte') {
                    // Pour les questions texte, score manuel requis
                    $scoreObtenu = 0;
                    ReponseAuditeur::create([
                        'test_passage_id' => $passage->id,
                        'question_id' => $question->id,
                        'reponse_texte' => $reponseData['reponse_texte'] ?? null,
                        'score_obtenu' => $scoreObtenu
                    ]);
                } else {
                    // Pour les QCM
                    $reponse = Reponse::find($reponseData['reponse_id']);
                    if ($reponse) {
                        $scoreObtenu = $reponse->score;
                        ReponseAuditeur::create([
                            'test_passage_id' => $passage->id,
                            'question_id' => $question->id,
                            'reponse_id' => $reponse->id,
                            'score_obtenu' => $scoreObtenu
                        ]);
                    }
                }
                // Accumuler le score par catégorie
                $categorieId = $question->categorie_id;
                if (!isset($scoresByCategorie[$categorieId])) {
                    $scoresByCategorie[$categorieId] = [
                        'obtenu' => 0,
                        'max' => 0
                    ];
                }
                $scoresByCategorie[$categorieId]['obtenu'] += $scoreObtenu;
                $scoresByCategorie[$categorieId]['max'] += $question->score;
                $scoreTotal += $scoreObtenu;
            }
            // Enregistrer les scores par catégorie
            foreach ($scoresByCategorie as $categorieId => $scores) {
                ScoreCategorie::create([
                    'test_passage_id' => $passage->id,
                    'categorie_id' => $categorieId,
                    'score_obtenu' => $scores['obtenu'],
                    'score_max' => $scores['max']
                ]);
            }
            // Mettre à jour le passage
            $passage->update([
                'fin' => now(),
                'score_total' => $scoreTotal,
                'statut' => 'termine'
            ]);
            DB::commit();
            return response()->json([
                'success' => true,
                'score_total' => $scoreTotal,
                'scores_categories' => $scoresByCategorie
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Erreur lors de la soumission: ' . $e->getMessage()], 500);
        }
    }
    /**
     * Supprimer un test
     */
    public function destroyTEST($id)
    {
        $test = Test::findOrFail($id);
        $test->delete();
        return redirect()->route('add_test')->with('success', 'Test supprimé avec succès !');
    }
    /*
    |--------------------------------------------------------------------------
    | Gestion des Paiements Auditeurs (Versements)
    |--------------------------------------------------------------------------
    | La gestion des versements est maintenant intégrée dans la page Versement
    | Voir la méthode Versement() ci-dessus
    */
    /**
     * Valider un versement
     */
      public function validerVersement(Request $request, $id)
{
    try {
        $versement = \App\Models\Versement::findOrFail($id);
        // Récupérer l'auditeur associé à ce versement pour les logs
        $auditeur = Auditeur::find($versement->auditeur_id);
        $oldStatut = $versement->statut;
        $oldRemarques = $versement->remarques;
        $versement->update([
            'statut' => 'valide',
            'remarques' => $request->remarques ?? null,
        ]);
        // ===== ACTIVITY LOG POUR VALIDATION VERSEMENT =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Validation versement',
            'description' => "Validation du versement N°{$versement->id} pour l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule}) - Montant: " . number_format($versement->montant, 0, ',', ' ') . " FCFA" .
                            ($request->remarques ? " - Remarques: {$request->remarques}" : ""),
            'table_name' => 'versements',
            'record_id' => $versement->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->back()->with('success', 'Paiement validé avec succès.');
    } catch (\Exception $e) {
        // ===== ACTIVITY LOG POUR ERREUR VALIDATION =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Validation versement - Erreur',
                'description' => "Erreur lors de la validation du versement ID: {$id} : " . $e->getMessage(),
                'table_name' => 'versements',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()->with('error', 'Erreur lors de la validation: ' . $e->getMessage());
    }
}
    /**
     * Refuser un versement
     */
 /**
 * Refuser un versement
 */
public function refuserVersement(Request $request, $id)
{
    try {
        $request->validate([
            'remarques' => 'required|string|max:500',
        ], [
            'remarques.required' => 'Veuillez fournir une raison pour le refus.',
            'remarques.max' => 'La raison ne doit pas dépasser 500 caractères.',
        ]);
        $versement = \App\Models\Versement::findOrFail($id);
        // Récupérer l'auditeur associé à ce versement pour les logs
        $auditeur = Auditeur::find($versement->auditeur_id);
        $oldStatut = $versement->statut;
        $oldRemarques = $versement->remarques;
        $versement->update([
            'statut' => 'refuse',
            'remarques' => $request->remarques,
        ]);
        // ===== ACTIVITY LOG POUR REFUS VERSEMENT =====
        ActivityLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'role' => Auth::user()->roles->pluck('name')->implode(', '),
            'action' => 'Refus versement',
            'description' => "Refus du versement N°{$versement->id} pour l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule}) - Montant: " . number_format($versement->montant, 0, ',', ' ') . " FCFA - Raison: {$request->remarques}",
            'table_name' => 'versements',
            'record_id' => $versement->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
        // ===== FIN AJOUT =====
        return redirect()->back()->with('success', 'Paiement refusé.');
    } catch (\Illuminate\Validation\ValidationException $e) {
        // ===== ACTIVITY LOG POUR ERREUR VALIDATION REFUS =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Refus versement - Erreur validation',
                'description' => "Erreur de validation lors du refus du versement ID: {$id} : " . json_encode($e->errors()),
                'table_name' => 'versements',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()->withErrors($e->errors());
    } catch (\Exception $e) {
        // ===== ACTIVITY LOG POUR ERREUR GÉNÉRALE REFUS =====
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'role' => Auth::user()->roles->pluck('name')->implode(', '),
                'action' => 'Refus versement - Erreur',
                'description' => "Erreur lors du refus du versement ID: {$id} : " . $e->getMessage(),
                'table_name' => 'versements',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => 'error',
            ]);
        }
        // ===== FIN AJOUT =====
        return redirect()->back()->with('error', 'Erreur lors du refus: ' . $e->getMessage());
    }
}
    /**
     * Calculer le statut de paiement d'un auditeur (À jour / En retard)
     * Basé sur la comparaison entre le total des échéances échues et le total des versements validés
     */
    public function calculerStatutPaiement($auditeurId)
    {
        // Récupérer l'échéancier de l'auditeur
        $echeancier = \App\Models\Echeancier::where('auditeur_id', $auditeurId)->first();
        if (!$echeancier) {
            return ['statut' => 'À jour', 'totalAttendu' => 0, 'totalPaye' => 0];
        }
        // Calculer le total des échéances échues
        $echeancesEchues = \App\Models\Echeance::where('echeancier_id', $echeancier->id)
            ->where('date_echeance', '<=', now())
            ->get();
        $totalAttendu = $echeancesEchues->sum('montant_attendu');
        // Calculer le total des versements validés
        $totalPaye = \App\Models\Versement::where('auditeur_id', $auditeurId)
            ->where('statut', 'valide')
            ->sum('montant');
        // Déterminer le statut
        $statut = ($totalPaye >= $totalAttendu) ? 'À jour' : 'En retard';
        return [
            'statut' => $statut,
            'totalAttendu' => $totalAttendu,
            'totalPaye' => $totalPaye,
            'reste' => max(0, $totalAttendu - $totalPaye),
        ];
    }
###########################
 public function valider(Request $request)
{
    $request->validate([
        'echeancier_id' => 'required|exists:echeanciers,id'
    ]);
    try {
        $echeancier = Echeancier::find($request->echeancier_id);
        $echeancier->update([
            'engagement' => 1, // Échéancier validé
            'statut' => 2,     // En attente validation admin
            'Etat' => 1        // Proposé
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Échéancier validé avec succès'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
###########################
 public function index()
    {
        $ecoles = Ecole::orderBy('nom')->get();
        return view('dashboard.pages.importation', compact('ecoles'));
    }
    /**
     * API: Récupérer les filières d'une école
     */
    public function getFilieres($ecoleId)
    {
        $filieres = Filiere::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get(['id', 'nom', 'abreviation', 'niveau']);
        return response()->json($filieres);
    }
    /**
     * API: Récupérer les classes d'une filière
     */
    public function getClasses($filiereId)
    {
        $classes = Classe::where('filiere_id', $filiereId)
            ->with(['promotion:id,nom,is_open'])
            ->orderBy('niveau')
            ->orderBy('nom')
            ->get(['id', 'nom', 'niveau', 'promotion_id', 'is_open']);
        return response()->json($classes);
    }
    /**
     * Importer les données depuis un fichier Excel
     */
   public function import(Request $request)
{
    // Validation
    $request->validate([
        'ecole_id' => 'required|exists:ecoles,id',
        'filiere_id' => 'required|exists:filieres,id',
        'classe_id' => 'required|exists:classes,id',
        'type_import' => 'required|in:recrutement,versement,report,abandon',
        'fichier_excel' => 'required|file|mimes:xlsx,xls,csv|max:10240'
    ]);
    try {
        DB::beginTransaction();
        $file = $request->file('fichier_excel');
        // Vérification de ZipArchive pour les fichiers XLSX
        $extension = $file->getClientOriginalExtension();
        if ($extension === 'xlsx' && !class_exists('ZipArchive')) {
            DB::rollBack();
            return redirect()->route('importation.index')
                ->with('error', '❌ L\'extension PHP Zip n\'est pas activée. Veuillez exécuter: composer require phpoffice/phpspreadsheet --with-all-dependencies');
        }
        $spreadsheet = IOFactory::load($file->getRealPath());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray(null, true, true, true);
        // Vérifier qu'il y a des données
        if (count($rows) < 2) {
            DB::rollBack();
            return redirect()->route('importation.index')
                ->with('error', '❌ Le fichier ne contient pas de données.');
        }
        $typeImport = $request->type_import;
        $classeId = $request->classe_id;
        $imported = 0;
        $skipped = 0;
        $errors = [];
        // Déterminer la ligne de départ (après l'en-tête)
        $startRow = $this->findDataStartRow($rows, $typeImport);
        // Parcourir les lignes de données
        foreach ($rows as $index => $row) {
            // Ignorer les lignes avant les données
            if ($index < $startRow) {
                continue;
            }
            // Ignorer les lignes vides
            if ($this->isEmptyRow($row)) {
                $skipped++;
                continue;
            }
            // Savepoint par ligne : une ligne en erreur est annulée entièrement
            DB::beginTransaction();
            try {
                // Appeler la méthode appropriée selon le type
                if ($typeImport === 'recrutement') {
                    $result = $this->importRecrutement($row, $classeId, $index);
                } elseif ($typeImport === 'versement') {
                    $result = $this->importVersement($row, $classeId, $index);
                } elseif ($typeImport === 'abandon') {
                    $result = $this->importAbandon($row, $classeId, $index);
                } else { // report
                    $result = $this->importReport($row, $classeId, $index);
                }
                if ($result && $result['status'] === 'success') {
                    DB::commit();
                    $imported++;
                } else {
                    DB::rollBack();
                    $skipped++;
                    if ($result && isset($result['message'])) {
                        $errors[] = "Ligne " . $index . ": " . $result['message'];
                    }
                }
            } catch (\Exception $e) {
                DB::rollBack();
                $errors[] = "Ligne " . $index . ": " . $e->getMessage();
                Log::error("Erreur importation ligne " . $index, [
                    'row' => $row,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
        DB::commit();
        // Messages de succès détaillés
        if ($imported > 0) {
            $message = "✅ $imported enregistrement(s) importé(s) avec succès.";
            if ($skipped > 0) {
                $message .= " ⚠️ $skipped ligne(s) ignorée(s).";
            }
            if (count($errors) > 0) {
                $message .= " ❌ " . count($errors) . " erreur(s) détectée(s).";
            }
            return redirect()->route('importation.index')
                ->with('success', $message)
                ->with('import_errors', $errors);
        } else {
            return redirect()->route('importation.index')
                ->with('warning', '⚠️ Aucun enregistrement n\'a été importé. Vérifiez le format de votre fichier.')
                ->with('import_errors', $errors);
        }
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erreur lors de l\'importation', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return redirect()->route('importation.index')
            ->with('error', '❌ Erreur lors de l\'importation: ' . $e->getMessage());
    }
}
    /**
     * Trouver la ligne de départ des données (après l'en-tête)
     */
    private function findDataStartRow($rows, $typeImport)
    {
        foreach ($rows as $index => $row) {
            // Vérifier si c'est une ligne d'en-tête
            if ($this->isHeaderRow($row, $typeImport)) {
                return $index + 1; // Retourner la ligne suivante
            }
        }
        return 1; // Par défaut, commencer à la ligne 1
    }
    /**
     * Vérifier si une ligne est vide
     */
    private function isEmptyRow($row)
    {
        foreach ($row as $cell) {
            if (!empty(trim($cell))) {
                return false;
            }
        }
        return true;
    }
    /**
     * Vérifier si la ligne est un en-tête
     */
    private function isHeaderRow($row, $typeImport)
    {
        $firstCells = array_slice($row, 0, 5);
        $cellsText = strtolower(implode(' ', array_map('trim', $firstCells)));
        $headerKeywords = [
            'matricule', 'nom', 'prenom', 'prénom', 'password',
            'mot de passe', 'centre', 'pays', 'telephone', 'téléphone',
            'email', 'mail', 'contact', 'montant'
        ];
        foreach ($headerKeywords as $keyword) {
            if (strpos($cellsText, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }
    /**
     * Nettoyer et formater un numéro de téléphone
     */
    private function cleanPhoneNumber($phone)
    {
        if (empty($phone)) {
            return null;
        }
        // Retirer tous les caractères non numériques sauf le +
        $cleaned = preg_replace('/[^\d+]/', '', trim($phone));
        // Limiter à 20 caractères
        return substr($cleaned, 0, 20);
    }
    /**
     * Nettoyer une valeur de cellule Excel
     */
    private function cleanValue($value)
    {
        if ($value === null) {
            return '';
        }
        return trim((string) $value);
    }
    /**
     * Importer une ligne de type Recrutement
     *
     * Format attendu (colonnes Excel A à I):
     * A = Vide (ou numéro)
     * B = Matricule
     * C = Password
     * D = Centre
     * E = Pays
     * F = Nom
     * G = Prénoms
     * H = Téléphone
     * I = Email
     */
    private function importRecrutement($row, $classeId, $lineNumber)
    {
        try {
            // La classe peut être ouverte ou fermée (ou sa promotion) : elle doit seulement exister
            $classe = Classe::find($classeId);
            if (!$classe) {
                return [
                    'status'  => 'error',
                    'message' => "La classe sélectionnée est introuvable."
                ];
            }
            // Mapping des colonnes avec nettoyage
            $matricule = $this->cleanValue($row['B'] ?? '');
            $password = $this->cleanValue($row['C'] ?? '');
            $centre = $this->cleanValue($row['D'] ?? '');
            $pays = $this->cleanValue($row['E'] ?? 'CI');
            $nom = $this->cleanValue($row['F'] ?? '');
            $prenoms = $this->cleanValue($row['G'] ?? '');
            $telephone = $this->cleanPhoneNumber($row['H'] ?? '');
            $email = $this->cleanValue($row['I'] ?? '');
            // Validation des champs obligatoires
            if (empty($matricule) || empty($nom) || empty($prenoms)) {
                return [
                    'status' => 'error',
                    'message' => "Données manquantes (Matricule: '$matricule', Nom: '$nom', Prénom: '$prenoms')"
                ];
            }
            // Vérifier si l'auditeur existe déjà
            $auditeur = Auditeur::where('Matricule', $matricule)->first();
            if ($auditeur) {
                Log::info("Ligne $lineNumber - Auditeur existant ignoré", ['matricule' => $matricule]);
                return [
                    'status' => 'skipped',
                    'message' => "L'auditeur $nom $prenoms ($matricule) existe déjà."
                ];
            }
            // Créer le nouvel auditeur
            $auditeur = Auditeur::create([
                'uuid' => (string) \Str::uuid(),
                'Matricule' => $matricule,
                'nom' => $nom,
                'prenoms' => $prenoms,
                'pays_residence' => $pays,
                'mail' => $email ?: $this->generateEmail($nom, $prenoms),
                'contact_tel' => $telephone,
                'numero_whatsapp' => $telephone,
                'mot_de_passe' => bcrypt($password ?: 'password123'),
                'centre' => $centre,
                                'statut' => 1,
            ]);
            Log::info("Ligne $lineNumber - Nouvel auditeur créé", [
                'matricule' => $matricule,
                'nom' => $nom,
                'prenoms' => $prenoms
            ]);
            // Liaison à la classe
            $auditeur->classes()->syncWithoutDetaching([(int) $classe->id]);
            // Créer le recrutement
            Recrutement::firstOrCreate(
                ['auditeur_id' => $auditeur->id_auditeur],
                [
                    'recu' => null,
                    'dossier' => 0,
                    'refus' => 0,
                    'prospere' => 0,
                    'soumis' => 1,
                ]
            );
            return [
                'status' => 'success',
                'auditeur' => $auditeur
            ];
        } catch (\Exception $e) {
            Log::error("Erreur import recrutement ligne $lineNumber", [
                'error' => $e->getMessage(),
                'row' => $row
            ]);
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
    /**
     * Importer une ligne de type Versement
     *
     * Format attendu (colonnes Excel A à G):
     * A = Matricule
     * B = Password
     * C = Nom
     * D = Prénoms
     * E = Pays
     * F = Téléphone
     * G = Email
     */
   private function importVersement($row, $classeId, $lineNumber)
{
    try {
        // La classe peut être ouverte ou fermée (ou sa promotion) : elle doit seulement exister
        $classe = Classe::find($classeId);
        if (!$classe) {
            return [
                'status'  => 'error',
                'message' => "La classe sélectionnée est introuvable."
            ];
        }
        // Mapping des colonnes avec nettoyage
        $matricule = $this->cleanValue($row['A'] ?? '');
        $password = $this->cleanValue($row['B'] ?? '');
        $nom = $this->cleanValue($row['C'] ?? '');
        $prenoms = $this->cleanValue($row['D'] ?? '');
        $ville = $this->cleanValue($row['E'] ?? '');
        $telephone = $this->cleanPhoneNumber($row['F'] ?? '');
        $email = $this->cleanValue($row['G'] ?? '');
        // Validation des champs obligatoires
        if (empty($matricule)) {
            return [
                'status' => 'error',
                'message' => "Données manquantes (Matricule: '$matricule')"
            ];
        }
        // Rechercher l'auditeur existant
        $auditeur = Auditeur::where('Matricule', $matricule)->first();
        if ($auditeur) {
            // Supprimer l'auditeur existant et toutes ses données associées
            Log::info("Ligne $lineNumber - Suppression de l'auditeur existant", ['matricule' => $matricule]);
            $auditeur->delete();
        }
        // Créer le nouvel auditeur
        $auditeur = Auditeur::create([
            'uuid' => (string) \Str::uuid(),
            'Matricule' => $matricule,
            'nom' => $nom,
            'prenoms' => $prenoms,
            'ville_residence' => $ville,
            'mail' => $email ?: $this->generateEmail($nom, $prenoms),
            'contact_tel' => $telephone,
            'numero_whatsapp' => $telephone,
            'mot_de_passe' => bcrypt($password ?: 'Password@123'),
            'statut' => 1,
        ]);
        Log::info("Ligne $lineNumber - Nouvel auditeur créé", ['matricule' => $matricule]);
        $auditeurId = $auditeur->id_auditeur;
        // Liaison à la classe
        $auditeur->classes()->syncWithoutDetaching([(int) $classe->id]);
        // Recrutement
        Recrutement::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'dossier' => 3,
                'recu' => null,
                'refus' => 0,
                'prospere' => 0,
                'soumis'=> 1,
            ]
        );
        // TestAdmi
        TestAdmi::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'etat_test' => 1,
                'nb_mess' => 0,
            ]
        );
        // Test admission (ID 6)
        $testId = 6;
        TestInvitation::firstOrCreate(
            [
                'test_id' => $testId,
                'auditeur_id' => $auditeurId,
            ],
            [
                'date_invitation' => now(),
                'date_limite' => now()->addDays(7),
                'statut' => 'termine',
                'message' => 'Invitation au test d\'admission',
            ]
        );
        TestPassage::firstOrCreate(
            [
                'test_id' => $testId,
                'auditeur_id' => $auditeurId,
            ],
            [
                'statut' => 'termine',
                'score_total' => 100,
                'score_max' => 100,
                'debut' => null,
                'fin' => null,
            ]
        );
        // Admission
        Admission::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'decision' => 1,
                ] + ($ville !== '' ? ['centre' => $ville] : [])
        );
        // Échéancier - Calcul du montant selon le matricule
        $montant_total = $this->calculateMontantFromMatricule($matricule);
        Echeancier::firstOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'montant_total' => $montant_total,
                'date_debut' => now(),
                'date_fin' => now()->addMonths(3),
                'Engagement' => 0,
                'statut' => 1,
                'Etat' => 0,
            ]
        );
        Log::info("Ligne $lineNumber - Import versement réussi", [
            'matricule' => $matricule,
            'montant_total' => $montant_total
        ]);
        return [
            'status' => 'success',
            'auditeur' => $auditeur
        ];
    } catch (\Exception $e) {
        Log::error("Erreur import versement ligne $lineNumber", [
            'error' => $e->getMessage(),
            'row' => $row
        ]);
        return [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }
}
private function importReport($row, $classeId, $lineNumber)
{
    try {
        // Les reports concernent souvent d'anciennes promotions :
        // la classe peut être fermée (ou sa promotion), elle doit seulement exister
        $classe = Classe::find($classeId);
        if (!$classe) {
            return [
                'status'  => 'error',
                'message' => "La classe sélectionnée est introuvable."
            ];
        }
        // Mapping des colonnes avec nettoyage
        $matricule = $this->cleanValue($row['A'] ?? '');
        $password  = $this->cleanValue($row['B'] ?? '') ?: $matricule;
        $nom       = $this->cleanValue($row['C'] ?? '');
        $prenoms   = $this->cleanValue($row['D'] ?? '');
        $ville     = $this->cleanValue($row['E'] ?? '');
        $telephone = $this->cleanPhoneNumber($row['F'] ?? '');
        $email     = $this->cleanValue($row['G'] ?? '');
        // Validation des champs obligatoires
        if (empty($matricule)) {
            return [
                'status'  => 'error',
                'message' => "Données manquantes (Matricule: '$matricule')"
            ];
        }
        // Vérifier si l'auditeur existe déjà
        $auditeur = Auditeur::where('Matricule', $matricule)->first();
        if ($auditeur) {
            Log::info("Ligne $lineNumber - Auditeur existant, traitement forcé (report)", ['matricule' => $matricule]);
        } else {
            // Créer le nouvel auditeur
            $auditeur = Auditeur::create([
                'uuid'            => (string) \Str::uuid(),
                'Matricule'       => $matricule,
                'nom'             => $nom,
                'prenoms'         => $prenoms,
                'centre'          => $ville,
                'mail'            => $email ?: $this->generateEmail($nom, $prenoms),
                'contact_tel'     => $telephone,
                'numero_whatsapp' => $telephone,
                'mot_de_passe'    => bcrypt($password),
                'statut'          => 1,
            ]);
            Log::info("Ligne $lineNumber - Nouvel auditeur créé", ['matricule' => $matricule]);
        }
        $auditeurId = $auditeur->id_auditeur;
        // Liaison à la classe choisie, telle quelle (même fermée)
        $auditeur->classes()->syncWithoutDetaching([(int) $classe->id]);
        // Recrutement
        Recrutement::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'dossier'  => 3,
                'recu'     => null,
                'refus'    => 0,
                'prospere' => 0,
                'soumis'   => 1,
            ]
        );
        // TestAdmi
        TestAdmi::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'etat_test' => 1,
                'nb_mess'   => 0,
            ]
        );
        // Test admission (ID 6)
        $testId = 6;
        TestInvitation::firstOrCreate(
            [
                'test_id'     => $testId,
                'auditeur_id' => $auditeurId,
            ],
            [
                'date_invitation' => now(),
                'date_limite'     => now()->addDays(7),
                'statut'          => 'termine',
                'message'         => 'Invitation au test d\'admission',
            ]
        );
        TestPassage::firstOrCreate(
            [
                'test_id'     => $testId,
                'auditeur_id' => $auditeurId,
            ],
            [
                'statut'      => 'termine',
                'score_total' => 100,
                'score_max'   => 100,
                'debut'       => null,
                'fin'         => null,
            ]
        );
        // Admission
        Admission::updateOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'decision'        => 1,
                ] + ($ville !== '' ? ['centre' => $ville] : [])
        );
        // Échéancier
        $montant_total = $this->calculateMontantFromMatricule($matricule);
        $echeancier = Echeancier::firstOrCreate(
            ['auditeur_id' => $auditeurId],
            [
                'montant_total' => $montant_total,
                'date_debut'    => now(),
                'date_fin'      => now()->addMonths(3),
                'Engagement'    => 0,
                'statut'        => 1,
                'Etat'          => 2,
            ]
        );
        // Un échéancier existant doit aussi passer en Report
        if ((int) $echeancier->Etat !== 2) {
            $echeancier->update(['Etat' => 2]);
        }
        Log::info("Ligne $lineNumber - Import report réussi", [
            'matricule'     => $matricule,
            'montant_total' => $montant_total
        ]);
        return [
            'status'   => 'success',
            'auditeur' => $auditeur
        ];
    } catch (\Exception $e) {
        Log::error("Erreur import report ligne $lineNumber", [
            'error' => $e->getMessage(),
            'row'   => $row
        ]);
        return [
            'status'  => 'error',
            'message' => $e->getMessage()
        ];
    }
}
    /**
     * Importer une ligne de type Abandon
     *
     * Format attendu (colonnes Excel A à G):
     * A = Matricule
     * B = Password
     * C = Nom
     * D = Prénoms
     * E = Ville
     * F = Téléphone
     * G = Email
     *
     * Identique au Report mais avec Etat = 1 (Abandon)
     */
    private function importAbandon($row, $classeId, $lineNumber)
    {
        try {
            // Les abandons concernent souvent d'anciennes promotions :
            // la classe peut être fermée (ou sa promotion), elle doit seulement exister
            $classe = Classe::find($classeId);
            if (!$classe) {
                return [
                    'status'  => 'error',
                    'message' => "La classe sélectionnée est introuvable."
                ];
            }

            // Mapping des colonnes avec nettoyage
            $matricule = $this->cleanValue($row['A'] ?? '');
            $password  = $this->cleanValue($row['B'] ?? '') ?: $matricule;
            $nom       = $this->cleanValue($row['C'] ?? '');
            $prenoms   = $this->cleanValue($row['D'] ?? '');
            $ville     = $this->cleanValue($row['E'] ?? '');
            $telephone = $this->cleanPhoneNumber($row['F'] ?? '');
            $email     = $this->cleanValue($row['G'] ?? '');

            // Validation des champs obligatoires
            if (empty($matricule)) {
                return [
                    'status'  => 'error',
                    'message' => "Données manquantes (Matricule: '$matricule')"
                ];
            }

            // Vérifier si l'auditeur existe déjà
            $auditeur = Auditeur::where('Matricule', $matricule)->first();
            if ($auditeur) {
                Log::info("Ligne $lineNumber - Auditeur existant, traitement forcé (abandon)", ['matricule' => $matricule]);
            } else {
                // Créer le nouvel auditeur
                $auditeur = Auditeur::create([
                    'uuid'            => (string) \Str::uuid(),
                    'Matricule'       => $matricule,
                    'nom'             => $nom,
                    'prenoms'         => $prenoms,
                    'centre'          => $ville,
                    'mail'            => $email ?: $this->generateEmail($nom, $prenoms),
                    'contact_tel'     => $telephone,
                    'numero_whatsapp' => $telephone,
                    'mot_de_passe'    => bcrypt($password),
                    'statut'          => 1,
                ]);
                Log::info("Ligne $lineNumber - Nouvel auditeur créé (abandon)", ['matricule' => $matricule]);
            }

            $auditeurId = $auditeur->id_auditeur;

            // Liaison à la classe choisie, telle quelle (même fermée)
            $auditeur->classes()->syncWithoutDetaching([(int) $classe->id]);

            // Recrutement
            Recrutement::updateOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'dossier'  => 3,
                    'recu'     => null,
                    'refus'    => 0,
                    'prospere' => 0,
                    'soumis'   => 1,
                ]
            );

            // TestAdmi
            TestAdmi::updateOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'etat_test' => 1,
                    'nb_mess'   => 0,
                ]
            );

            // Test admission (ID 6)
            $testId = 6;
            TestInvitation::firstOrCreate(
                [
                    'test_id'     => $testId,
                    'auditeur_id' => $auditeurId,
                ],
                [
                    'date_invitation' => now(),
                    'date_limite'     => now()->addDays(7),
                    'statut'          => 'termine',
                    'message'         => 'Invitation au test d\'admission',
                ]
            );
            TestPassage::firstOrCreate(
                [
                    'test_id'     => $testId,
                    'auditeur_id' => $auditeurId,
                ],
                [
                    'statut'      => 'termine',
                    'score_total' => 100,
                    'score_max'   => 100,
                    'debut'       => null,
                    'fin'         => null,
                ]
            );

            // Admission
            Admission::updateOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'decision'        => 1,
                ] + ($ville !== '' ? ['centre' => $ville] : [])
            );

            // Échéancier avec Etat = 1 (Abandon)
            $montant_total = $this->calculateMontantFromMatricule($matricule);
            $echeancier = Echeancier::firstOrCreate(
                ['auditeur_id' => $auditeurId],
                [
                    'montant_total' => $montant_total,
                    'date_debut'    => now(),
                    'date_fin'      => now()->addMonths(3),
                    'Engagement'    => 0,
                    'statut'        => 1,
                    'Etat'          => 1,  // 1 = Abandon
                ]
            );
            // Échéancier déjà existant : seul l'état passe à Abandon
            if ((int) $echeancier->Etat !== 1) {
                $echeancier->update(['Etat' => 1]);
            }

            Log::info("Ligne $lineNumber - Import abandon réussi", [
                'matricule'     => $matricule,
                'montant_total' => $montant_total
            ]);

            return [
                'status'   => 'success',
                'auditeur' => $auditeur
            ];
        } catch (\Exception $e) {
            Log::error("Erreur import abandon ligne $lineNumber", [
                'error' => $e->getMessage(),
                'row'   => $row
            ]);
            return [
                'status'  => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
    /**
     * Calculer le montant total selon le matricule
     */
    private function calculateMontantFromMatricule($matricule)
    {
        // Extraire le premier bloc numérique du matricule
        preg_match_all('/\d+/', $matricule, $matches);
        if (empty($matches[0])) {
            return 0;
        }
        $blocChiffres = $matches[0][0];
        $dizaine = (int) substr($blocChiffres, -1, 1);
        // Définir le montant selon la dizaine
        switch ($dizaine) {
            case 1:
                return 900_000;
            case 2:
                return 1_800_000;
            default:
                return 0;
        }
    }
    /**
     * Générer un email à partir du nom et prénom
     */
    private function generateEmail($nom, $prenom)
    {
        $nom = $this->removeAccents(strtolower($nom));
        $prenom = $this->removeAccents(strtolower($prenom));
        $email = $prenom . '.' . $nom . '@import.com';
        // Vérifier l'unicité
        $counter = 1;
        $originalEmail = $email;
        while (Auditeur::where('mail', $email)->exists()) {
            $email = str_replace('@import.com', $counter . '@import.com', $originalEmail);
            $counter++;
        }
        return $email;
    }
    /**
     * Supprimer les accents d'une chaîne
     */
    private function removeAccents($string)
    {
        $unwanted = [
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A',
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E',
            'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
            'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O',
            'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U',
            'Ç' => 'C', 'Ñ' => 'N',
        ];
        return strtr($string, $unwanted);
    }
      public function toggleEngagement(Request $request)
    {
        $request->validate([
            'echeancier_id' => 'required|exists:echeanciers,id'
        ]);
        $echeancier = Echeancier::findOrFail($request->echeancier_id);
        // Toggle: si 0 -> 1, si 1 -> 0
        $echeancier->Engagement = $echeancier->Engagement == 0 ? 1 : 0;
        $echeancier->save();
        return redirect()->back()->with('success',
            $echeancier->Engagement == 1
                ? 'Engagement validé avec succès ✓'
                : 'Engagement invalidé avec succès ✗'
        );
    }
public function updateScolarite(Request $request, $id)
{
    $request->validate([
        'montant_total' => 'required|numeric|min:0',
    ]);
    $echeancier = Echeancier::findOrFail($id);
    // Récupérer l'auditeur associé à cet échéancier pour les logs
    $auditeur = Auditeur::find($echeancier->auditeur_id);
    $oldMontant = $echeancier->montant_total;
    $newMontant = $request->montant_total;
    $echeancier->update([
        'montant_total' => $newMontant,
    ]);
    // ===== ACTIVITY LOG POUR MISE À JOUR SCOLARITÉ =====
    ActivityLog::create([
        'user_id' => Auth::id(),
        'user_name' => Auth::user()->nom . ' ' . Auth::user()->prenom,
        'role' => Auth::user()->roles->pluck('name')->implode(', '),
        'action' => 'Mise à jour scolarité',
        'description' => "Modification du montant de scolarité pour l'auditeur {$auditeur->nom} (Matricule: {$auditeur->Matricule}) : " . number_format($oldMontant, 0, ',', ' ') . " FCFA → " . number_format($newMontant, 0, ',', ' ') . " FCFA",
        'table_name' => 'echeanciers',
        'record_id' => $echeancier->id,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'method' => $request->method(),
        'url' => $request->fullUrl(),
        'status' => 'success',
    ]);
    // ===== FIN AJOUT =====
    return back()->with('success', 'Scolarité mise à jour avec succès ✅');
}
 public function updateScore(Request $request, TestPassage $passage)
    {
        try {
            Log::info('Requête bonus reçue', [
                'passage_id' => $passage->id,
                'bonus' => $request->bonus
            ]);
            $currentScoreWithoutBonus = $passage->score_total - ($passage->bonus ?? 0);
            $maxBonusAllowed = $passage->score_max - $currentScoreWithoutBonus;
            $validated = $request->validate([
                'bonus' => [
                    'required',
                    'numeric',
                    'min:0',
                    'max:' . $maxBonusAllowed
                ]
            ], [
                'bonus.required' => 'Le bonus est requis.',
                'bonus.numeric' => 'Le bonus doit être un nombre.',
                'bonus.min' => 'Le bonus ne peut pas être négatif.',
                'bonus.max' => 'Le bonus ne peut pas dépasser ' . number_format($maxBonusAllowed, 1) . ' points.',
            ]);
            $passage->bonus = $validated['bonus'];
            $passage->score_total = $currentScoreWithoutBonus + $validated['bonus'];
            $passage->save();
            Log::info('Bonus mis à jour', [
                'passage_id' => $passage->id,
                'bonus' => $passage->bonus,
                'score_total' => $passage->score_total
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Bonus ajouté avec succès.',
                'data' => [
                    'score_total' => $passage->score_total,
                    'bonus' => $passage->bonus
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur updateScore', [
                'passage_id' => $passage->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Mise à jour de la décision
     */
public function updateDecCo(Request $request, $testPassageId)
{
    try {
        $validated = $request->validate([
            'decision' => 'required|integer|in:0,1,2',
        ]);
        $testPassage = TestPassage::with('auditeur')->findOrFail($testPassageId);
        $auditeurId = $testPassage->auditeur->id_auditeur;
        $admission = Admission::firstOrCreate(
            ['auditeur_id' => $auditeurId],
            ['Dec_co' => 0, 'centre' => 1]
        );
        $newDecCo = (int) $validated['decision'];
        $oldDecCo = $admission->Dec_co;
        if ($oldDecCo === $newDecCo) {
            return response()->json([
                'success' => true,
                'no_change' => true,
                'message' => 'La décision est déjà à jour.'
            ]);
        }
        // ✅ UNIQUEMENT LA MISE À JOUR DE LA DÉCISION
        $admission->Dec_co = $newDecCo;
        $admission->save();
        return response()->json([
            'success' => true,
            'message' => '✅ Décision mise à jour',
            'data' => [
                'Dec_co' => $newDecCo
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
public function validerPassage(Request $request, $id)
{
    try {
        $passage = TestPassage::findOrFail($id);
        // Récupérer la valeur envoyée ou inverser par défaut
        $valide = $request->has('valide')
            ? $request->valide
            : !$passage->valide;
        // Si on valide (true), on met à jour score_final
        if ($valide && !$passage->valide) {
            $scoreTotal = $passage->score_total ?? 0;
            $passage->score_final = $scoreTotal;
            // Mettre à jour admissions si besoin
            if (Schema::hasColumn('admissions', 'score_finale') && $passage->auditeur) {
                Admission::updateOrCreate(
                    ['auditeur_id' => $passage->auditeur->id_auditeur],
                    ['score_finale' => $scoreTotal, 'centre' => 1]
                );
            }
        }
        $passage->valide = $valide;
        $passage->save();
        $message = $valide ? 'validé' : 'invalidé';
        return response()->json([
            'success' => true,
            'message' => "Passage $message avec succès",
            'valide' => $valide
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
	#####
	public function Evenement()
{
    $evenements      = Evenement::latest()->paginate(15);
    $totalEvenements = Evenement::count();
    $ceMois          = Evenement::whereMonth('date', now()->month)
                                ->whereYear('date', now()->year)
                                ->count();
    $aVenir          = Evenement::where('date', '>', now())->count();
    return view('dashboard.pages.see_evenement', compact(
        'evenements',
        'totalEvenements',
        'ceMois',
        'aVenir'
    ));
}
public function participants($id)
{
    $evenement = Evenement::findOrFail($id);
    $participants = Participant::where('id_evenement', $id)
                               ->latest()
                               ->paginate(15);
    return view('dashboard.pages.participants', compact('evenement', 'participants'));
}
public function updateParticipant(Request $request, $id)
{
    $participant = Participant::findOrFail($id);
    $data = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'pays' => 'nullable|string|max:255',
        'email' => 'required|email|max:255|unique:participants,email,' . $id,
        'indicatif_pays' => 'required|string|max:20',
        'telephone' => 'required|string|max:20',
    ]);
    $participant->update($data);
    return redirect()->back()->with('success', 'Participant modifié avec succès.');
}
public function destroyParticipant($id)
{
    $participant = Participant::findOrFail($id);
    $participant->delete();
    return redirect()->back()->with('success', 'Participant supprimé avec succès.');
}
public function storeEvenement(Request $request)
{
    $data = $request->validate([
        'nom_eve' => 'required|string|max:255',
        'sous_titre'  => 'nullable|string|max:255',
        'contact' => 'nullable|string|max:255',
        'adresse' => 'nullable|string|max:255',
        'date'    => 'required|date',
        'heure'   => 'required',
        'lieu'    => 'nullable|string|max:255',
    ]);
    // Créer avec des liens temporaires vides
    $data['lien_1'] = '';
    $data['lien_2'] = '';
    $data['lien_3'] = '';
    $evenement = Evenement::create($data);
    // Mettre à jour avec les vrais liens
    $evenement->update([
        'lien_1' => config('app.url') . '/Inscription_evenement1/' . $evenement->id,
        'lien_2' => config('app.url') . '/Inscription_evenement2/' . $evenement->id,
        'lien_3' => config('app.url') . '/Inscription_evenement3/' . $evenement->id,
    ]);
    return redirect()->route('evenements.index')
                     ->with('success', 'Événement créé avec succès.');
}
public function updateEvenement(Request $request, Evenement $evenement)
{
    $data = $request->validate([
        'nom_eve' => 'required|string|max:255',
        'sous_titre'  => 'nullable|string|max:255',
        'contact' => 'nullable|string|max:255',
        'adresse' => 'nullable|string|max:255',
        'date'    => 'required|date',
        'heure'   => 'required',
        'lieu'    => 'nullable|string|max:255',
        'lien_1'  => 'nullable|url|max:255',
        'lien_2'  => 'nullable|url|max:255',
        'lien_3'  => 'nullable|url|max:255', // ← ajout
    ]);
    $evenement->update($data);
    return redirect()->route('evenements.index')
                     ->with('success', 'Événement modifié avec succès.');
}
public function destroyEvenement(Evenement $evenement)
{
    $evenement->delete();
    return redirect()->route('evenements.index')
                     ->with('success', 'Événement supprimé.');
}
// DashboardController.php - Ajoutez ces méthodes
public function Inscription_evenement1($id)
{
    $evenement = Evenement::findOrFail($id);
    return view('dashboard.pages.evenement_1', compact('evenement'));
}
public function Inscription_evenement2($id)
{
    $evenement = Evenement::findOrFail($id);
    return view('dashboard.pages.evenement_2', compact('evenement'));
}
public function Inscription_evenement3($id)
{
    $evenement = Evenement::findOrFail($id);
    return view('dashboard.pages.evenement_3', compact('evenement'));
}
	public function resetPassage($auditeurId)  // ← sans Request
{
    try {
        $passages = \App\Models\TestPassage::where('auditeur_id', $auditeurId)->get();
        foreach ($passages as $passage) {
            \App\Models\ReponseAuditeur::where('test_passage_id', $passage->id)->delete();
            \App\Models\ScoreCategorie::where('test_passage_id', $passage->id)->delete();
        }
        \App\Models\TestPassage::where('auditeur_id', $auditeurId)->delete();
        \App\Models\TestInvitation::where('auditeur_id', $auditeurId)
            ->update(['statut' => 'invite']);
        return response()->json([
            'success' => true,
            'message' => 'Passage réinitialisé avec succès. L\'auditeur peut repasser le test.'
        ]);
    } catch (\Exception $e) {
        \Log::error('Erreur resetPassage: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur : ' . $e->getMessage()
        ], 500);
    }
}
public function storeParticipant(Request $request, $id)
{
    $evenement = Evenement::findOrFail($id);
    $data = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'pays' => 'nullable|string|max:255',
        'email' => 'required|email|max:255|unique:participants,email',
        'indicatif_pays' => 'required|string|max:20',
        'telephone' => 'required|string|max:20',
        'telephone_confirmation' => 'required|same:telephone',
    ]);
    $data['id_evenement'] = $evenement->id;
    Participant::create($data);
    return redirect()->back()->with('success', 'Inscription réussie !');
}
public function journal(Request $request)
{
    // Récupération de l'école
    $ecoleId = $request->get('ecole', session('ecole_id', 1));
    $interval = $request->get('interval', 'all');
    // Construction de la requête
    $query = ActivityLog::query();
    // Filtre par recherche
    if ($request->filled('search_activity')) {
        $search = $request->search_activity;
        $query->where(function($q) use ($search) {
            $q->where('user_name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('action', 'like', "%{$search}%");
        });
    }
    // Filtre par action
    if ($request->filled('action_activity')) {
        $query->where('action', $request->action_activity);
    }
    // Filtre par rôle
    if ($request->filled('role_activity')) {
        $query->where('role', $request->role_activity);
    }
    // Filtre par intervalle de temps
    if ($interval !== 'all') {
        switch ($interval) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
        }
    }
    // Pagination
    $activities = $query->orderBy('created_at', 'desc')->paginate(10);
    // 🔥 Mettre à jour la session actuelle avec user_id si ce n'est pas fait
    if (auth()->check()) {
        DB::table('sessions')
            ->where('id', session()->getId())
            ->update([
                'user_id' => auth()->id(),
                'user_type' => 'user',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'last_activity' => time()
            ]);
    }
    // 🔥 Récupérer TOUS les utilisateurs connectés depuis la table sessions
    $connectedUsers = DB::table('sessions')
        ->join('users', 'sessions.user_id', '=', 'users.id')
        ->where('sessions.user_type', 'user')
        ->whereNotNull('sessions.user_id')
        ->select('users.id', 'users.nom', 'users.prenom', 'users.email', 'sessions.ip_address', 'sessions.last_activity', 'sessions.id as session_id')
        ->orderBy('sessions.last_activity', 'desc')
        ->get();
    // 🔥 Vérifier si l'utilisateur actuel est dans la liste
    $currentUserInList = $connectedUsers->where('id', auth()->id())->first();
    // Si l'utilisateur actuel n'est pas dans la liste, l'ajouter manuellement
    if (!$currentUserInList && auth()->check()) {
        $currentUser = auth()->user();
        $connectedUsers->push((object)[
            'id' => $currentUser->id,
            'nom' => $currentUser->nom,
            'prenom' => $currentUser->prenom,
            'email' => $currentUser->email,
            'ip_address' => $request->ip(),
            'last_activity' => time(),
            'session_id' => session()->getId()
        ]);
    }
    // 🔥 Compter les connexions multiples par utilisateur
    $multipleConnections = DB::table('sessions')
        ->join('users', 'sessions.user_id', '=', 'users.id')
        ->where('sessions.user_type', 'user')
        ->whereNotNull('sessions.user_id')
        ->select('users.id', 'users.nom', 'users.prenom', 'users.email', DB::raw('COUNT(*) as session_count'))
        ->groupBy('users.id', 'users.nom', 'users.prenom', 'users.email')
        ->having('session_count', '>', 1)
        ->get();
    // 🔥 Vérifier si l'utilisateur actuel a plusieurs sessions
    $currentUserSessionCount = DB::table('sessions')
        ->where('user_id', auth()->id())
        ->where('user_type', 'user')
        ->count();
    $currentUserInMultiple = $multipleConnections->where('id', auth()->id())->first();
    if ($currentUserSessionCount > 1 && !$currentUserInMultiple && auth()->check()) {
        $currentUser = auth()->user();
        $multipleConnections->push((object)[
            'id' => $currentUser->id,
            'nom' => $currentUser->nom,
            'prenom' => $currentUser->prenom,
            'email' => $currentUser->email,
            'session_count' => $currentUserSessionCount
        ]);
    }
    return view('dashboard.pages.journal', compact('activities', 'ecoleId', 'interval', 'connectedUsers', 'multipleConnections'));
}
###########
 public function memoire()
    {
        $memoires = Memoire::with(['filiere.ecole', 'auditeurs'])
                           ->latest()
                           ->paginate(20);
        $ecoles  = Ecole::orderBy('nom')->get();
        $annees  = Memoire::select('annee')->distinct()->orderByDesc('annee')->get();
        return view('dashboard.pages.memoire', compact('memoires', 'ecoles', 'annees'));
    }
    // ── Créer ────────────────────────────────────────────────────
    public function memoireStore(Request $request)
    {
        try {
            $data = $request->validate([
                'theme'        => 'required|string|max:500',
                'description'  => 'nullable|string',
                'filiere_id'   => 'required|exists:filieres,id',
                'annee'        => 'nullable|integer|min:1990',
                'fichier_pdf'  => 'nullable|file|mimes:pdf', // max 10MB
                'auditeur_ids' => 'nullable|array',
                'auditeur_ids.*' => 'exists:auditeurs,id_auditeur',
            ]);
            // Déplacer le PDF dans public/memoires/
            if ($request->hasFile('fichier_pdf')) {
                $path = $request->file('fichier_pdf')
                                ->store('memoires', 'public');
                $data['lien'] = 'storage/' . $path;
            }
            $auditeurIds = $data['auditeur_ids'] ?? [];
            unset($data['auditeur_ids']);
            unset($data['fichier_pdf']);
            $memoire = Memoire::create($data);
            if (!empty($auditeurIds)) {
                $memoire->auditeurs()->sync($auditeurIds);
            }
            return response()->json([
                'success' => true,
                'message' => 'Mémoire créé avec succès.',
                'memoire' => $memoire->load(['filiere.ecole', 'auditeurs'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
    // ── Mettre à jour ────────────────────────────────────────────
    public function memoireUpdate(Request $request, $id)
    {
        try {
            $memoire = Memoire::findOrFail($id);
            $data = $request->validate([
                'theme'        => 'required|string|max:500',
                'description'  => 'nullable|string',
                'filiere_id'   => 'required|exists:filieres,id',
                'annee'        => 'nullable|integer|min:1990',
                'fichier_pdf'  => 'nullable|file|mimes:pdf',
                'auditeur_ids' => 'nullable|array',
                'auditeur_ids.*' => 'exists:auditeurs,id_auditeur',
            ]);
            // Gérer le fichier PDF
            if ($request->hasFile('fichier_pdf')) {
                // Supprimer l'ancien fichier
                if ($memoire->lien) {
                    $oldPath = str_replace('storage/', '', $memoire->lien);
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }
                $path = $request->file('fichier_pdf')->store('memoires', 'public');
                $data['lien'] = 'storage/' . $path;
            }
            $auditeurIds = $data['auditeur_ids'] ?? [];
            unset($data['auditeur_ids']);
            unset($data['fichier_pdf']);
            // Mettre à jour le mémoire
            $memoire->update($data);
            // Synchroniser les auditeurs
            $memoire->auditeurs()->sync($auditeurIds);
            return response()->json([
                'success' => true,
                'message' => 'Mémoire mis à jour avec succès.',
                'memoire' => $memoire->load(['filiere.ecole', 'auditeurs'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
    // ── Supprimer ────────────────────────────────────────────────
 // Dans votre DashboardController.php
public function memoireDestroy($id)
{
    try {
        $memoire = Memoire::findOrFail($id);
        // Supprimer le fichier PDF s'il existe
        if ($memoire->lien) {
            // Nettoyer le chemin correctement
            $path = $memoire->lien;
            // Supprimer 'storage/' du début si présent
            $path = preg_replace('/^storage\//', '', $path);
            $path = preg_replace('/^\/storage\//', '', $path);
            // Supprimer le fichier
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                \Log::info('Fichier supprimé: ' . $path);
            } else {
                \Log::warning('Fichier non trouvé: ' . $path);
            }
        }
        // Supprimer les relations (pivot)
        $memoire->auditeurs()->detach();
        // Supprimer le mémoire
        $memoire->delete();
        return response()->json([
            'success' => true,
            'message' => 'Mémoire supprimé avec succès.'
        ]);
    } catch (\Exception $e) {
        \Log::error('Erreur suppression mémoire: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
        ], 500);
    }
}
    // ── API : filières d'une école ──────────────────────────────
public function ecolesFilieres($ecoleId)
{
    try {
        $filieres = Filiere::where('ecole_id', $ecoleId)
                           ->orderBy('nom')
                           ->get(['id', 'nom', 'abreviation']);
        return response()->json($filieres);
    } catch (\Exception $e) {
        return response()->json([], 500);
    }
}
    // ── API : auditeurs d'une filière ──────────────────────────
    public function filieresAuditeurs($filiereId)
    {
        try {
            $auditeurs = Auditeur::whereHas('classes', function($q) use ($filiereId) {
                                    $q->where('filiere_id', $filiereId);
                                })
                                ->orderBy('nom')
                                ->orderBy('prenoms')
                                ->get(['id_auditeur', 'Matricule', 'nom', 'prenoms']);
            return response()->json($auditeurs);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }
##########
// ========== E-PROJETS ==========
public function eprojet()
{
    $eprojets = Eprojet::with(['filiere.ecole', 'auditeurs', 'documents'])
                       ->latest()
                       ->paginate(20);
    $ecoles = Ecole::orderBy('nom')->get();
    $annees = Eprojet::select('annee')->distinct()->orderByDesc('annee')->get();
    $statuts = ['en_cours', 'termine', 'archive'];
    return view('dashboard.pages.eprojet', compact('eprojets', 'ecoles', 'annees', 'statuts'));
}
// Créer un e-projet
public function eprojetStore(Request $request)
{
    try {
        $data = $request->validate([
            'titre'         => 'required|string|max:500',
            'description'   => 'nullable|string',
            'filiere_id'    => 'required|exists:filieres,id',
            'annee'         => 'nullable|integer|min:1990',
            'statut'        => 'nullable|in:en_cours,termine,archive',
            'auditeur_ids'  => 'nullable|array',
            'auditeur_ids.*'=> 'exists:auditeurs,id_auditeur',
            'documents'     => 'nullable|array',
            'documents.*'   => 'file', // 50MB max par fichier
            'doc_descriptions' => 'nullable|array',
        ]);
        $auditeurIds = $data['auditeur_ids'] ?? [];
        $docDescriptions = $request->input('doc_descriptions', []);
        unset($data['auditeur_ids'], $data['documents'], $data['doc_descriptions']);
        // Créer l'e-projet
        $eprojet = Eprojet::create($data);
        // Associer les auditeurs
        if (!empty($auditeurIds)) {
            $eprojet->auditeurs()->sync($auditeurIds);
        }
        // Gérer les documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $index => $file) {
                if ($file && $file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $typeFichier = $file->getClientOriginalExtension();
                    $taille = $file->getSize();
                    // Stocker dans storage/app/public/eprojets/{eprojet_id}/
                    $path = $file->store("eprojets/{$eprojet->id}", 'public');
                    $eprojet->documents()->create([
                        'chemin_fichier' => $path,
                        'nom_original' => $originalName,
                        'type_fichier' => strtolower($typeFichier),
                        'taille' => $taille,
                        'description' => $docDescriptions[$index] ?? null,
                    ]);
                }
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'E-projet créé avec succès.',
            'eprojet' => $eprojet->load(['filiere.ecole', 'auditeurs', 'documents'])
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
// Mettre à jour un e-projet
public function eprojetUpdate(Request $request, $id)
{
    try {
        $eprojet = Eprojet::findOrFail($id);
        $data = $request->validate([
            'titre'         => 'required|string|max:500',
            'description'   => 'nullable|string',
            'filiere_id'    => 'required|exists:filieres,id',
            'annee'         => 'nullable|integer|min:1990',
            'statut'        => 'nullable|in:en_cours,termine,archive',
            'auditeur_ids'  => 'nullable|array',
            'auditeur_ids.*'=> 'exists:auditeurs,id_auditeur',
            'documents'     => 'nullable|array',
            'documents.*'   => 'file',
            'doc_descriptions' => 'nullable|array',
            'documents_to_delete' => 'nullable|array',
            'documents_to_delete.*' => 'exists:eprojet_documents,id',
        ]);
        $auditeurIds = $data['auditeur_ids'] ?? [];
        $docDescriptions = $request->input('doc_descriptions', []);
        $documentsToDelete = $request->input('documents_to_delete', []);
        unset($data['auditeur_ids'], $data['documents'], $data['doc_descriptions'], $data['documents_to_delete']);
        // Supprimer les documents demandés
        if (!empty($documentsToDelete)) {
            $docsToDelete = $eprojet->documents()->whereIn('id', $documentsToDelete)->get();
            foreach ($docsToDelete as $doc) {
                // Supprimer le fichier physique
                if (\Storage::disk('public')->exists($doc->chemin_fichier)) {
                    \Storage::disk('public')->delete($doc->chemin_fichier);
                }
                $doc->delete();
            }
        }
        // Mettre à jour les descriptions des documents existants
        if (!empty($docDescriptions)) {
            foreach ($docDescriptions as $docId => $description) {
                $eprojet->documents()->where('id', $docId)->update(['description' => $description]);
            }
        }
        // Ajouter les nouveaux documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $index => $file) {
                if ($file && $file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $typeFichier = $file->getClientOriginalExtension();
                    $taille = $file->getSize();
                    $path = $file->store("eprojets/{$eprojet->id}", 'public');
                    $eprojet->documents()->create([
                        'chemin_fichier' => $path,
                        'nom_original' => $originalName,
                        'type_fichier' => strtolower($typeFichier),
                        'taille' => $taille,
                        'description' => $docDescriptions[$docId] ?? null,
                    ]);
                }
            }
        }
        // Mettre à jour l'e-projet
        $eprojet->update($data);
        // Synchroniser les auditeurs
        $eprojet->auditeurs()->sync($auditeurIds);
        return response()->json([
            'success' => true,
            'message' => 'E-projet mis à jour avec succès.',
            'eprojet' => $eprojet->load(['filiere.ecole', 'auditeurs', 'documents'])
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
// Supprimer un e-projet
public function eprojetDestroy($id)
{
    try {
        $eprojet = Eprojet::findOrFail($id);
        // Supprimer tous les documents physiques et leurs enregistrements
        foreach ($eprojet->documents as $doc) {
            if (\Storage::disk('public')->exists($doc->chemin_fichier)) {
                \Storage::disk('public')->delete($doc->chemin_fichier);
            }
        }
        // Supprimer le dossier s'il est vide
        $dirPath = "eprojets/{$eprojet->id}";
        if (\Storage::disk('public')->exists($dirPath)) {
            \Storage::disk('public')->deleteDirectory($dirPath);
        }
        // Supprimer les relations
        $eprojet->auditeurs()->detach();
        // Supprimer l'e-projet (les documents seront supprimés par cascade)
        $eprojet->delete();
        return response()->json([
            'success' => true,
            'message' => 'E-projet supprimé avec succès.'
        ]);
    } catch (\Exception $e) {
        \Log::error('Erreur suppression e-projet: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
// Get document file (helper)
public function getEprojetDocument($id)
{
    try {
        $document = EprojetDocument::findOrFail($id);
        $path = \Storage::disk('public')->path($document->chemin_fichier);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path, $document->nom_original);
    } catch (\Exception $e) {
        abort(404);
    }
}
    // 🔥 Méthode pour forcer la déconnexion d'un utilisateur
    public function forceLogout($userId)
    {
        try {
            // Supprimer toutes les sessions de l'utilisateur
            $deleted = DB::table('sessions')->where('user_id', $userId)->delete();
            // Récupérer l'utilisateur pour le log
            $user = User::find($userId);
            if ($user && $deleted > 0) {
                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'user_name' => auth()->user()->full_name ?? 'Système',
                    'role' => auth()->user()->roles_list ?? 'Admin',
                    'action' => 'Force logout',
                    'description' => "Déconnexion forcée de l'utilisateur: {$user->full_name} ({$user->email}) - {$deleted} session(s) supprimée(s)",
                    'ip_address' => request()->ip(),
                    'status' => 'success'
                ]);
                return response()->json([
                    'success' => true,
                    'message' => "{$user->full_name} a été déconnecté avec succès"
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou déjà déconnecté'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la déconnexion: ' . $e->getMessage()
            ]);
        }
    }
}