<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\PortailPublic;
use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\Filiere;
use App\Models\Classe;
use App\Models\Image;
use App\Models\Auditeur;
use App\Models\Personnalite;
use App\Mail\NouvelleInscriptionAdminMail;
use App\Models\Echeancier;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\InscriptionEmeMail;
use Illuminate\Support\Facades\Auth;
use App\Models\PortailInterne;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Recrutement;
use App\Models\Admission;
use App\Mail\ReinscriptionEDEMail;

use App\Models\MatriculeRotation;

class HomeController extends Controller
{


public function index()
{

            $authData = $this->getAuthData();

    // 1. Trouver l'école CITECH
    $ecole = Ecole::where('abreviation', 'CITECH')->first();

    // Valeurs par défaut si l’école n’est pas trouvée
    $default = [
        'texte_defilant'    => "Bienvenue sur notre plateforme.",
        'texte_descriptif'  => "Aucune description disponible pour le moment.",
        'lien_youtube'      => null,
    ];

    // Si aucune école trouvée → envoyer directement les valeurs par défaut
    if (!$ecole) {
        return view('citech.pages.index', $default);
    }

    // 2. Chercher dans portail_public avec l’ID de l’école
    $portail = PortailPublic::where('ecole_id', $ecole->id)->first();

    // 3. Récupérer les valeurs (fallback si null)
    $texte_defilant   = $portail->texte_defilant   ?? $default['texte_defilant'];
    $texte_descriptif = $portail->texte_descriptif ?? $default['texte_descriptif'];
    $lien_youtube     = $portail->lien_youtube     ?? $default['lien_youtube'];

    // 4. Retour à la vue
    return view('citech.pages.index', compact(
        'texte_defilant',
        'texte_descriptif',
        'lien_youtube','authData'
    ));
}




public function filieresByNiveau($niveau)
{
    // Sécurité : forcer MAJUSCULE
    $niveau = strtoupper($niveau);

    // Titre (EBE / EME / EDE)
    $label = match ($niveau) {
        'BACHELOR' => 'EBE',
        'MASTER'   => 'EME',
        'DOCTORAT' => 'EDE',
        default    => 'FORMATION'
    };

    /* ============================================================
     |  FILIERES (ne pas afficher celles contenant "ANCIEN" en EBE)
     ============================================================ */
    $filieresQuery = Filiere::where('niveau', $niveau);

    if ($niveau === 'BACHELOR') {
        $filieresQuery->where('nom', 'NOT LIKE', '%ANCIEN%');
    }

    $filieres = $filieresQuery->get();

    return view('citech/pages/filiere', compact(
        'filieres',
        'label',
        'niveau'
    ));
}


/**
 * Retourne la classe elle-même si elle est ouverte (classe ET promotion ouvertes).
 * Sinon, retourne la classe équivalente (même filière, même numéro de classe,
 * même spécialisation) de la promotion ouverte la plus récente.
 * Retourne null si aucune classe ouverte n'est disponible.
 */
private function classeOuverteOuRemplacante(Classe $classe): ?Classe
{
    $classe->loadMissing('promotion');

    if ($classe->is_open && optional($classe->promotion)->is_open) {
        return $classe;
    }

    return Classe::with(['promotion', 'filiere.ecole'])
        ->where('filiere_id', $classe->filiere_id)
        ->where('numero_classe', $classe->numero_classe)
        ->where('specialisation_id', $classe->specialisation_id)
        ->where('is_open', true)
        ->whereHas('promotion', fn($q) => $q->where('is_open', true))
        ->get()
        ->sortByDesc(fn($c) => (string) $c->promotion->annee_debut)
        ->first();
}


private function getFiliereData(Request $request)
{
    $abreviation      = $request->query('filiere');
    $niveau           = ucfirst(strtolower($request->query('niveau')));
    $specialisationId = $request->query('specialisation');

    if (!$abreviation || !$niveau) {
        abort(404);
    }

    // Filière (MODELE, pas ID)
    $filiere = Filiere::with(['ecole', 'specialisations'])
        ->where('abreviation', $abreviation)
        ->where('niveau', $niveau)
        ->firstOrFail();

    // École (MODELE, pas ecole_id)
    $ecole = $filiere->ecole;

    // Promotions ouvertes (la plus récente d'abord)
    $promotionsOuvertes = Promotion::where('ecole_id', $ecole->id)
        ->where('is_open', true)
        ->orderByDesc('annee_debut')
        ->get();

    $promotion = $promotionsOuvertes->first();

    // Logos école
    $images = Image::whereRaw('UPPER(related_type) = ?', ['ECOLE'])
        ->where('related_id', $ecole->id)
        ->get();

    $logoDefault = asset('assets/upload/img/logo_abl_ok.png');
    $logoLeft  = $images->get(0) ? asset($images->get(0)->path) : $logoDefault;
    $logoRight = $images->get(1) ? asset($images->get(1)->path) : $logoLeft;

    // Spécialisations
    $specialisations = $filiere->specialisations;

    $selectedSpecialisation = $specialisationId
        ? $specialisations->firstWhere('id', $specialisationId)
        : null;

    // Classes : uniquement des classes OUVERTES, dans les promotions ouvertes
    // (la promotion la plus récente est prioritaire)
    $trouverClasse = function (int $numero) use ($promotionsOuvertes, $filiere, $niveau) {
        foreach ($promotionsOuvertes as $p) {
            $classe = Classe::where([
                'promotion_id'  => $p->id,
                'filiere_id'    => $filiere->id,
                'niveau'        => $niveau,
                'numero_classe' => $numero,
            ])->where('is_open', true)->first();

            if ($classe) {
                return $classe;
            }
        }
        return null;
    };

    $classeEbe = null;
    $classeEde = null;
    $classeEme1 = null;
    $classesEme2 = collect();

    if ($niveau === 'Bachelor') {
        $classeEbe = $trouverClasse(1);
    }
    elseif ($niveau === 'Doctorat') {
        $classeEde = $trouverClasse(1);
    }
    elseif ($niveau === 'Master') {
        $classeEme1 = $trouverClasse(1);

        foreach ($promotionsOuvertes as $p) {
            $classesEme2 = $classesEme2->union(
                Classe::where([
                    'promotion_id'  => $p->id,
                    'filiere_id'    => $filiere->id,
                    'niveau'        => 'Master',
                    'numero_classe' => 2,
                ])->where('is_open', true)->get()->keyBy('specialisation_id')
            );
        }
    }

    return compact(
        'filiere',
        'niveau',
        'ecole',
        'specialisations',
        'selectedSpecialisation',
        'logoLeft',
        'logoRight',
        'promotion',
        'classeEbe',
        'classeEde',
        'classeEme1',
        'classesEme2'
    );
}

