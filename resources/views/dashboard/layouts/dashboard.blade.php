<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="session-check" content="1">
    <title>@yield('title', 'Mon Site Laravel')</title>
    <link rel="stylesheet" href="{{ asset('assets/font/fontawesome-free-7.1.0-web/css/all.css') }}">
    <link rel="icon" href="{{ asset('assets/upload/dash_img/logo-1.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    @stack('styles')
</head>
<body class="font-sans">

@if (!Request::is('Dashboard'))
@endif
@include('dashboard.inc.sidebar')

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
<script src="https://unpkg.com/heroicons@2.0.18/dist/heroicons.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if(session('show_security_popup'))

<div id="securityPopup"
     class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 backdrop-blur-sm p-3">

    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden animate-fadeIn relative">

        {{-- BOUTON CROIX --}}
        <button onclick="closeSecurityPopup()"
                class="absolute top-2 right-2 w-6 h-6 rounded-full bg-gray-100 hover:bg-gray-200 transition-all duration-200 flex items-center justify-center z-10">
            <i class="fas fa-times text-gray-500 text-[10px]"></i>
        </button>

        {{-- HEADER COMPACT --}}
        <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#7e3160] px-4 py-2.5">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 rounded-full p-1.5">
                    <span class="text-white text-sm">🔐</span>
                </div>
                <div>
                    <h3 class="text-white font-bold" style="font-size: 0.9rem;">
                        Sécurité de votre compte
                    </h3>
                    <p class="text-white/80" style="font-size: 0.6rem;">
                        Important — veuillez lire attentivement
                    </p>
                </div>
            </div>
        </div>

        {{-- CONTENT COMPACT --}}
        <div class="p-4">

            <div class="space-y-3" style="font-size: 0.75rem; line-height: 1.4;">

                <p class="text-gray-700">
                    Bienvenue sur votre espace personnel.
                </p>

                <p class="text-gray-700">
                    Pour renforcer la sécurité de votre compte,
                    nous vous recommandons fortement de modifier votre mot de passe actuel.
                </p>

                {{-- COMMENT MODIFIER --}}
                <div class="bg-pink-50 border border-pink-200 rounded-lg p-3">
                    <p class="font-semibold text-pink-700 mb-1.5" style="font-size: 0.75rem;">
                        📌 Comment modifier votre mot de passe ?
                    </p>
                    <ul class="space-y-1 text-gray-600" style="font-size: 0.7rem;">
                        <li class="flex items-start gap-1.5">
                            <span class="text-pink-500">👉</span>
                            <span>Rendez-vous en haut à droite près de la cloche 🔔</span>
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-pink-500">👉</span>
                            <span>Cliquez sur l’abréviation de votre nom</span>
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-pink-500">👉</span>
                            <span>Sélectionnez <strong>« Profil »</strong></span>
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-pink-500">👉</span>
                            <span>Modifiez ensuite votre mot de passe</span>
                        </li>
                    </ul>
                </div>

                {{-- AVERTISSEMENT --}}
                <div class="bg-red-50 border-l-3 border-red-400 rounded-lg p-2.5">
                    <p class="text-red-700 font-semibold" style="font-size: 0.7rem;">
                        ⚠️ Toute personne n’ayant pas changé son mot de passe reste responsable
                        des connexions effectuées sur son compte,
                        qu’elles soient anonymes, partagées ou non autorisées.
                    </p>
                </div>

                {{-- CONSEILS --}}
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="font-semibold text-gray-700 mb-1.5" style="font-size: 0.75rem;">
                        🔒 Conseils de sécurité
                    </p>
                    <ul class="space-y-1 text-gray-600" style="font-size: 0.7rem;">
                        <li class="flex items-start gap-1.5">
                            <span class="text-green-500">✔</span>
                            <span>Utilisez un mot de passe unique</span>
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-green-500">✔</span>
                            <span>Ne partagez jamais vos accès</span>
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-green-500">✔</span>
                            <span>Ajoutez des chiffres et caractères spéciaux</span>
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-green-500">✔</span>
                            <span>Évitez les mots de passe trop simples</span>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- BOUTON --}}
            <div class="mt-4 flex justify-end">
                <button onclick="closeSecurityPopup()"
                        class="bg-gradient-to-r from-[#b31c79] to-[#7e3160] hover:opacity-90 text-white font-medium px-5 py-1.5 rounded-lg transition-all duration-200 text-sm shadow-md">
                    J'ai compris
                </button>
            </div>

        </div>

    </div>

</div>

<style>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
.animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
}
</style>

<script>
function closeSecurityPopup()
{
    document.getElementById('securityPopup').style.display = 'none';
}
</script>

@endif
</body>
</html>
