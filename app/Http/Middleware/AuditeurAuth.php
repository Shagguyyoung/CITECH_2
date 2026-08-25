<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditeurAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('auditeur')->check()) {
            return redirect('/')->withErrors(['connexion' => 'Veuillez vous connecter.']);
        }

        return $next($request);
    }
}
