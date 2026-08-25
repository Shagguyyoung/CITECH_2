<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="icon" href="{{ asset('assets/upload/dash_img/logo-1.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen relative overflow-hidden" style="background: linear-gradient(135deg, #b31c79 0%, #9c1863 25%, #b31c79 50%, #d12087 75%, #b31c79 100%);">

    <div class="absolute inset-0 backdrop-blur-3xl bg-white/10"></div>
    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.3) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(255,255,255,0.2) 0%, transparent 50%), radial-gradient(circle at 40% 20%, rgba(255,255,255,0.15) 0%, transparent 50%);"></div>

    <div class="absolute top-5 left-5 w-16 h-16 bg-white/10 rounded-full blur-xl animate-pulse"></div>
    <div class="absolute bottom-10 right-10 w-24 h-24 bg-white/10 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
    <div class="absolute top-1/3 left-1/4 w-12 h-12 bg-white/10 rounded-full blur-xl animate-pulse" style="animation-delay: 2s;"></div>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-3 py-2">
        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="text-center mb-2">
                <div class="inline-block bg-white/20 backdrop-blur-sm rounded-full p-3 shadow-xl border-4 border-white/30">
                    <img class="w-16 h-16 object-contain" src="{{ asset('assets/upload/dash_img/logo-1.png') }}" alt="Logo CITech">
                </div>
            </div>

            <!-- Carte -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl shadow-xl border-4 border-white/30 p-5">

                <!-- Titre -->
                <div class="text-center mb-3">
                    <h2 class="text-2xl font-bold text-white mb-1 drop-shadow-lg">Bienvenue</h2>
                    <p class="text-white/90 text-xs">Connectez-vous à votre espace</p>
                </div>

                {{-- ─── Compte inactif ──────────────────────────────────────── --}}
                @if(session('login'))
                    <div class="mb-3 flex items-center gap-2 bg-yellow-400/90 backdrop-blur-sm border-2 border-yellow-500 text-gray-900 px-3 py-2 rounded-xl font-semibold shadow-lg text-sm">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        {{ session('login') }}
                    </div>

                {{-- ─── Erreur de connexion (email/mdp incorrect, inactif) ──── --}}
                @elseif($errors->has('login'))
                    <div class="mb-3 flex items-center gap-2 bg-red-500/90 backdrop-blur-sm border-2 border-red-600 text-white px-3 py-2 rounded-xl font-semibold shadow-lg text-sm">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $errors->first('login') }}
                    </div>
                @endif

                <!-- Formulaire -->
                <form method="POST" action="{{ route('login') }}" class="space-y-3">
                    @csrf

                    {{-- ─── Email ──────────────────────────────────────────── --}}
                    <div>
                        <label class="block text-white font-semibold mb-1 text-xs">
                            <svg class="w-4 h-4 inline mr-1 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Adresse email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full pl-8 pr-3 py-2 backdrop-blur-sm border-2 rounded-xl focus:ring-2 focus:ring-white/50 transition duration-300 shadow-lg text-sm
                                    {{ $errors->has('email') ? 'bg-red-50 border-red-400 focus:border-red-400' : 'bg-white/90 border-white/50 focus:border-white focus:bg-white' }}"
                                placeholder="votre@email.com"
                                required
                            >
                        </div>
                        {{-- Message d'erreur validation email --}}
                        @error('email')
                            <p class="mt-1 flex items-center gap-1 text-red-200 text-xs font-medium">
                                <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- ─── Mot de passe ───────────────────────────────────── --}}
                    <div>
                        <label class="block text-white font-semibold mb-1 text-xs">
                            <svg class="w-4 h-4 inline mr-1 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Mot de passe
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                            </div>
                            <input
                                type="password"
                                name="password"
                                class="w-full pl-8 pr-3 py-2 backdrop-blur-sm border-2 rounded-xl focus:ring-2 focus:ring-white/50 transition duration-300 shadow-lg text-sm
                                    {{ $errors->has('password') ? 'bg-red-50 border-red-400 focus:border-red-400' : 'bg-white/90 border-white/50 focus:border-white focus:bg-white' }}"
                                placeholder="••••••••"
                                required
                            >
                        </div>
                        {{-- Message d'erreur validation mot de passe --}}
                        @error('password')
                            <p class="mt-1 flex items-center gap-1 text-red-200 text-xs font-medium">
                                <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Bouton -->
                    <button
                        type="submit"
                        class="w-full bg-gray-900 text-white font-bold py-2 px-4 rounded-xl hover:bg-black transform transition duration-300 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 shadow-lg hover:shadow-xl text-sm">
                        <div class="flex items-center justify-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Se connecter
                        </div>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="mt-2 text-center">
                <p class="text-white/80 text-xs">© {{ date('Y') }} CITech - Tous droits réservés</p>
            </div>

        </div>
    </div>

</body>
</html>
