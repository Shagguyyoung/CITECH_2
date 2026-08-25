<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Auditeur;
use App\Models\Echeancier;
use App\Models\Echeance;
use App\Models\ParcoursProfessionnel;
use App\Models\ExperienceProfessionnelle;
use App\Models\ParcoursUniversitaire;
use App\Models\FormationCertificat;
use App\Models\Recrutement;
use App\Models\Memoire;
use App\Models\Ecole;
use App\Models\Fichier;
use App\Models\Versement;
use Illuminate\Support\Facades\Hash;

use Carbon\Carbon;
class auditeurController extends Controller
{

    /**
     * Tableau de bord principal
     */
    public function index_auditeur(Request $request)
    {
        $user = session('auditeur');
        return view('auditeur.pages.ESPACE-AUDITEUR.index_auditeur', compact('user'));
    }

    /**
     * Page du dossier
     */
    public function ismparis_dossier(Request $request)
    {
        $user = session('auditeur');
        return view('auditeur.pages.ESPACE-AUDITEUR.ismparis_dossier', compact('user'));
    }

    /**
     * Sauvegarder les modifications du dossier (état civil)
     */
public function save_dossier(Request $request)
{
    $user = session('auditeur');

    try {
        $validated = $request->validate([
            'type_inscription' => 'nullable|string|max:50',
            'genre' => 'required|string|in:M,F',
            'pays_residence' => 'required|string|max:100',
            'ville_naissance' => 'required|string|max:255',
            'code_indicatif' => 'required|string|max:10',
            'pays_naissance' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'ville_residence' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'nationalite' => 'required|string|max:100',
            'adresse' => 'required|string',
            'indicatif_whatsapp' => 'required|string|max:10',
            'whatsapp' => 'required|string|max:20',
            'centre' => 'nullable|string|max:10',
            'centre_seminaire' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'extrait_naissance' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'carte_identite' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'delete_photo' => 'nullable|in:0,1',
            'delete_extrait' => 'nullable|in:0,1',
            'delete_carte' => 'nullable|in:0,1',
        ]);

        $auditeur = Auditeur::find($user->id_auditeur);

        if (!$auditeur) {
            return back()->with('error', 'Utilisateur non trouvé');
        }

        $uuid = $auditeur->uuid;

        /**
         * Fonction pour supprimer un fichier du stockage
         */
        $deleteOldFile = function ($filePath) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
                return true;
            }
            return false;
        };

        /**
         * Fonction pour sauvegarder un fichier avec un nom personnalisé
         */
        $saveFile = function ($file, $folder, $prefix) use ($uuid) {
            $extension = $file->getClientOriginalExtension();
            $fileName = $uuid . '_' . $prefix . '.' . $extension;
            return $file->storeAs($folder, $fileName, 'public');
        };

        // ============================================
        // GESTION DE LA PHOTO
        // ============================================
        // 1. Si l'utilisateur demande la suppression de la photo
        if ($request->has('delete_photo') && $request->delete_photo == '1') {
            $deleteOldFile($auditeur->photo);
            $auditeur->photo = null;
        }
        
        // 2. Si l'utilisateur upload une nouvelle photo (remplace l'ancienne)
        if ($request->hasFile('photo')) {
            $deleteOldFile($auditeur->photo);
            $auditeur->photo = $saveFile($request->file('photo'), 'photos', 'photo');
        }

        // ============================================
        // GESTION DE L'EXTRAIT DE NAISSANCE
        // ============================================
        if ($request->has('delete_extrait') && $request->delete_extrait == '1') {
            $deleteOldFile($auditeur->extrait);
            $auditeur->extrait = null;
        }

        if ($request->hasFile('extrait_naissance')) {
            $deleteOldFile($auditeur->extrait);
            $auditeur->extrait = $saveFile($request->file('extrait_naissance'), 'extraits', 'extrait_naissance');
        }

        // ============================================
        // GESTION DE LA CARTE D'IDENTITÉ
        // ============================================
        if ($request->has('delete_carte') && $request->delete_carte == '1') {
            $deleteOldFile($auditeur->carte_nationalite);
            $auditeur->carte_nationalite = null;
        }

        if ($request->hasFile('carte_identite')) {
            $deleteOldFile($auditeur->carte_nationalite);
            $auditeur->carte_nationalite = $saveFile($request->file('carte_identite'), 'cartes', 'carte_identite');
        }

        // ============================================
        // MISE À JOUR DES CHAMPS
        // ============================================
        $auditeur->update([
            'type_inscription' => $validated['type_inscription'],
            'genre' => $validated['genre'],
            'pays_residence' => $validated['pays_residence'],
            'ville_naissance' => $validated['ville_naissance'],
            'indicatif_pays' => $validated['code_indicatif'],
            'pays_naissance' => $validated['pays_naissance'],
            'date_naissance' => $validated['date_naissance'],
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenom'],
            'ville_residence' => $validated['ville_residence'],
            'mail' => $validated['email'],
            'contact_tel' => $validated['telephone'],
            'nationalite' => $validated['nationalite'],
            'adresse' => $validated['adresse'],
            'indicatif_whatsapp' => $validated['indicatif_whatsapp'],
            'numero_whatsapp' => $validated['whatsapp'],
            'centre' => $validated['centre'] ?? $request->input('centre'),
            'centre_seminaire' => $validated['centre_seminaire'] ?? $request->input('centre_seminaire'),
        ]);

        // Mise à jour du recrutement
        $ancienDossier = $auditeur->recrutement?->dossier ?? 0;
        $dossierValue = ($ancienDossier == 0) ? 5 : $ancienDossier;

        Recrutement::updateOrCreate(
            ['auditeur_id' => $auditeur->id_auditeur],
            [
                'dossier' => $dossierValue,
                'recu' => $auditeur->recrutement?->recu ?? 0,
                'refus' => $auditeur->recrutement?->refus ?? null,
                'prospere' => $auditeur->recrutement?->prospere ?? null,
            ]
        );

        session(['auditeur' => $auditeur->fresh()]);

        // Message personnalisé en fonction des actions effectuées
        $message = 'Vos informations ont été enregistrées avec succès !';
        
        if ($request->has('delete_photo') && $request->delete_photo == '1') {
            $message = 'Votre photo a été supprimée avec succès.';
        }
        
        if ($request->hasFile('photo')) {
            $message = 'Votre nouvelle photo a été enregistrée avec succès.';
        }