    // Méthode pour récupérer l'état de connexion de l'utilisateur
    private function getAuthData()
    {
        return [
            'isAuthenticated' => Auth::guard('auditeur')->check(),
            'user' => Auth::guard('auditeur')->user(),
        ];
    }

    // Méthodes des pages publiques


   public function accueil(Request $request)
{
    $data = $this->getFiliereData($request);
    $authData = $this->getAuthData();

    /*
    |--------------------------------------------------------------------------
    | 1. Collecter les classes réellement affichées
    |--------------------------------------------------------------------------
    */
    $classesAffichees = collect();

    if (!empty($data['classeEme1'])) {
        $classesAffichees->push($data['classeEme1']);
    }

    if (!empty($data['classesEme2'])) {
        foreach ($data['classesEme2'] as $classe) {
            if ($classe) {
                $classesAffichees->push($classe);
            }
        }
    }

    if (!empty($data['classeEbe'])) {
        $classesAffichees->push($data['classeEbe']);
    }

    if (!empty($data['classeEde'])) {
        $classesAffichees->push($data['classeEde']);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Récupérer les infos pédagogiques liées à ces classes
    |--------------------------------------------------------------------------
    */
    $infosPedagogiques = \App\Models\InfoPedagogique::whereIn(
        'classe_id',
        $classesAffichees->pluck('id')
    )
    ->with('classe')
    ->get()
    ->keyBy('classe_id');

    /*
    |--------------------------------------------------------------------------
    | 3. Injection dans la vue
    |--------------------------------------------------------------------------
    */
    return view(
        'citech.pages.accueil',
        array_merge(
            $data,
            $authData,
            [
                'classesAffichees'   => $classesAffichees,
                'infosPedagogiques'  => $infosPedagogiques,
            ]
        )
    );
}



public function programme(Request $request)
{
    $data = $this->getFiliereData($request);
    $authData = $this->getAuthData();

    // Récupérer le portail interne de la filière
    $portail = PortailInterne::where('filiere_id', $data['filiere']->id)->first();

    // On récupère directement le HTML stocké
    $equipe = $portail ? $portail->equipe : null;

    return view('citech.pages.programme', array_merge($data, $authData, [
        'equipe' => $equipe
    ]));
}
public function conditions(Request $request)
{
    $data = $this->getFiliereData($request);
    $authData = $this->getAuthData();



    return view('citech.pages.conditions', array_merge($data, $authData, ));
}

public function equipe(Request $request)
{
    $data = $this->getFiliereData($request);
    $authData = $this->getAuthData();

    $personnalites = collect();

    // Cas 1 : filière valide
    if ($data['filiere'] instanceof Filiere) {

        $personnalites = $data['filiere']
            ->personnalites()
            ->with('filieres')
            ->get();

        // Cas 2 : aucune personnalité spécifique à la filière
        if ($personnalites->isEmpty() && $data['ecole']) {

            $personnalites = $data['ecole']
                ->personnalites()
                ->with('filieres')
                ->get();
        }

    }
    // Cas 3 : sécurité fallback
    else {
        $personnalites = Personnalite::with('filieres')->get();
    }

    $data['personnalites'] = $personnalites;

    return view(
        'citech.pages.equipe',
        array_merge($data, $authData)
    );
}




    public function modalites(Request $request)
{
    $data = $this->getFiliereData($request);
    $authData = $this->getAuthData();

    $filiere = $data['filiere'];

    $modalite = $filiere->portailInterne?->modalite;

    return view('citech.pages.modalites', array_merge(
        $data,
        $authData,
        [
            'modalite' => $modalite
        ]
    ));
}
 public function inscription($token)
    {

        // exemple de token: capp74
        // Récupérer la classe correspondant au token
        $classe = Classe::with('filiere.ecole')
            ->get()
            ->first(fn($c) => base_convert(crc32($c->id), 10, 36) === $token);

        if (!$classe) {
            abort(404, 'Classe non trouvée');
        }

        // Classe fermée → on dirige le candidat vers la classe équivalente
        // de la promotion ouverte (ou on affiche "inscriptions closes")
        $cible = $this->classeOuverteOuRemplacante($classe);

        if (!$cible) {
            return response()->view('citech.pages.inscription_fermee', ['classe' => $classe], 403);
        }

        if ($cible->id !== $classe->id) {
            $nouveauToken = base_convert(crc32($cible->id), 10, 36);
            return redirect(str_replace('/' . $token, '/' . $nouveauToken, request()->getRequestUri()));
        }

        return view('citech.pages.inscription', compact('classe'));
    }




public function storeinscription(Request $request, $token)
{
    // 🔹 Protection anti-bot
    if (!empty($request->input('acces_value'))) {
        abort(403, 'Activité suspecte détectée');
    }

    // 🔹 Récupérer la classe correspondant au token
    $classe = Classe::with('filiere.ecole')
        ->get()
        ->first(fn($c) => base_convert(crc32($c->id), 10, 36) === $token);

    if (!$classe) {
        abort(404, 'Classe non trouvée');
    }

    // 🔹 Classe fermée → inscription dans la classe équivalente de la promotion ouverte
    $cible = $this->classeOuverteOuRemplacante($classe);

    if (!$cible) {
        return back()->withInput()
            ->with('error', "Les inscriptions pour cette classe sont closes.");
    }

    $classe = $cible->loadMissing('filiere.ecole');

    // 🔹 Validation des champs
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'pays' => 'required|string',

        // ✅ CORRECTION ICI
        'email' => 'required|email|confirmed|unique:auditeurs,mail',

        'contact' => 'required|string|confirmed',
        'password' => 'required|string|confirmed|min:6',
        'indicatif' => 'required|string|max:10',
        'centre' => 'required|string|max:10',
        'centre_seminaire' => 'required|string|max:255',
    ], [
        'email.unique' => 'Cet email est déjà utilisé pour une inscription.',
    ]);

