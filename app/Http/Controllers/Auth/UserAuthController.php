<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Stevebauman\Location\Facades\Location;


class UserAuthController extends Controller
{
 public function showLogin()
    {
        // Rediriger vers le dashboard si déjà connecté
        if (Auth::guard('web')->check()) {
            return redirect()->route('Accueil');
        }

        return view('dashboard.pages.auth.login');
    }

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    $credentials = $request->only('email', 'password');

    $user = User::where('email', $credentials['email'])->first();

    if (!$user || !Auth::attempt($credentials, $request->has('remember'))) {

        return back()->withErrors([
            'login' => 'Email ou mot de passe incorrect'
        ]);
    }
    

    // 🔥 Regénération session
    $request->session()->regenerate();

    $newSessionId = session()->getId();

    $payload = base64_encode(serialize($request->session()->all()));

    // 🔥 SESSION
    $sessionExists = DB::table('sessions')
        ->where('id', $newSessionId)
        ->exists();

    if ($sessionExists) {

        DB::table('sessions')
            ->where('id', $newSessionId)
            ->update([
                'user_id' => $user->id,
                'user_type' => 'user',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'payload' => $payload,
                'last_activity' => time()
            ]);

    } else {

        DB::table('sessions')->insert([
            'id' => $newSessionId,
            'user_id' => $user->id,
            'user_type' => 'user',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'payload' => $payload,
            'last_activity' => time()
        ]);
    }

    // 🔥 POPUP SI PASSWORD JAMAIS MODIFIÉ
    if (($user->password_changed_count ?? 0) < 1) {

        session()->flash('show_security_popup', true);
    }

    return redirect()->intended(route('Accueil'));
}
		public function logout(Request $request)
		{
			$user = Auth::user();

			if ($user) {
				// Journaliser la déconnexion
				ActivityLog::create([
					'user_id' => $user->id,
					'user_name' => $user->full_name,
					'role' => $user->roles_list,
					'action' => 'Déconnexion',
					'description' => "Déconnexion depuis IP: {$request->ip()}",
					'ip_address' => $request->ip(),
					'status' => 'success'
				]);
			}

			// 🔥 SUPPRIME LA SESSION DE L'UTILISATEUR
			DB::table('sessions')->where('id', session()->getId())->delete();

			Auth::logout();
			$request->session()->invalidate();
			$request->session()->regenerateToken();

			return redirect()->route('login')->with('success', 'Déconnexion réussie');
		}
}
