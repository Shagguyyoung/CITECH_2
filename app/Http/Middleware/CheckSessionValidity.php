<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckSessionValidity
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {

            $sessionId = session()->getId();

            $sessionExists = DB::table('sessions')
                ->where('id', $sessionId)
                ->where('user_id', Auth::id())
                ->exists();

            // ❌ Si session supprimée ou inexistante → logout immédiat
            if (!$sessionExists) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Session expirée. Veuillez vous reconnecter.');
            }

            // 🔥 update activité
            DB::table('sessions')
                ->where('id', $sessionId)
                ->update([
                    'last_activity' => time()
                ]);
        }

        return $next($request);
    }
}