    // 🔹 Vérification supplémentaire (sécurité)
    if (Auditeur::where('mail', $validated['email'])->exists()) {
        return back()->withErrors([
            'email' => 'Cet email est déjà utilisé.'
        ])->withInput();
    }

    $ecole = $classe->filiere->ecole;

    // 🔹 Centre
    $centre = strtoupper($validated['centre']);

    // 🔹 Préfixe du matricule
    $prefix = $ecole->abreviation . $classe->nom . $centre;

    // 🔹 Générer un matricule unique
    $numero = $classe->auditeurs()->count() + 1;
    $numero = str_pad($numero, 3, '0', STR_PAD_LEFT);
    $matricule = $prefix . $numero;

    while (Auditeur::where('Matricule', $matricule)->exists()) {
        $numero++;
        $numero = str_pad($numero, strlen($numero) < 3 ? 3 : strlen($numero), '0', STR_PAD_LEFT);
        $matricule = $prefix . $numero;
    }

    // 🔹 UUID humain
    $uuid = strtoupper(substr(uniqid(), -8));
    $uuid = substr($uuid, 0, 3) . '-' . substr($uuid, 3, 5);

    // 🔹 Mot de passe en clair
    $plainPassword = $validated['password'];

    // 🔹 Création auditeur
    $auditeur = Auditeur::create([
        'nom' => $validated['nom'],
        'prenoms' => $validated['prenom'],
        'pays_residence' => $validated['pays'],
        'indicatif_pays' => $validated['indicatif'],
        'mail' => $validated['email'],
        'contact_tel' => $validated['contact'],
        'numero_whatsapp' => $validated['contact'],
        'mot_de_passe' => $validated['password'],
        'centre' => $centre,
        'centre_seminaire' => $validated['centre_seminaire'],
        'uuid' => $uuid,
        'Matricule' => $matricule,
    ]);

    // 🔹 Lier à la classe
    $auditeur->classes()->attach($classe->id);

    // 🔹 Email auditeur
    Mail::to($auditeur->mail)->send(new InscriptionEmeMail(
        $auditeur,
        $matricule,
        $plainPassword,
        $classe,
        $classe->filiere,
        $classe->filiere->ecole
    ));