        return redirect()->route('auditeur.dossier')->with('success', $message);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withErrors($e->errors())->withInput()->with('error', 'Veuillez corriger les erreurs dans le formulaire.');
    } catch (\Exception $e) {
        return back()->with('error', 'Une erreur est survenue : ' . $e->getMessage())->withInput();
    }
}
    /**
     * Messagerie - Affiche les fichiers en fonction des classes de l'auditeur
     */
    public function messagerie(Request $request)
    {
        $user = session('auditeur');

        // Récupérer l'auditeur avec ses classes et filières
        $auditeur = Auditeur::with(['classes.filiere'])->findOrFail($user->id_auditeur);

        // Récupérer les IDs des classes de l'auditeur
        $classeIds = $auditeur->classes->pluck('id');

        // Récupérer les fichiers visibles pour les classes de l'auditeur
        $fichiers = Fichier::whereHas('classes', function($query) use ($classeIds) {
                $query->whereIn('classe_id', $classeIds);
            })
            ->where(function($query) {
                // Fichiers actifs (entre date_affichage et date_suppression)
                $now = now();
                $query->where(function($q) use ($now) {
                    // Date d'affichage est passée OU nulle
                    $q->where('date_affichage', '<=', $now)
                      ->orWhereNull('date_affichage');
                })->where(function($q) use ($now) {
                    // Date de suppression n'est pas passée OU nulle
                    $q->where('date_suppression', '>=', $now)
                      ->orWhereNull('date_suppression');
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('auditeur.pages.ESPACE-AUDITEUR.messagerie', compact('user', 'auditeur', 'fichiers'));
    }

    public function memoire(Request $request)
{
    $user = session('auditeur');

    // Récupérer l'auditeur avec ses classes et filières
    $auditeur = Auditeur::with(['classes.filiere'])->findOrFail($user->id_auditeur);

    // Récupérer les IDs des classes de l'auditeur
    $classeIds = $auditeur->classes->pluck('id');

    // Récupérer les IDs des filières des classes de l'auditeur
    $filiereIds = $auditeur->classes->pluck('filiere_id')->unique()->filter();

    // Récupérer les mémoires liés aux filières des classes de l'auditeur
    $memoires = Memoire::whereIn('filiere_id', $filiereIds)
                       ->with(['filiere.ecole', 'auditeurs'])
                       ->orderBy('created_at', 'desc')
                       ->paginate(20);

    // Récupérer les écoles pour le filtre (si nécessaire)
    $ecoles = Ecole::orderBy('nom')->get();

    // Récupérer les années distinctes pour le filtre
    $annees = Memoire::whereIn('filiere_id', $filiereIds)
                     ->select('annee')
                     ->distinct()
                     ->orderByDesc('annee')
                     ->get();

    return view('auditeur.pages.ESPACE-AUDITEUR.memoire', compact('user', 'memoires', 'ecoles', 'annees'));
}

    /**
     * Profil
     */
    public function profil(Request $request)
    {
        $user = session('auditeur');
        return view('auditeur.pages.ESPACE-AUDITEUR.profil', compact('user'));
    }

    /**
     * Mise à jour du profil auditeur
     */
    public function updateProfil(Request $request)
{
    try {
        // 🔎 Validation
        $request->validate([
            'mot_de_passe' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // 🔐 Auditeur connecté
        $sessionAuditeur = session('auditeur');

        if (!$sessionAuditeur) {
            return redirect()->back()->with('error', 'Session expirée.');
        }

        $auditeur = Auditeur::find($sessionAuditeur->id_auditeur);

        if (!$auditeur) {
            return redirect()->back()->with('error', 'Auditeur introuvable.');
        }

        // 🧠 1️⃣ Enregistrer le mot de passe EN CLAIR dans "vue"
        $auditeur->vue = $request->mot_de_passe;

        // 🔐 2️⃣ Hasher le mot de passe
        $auditeur->mot_de_passe = Hash::make($request->mot_de_passe);

        // 💾 Sauvegarde
        $auditeur->save();

        // 🔄 Mettre à jour la session
        session(['auditeur' => $auditeur]);

        return redirect()->route('auditeur.profil')
            ->with('success', 'Mot de passe modifié avec succès !');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()
            ->withErrors($e->errors())
            ->withInput();

    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Erreur lors de la mise à jour du mot de passe.')
            ->withInput();
    }
}


    // Autres méthodes protégées...
    public function dossier_2(Request $request)
    {
        $user = session('auditeur');

        // Récupérer le parcours professionnel s'il existe
        $parcoursPro = ParcoursProfessionnel::where('auditeur_id', $user->id_auditeur)->first();

        // Récupérer toutes les expériences professionnelles
        $experiences = ExperienceProfessionnelle::where('auditeur_id', $user->id_auditeur)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('auditeur.pages.ESPACE-AUDITEUR.dossier_2', compact('user', 'parcoursPro', 'experiences'));
    }

    /**
     * Sauvegarder les informations professionnelles (dossier_2)
     */
    public function save_dossier_2(Request $request)
    {
        $user = session('auditeur');

        // Validation des données
        $validated = $request->validate([
            'nom_employeur' => 'required|string|max:255',
            'fonction' => 'required|string|max:255',
            'adresse_employeur' => 'required|string|max:255',
            'email_employeur' => 'required|email|max:255',
            'indicatif_bureau' => 'required|string|max:10',
            'tel_bureau' => 'required|string|max:30',
            'annees_experience' => 'required|integer|min:0|max:40',
        ]);

        // Vérifier si un parcours professionnel existe déjà pour cet auditeur
        $parcoursPro = ParcoursProfessionnel::where('auditeur_id', $user->id_auditeur)->first();

        if ($parcoursPro) {
            // Mettre à jour l'enregistrement existant
            $parcoursPro->update([
                'nom_employeur' => $validated['nom_employeur'],
                'fonction_occupee' => $validated['fonction'],
                'adresse_employeur' => $validated['adresse_employeur'],
                'email_employeur' => $validated['email_employeur'],
                'indicatif_tel_bureau' => $validated['indicatif_bureau'],
                'telephone_bureau' => $validated['tel_bureau'],
                'annees_experience' => $validated['annees_experience'],
            ]);
        } else {
            // Créer un nouvel enregistrement
            ParcoursProfessionnel::create([
                'auditeur_id' => $user->id_auditeur,
                'nom_employeur' => $validated['nom_employeur'],
                'fonction_occupee' => $validated['fonction'],
                'adresse_employeur' => $validated['adresse_employeur'],
                'email_employeur' => $validated['email_employeur'],
                'indicatif_tel_bureau' => $validated['indicatif_bureau'],
                'telephone_bureau' => $validated['tel_bureau'],
                'annees_experience' => $validated['annees_experience'],
            ]);
        }

        return redirect()->route('auditeur.dossier.2')->with('success', 'Vos informations professionnelles ont été enregistrées avec succès !');
    }

    /**
     * Ajouter une expérience professionnelle
     */


public function add_experience(Request $request)
{
    $user = session('auditeur');

    // Validation des données
    $validated = $request->validate([
        'institution' => 'required|string|max:255',
        'periode' => 'required|string|max:255',
        'fonction' => 'required|string|max:255',
        'annees' => 'required|integer|min:0',
        'certificat_travail' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'lettre_recommandation' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    // Récupérer l'auditeur pour obtenir son UUID
    $auditeur = Auditeur::find($user->id_auditeur);
    if (!$auditeur) {
        return back()->with('error', 'Auditeur non trouvé');
    }

    $uuid = $auditeur->uuid; // UUID de l'auditeur

    // Gérer les uploads de fichiers avec UUID seulement
    $certificatPath = null;
    $lettrePath = null;

    if ($request->hasFile('certificat_travail')) {
        $certificatFile = $request->file('certificat_travail');
        $certificatExtension = $certificatFile->getClientOriginalExtension();
        // Supprimer le timestamp ici
        $certificatName = $uuid . '_certificat.' . $certificatExtension;
        $certificatPath = $certificatFile->storeAs('experiences/certificats', $certificatName, 'public');
    }

    if ($request->hasFile('lettre_recommandation')) {
        $lettreFile = $request->file('lettre_recommandation');
        $lettreExtension = $lettreFile->getClientOriginalExtension();
        // Supprimer le timestamp ici
        $lettreName = $uuid . '_lettre.' . $lettreExtension;
        $lettrePath = $lettreFile->storeAs('experiences/lettres', $lettreName, 'public');
    }

    // Créer l'expérience
    ExperienceProfessionnelle::create([
        'auditeur_id' => $user->id_auditeur,
        'institution' => $validated['institution'],
        'periode' => $validated['periode'],
        'fonction' => $validated['fonction'],
        'annees' => $validated['annees'],
        'certificat_travail' => $certificatPath,
        'lettre_recommandation' => $lettrePath,
    ]);

    return redirect()->route('auditeur.dossier.2')->with('success', 'Expérience professionnelle ajoutée avec succès !');
}

/**
 * Modifier une expérience professionnelle
 */
public function update_experience(Request $request, $id)
{
    $user = session('auditeur');

    // Récupérer l'auditeur pour obtenir son UUID
    $auditeur = Auditeur::find($user->id_auditeur);
    if (!$auditeur) {
        return redirect()->route('auditeur.dossier.2')->with('error', 'Auditeur non trouvé');
    }

    $experience = ExperienceProfessionnelle::where('id', $id)
        ->where('auditeur_id', $user->id_auditeur)
        ->first();

    if (!$experience) {
        return redirect()->route('auditeur.dossier.2')->with('error', 'Expérience non trouvée');
    }

    // Validation des données
    $validated = $request->validate([
        'institution' => 'required|string|max:255',
        'periode' => 'required|string|max:255',
        'fonction' => 'required|string|max:255',
        'annees' => 'required|integer|min:0',
        'certificat_travail' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'lettre_recommandation' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $uuid = $auditeur->uuid; // UUID de l'auditeur

    // Gérer les uploads de fichiers
    $certificatPath = $experience->certificat_travail;
    $lettrePath = $experience->lettre_recommandation;

    // Fonction pour supprimer l'ancien fichier
    $deleteOldFile = function ($filePath) {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    };

    if ($request->hasFile('certificat_travail')) {
        // Supprimer l'ancien fichier
        $deleteOldFile($certificatPath);

        // Uploader le nouveau fichier avec UUID seulement
        $certificatFile = $request->file('certificat_travail');
        $certificatExtension = $certificatFile->getClientOriginalExtension();
        // Supprimer le timestamp ici
        $certificatName = $uuid . '_certificat.' . $certificatExtension;
        $certificatPath = $certificatFile->storeAs('experiences/certificats', $certificatName, 'public');
    }

    if ($request->hasFile('lettre_recommandation')) {
        // Supprimer l'ancien fichier
        $deleteOldFile($lettrePath);

        // Uploader le nouveau fichier avec UUID seulement
        $lettreFile = $request->file('lettre_recommandation');
        $lettreExtension = $lettreFile->getClientOriginalExtension();
        // Supprimer le timestamp ici
        $lettreName = $uuid . '_lettre.' . $lettreExtension;
        $lettrePath = $lettreFile->storeAs('experiences/lettres', $lettreName, 'public');
    }

    // Mettre à jour l'expérience
    $experience->update([
        'institution' => $validated['institution'],
        'periode' => $validated['periode'],
        'fonction' => $validated['fonction'],
        'annees' => $validated['annees'],
        'certificat_travail' => $certificatPath,
        'lettre_recommandation' => $lettrePath,
    ]);

    return redirect()->route('auditeur.dossier.2')->with('success', 'Expérience professionnelle modifiée avec succès !');
}

/**
 * Supprimer une expérience professionnelle
 */
public function delete_experience($id)
{
    $user = session('auditeur');

    $experience = ExperienceProfessionnelle::where('id', $id)
        ->where('auditeur_id', $user->id_auditeur)
        ->first();

    if (!$experience) {
        return redirect()->route('auditeur.dossier.2')->with('error', 'Expérience non trouvée');
    }

    // Fonction pour supprimer un fichier
    $deleteFile = function ($filePath) {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    };

    // Supprimer les fichiers associés
    $deleteFile($experience->certificat_travail);
    $deleteFile($experience->lettre_recommandation);

    // Supprimer l'expérience
    $experience->delete();

    return redirect()->route('auditeur.dossier.2')->with('success', 'Expérience professionnelle supprimée avec succès !');
}


public function telechargerFichier($chemin)
{
    $user = session('auditeur');

    // Vérifier que l'utilisateur est authentifié
    if (!$user) {
        abort(403, 'Accès non autorisé');
    }

    // Vérifier que le chemin est valide et sécurisé
    $cheminComplet = 'public/' . $chemin;

    if (!Storage::exists($cheminComplet)) {
        abort(404, 'Fichier non trouvé');
    }

    // Vérifier que l'utilisateur a accès à ce fichier
    // (vous pouvez ajouter des vérifications supplémentaires ici selon vos besoins)

    // Retourner le fichier
    return response()->file(storage_path('app/' . $cheminComplet));
}
     public function dossier_3(Request $request)
{
    $user = session('auditeur');

    // Récupérer l'auditeur avec ses classes et filières
    $auditeur = \App\Models\Auditeur::with(['classes.filiere'])->find($user->id_auditeur);

    // Récupérer la première classe de l'auditeur (ou la classe active)
    $classe = $auditeur->classes->first();

    // Récupérer les informations de la filière et de la classe
    $filiereInfo = null;
    $classeInfo = null;

    if ($classe) {
        $filiereInfo = $classe->filiere;
        $classeInfo = $classe;
    }

    // Récupérer les parcours universitaires
    $parcours = ParcoursUniversitaire::where('auditeur_id', $user->id_auditeur)
        ->orderBy('annee', 'desc')
        ->get();

    // Récupérer les formations/certificats
    $formations = FormationCertificat::where('auditeur_id', $user->id_auditeur)
        ->orderBy('annee_obtention', 'desc')
        ->get();

    return view('auditeur.pages.ESPACE-AUDITEUR.dossier_3', compact('user', 'parcours', 'formations', 'classe', 'filiereInfo'));
}

    /**
     * Sauvegarder lettre de motivation et validation
     */
    public function save_dossier_3(Request $request)
    {
        $user = session('auditeur');

        $validated = $request->validate([
            'lettre_motivation' => 'nullable|string',
            'validation' => 'nullable|boolean',
        ]);

        $auditeur = Auditeur::find($user->id_auditeur);

        if (!$auditeur) {
            return back()->with('error', 'Utilisateur non trouvé');
        }

        $auditeur->update([
            'lettre_motivation' => $validated['lettre_motivation'] ?? null,
            'validation_candidature' => $validated['validation'] ?? false,
        ]);

        session(['auditeur' => $auditeur->fresh()]);

        return redirect()->route('auditeur.dossier.3')->with('success', 'Vos informations ont été enregistrées avec succès !');
    }

    /**
     * Ajouter un parcours universitaire
     */

public function add_parcours(Request $request)
{
    $user = session('auditeur');

    $validated = $request->validate([
        'diplome' => 'required|string|max:255',
        'universite' => 'required|string|max:255',
        'annee' => 'required|digits:4',
        'niveau_bac' => 'required|string|max:50',
        'diplome_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    // Récupérer l'auditeur pour obtenir son UUID
    $auditeur = Auditeur::find($user->id_auditeur);
    if (!$auditeur) {
        return back()->with('error', 'Auditeur non trouvé');
    }

    $uuid = $auditeur->uuid;
    $uniqueId = uniqid(); // Identifiant unique pour ce fichier

    // Gérer l'upload du fichier avec UUID + uniqueId
    $diplomePath = null;
    if ($request->hasFile('diplome_file')) {
        $diplomeFile = $request->file('diplome_file');
        $diplomeExtension = $diplomeFile->getClientOriginalExtension();
        $diplomeName = $uuid . '_diplome_' . $uniqueId . '.' . $diplomeExtension;
        $diplomePath = $diplomeFile->storeAs('diplomes', $diplomeName, 'public');
    }

    ParcoursUniversitaire::create([
        'auditeur_id' => $user->id_auditeur,
        'diplome' => $validated['diplome'],
        'universite' => $validated['universite'],
        'annee' => $validated['annee'],
        'niveau_bac' => $validated['niveau_bac'],
        'image' => $diplomePath,
    ]);

    return redirect()->route('auditeur.dossier.3')->with('success', 'Parcours universitaire ajouté avec succès !');
}

/**
 * Modifier un parcours universitaire
 */
public function update_parcours(Request $request, $id)
{
    $user = session('auditeur');

    // Récupérer l'auditeur pour obtenir son UUID
    $auditeur = Auditeur::find($user->id_auditeur);
    if (!$auditeur) {
        return redirect()->route('auditeur.dossier.3')->with('error', 'Auditeur non trouvé');
    }

    $parcours = ParcoursUniversitaire::where('id', $id)
        ->where('auditeur_id', $user->id_auditeur)
        ->first();

    if (!$parcours) {
        return redirect()->route('auditeur.dossier.3')->with('error', 'Parcours non trouvé');
    }

    $validated = $request->validate([
        'diplome' => 'required|string|max:255',
        'universite' => 'required|string|max:255',
        'annee' => 'required|digits:4',
        'niveau_bac' => 'required|string|max:50',
        'diplome_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $uuid = $auditeur->uuid;
    $uniqueId = uniqid(); // Nouvel identifiant unique pour le nouveau fichier

    // Gérer l'upload du fichier avec UUID
    $diplomePath = $parcours->image;
    if ($request->hasFile('diplome_file')) {
        // Supprimer l'ancien fichier si il existe
        if ($diplomePath && Storage::disk('public')->exists($diplomePath)) {
            Storage::disk('public')->delete($diplomePath);
        }

        // Uploader le nouveau fichier avec UUID + uniqueId
        $diplomeFile = $request->file('diplome_file');
        $diplomeExtension = $diplomeFile->getClientOriginalExtension();
        $diplomeName = $uuid . '_diplome_' . $uniqueId . '.' . $diplomeExtension;
        $diplomePath = $diplomeFile->storeAs('diplomes', $diplomeName, 'public');
    }

    $parcours->update([
        'diplome' => $validated['diplome'],
        'universite' => $validated['universite'],
        'annee' => $validated['annee'],
        'niveau_bac' => $validated['niveau_bac'],
        'image' => $diplomePath,
    ]);

    return redirect()->route('auditeur.dossier.3')->with('success', 'Parcours universitaire modifié avec succès !');
}

/**
 * Supprimer un parcours universitaire
 */
public function delete_parcours($id)
{
    $user = session('auditeur');

    $parcours = ParcoursUniversitaire::where('id', $id)
        ->where('auditeur_id', $user->id_auditeur)
        ->first();

    if (!$parcours) {
        return redirect()->route('auditeur.dossier.3')->with('error', 'Parcours non trouvé');
    }

    // Supprimer le fichier associé si il existe
    if ($parcours->image && Storage::disk('public')->exists($parcours->image)) {
        Storage::disk('public')->delete($parcours->image);
    }

    $parcours->delete();

    return redirect()->route('auditeur.dossier.3')->with('success', 'Parcours universitaire supprimé avec succès !');
}

/**
 * Ajouter une formation/certificat
 */
public function add_formation(Request $request)
{
    $user = session('auditeur');

    $validated = $request->validate([
        'diplome' => 'required|string|max:255',
        'institution' => 'required|string|max:255',
        'annee_obtention' => 'required|string|max:255',
        'attestation' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    // Récupérer l'auditeur pour obtenir son UUID
    $auditeur = Auditeur::find($user->id_auditeur);
    if (!$auditeur) {
        return back()->with('error', 'Auditeur non trouvé');
    }

    $uuid = $auditeur->uuid;
    $uniqueId = uniqid(); // Identifiant unique pour ce fichier

    // Gérer l'upload du fichier avec UUID + uniqueId
    $attestationPath = null;
    if ($request->hasFile('attestation')) {
        $attestationFile = $request->file('attestation');
        $attestationExtension = $attestationFile->getClientOriginalExtension();
        $attestationName = $uuid . '_attestation_' . $uniqueId . '.' . $attestationExtension;
        $attestationPath = $attestationFile->storeAs('attestations', $attestationName, 'public');
    }

    FormationCertificat::create([
        'auditeur_id' => $user->id_auditeur,
        'diplome' => $validated['diplome'],
        'institution' => $validated['institution'],
        'annee_obtention' => $validated['annee_obtention'],
        'attestation' => $attestationPath,
    ]);

    return redirect()->route('auditeur.dossier.3')->with('success', 'Formation/Certificat ajouté avec succès !');
}

/**
 * Modifier une formation/certificat
 */
public function update_formation(Request $request, $id)
{
    $user = session('auditeur');

    // Récupérer l'auditeur pour obtenir son UUID
    $auditeur = Auditeur::find($user->id_auditeur);
    if (!$auditeur) {
        return redirect()->route('auditeur.dossier.3')->with('error', 'Auditeur non trouvé');
    }

    $formation = FormationCertificat::where('id', $id)
        ->where('auditeur_id', $user->id_auditeur)
        ->first();

    if (!$formation) {
        return redirect()->route('auditeur.dossier.3')->with('error', 'Formation non trouvée');
    }

    $validated = $request->validate([
        'diplome' => 'required|string|max:255',
        'institution' => 'required|string|max:255',
        'annee_obtention' => 'required|string|max:255',
        'attestation' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $uuid = $auditeur->uuid;
    $uniqueId = uniqid(); // Nouvel identifiant unique pour le nouveau fichier

    // Gérer l'upload du fichier avec UUID + uniqueId
    $attestationPath = $formation->attestation;
    if ($request->hasFile('attestation')) {
        // Supprimer l'ancien fichier si il existe
        if ($attestationPath && Storage::disk('public')->exists($attestationPath)) {
            Storage::disk('public')->delete($attestationPath);
        }

        // Uploader le nouveau fichier avec UUID + uniqueId
        $attestationFile = $request->file('attestation');
        $attestationExtension = $attestationFile->getClientOriginalExtension();
        $attestationName = $uuid . '_attestation_' . $uniqueId . '.' . $attestationExtension;
        $attestationPath = $attestationFile->storeAs('attestations', $attestationName, 'public');
    }

    $formation->update([
        'diplome' => $validated['diplome'],
        'institution' => $validated['institution'],
        'annee_obtention' => $validated['annee_obtention'],
        'attestation' => $attestationPath,
    ]);

    return redirect()->route('auditeur.dossier.3')->with('success', 'Formation/Certificat modifié avec succès !');
}

/**
 * Supprimer une formation/certificat
 */
public function delete_formation($id)
{
    $user = session('auditeur');

    $formation = FormationCertificat::where('id', $id)
        ->where('auditeur_id', $user->id_auditeur)
        ->first();

    if (!$formation) {
        return redirect()->route('auditeur.dossier.3')->with('error', 'Formation non trouvée');
    }

    // Supprimer le fichier associé si il existe
    if ($formation->attestation && Storage::disk('public')->exists($formation->attestation)) {
        Storage::disk('public')->delete($formation->attestation);
    }

    $formation->delete();

    return redirect()->route('auditeur.dossier.3')->with('success', 'Formation/Certificat supprimé avec succès !');
}

    public function dossier_4(Request $request)
    {
        $user = session('auditeur');

        // Récupérer les parcours universitaires
        $parcours = ParcoursUniversitaire::where('auditeur_id', $user->id_auditeur)->get();

        // Récupérer les formations/certificats
        $formations = FormationCertificat::where('auditeur_id', $user->id_auditeur)->get();

        // Récupérer les expériences professionnelles
        $experiences = ExperienceProfessionnelle::where('auditeur_id', $user->id_auditeur)->get();

        // Récupérer le parcours professionnel
        $parcoursPro = ParcoursProfessionnel::where('auditeur_id', $user->id_auditeur)->first();

        // Récupérer le recrutement
        $recrutement = Recrutement::where('auditeur_id', $user->id_auditeur)->first();

        return view('auditeur.pages.ESPACE-AUDITEUR.dossier_4', compact('user', 'parcours', 'formations', 'experiences', 'parcoursPro', 'recrutement'));
    }
###########
public function engagement()
{
    $user = session('auditeur');

    // Récupérer l'échéancier
    $echeancier = \App\Models\Echeancier::where('auditeur_id', $user->id_auditeur)->first();
    $echeances = collect();

    $totalMontantTotal = 0;
    $totalMontantPaye = 0;
    $totalMontantEnRetard = 0;
    $statutGlobal = 'à_jour'; // Par défaut

    if ($echeancier) {
        // Récupérer les échéances triées par date
        $echeances = \App\Models\Echeance::where('echeancier_id', $echeancier->id)
            ->orderBy('date_echeance', 'asc')
            ->get();

        // Récupérer le montant total validé
        $totalMontantPaye = \App\Models\Versement::where('auditeur_id', $user->id_auditeur)
            ->where('statut', 'valide')
            ->sum('montant');

        $totalMontantTotal = $echeancier->montant_total;

        // Date actuelle
        $now = now();

        // Calculer les échéances échues et leur montant total attendu
        $echeancesEchues = collect();
        $montantTotalAttenduEchues = 0;

        // Calculer les échéances futures
        $echeancesFutures = collect();
        $montantTotalAttenduFutures = 0;

        foreach ($echeances as $echeance) {
            $dateEcheance = \Carbon\Carbon::parse($echeance->date_echeance);

            if ($dateEcheance->lte($now)) {
                // Échéance échue
                $echeance->estEchue = true;
                $echeancesEchues->push($echeance);
                $montantTotalAttenduEchues += $echeance->montant_attendu;

                // Calculer les jours de retard
                $joursRetard = $now->diffInDays($dateEcheance);
                $echeance->jours_retard = $joursRetard;
            } else {
                // Échéance future
                $echeance->estEchue = false;
                $echeancesFutures->push($echeance);
                $montantTotalAttenduFutures += $echeance->montant_attendu;

                // Calculer les jours restants
                $joursRestants = $now->diffInDays($dateEcheance, false); // négatif si future
                $echeance->jours_restants = $joursRestants;
            }
        }

        // 🔹 LOGIQUE DE CALCUL DU STATUT

        // Cas 1 : Auditeur a tout payé
        if ($totalMontantPaye >= $totalMontantTotal) {
            $statutGlobal = 'complet';
            $totalMontantEnRetard = 0;

            // Marquer toutes les échéances comme payées
            foreach ($echeances as $echeance) {
                $echeance->statut_calcul = 'payée';
                $echeance->montant_retard = 0;
            }
        }
        // Cas 2 : Comparer les versements validés avec les échéances échues
        else {
            // Calculer le montant en retard
            if ($totalMontantPaye >= $montantTotalAttenduEchues) {
                // L'auditeur est à jour : il a payé au moins tout ce qui est échu
                $statutGlobal = 'à_jour';
                $totalMontantEnRetard = 0;

                // Répartition des paiements sur les échéances échues
                $montantRestantAPayer = $totalMontantPaye;

                foreach ($echeancesEchues as $echeance) {
                    if ($montantRestantAPayer >= $echeance->montant_attendu) {
                        $echeance->statut_calcul = 'payée';
                        $echeance->montant_retard = 0;
                        $montantRestantAPayer -= $echeance->montant_attendu;
                    } else {
                        $echeance->statut_calcul = 'partiel';
                        $echeance->montant_retard = $echeance->montant_attendu - $montantRestantAPayer;
                        $montantRestantAPayer = 0;
                    }
                }

                // Les échéances futures sont non payées
                foreach ($echeancesFutures as $echeance) {
                    $echeance->statut_calcul = 'future';
                    $echeance->montant_retard = 0;
                }

            } else {
                // L'auditeur est en retard : il n'a pas payé toutes les échéances échues
                $statutGlobal = 'en_retard';
                $totalMontantEnRetard = $montantTotalAttenduEchues - $totalMontantPaye;

                // Répartition des paiements sur les échéances échues
                $montantRestantAPayer = $totalMontantPaye;

                foreach ($echeancesEchues as $echeance) {
                    if ($montantRestantAPayer >= $echeance->montant_attendu) {
                        $echeance->statut_calcul = 'payée';
                        $echeance->montant_retard = 0;
                        $montantRestantAPayer -= $echeance->montant_attendu;
                    } else {
                        if ($montantRestantAPayer > 0) {
                            $echeance->statut_calcul = 'partiel';
                            $echeance->montant_retard = $echeance->montant_attendu - $montantRestantAPayer;
                            $montantRestantAPayer = 0;
                        } else {
                            $echeance->statut_calcul = 'en_retard';
                            $echeance->montant_retard = $echeance->montant_attendu;
                        }
                    }
                }

                // Les échéances futures sont non payées
                foreach ($echeancesFutures as $echeance) {
                    $echeance->statut_calcul = 'future';
                    $echeance->montant_retard = 0;
                }
            }
        }

        // Ajouter des informations supplémentaires pour l'affichage
        foreach ($echeances as $echeance) {
            // Déterminer la classe CSS selon le statut
            switch ($echeance->statut_calcul) {
                case 'payée':
                    $echeance->badge_class = 'bg-green-100 text-green-700';
                    $echeance->icon = 'check-circle';
                    break;
                case 'partiel':
                    $echeance->badge_class = 'bg-blue-100 text-blue-700';
                    $echeance->icon = 'exclamation-circle';
                    break;
                case 'en_retard':
                    $echeance->badge_class = 'bg-red-100 text-red-700';
                    $echeance->icon = 'exclamation-triangle';
                    break;
                case 'future':
                    $echeance->badge_class = 'bg-gray-100 text-gray-700';
                    $echeance->icon = 'clock';
                    break;
            }
        }
    }

    return view('auditeur.pages.ESPACE-AUDITEUR.engagement', compact(
        'user',
        'echeancier',
        'echeances',
        'totalMontantTotal',
        'totalMontantPaye',
        'totalMontantEnRetard',
        'statutGlobal'
    ));
}

    /**
     * Valider la demande de facilité de paiement
     */
public function validerEngagement(Request $request)
{
    $request->validate([
        'acceptation' => 'required|accepted',
        'nouvelles_echeances' => 'required|json'
    ]);

    $user = session('auditeur');
    $nouvellesEcheances = json_decode($request->nouvelles_echeances, true);

    if (empty($nouvellesEcheances)) {
        return back()->with('error', 'Veuillez ajouter au moins une échéance.');
    }

    // Récupérer l'échéancier pour validation
    $echeancier = Echeancier::where('auditeur_id', $user->id_auditeur)->first();

    if (!$echeancier || !$echeancier->montant_total) {
        return back()->with('error', 'Impossible de trouver le montant total de votre échéancier. Veuillez contacter l\'administration.');
    }

    // ==========================================
    // VALIDATION STRICTE DU MONTANT TOTAL
    // ==========================================
    $sommeEcheances = array_sum(array_column($nouvellesEcheances, 'montant'));

    if ($sommeEcheances != $echeancier->montant_total) {
        $difference = $echeancier->montant_total - $sommeEcheances;

        $message = $difference > 0
            ? "❌ La somme des échéances (" . number_format($sommeEcheances, 0, ',', ' ') . " FCFA) est inférieure au montant total requis (" . number_format($echeancier->montant_total, 0, ',', ' ') . " FCFA). Il manque " . number_format($difference, 0, ',', ' ') . " FCFA."
            : "❌ La somme des échéances (" . number_format($sommeEcheances, 0, ',', ' ') . " FCFA) dépasse le montant total requis (" . number_format($echeancier->montant_total, 0, ',', ' ') . " FCFA). Vous avez " . number_format(abs($difference), 0, ',', ' ') . " FCFA en trop.";

        return back()->with('error', $message);
    }

    // Déterminer la date de fin (dernière échéance)
    $dates = array_column($nouvellesEcheances, 'date');
    $dateFin = max($dates);

    // Mettre à jour l'échéancier
    $echeancier->update([
        'date_fin' => Carbon::parse($dateFin),
        'statut'   => 2, // En attente validation admin
        'Etat'     => 0  // Proposé
    ]);

    // Supprimer les anciennes échéances
    $echeancier->echeances()->delete();

    // Créer les nouvelles échéances
    foreach ($nouvellesEcheances as $echeance) {
        Echeance::create([
            'echeancier_id'   => $echeancier->id,
            'montant_attendu' => $echeance['montant'],
            'date_echeance'   => Carbon::parse($echeance['date']),
            'statut'          => 1 // En attente
        ]);
    }

    return redirect()->route('auditeur.engagement')
        ->with('success', "✅ Votre échéancier a été mis à jour avec succès. Il sera examiné par l'administration.");
}


    /**
     * Page Échéancier - Afficher l'échéancier complet de l'auditeur
     */
    public function echeancier(Request $request)
    {
        $user = session('auditeur');

        // Récupérer l'échéancier de l'auditeur
        $echeancier = \App\Models\Echeancier::where('auditeur_id', $user->id_auditeur)->first();

        if (!$echeancier) {
            // Pas encore d'échéancier créé
            return view('auditeur.pages.ESPACE-AUDITEUR.echeancier', compact('user', 'echeancier'));
        }

        // Récupérer toutes les échéances
        $echeances = \App\Models\Echeance::where('echeancier_id', $echeancier->id)
            ->orderBy('date_echeance', 'asc')
            ->get();

        // Calculer le total payé (versements validés)
        $totalPaye = \App\Models\Versement::where('auditeur_id', $user->id_auditeur)
            ->where('statut', 'valide')
            ->sum('montant');

        // Calculer le total des échéances échues
        $totalEcheancesEchues = \App\Models\Echeance::where('echeancier_id', $echeancier->id)
            ->where('date_echeance', '<=', now())
            ->sum('montant_attendu');

        // Calculer le reste à payer
        $resteAPayer = $echeancier->montant_total - $totalPaye;

        // Statut de paiement
        $statutPaiement = 'À jour';
        if ($totalPaye < $totalEcheancesEchues) {
            $statutPaiement = 'En retard';
        }

        // Statistiques
        $stats = [
            'montant_total' => $echeancier->montant_total,
            'total_paye' => $totalPaye,
            'reste_a_payer' => $resteAPayer,
            'total_echeances_echues' => $totalEcheancesEchues,
            'nombre_echeances' => $echeances->count(),
            'echeances_payees' => $echeances->where('statut', 2)->count(),
            'echeances_en_attente' => $echeances->where('statut', 1)->count(),
            'echeances_en_retard' => $echeances->where('statut', 3)->count(),
        ];

        return view('auditeur.pages.ESPACE-AUDITEUR.echeancier', compact(
            'user',
            'echeancier',
            'echeances',
            'stats',
            'statutPaiement'
        ));
    }

###########
    public function situation(Request $request)
{
    $user = session('auditeur');

    // 🔹 Versements de l’auditeur
    $query = \App\Models\Versement::where('auditeur_id', $user->id_auditeur);

    if ($request->filled('statut')) {
        $query->where('statut', $request->statut);
    }

    if ($request->filled('type_paiement')) {
        $query->where('type_paiement', $request->type_paiement);
    }

    $versements = $query->orderBy('created_at', 'desc')->paginate(15);

    // 🔹 Statistiques
    $stats = [
        'total'      => \App\Models\Versement::where('auditeur_id', $user->id_auditeur)->count(),
        'en_attente' => \App\Models\Versement::where('auditeur_id', $user->id_auditeur)->where('statut', 'en_attente')->count(),
        'valide'     => \App\Models\Versement::where('auditeur_id', $user->id_auditeur)->where('statut', 'valide')->count(),
        'refuse'     => \App\Models\Versement::where('auditeur_id', $user->id_auditeur)->where('statut', 'refuse')->count(),
    ];

    // 🔹 Échéancier de l’auditeur
    $echeancier = \App\Models\Echeancier::where('auditeur_id', $user->id_auditeur)->first();

    // Valeurs par défaut
    $totalAttendu = 0;
    $totalPaye    = 0;
    $montantRestant = 0;

    if ($echeancier) {

        // ✅ identique au map()
        $totalAttendu = $echeancier->montant_total;

        $totalPaye = \App\Models\Versement::where('auditeur_id', $user->id_auditeur)
            ->where('statut', 'valide')
            ->sum('montant');

        $montantRestant = max(
            0,
            $totalAttendu - $totalPaye
        );
    }

    return view('auditeur.pages.ESPACE-AUDITEUR.situation', compact(
        'user',
        'versements',
        'stats',
        'totalPaye',
        'totalAttendu',
        'montantRestant'
    ));
}


    /**
     * Page de versement
     */
    public function versement(Request $request)
{
    $user = session('auditeur');

    // 🔹 Versements de l’auditeur
    $versements = \App\Models\Versement::where('auditeur_id', $user->id_auditeur)
        ->orderBy('created_at', 'desc')
        ->get();

    // 🔹 Échéancier
    $echeancier = \App\Models\Echeancier::where('auditeur_id', $user->id_auditeur)->first();

    // Valeurs par défaut
    $totalAttendu   = 0;
    $totalPaye      = 0;
    $statutPaiement = 'À jour';

    if ($echeancier) {

        // ✅ Total attendu = montant total de l’échéancier
        $totalAttendu = $echeancier->montant_total;

        // ✅ Total payé = versements validés
        $totalPaye = \App\Models\Versement::where('auditeur_id', $user->id_auditeur)
            ->where('statut', 'valide')
            ->sum('montant');

        // ✅ Détermination du statut
        if ($totalPaye < $totalAttendu) {
            $statutPaiement = 'En retard';
        }
    }

    return view('auditeur.pages.ESPACE-AUDITEUR.versement', compact(
        'user',
        'versements',
        'echeancier',
        'totalPaye',
        'totalAttendu',
        'statutPaiement'
    ));
}


    /**
     * Traiter le paiement Mobile Money
     */
public function paiementMobileMoney(Request $request)
{
    $user = session('auditeur');

    try {
        // 🔹 Validation
        $validated = $request->validate([
            'montant'   => 'required|numeric|min:1',
            'operateur' => 'required|in:orange,mtn,moov,wave',
            'telephone' => 'required|string|max:20',
            'reference' => 'required|string|max:255',
            'recu'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5 MB max
        ], [
            'montant.required'   => 'Le montant est obligatoire.',
            'montant.numeric'    => 'Le montant doit être un nombre.',
            'montant.min'        => 'Le montant doit être supérieur à zéro.',
            'operateur.required' => 'Veuillez sélectionner un opérateur Mobile Money.',
            'operateur.in'       => 'L’opérateur sélectionné est invalide.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.max'      => 'Le numéro de téléphone est trop long.',
            'reference.required' => 'La référence de transaction est obligatoire.',
            'reference.max'      => 'La référence de transaction est trop longue.',
            'recu.file'          => 'Le fichier uploadé n\'est pas valide.',
            'recu.mimes'         => 'Le reçu doit être au format JPG, PNG ou PDF.',
            'recu.max'           => 'Le fichier ne peut pas dépasser 5 MB.',
        ]);

        // 🔹 Upload du reçu si fourni
        $recuPath = null;
        if ($request->hasFile('recu')) {
            $file = $request->file('recu');
            $folder = public_path('recus_versements');

            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            $fileName = 'recu_mobile_' . $user->id_auditeur . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $fileName);

            $recuPath = 'recus_versements/' . $fileName;
        }

        // 🔹 Créer le versement
        $versement = \App\Models\Versement::create([
            'auditeur_id'           => $user->id_auditeur,
            'type_paiement'         => 'mobile_money',
            'montant'               => $validated['montant'],
            'operateur'             => $validated['operateur'],
            'telephone'             => $validated['telephone'],
            'reference_transaction' => $validated['reference'],
            'recu_path'             => $recuPath, // chemin du reçu si uploadé
            'statut'                => 'en_attente',
            'date_paiement'         => now(),
        ]);

        return redirect()
            ->route('auditeur.versement')
            ->with('success',
                'Votre paiement Mobile Money a été enregistré avec succès. ' .
                'Référence interne : #' . $versement->id . '. Il sera vérifié sous peu.'
            );

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()
            ->withErrors($e->errors())
            ->withInput()
            ->with('error', 'Certaines informations sont incorrectes. Veuillez les corriger.');

    } catch (\Exception $e) {
        \Log::error('Erreur paiement Mobile Money', [
            'auditeur_id' => $user->id_auditeur ?? null,
            'message'     => $e->getMessage(),
            'trace'       => $e->getTraceAsString(),
        ]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'Une erreur est survenue lors de l’enregistrement du paiement. Veuillez réessayer. (' . $e->getMessage() . ')');
    }
}



    /**
     * Traiter le paiement par virement bancaire
     */
    public function paiementVirement(Request $request)
    {
        $user = session('auditeur');

        try {
            // Validation des données
            $validated = $request->validate([
                'montant' => 'required|numeric|min:1',
                'bordereau' => 'required|string|max:255',
                'recu' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
            ], [
                'montant.required' => 'Le montant est obligatoire.',
                'montant.numeric' => 'Le montant doit être un nombre.',
                'montant.min' => 'Le montant doit être supérieur à 0.',
                'bordereau.required' => 'Le numéro de bordereau est obligatoire.',
                'recu.required' => 'Le reçu de paiement est obligatoire.',
                'recu.file' => 'Le fichier uploadé n\'est pas valide.',
                'recu.mimes' => 'Le reçu doit être au format JPG, PNG ou PDF.',
                'recu.max' => 'Le fichier ne peut pas dépasser 5 MB.',
            ]);

            // Upload du reçu
            $recuPath = null;
            if ($request->hasFile('recu')) {
                $file = $request->file('recu');
                $folder = public_path('recus_versements');

                if (!file_exists($folder)) {
                    mkdir($folder, 0755, true);
                }

                $fileName = 'recu_' . $user->id_auditeur . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($folder, $fileName);
                $recuPath = 'recus_versements/' . $fileName;
            }

            // Créer le versement
            $versement = Versement::create([
                'auditeur_id' => $user->id_auditeur,
                'type_paiement' => 'virement',
                'montant' => $validated['montant'],
                'bordereau' => $validated['bordereau'],
                'recu_path' => $recuPath,
                'statut' => 'en_attente',
                'date_paiement' => now(),
            ]);

            return redirect()->route('auditeur.versement')->with('success',
                'Votre versement bancaire a été enregistré avec succès. Référence: ' . $versement->id . '. Il sera vérifié sous peu.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error',
                'Une erreur est survenue lors de l\'enregistrement du versement. Veuillez réessayer.')->withInput();
        }
    }

    /**
     * Page d'information sur le centre
     */
    public function info_centre(Request $request)
    {
        $user = session('auditeur');
        return view('auditeur.pages.ESPACE-AUDITEUR.info_centre', compact('user'));
    }

    public function e_projet(Request $request)
    {
        $user = session('auditeur');
        return view('auditeur.pages.ESPACE-AUDITEUR.e_projet', compact('user'));
    }

    public function test(Request $request)
    {
        $user = session('auditeur');

        // Récupérer les invitations de test pour cet auditeur
        $invitations = \App\Models\TestInvitation::where('auditeur_id', $user->id_auditeur)
            ->with(['test.categories.questions.reponses'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('auditeur.pages.ESPACE-AUDITEUR.test', compact('user', 'invitations'));
    }

    /**
     * Afficher la page de passage de test
     */
    public function passerTest($id)
    {
        $user = session('auditeur');

        // Vérifier que l'auditeur a une invitation pour ce test
        $invitation = \App\Models\TestInvitation::where('test_id', $id)
            ->where('auditeur_id', $user->id_auditeur)
            ->firstOrFail();

        // Vérifier s'il existe déjà un passage terminé pour ce test
        $passageTermine = \App\Models\TestPassage::where('test_id', $id)
            ->where('auditeur_id', $user->id_auditeur)
            ->where('statut', 'termine')
            ->first();

        if ($passageTermine) {
            return redirect()->route('auditeur.test')
                ->with('error', 'Vous avez déjà passé ce test. Aucune seconde tentative n\'est autorisée.');
        }

        // Vérifier si le test n'est pas déjà terminé
        if ($invitation->statut === 'termine') {
            return redirect()->route('auditeur.test')
                ->with('error', 'Vous avez déjà passé ce test.');
        }

        // Vérifier si la date limite n'est pas dépassée
        if ($invitation->date_limite && Carbon::parse($invitation->date_limite)->isPast()) {
            $invitation->update(['statut' => 'expire']);
            return redirect()->route('auditeur.test')
                ->with('error', 'La date limite pour passer ce test est dépassée.');
        }

        // Charger le test avec toutes ses relations
        $test = \App\Models\Test::with([
            'categories.questions.reponses'
        ])->findOrFail($id);

        // Vérifier s'il y a déjà un passage en cours
        $passage = \App\Models\TestPassage::where('test_id', $id)
            ->where('auditeur_id', $user->id_auditeur)
            ->first();

        return view('auditeur.pages.ESPACE-AUDITEUR.passage_test', compact('user', 'test', 'invitation', 'passage'));
    }

    /**
     * Démarrer un test (créer TestPassage)
     */
    public function startTest($id)
    {
        $user = session('auditeur');

        try {
            // Vérifier l'invitation
            $invitation = \App\Models\TestInvitation::where('test_id', $id)
                ->where('auditeur_id', $user->id_auditeur)
                ->firstOrFail();

            // Charger le test
            $test = \App\Models\Test::findOrFail($id);

            // Vérifier s'il n'y a pas déjà un passage
            $passageExistant = \App\Models\TestPassage::where('test_id', $id)
                ->where('auditeur_id', $user->id_auditeur)
                ->first();

            if ($passageExistant) {
                // Si le test est déjà terminé, bloquer toute tentative
                if ($passageExistant->statut === 'termine') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous avez déjà passé ce test. Aucune seconde tentative n\'est autorisée.'
                    ], 403);
                }

                // Si le passage existe et n'est pas terminé, retourner ses infos
                $finPrevue = Carbon::parse($passageExistant->debut)
                    ->addMinutes($test->duree_minutes);

                return response()->json([
                    'success' => true,
                    'passage_id' => $passageExistant->id,
                    'fin_prevue' => $finPrevue->toIso8601String(),
                    'debut' => $passageExistant->debut
                ]);
            }

            // Créer un nouveau passage
            $debut = now();
            $finPrevue = $debut->copy()->addMinutes($test->duree_minutes);

            $passage = \App\Models\TestPassage::create([
                'test_id' => $id,
                'auditeur_id' => $user->id_auditeur,
                'debut' => $debut,
                'fin' => null,
                'score_total' => 0,
                'statut' => 'en_cours'
            ]);

            // Mettre à jour le statut de l'invitation
            $invitation->update(['statut' => 'en_cours']);

            return response()->json([
                'success' => true,
                'passage_id' => $passage->id,
                'fin_prevue' => $finPrevue->toIso8601String(),
                'debut' => $debut->toIso8601String()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du démarrage du test: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Soumettre les réponses du test et calculer le score
     */
    public function submitTest($passageId)
    {
        $user = session('auditeur');

        try {
            // Récupérer le passage
            $passage = \App\Models\TestPassage::where('id', $passageId)
                ->where('auditeur_id', $user->id_auditeur)
                ->firstOrFail();

            // Empêcher la soumission d'un test déjà terminé
            if ($passage->statut === 'termine') {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce test a déjà été soumis. Aucune nouvelle soumission n\'est autorisée.'
                ], 403);
            }

            // Récupérer les réponses soumises
            $reponses = request()->input('reponses', []);

            $scoreTotal = 0;
            $scoresParCategorie = [];
            $scoreMaxParCategorie = [];

            // Récupérer le test avec toutes ses questions pour calculer le score max
            $test = \App\Models\Test::with('categories.questions')->find($passage->test_id);

            // Calculer le score maximum par catégorie
            foreach ($test->categories as $categorie) {
                $scoreMax = 0;
                foreach ($categorie->questions as $question) {
                    $scoreMax += $question->score;
                }
                $scoreMaxParCategorie[$categorie->id] = $scoreMax;
            }

            // Parcourir les réponses soumises
            foreach ($reponses as $questionId => $reponseId) {
                // Récupérer la question
                $question = \App\Models\Question::with('categorie', 'reponses')->find($questionId);

                if (!$question) continue;

                // Récupérer la réponse choisie
                $reponse = \App\Models\Reponse::find($reponseId);

                if (!$reponse) continue;

                // Enregistrer la réponse de l'auditeur
                \App\Models\ReponseAuditeur::create([
                    'test_passage_id' => $passage->id,
                    'question_id' => $questionId,
                    'reponse_id' => $reponseId
                ]);

                // Calculer le score si la réponse est correcte
                $points = $reponse->est_correcte ? $question->score : 0;
                $scoreTotal += $points;

                // Accumuler le score par catégorie
                $categorieId = $question->categorie_id;
                if (!isset($scoresParCategorie[$categorieId])) {
                    $scoresParCategorie[$categorieId] = [
                        'score' => 0,
                        'nom' => $question->categorie->nom
                    ];
                }
                $scoresParCategorie[$categorieId]['score'] += $points;
            }

            // Enregistrer les scores par catégorie
            foreach ($scoresParCategorie as $categorieId => $data) {
                \App\Models\ScoreCategorie::create([
                    'test_passage_id' => $passage->id,
                    'categorie_id' => $categorieId,
                    'score_obtenu' => $data['score'],
                    'score_max' => $scoreMaxParCategorie[$categorieId] ?? 0
                ]);
            }

            // Calculer le score maximum total
            $scoreMaxTotal = array_sum($scoreMaxParCategorie);

            // Mettre à jour le passage
            $passage->update([
                'fin' => now(),
                'score_total' => $scoreTotal,
                'score_max' => $scoreMaxTotal,
                'statut' => 'termine'
            ]);

            // Mettre à jour l'invitation
            $invitation = \App\Models\TestInvitation::where('test_id', $passage->test_id)
                ->where('auditeur_id', $user->id_auditeur)
                ->first();

            if ($invitation) {
                $invitation->update(['statut' => 'termine']);
            }

            return response()->json([
                'success' => true,
                'score' => $scoreTotal,
                'details' => $scoresParCategorie
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur submitTest: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la soumission: ' . $e->getMessage()
            ], 500);
        }
    }

    public function test_2(Request $request)
    {
        $user = session('auditeur');
        return view('auditeur.pages.ESPACE-AUDITEUR.test_2', compact('user'));
    }

    public function test_info(Request $request)
    {
        $user = session('auditeur');
        return view('auditeur.pages.ESPACE-AUDITEUR.test_info', compact('user'));
    }

    /**
     * Soumettre le dossier pour validation
     */
public function soumettre_dossier(Request $request)
{
    $user = session('auditeur');

    if (!$user) {
        return redirect()->route('auditeur.login')
            ->with('error', 'Vous devez être connecté pour soumettre votre dossier.');
    }

    $typeInscription = strtoupper($user->type_inscription ?? 'DIRECT');

    // 1. VÉRIFICATION ÉTAT CIVIL (Obligatoire pour tous)
    $champsEtatCivil = [
        'genre' => 'Genre',
        'pays_residence' => 'Pays de résidence',
        'ville_naissance' => 'Ville de naissance',
        'pays_naissance' => 'Pays de naissance',
        'date_naissance' => 'Date de naissance',
        'nom' => 'Nom',
        'prenoms' => 'Prénom(s)',
        'ville_residence' => 'Ville de résidence',
        'mail' => 'Email',
        'contact_tel' => 'Téléphone',
        'nationalite' => 'Nationalité',
        'adresse' => 'Adresse',
        'numero_whatsapp' => 'Numéro WhatsApp'
    ];

    $champsManquants = [];
    foreach ($champsEtatCivil as $champ => $label) {
        if (empty($user->$champ)) {
            $champsManquants[] = $label;
        }
    }

    $etatCivilComplet = count($champsManquants) === 0;

    if (!$etatCivilComplet) {
        $message = 'Veuillez d\'abord compléter toutes les informations de votre état civil. Champs manquants : '
            . implode(', ', $champsManquants);

        return redirect()->route('auditeur.dossier.4')
            ->with('error', $message);
    }

    // Initialisation progression
    $total = 0;
    $completed = 0;

    if ($typeInscription === 'VAP') {
        // VAP : État civil + Parcours univ + Lettre motivation + Validation + Expérience >= 5 ans (5 éléments)
        $parcours = ParcoursUniversitaire::where('auditeur_id', $user->id_auditeur)->get();
        $experiences = ExperienceProfessionnelle::where('auditeur_id', $user->id_auditeur)->get();
        $parcoursPro = ParcoursProfessionnel::where('auditeur_id', $user->id_auditeur)->first();

        $total = 5;

        // 1. État civil (déjà vérifié)
        $completed++;

        // 2. Parcours universitaire (obligatoire pour VAP)
        if ($parcours->count() > 0) {
            $completed++;
        }

        // 3. Lettre de motivation (obligatoire pour VAP)
        if (!empty($user->lettre_motivation)) {
            $completed++;
        }

        // 4. Validation candidature (obligatoire pour VAP)
        if ($user->validation_candidature) {
            $completed++;
        }

        // 5. EXPÉRIENCE PROFESSIONNELLE : Conditions complexes
        $anneesExperiences = $experiences->sum('annees') ?? 0;
        $anneesParcoursPro = $parcoursPro->annees_experience ?? 0;
        $totalAnneesExperience = $anneesExperiences + $anneesParcoursPro;

        $experienceValide = false;

        // Cas 1 : Expériences professionnelles >= 5 ans
        if ($anneesExperiences >= 5) {
            $experienceValide = true;
        }
        // Cas 2 : Parcours professionnel >= 5 ans
        elseif ($anneesParcoursPro >= 5) {
            $experienceValide = true;
        }
        // Cas 3 : Somme des deux >= 5 ans
        elseif ($totalAnneesExperience >= 5) {
            $experienceValide = true;
        }

        if ($experienceValide) {
            $completed++;
        }

    } else {
        // DIRECT : État civil + Parcours universitaire + Lettre motivation + Validation (4 éléments)
        $parcours = ParcoursUniversitaire::where('auditeur_id', $user->id_auditeur)->get();

        $total = 4;

        // 1. État civil (déjà vérifié)
        $completed++;

        // 2. Parcours universitaire (obligatoire)
        if ($parcours->count() > 0) {
            $completed++;
        }

        // 3. Lettre de motivation (obligatoire pour DIRECT)
        if (!empty($user->lettre_motivation)) {
            $completed++;
        }

        // 4. Validation candidature (obligatoire pour DIRECT)
        if ($user->validation_candidature) {
            $completed++;
        }
    }

    $progress = round(($completed / $total) * 100);
    $isComplete = $progress == 100;

    if (!$isComplete) {
        $messageDetails = 'Votre dossier est incomplet. Progression actuelle : ' . $progress . '%. ';

        // Messages spécifiques selon type
        if ($typeInscription === 'VAP') {
            if (isset($experienceValide) && !$experienceValide) {
                $messageDetails .= 'Expérience professionnelle insuffisante (minimum 5 ans requis au total). ';
            }
            if ($parcours->count() == 0) {
                $messageDetails .= 'Parcours universitaire manquant. ';
            }
            if (empty($user->lettre_motivation)) {
                $messageDetails .= 'Lettre de motivation manquante. ';
            }
            if (!$user->validation_candidature) {
                $messageDetails .= 'Validation de candidature manquante. ';
            }
        } else {
            if ($parcours->count() == 0) {
                $messageDetails .= 'Parcours universitaire manquant. ';
            }
            if (empty($user->lettre_motivation)) {
                $messageDetails .= 'Lettre de motivation manquante. ';
            }
            if (!$user->validation_candidature) {
                $messageDetails .= 'Validation de candidature manquante. ';
            }
        }

        return redirect()->route('auditeur.dossier.4')
            ->with('error', $messageDetails);
    }

    // Chercher ou créer le recrutement
    $recrutement = Recrutement::firstOrCreate(
        ['auditeur_id' => $user->id_auditeur],
        [
            'recu' => null,
            'dossier' => 0,
            'refus' => 0,
            'prospere' => 0,
        ]
    );

    if ($recrutement->soumis) {
        return redirect()->route('auditeur.dossier.4')
            ->with('info', 'Votre dossier a déjà été soumis le ' . \Carbon\Carbon::parse($recrutement->date_soumission)->format('d/m/Y à H:i') . '.');
    }

    // Marquer le dossier comme soumis
    $recrutement->soumis = 1;
    $recrutement->date_soumission = now();
    $recrutement->dossier = 2;
    $recrutement->save();

    return redirect()->route('auditeur.dossier.4')
        ->with('success', 'Votre dossier a été soumis avec succès et est en attente de validation.');
}


}
