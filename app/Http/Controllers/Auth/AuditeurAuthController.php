<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Auditeur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Session\Session;

class AuditeurAuthController extends Controller
{


     public function showLoginForm()
    {
        // Si déjà connecté, rediriger vers le dashboard
        if (session()->has('auditeur')) {
            return redirect()->route('auditeur.dashboard');
        }

        return redirect()->route('index');
    }
    /**
     * Gérer la connexion
     */
 public function login(Request $request)
    {
        // Validation des données
        $credentials = $request->validate([
            'matricule' => ['required', 'string'],
            'mot_de_passe' => ['required', 'string'],
        ], [
            'matricule.required' => 'Le matricule est obligatoire.',
            'mot_de_passe.required' => 'Le mot de passe est obligatoire.',
        ]);

        // Rechercher l'auditeur par matricule
        $auditeur = Auditeur::where('Matricule', $credentials['matricule'])->first();


        // Vérifier si l'auditeur existe et si le mot de passe correspond
        if (!$auditeur) {
            throw ValidationException::withMessages([
                'error' => ['identifiant ou mot de passe incorrect.'],
            ]);
        }

        // Vérification du mot de passe (adapté selon votre système)
        // Si vous utilisez Hash::check()

        if (!Hash::check($credentials['mot_de_passe'], $auditeur->mot_de_passe)) {
            throw ValidationException::withMessages([
                'error' => ['identifiant ou mot de passe incorrect.'],
            ]);
        }

       

        // Connexion de l'auditeur
        Auth::guard('auditeur')->login($auditeur, $request->filled('remember'));

        // Régénérer la session pour éviter la fixation de session
        $request->session()->regenerate();

        // Mettre à jour la date de dernière connexion (optionnel)
        $auditeur->update([
            'derniere_connexion' => now(),
        ]);

        session(['auditeur' => $auditeur]);

        // Message de succès
        return redirect()->intended(route('auditeur.dashboard'))
            ->with('success', 'Connexion réussie ! Bienvenue ' . $auditeur->nom);


    }

    /**
     * Déconnexion
     */
  public function logout(Request $request)
{
    // Supprimer l'auditeur de la session
    $request->session()->forget('auditeur');

    // Déconnexion du guard auditeur (si utilisé)
    Auth::guard('auditeur')->logout();

    // Invalider la session
    $request->session()->invalidate();

    // Régénérer le token CSRF
    $request->session()->regenerateToken();

    // Redirection vers la page d'accueil "/"
    return redirect('/')
        ->with('success', 'Déconnexion réussie.');
}


    /**
     * Afficher le formulaire de mot de passe oublié
     */
    public function showForgotPasswordForm()
    {
        return view('auditeur.auth.forgot-password');
    }

    /**
     * Envoyer le lien de réinitialisation
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $auditeur = Auditeur::where('email', $request->email)->first();

        if (!$auditeur) {
            return back()->withErrors([
                'email' => 'Aucun compte ne correspond à cette adresse email.',
            ]);
        }

        // Logique d'envoi d'email de réinitialisation
        // À implémenter selon vos besoins

        return back()->with('success', 'Un lien de réinitialisation a été envoyé à votre adresse email.');
    }

    /**
     * Vérifier si l'utilisateur est connecté (API)
     */
    public function check()
    {
        if (session()->has('auditeur')) {
            return response()->json([
                'authenticated' => true,
                'user' => session('auditeur'),
            ]);
        }

        return response()->json([
            'authenticated' => false,
        ], 401);
    }

    /**
     * Rafraîchir la session
     */
    public function refresh(Request $request)
    {
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Session rafraîchie avec succès.',
        ]);
    }

    /**
     * Connexion admin vers espace auditeur
     * Permet à un administrateur de se connecter en tant qu'auditeur
     */
public function loginAsAuditeur(Request $request)
    {
        // Valider que l'ID de l'auditeur est fourni
        $request->validate([
            'auditeur_id' => 'required|exists:auditeurs,id_auditeur',
        ]);

        // Récupérer l'auditeur
        $auditeur = Auditeur::find($request->auditeur_id);

        if (!$auditeur) {
            return redirect()->back()->with('error', 'Auditeur introuvable.');
        }

        // Vérifier s'il y a déjà un auditeur connecté (sans toucher à la session admin)
        if (session()->has('auditeur')) {
            // Déconnecter uniquement l'auditeur actuellement connecté
            $request->session()->forget('auditeur');
            Auth::guard('auditeur')->logout();
        }

        // Connecter le nouvel auditeur sans invalider toute la session
        Auth::guard('auditeur')->login($auditeur, false);

        // Stocker l'auditeur dans la session
        session(['auditeur' => $auditeur]);

        // Mettre à jour la date de dernière connexion
        $auditeur->update([
            'derniere_connexion' => now(),
        ]);

        // Rediriger vers l'espace auditeur
        return redirect()->route('auditeur.dashboard')
            ->with('success', 'Connecté en tant que ' . $auditeur->nom . ' ' . $auditeur->prenoms);
    }
}