    // 🔹 Email admin
    Mail::to('admissions@caf-blearn.net')->send(new NouvelleInscriptionAdminMail(
        $auditeur,
        $matricule,
        $classe,
        $classe->filiere
    ));

    // 🔹 Redirection
    return redirect()->route('inscription.success')->with([
        'matricule' => $matricule,
        'password' => $plainPassword,
        'auditeur' => $auditeur,
        'classe' => $classe,
        'filiere' => $classe->filiere,
    ]);
}





    public function successinscription()
    {
        // Vérifier que les données d'inscription existent en session
        // Sinon rediriger vers l'accueil (accès non autorisé)
        if (!session()->has('matricule') || !session()->has('password')) {
            return redirect()->route('index')->with('error', 'Accès non autorisé');
        }

        return view('citech.pages.inscription_success');
    }



####################





    public function logout(Request $request)
    {
        Auth::guard('auditeur')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auditeur.login');
    }
    public function ecolesByNiveau($niveau)
{
    // Sécurité : forcer en MAJUSCULE
    $niveau = strtoupper($niveau);

    // Label d’affichage
    $label = match ($niveau) {
        'BACHELOR' => 'EBE',
        'MASTER'   => 'EME',
        'DOCTORAT' => 'EDE',
        default    => 'FORMATION'
    };

    /*
    |------------------------------------------------------------
    | Récupérer UNIQUEMENT les écoles
    | qui ont au moins une filière de ce niveau
    |------------------------------------------------------------
    */
    $ecoles = Ecole::whereHas('filieres', function ($query) use ($niveau) {
        $query->where('niveau', $niveau)
              ->where('actif', true);
    })
    ->with(['filieres' => function ($query) use ($niveau) {
        $query->where('niveau', $niveau)
              ->where('actif', true);
    }])
    ->orderBy('nom')
    ->get();

    return view('citech.pages.ecole', compact(
        'ecoles',
        'niveau',
        'label'
    ));
}
public function filieresParEcoleEtNiveau($ecole, $niveau)
{
    $niveau = ucfirst(strtolower($niveau)); // Normaliser comme dans getFiliereData

    $label = match (strtoupper($niveau)) {
        'BACHELOR' => 'EBE',
        'MASTER'   => 'EME',
        'DOCTORAT' => 'EDE',
        default    => 'FORMATION'
    };

    // École (MODELE, pas ID)
    $ecole = Ecole::where('abreviation', $ecole)->firstOrFail();

    // Filières du niveau pour cette école
    $filieres = Filiere::where('ecole_id', $ecole->id)
        ->where('niveau', $niveau)
        ->where('actif', true)
        ->orderBy('nom')
        ->get();

    // Promotions ouvertes (la plus récente d'abord)
    $promotionsOuvertes = Promotion::where('ecole_id', $ecole->id)
        ->where('is_open', true)
        ->orderByDesc('annee_debut')
        ->get();

    $promotion = $promotionsOuvertes->first();

    // Logos école (comme dans getFiliereData)
    $images = Image::whereRaw('UPPER(related_type) = ?', ['ECOLE'])
        ->where('related_id', $ecole->id)
        ->get();

    $logoDefault = asset('assets/upload/img/logo_abl_ok.png');
    $logoLeft  = $images->get(0) ? asset($images->get(0)->path) : $logoDefault;
    $logoRight = $images->get(1) ? asset($images->get(1)->path) : $logoLeft;

    // Classes OUVERTES pour vérifier si une promotion est ouverte pour ce niveau
    $classeEbe = null;
    $classeEde = null;
    $classeEme1 = null;

    if ($promotionsOuvertes->isNotEmpty()) {
        $requeteClasse = fn() => Classe::where('niveau', $niveau)
            ->where('numero_classe', 1)
            ->where('is_open', true)
            ->whereIn('promotion_id', $promotionsOuvertes->pluck('id'))
            ->whereIn('filiere_id', $filieres->pluck('id'));

        if ($niveau === 'Bachelor') {
            $classeEbe = $requeteClasse()->first();
        }
        elseif ($niveau === 'Doctorat') {
            $classeEde = $requeteClasse()->first();
        }
        elseif ($niveau === 'Master') {
            $classeEme1 = $requeteClasse()->first();
        }
    }

    return view('citech.pages.ismparis', compact(
        'ecole',
        'filieres',
        'niveau',
        'label',
        'promotion',
        'logoLeft',
        'logoRight',
        'classeEbe',
        'classeEde',
        'classeEme1'
    ));
}

public function reset()
{
    // Si le flag n'est PAS là → l'utilisateur vient de l'extérieur → on remet à zéro
    if (!session()->pull('reset_just_redirected', false)) {
        session()->forget([
            'reset_step',
            'reset_auditeur_id',
            'reset_expires_at',
            'reset_candidates',
        ]);
    }

    return view('citech.pages.reset_mdp');
}

// ── Méthode privée : helper pour rediriger vers /reset avec le flag ──────────
private function redirectToReset(array $sessionData = [], $with = [])
{
    session(['reset_just_redirected' => true]);
    foreach ($sessionData as $k => $v) {
        session([$k => $v]);
    }

    $redirect = redirect()->route('reset');
    foreach ($with as $k => $v) {
        $redirect = $redirect->with($k, $v);
    }
    return $redirect;
}

// ── Méthode privée : envoi OTP ───────────────────────────────────────────────
private function doSendOtp(Auditeur $auditeur): void
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $otp   = '';
    for ($i = 0; $i < 6; $i++) {
        $otp .= $chars[random_int(0, strlen($chars) - 1)];
    }

    $expiresAt = now()->addMinutes(5);

    $auditeur->otp            = $otp;
    $auditeur->otp_expires_at = $expiresAt;
    $auditeur->save();

    session([
        'reset_step'        => 2,
        'reset_auditeur_id' => $auditeur->id_auditeur,
        'reset_expires_at'  => $expiresAt->timestamp,
    ]);

    Mail::to($auditeur->mail)->send(new OtpMail($auditeur, $otp));
}

// ── Étape 1 : Recherche du / des compte(s) ──────────────────────────────────
public function sendOtp(Request $request)
{
    $request->validate([
        'identifiant' => 'required|string',
    ], [
        'identifiant.required' => 'Ce champ est obligatoire.',
    ]);

    $auditeur = Auditeur::where('Matricule', $request->identifiant)->first();

    if ($auditeur) {
        $this->doSendOtp($auditeur);
        return $this->redirectToReset([], ['otp_sent' => true]);
    }

    $auditeurs = Auditeur::where('mail', $request->identifiant)->get();

    if ($auditeurs->isEmpty()) {
        return back()
            ->withErrors(['identifiant' => 'Aucun compte trouvé avec cet identifiant ou email.'])
            ->withInput();
    }

    if ($auditeurs->count() > 1) {
        return $this->redirectToReset([
            'reset_step'       => 'select',
            'reset_candidates' => $auditeurs->map(fn($a) => [
                'id'        => $a->id_auditeur,
                'Matricule' => $a->Matricule,
                'nom'       => $a->nom,
                'prenoms'   => $a->prenoms,
                'mail'      => $a->mail,
            ])->toArray(),
        ]);
    }

    $this->doSendOtp($auditeurs->first());
    return $this->redirectToReset([], ['otp_sent' => true]);
}

// ── Étape "select" : Choix du compte ────────────────────────────────────────
public function selectAccount(Request $request)
{
    $request->validate(['auditeur_id' => 'required|integer']);

    $candidates = collect(session('reset_candidates', []));
    $candidate  = $candidates->firstWhere('id', (int) $request->auditeur_id);

    if (!$candidate) {
        return back()->withErrors(['select_error' => 'Sélection invalide. Veuillez recommencer.']);
    }

    $auditeur = Auditeur::find($candidate['id']);

    if (!$auditeur) {
        return back()->withErrors(['select_error' => 'Compte introuvable. Veuillez recommencer.']);
    }

    session()->forget('reset_candidates');
    $this->doSendOtp($auditeur);

    return $this->redirectToReset([], ['otp_sent' => true]);
}

// ── Étape 2 : Vérification OTP ───────────────────────────────────────────────
public function verifyOtp(Request $request)
{
    $request->validate(['otp' => 'required|string|size:6']);

    $auditeurId = session('reset_auditeur_id');
    $expiresAt  = session('reset_expires_at');

    if (!$auditeurId) {
        return $this->redirectToReset()
            ->withErrors(['otp_expired' => 'Session expirée. Veuillez recommencer.']);
    }

    $auditeur = Auditeur::find($auditeurId);

    if (!$auditeur || now()->timestamp > $expiresAt) {
        if ($auditeur) {
            $auditeur->otp            = null;
            $auditeur->otp_expires_at = null;
            $auditeur->save();
        }
        session()->forget(['reset_step', 'reset_auditeur_id', 'reset_expires_at']);
        return $this->redirectToReset()
            ->withErrors(['otp_expired' => 'Le code OTP a expiré et a été invalidé. Veuillez en demander un nouveau.']);
    }

    if ($auditeur->otp !== strtoupper(trim($request->otp))) {
        return back()->withErrors(['otp' => 'Code OTP incorrect. Vérifiez et réessayez.']);
    }

    // OTP correct → on l'efface immédiatement
    $auditeur->otp            = null;
    $auditeur->otp_expires_at = null;
    $auditeur->save();

    return $this->redirectToReset(['reset_step' => 3]);
}

// ── Étape 3 : Changement du mot de passe ─────────────────────────────────────
public function changePassword(Request $request)
{
    $request->validate([
        'mot_de_passe'              => 'required|min:6|confirmed',
        'mot_de_passe_confirmation' => 'required',
    ], [
        'mot_de_passe.required'  => 'Le mot de passe est requis.',
        'mot_de_passe.min'       => 'Le mot de passe doit contenir au moins 6 caractères.',
        'mot_de_passe.confirmed' => 'Les mots de passe ne correspondent pas.',
    ]);

    $auditeurId = session('reset_auditeur_id');

    if (!$auditeurId) {
        return $this->redirectToReset()
            ->withErrors(['error' => 'Session expirée. Veuillez recommencer.']);
    }

    $auditeur = Auditeur::find($auditeurId);
    $auditeur->mot_de_passe   = Hash::make($request->mot_de_passe);
    $auditeur->otp            = null;
    $auditeur->otp_expires_at = null;
    $auditeur->save();

    session()->forget(['reset_step', 'reset_auditeur_id', 'reset_expires_at']);

    return redirect()->route('index')
        ->with('success', 'Votre mot de passe a été réinitialisé avec succès !');
}

####################

/**
 * Affiche la page de vérification ancien auditeur.
 */
/**
 * Affiche la page de vérification ancien auditeur.
 */

    /**
     * Affiche la page de vérification avec l'ID de la classe EDE
     */
public function verification(Request $request)
{
    $filiere = $request->get('filiere', session('filiere'));
    $niveau = $request->get('niveau', session('niveau'));

    if (!$filiere || !$niveau) {
        $classeEde = Classe::where('niveau', 'Doctorat')
            ->where(function($query) {
                $query->where('nom', 'LIKE', '%EDE5%')
                      ->orWhere('numero_classe', 5);
            })
            ->orWhere('nom', 'LIKE', '%Executive Doctorat%')
            ->first();

        if ($classeEde) {
            $classe_id = $classeEde->id;
            session(['classe_ede_id' => $classe_id]);

            $classeNom = $classeEde->nom;
            if ($classeEde->filiere) {
                $classeNom = $classeEde->filiere->nom . ' (' . $classeEde->niveau . ')';
            }

            return view('citech.pages.verification', compact('classe_id', 'classeNom'));
        }

        $classeEde = Classe::where('niveau', 'Doctorat')->first();

        if ($classeEde) {
            $classe_id = $classeEde->id;
            $classeNom = $classeEde->nom;
            return view('citech.pages.verification', compact('classe_id', 'classeNom'));
        }

        abort(404, 'Aucune classe Doctorat trouvée');
    }

    $request->merge([
        'filiere' => $filiere,
        'niveau'  => $niveau
    ]);

    $data = $this->getFiliereData($request);

    $classe_id = $request->get('classe_id');

    if (!$classe_id) {
        $classe_id = session('classe_ede_id');
    }

    if (!$classe_id && !empty($data['classeEde'])) {
        $classe_id = $data['classeEde']->id;
        session(['classe_ede_id' => $classe_id]);
    }

    if (!$classe_id) {
        $classeEde = Classe::where('niveau', 'Doctorat')
            ->orWhere('nom', 'LIKE', '%EDE%')
            ->orWhere('nom', 'LIKE', '%Doctorat%')
            ->first();

        if ($classeEde) {
            $classe_id = $classeEde->id;
            session(['classe_ede_id' => $classe_id]);
        }
    }

    $classeNom = null;
    if ($classe_id) {
        $classe = Classe::with('filiere')->find($classe_id);
        if ($classe) {
            $classeNom = $classe->nom;
            if ($classe->filiere) {
                $classeNom = $classe->filiere->nom . ' (' . $classe->niveau . ')';
            }
        }
    }

    return view('citech.pages.verification', compact('classe_id', 'classeNom'));
}

/**
 * Vérifie si le matricule existe et si l'auditeur est éligible pour EDE
 */
public function checkMatricule(Request $request)
{
    try {
        $request->validate([
            'matricule' => 'required|string|min:3',
        ]);

        $auditeur = Auditeur::where('Matricule', $request->matricule)->first();

        if (!$auditeur) {
            return response()->json([
                'success' => false,
                'message' => 'Matricule non trouvé dans notre système.',
            ]);
        }

        // Vérifier l'éligibilité dans echeanciers
        $echeancier = Echeancier::where('auditeur_id', $auditeur->id_auditeur)->first();

        if (!$echeancier) {
            return response()->json([
                'success' => true,
                'auditeur_id'      => $auditeur->id_auditeur,
                'auditeur_nom'     => $auditeur->nom,
                'auditeur_prenoms' => $auditeur->prenoms,
                'eligible'         => false,
                'deja_inscrit'     => false,
                'statut_eligible'  => null,
                'message'          => 'Aucun échéancier trouvé pour cet auditeur.',
            ]);
        }

        $statutEligible = (int) $echeancier->eligible;
        
        // Valeurs possibles :
        // 0 = Non éligible
        // 1 = Éligible (peut s'inscrire)
        // 2 = Déjà inscrit (ne peut plus s'inscrire)
        
        $dejaInscrit = ($statutEligible === 2);
        $estEligible = ($statutEligible === 1);
        
        // Déterminer le message approprié
        if ($dejaInscrit) {
            $message = '❌ Vous êtes déjà inscrit à la formation EDE.';
            $eligible = false;
        } elseif ($estEligible) {
            $message = '✅ Auditeur éligible pour EDE.';
            $eligible = true;
        } else {
            $message = '⚠️ Auditeur non éligible pour EDE.';
            $eligible = false;
        }

        return response()->json([
            'success'          => true,
            'auditeur_id'      => $auditeur->id_auditeur,
            'auditeur_nom'     => $auditeur->nom,
            'auditeur_prenoms' => $auditeur->prenoms,
            'eligible'         => $eligible,
            'deja_inscrit'     => $dejaInscrit,
            'statut_eligible'  => $statutEligible,
            'message'          => $message,
        ]);

    } catch (\Exception $e) {
        Log::error('checkMatricule error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

/**
 * Confirme l'inscription EDE pour un ancien auditeur
 */
public function confirmerInscription(Request $request)
{
    try {
        $request->validate([
            'matricule' => 'required|string|min:3',
            'classe_id' => 'required|exists:classes,id',
        ]);

        // Classe fermée → inscription dans la classe équivalente de la promotion ouverte
        $classeDemandee = Classe::with('filiere.ecole')->findOrFail($request->classe_id);
        $classeCible    = $this->classeOuverteOuRemplacante($classeDemandee);

        if (!$classeCible) {
            return response()->json([
                'success' => false,
                'message' => "Les inscriptions pour cette classe sont closes.",
            ], 422);
        }

        $request->merge(['classe_id' => $classeCible->id]);

        $nouveauMatricule       = null;
        $ancienMatricule        = null;
        $mailOriginal           = null;
        $nouveauMotDePasseClair = null;
        $nouvelAuditeurId       = null;

        DB::transaction(function () use (
            $request,
            &$nouveauMatricule,
            &$ancienMatricule,
            &$mailOriginal,
            &$nouveauMotDePasseClair,
            &$nouvelAuditeurId
        ) {
            // 1️⃣ Récupérer l'auditeur original par son matricule
            $ancienAuditeur = Auditeur::with([
                'parcoursProfessionnels',
                'experiences_professionnelles',
                'parcoursUniversitaires',
                'formations',
                'formations_certificats'
            ])->where('Matricule', $request->matricule)->firstOrFail();

            $ancienMatricule = $ancienAuditeur->Matricule;
            $mailOriginal    = $ancienAuditeur->mail;
            $centreOriginal  = strtoupper($ancienAuditeur->centre ?? '');
            $uuidOriginal    = $ancienAuditeur->uuid ?? (string) Str::uuid();

            // 2️⃣ Vérifier l'éligibilité (sécurité côté serveur)
            $echeancier = Echeancier::where('auditeur_id', $ancienAuditeur->id_auditeur)
                ->whereIn('eligible', [1, '1', true])
                ->first();

            if (!$echeancier) {
                throw new \Exception('Cet auditeur n\'est pas éligible pour la formation EDE.');
            }

            // 3️⃣ Classe + filière + école
            $classe  = Classe::with('filiere.ecole')->findOrFail($request->classe_id);
            $filiere = $classe->filiere;
            $ecole   = $filiere->ecole;

            // 4️⃣ Générer un nouveau mot de passe en clair
            $nouveauMotDePasseClair = $this->genererMotDePasse();

            // 5️⃣ Construire le préfixe du nouveau matricule
            $prefix = strtoupper($ecole->abreviation . $classe->nom . $centreOriginal);
            $prefix = preg_replace('/[^A-Z0-9]/', '', $prefix);

            // 6️⃣ Trouver le prochain numéro disponible (boucle sécurisée)
            $nextNumber  = 1;
            $maxAttempts = 1000;
            $attempts    = 0;

            do {
                $candidateMatricule = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                $attempts++;

                if (!Auditeur::where('Matricule', $candidateMatricule)->exists()) {
                    $nouveauMatricule = $candidateMatricule;
                    break;
                }

                $nextNumber++;

                if ($attempts >= $maxAttempts) {
                    throw new \Exception("Impossible de générer un matricule unique après {$maxAttempts} tentatives.");
                }

            } while (true);

            // 7️⃣ Créer le nouvel auditeur (copie de l'ancien)
            $auditeurData = $ancienAuditeur->toArray();

            $nouvelAuditeur = Auditeur::create([
                'Matricule'         => $nouveauMatricule,
                'nom'               => $auditeurData['nom']               ?? null,
                'prenoms'           => $auditeurData['prenoms']           ?? null,
                'mail'              => $mailOriginal,
                'pays_residence'    => $auditeurData['pays_residence']    ?? null,
                'indicatif_pays'    => $auditeurData['indicatif_pays']    ?? null,
                'contact_tel'       => $auditeurData['contact_tel']       ?? null,
                'numero_whatsapp'   => $auditeurData['numero_whatsapp']   ?? null,
                'mot_de_passe'      => Hash::make($nouveauMotDePasseClair),
                'centre'            => $centreOriginal,
                'ville_naissance'   => $auditeurData['ville_naissance']   ?? null,
                'pays_naissance'    => $auditeurData['pays_naissance']    ?? null,
                'ville_residence'   => $auditeurData['ville_residence']   ?? null,
                'genre'             => $auditeurData['genre']             ?? null,
                'genre_dossier'     => $auditeurData['genre_dossier']     ?? null,
                'extrait'           => $auditeurData['extrait']           ?? null,
                'carte_nationalite' => $auditeurData['carte_nationalite'] ?? null,
                'photo'             => $auditeurData['photo']             ?? null,
                'uuid'              => $uuidOriginal,
                'etape'             => 0,
            ]);

            $nouvelAuditeurId = $nouvelAuditeur->id_auditeur;

            // 8️⃣ Attacher la nouvelle classe
            $nouvelAuditeur->classes()->attach($request->classe_id, [
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 9️⃣ Copier toutes les relations
            foreach ($ancienAuditeur->parcoursProfessionnels as $item) {
                $nouvelAuditeur->parcoursProfessionnels()->create($item->replicate()->toArray());
            }
            foreach ($ancienAuditeur->experiences_professionnelles as $item) {
                $nouvelAuditeur->experiences_professionnelles()->create($item->replicate()->toArray());
            }
            foreach ($ancienAuditeur->parcoursUniversitaires as $item) {
                $nouvelAuditeur->parcoursUniversitaires()->create($item->replicate()->toArray());
            }
            foreach ($ancienAuditeur->formations as $item) {
                $nouvelAuditeur->formations()->create($item->replicate()->toArray());
            }
            foreach ($ancienAuditeur->formations_certificats as $item) {
                $nouvelAuditeur->formations_certificats()->create($item->replicate()->toArray());
            }

            // 🔟 Historique de rotation de matricule
            MatriculeRotation::create([
                'ancien_matricule'  => $ancienMatricule,
                'nouveau_matricule' => $nouveauMatricule,
                'description'       => 'Réinscription EDE via vérification - Nouvel auditeur créé',
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            // 1️⃣1️⃣ Créer un nouvel échéancier pour le nouvel auditeur
            Echeancier::create([
                'auditeur_id'   => $nouvelAuditeur->id_auditeur,
                'montant_total' => 5400000,
                'date_debut'    => now(),
                'date_fin'      => now()->addMonths(3),
                'Engagement'    => 0,
                'statut'        => 1,
                'Etat'          => 0,
                'eligible'      => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            // 1️⃣2️⃣ Passer l'éligibilité de l'ANCIEN auditeur de 1 → 2 (confirmation traitée)
            Echeancier::where('auditeur_id', $ancienAuditeur->id_auditeur)
                ->whereIn('eligible', [1, '1', true])
                ->update(['eligible' => 2]);

            // 1️⃣3️⃣ Créer l'entrée d'admission
            Admission::updateOrCreate(
                ['auditeur_id' => $nouvelAuditeur->id_auditeur],
                [
                    'decision'        => 1,
                    'ville_residence' => $auditeurData['ville_residence'] ?? null,
                    'centre'          => $centreOriginal,
                ]
            );

            // 1️⃣4️⃣ Créer l'entrée de recrutement
            if (class_exists('App\Models\Recrutement')) {
                Recrutement::firstOrCreate(
                    ['auditeur_id' => $nouvelAuditeur->id_auditeur],
                    [
                        'dossier'  => 4,
                        'recu'     => 0,
                        'refus'    => 0,
                        'prospere' => 0,
                    ]
                );
            }
        });

        // 1️⃣5️⃣ Envoi email de confirmation (hors transaction)
        try {
            $nouvelAuditeur = Auditeur::findOrFail($nouvelAuditeurId);
            $classe         = Classe::with('filiere.ecole')->findOrFail($request->classe_id);
            $filiere        = $classe->filiere;
            $ecole          = $filiere->ecole;

            Mail::to($mailOriginal)
                ->send(new ReinscriptionEDEMail(
                    $nouvelAuditeur,
                    $nouveauMatricule,
                    $nouveauMotDePasseClair,
                    $classe,
                    $filiere,
                    $ecole,
                    $ancienMatricule
                ));

        } catch (\Exception $e) {
            Log::error('Erreur envoi email réinscription EDE : ' . $e->getMessage());
        }

        return response()->json([
            'success'           => true,
            'nouveau_matricule' => $nouveauMatricule,
            'redirect_url'      => route('login'),
            'message'           => "Réinscription confirmée. Nouveau matricule : {$nouveauMatricule}. Un email avec vos identifiants vous a été envoyé.",
        ]);

    } catch (\Exception $e) {
        Log::error('confirmerInscription error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}
  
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
 * ÉTAPE 1 : Retrouver l'auditeur par matricule.
 * ÉTAPE 2 : Double vérification éligibilité.
 * ÉTAPE 3 : Lancer la réinscription via reportAuditeur.
 */

 }