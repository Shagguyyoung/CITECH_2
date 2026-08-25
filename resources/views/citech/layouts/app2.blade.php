<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>@yield('title', 'Mon Site Laravel')</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ $logoLeft }}" type="image/png">

    {{-- CSS locaux --}}
    <link rel="stylesheet" href="{{ asset('assets/font/fontawesome-free-7.1.0-web/css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
          crossorigin="anonymous">
          
    {{-- Styles responsifs supplémentaires --}}
    <style>
        /* Optimisations responsives globales */
        * {
            max-width: 100%;
            box-sizing: border-box;
        }
        
        html, body {
            overflow-x: hidden;
            width: 100%;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }
        
        img {
            max-width: 100%;
            height: auto;
            -ms-interpolation-mode: bicubic;
        }
        
        /* Optimisation des conteneurs flex pour mobile */
        .flex-wrap-mobile {
            flex-wrap: wrap;
        }
        
        /* Amélioration du touché sur mobile */
        a, button, [role="button"] {
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }
        
        /* Éviter le débordement du texte */
        .text-balance {
            text-wrap: balance;
        }
        
        @media (max-width: 480px) {
            .text-balance {
                word-break: break-word;
            }
        }
        
        /* Animation fluide */
        .transition-responsive {
            transition: all 0.3s ease;
        }
        
        /* Optimisation des polices */
        @media (max-width: 640px) {
            body {
                font-size: 14px;
                line-height: 1.5;
            }
        }
        
        @media (min-width: 641px) and (max-width: 1024px) {
            body {
                font-size: 15px;
            }
        }
        
        /* Animation existante */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        
        .animate-marquee {
            animation: marquee 25s linear infinite;
            will-change: transform;
        }
        
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        
        @media (max-width: 768px) {
            .animate-marquee {
                animation-duration: 18s;
            }
        }
        
        @media (max-width: 640px) {
            .animate-marquee {
                animation-duration: 12s;
            }
        }
        
        .min-w-0 {
            min-width: 0;
        }
        
        /* Amélioration de la lisibilité */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body class="font-sans bg-gradient-to-br from-[#f24c21] via-[#f24c21] to-[#f24c21] min-h-screen w-full overflow-x-hidden">

@php
    $currentRoute = Route::currentRouteName();

    $sections = [
        'accueil'   => 'Accueil',
        'programme' => 'Programme',
        'equipe'    => "L'équipe pédagogique",
        'conditions' => 'Conditions',
        'modalites' => 'Modalités',
    ];
@endphp

{{-- ========================================================= --}}
{{-- HEADER --}}
{{-- ========================================================= --}}
<header class="bg-gradient-to-r from-[#f24c21] via-[#e63e1a] to-[#f24c21] w-full shadow-xl relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/5"></div>
    <div class="max-w-7xl mx-auto px-2 sm:px-4 py-2 sm:py-4 relative z-10">
        <div class="flex items-center justify-between gap-2 sm:gap-4 px-2 md:px-6 lg:px-14">
            
            {{-- Logo gauche --}}
            <div class="flex-shrink-0">
                <img src="{{ $logoLeft }}"
                     class="w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 lg:w-28 lg:h-28 object-contain"
                     alt="{{ $ecole->nom ?? 'Logo ABL' }}"
                     loading="lazy">
            </div>
            
            {{-- Contenu central --}}
            @isset($filiere)
            <div class="text-white text-center leading-tight flex-1 min-w-0 px-1">
                
                {{-- Titre principal --}}
                <h1 class="text-[8px] xs:text-sm sm:text-base md:text-sm lg:text-xl text-[#2f3348] font-semibold italic tracking-wide truncate">
                    @switch($filiere->niveau)
                        @case('Bachelor')
                            Executive Bachelor of Engineering
                        @break
                        @case('Master')
                            Executive Masterium of Engineering
                        @break
                        @case('Doctorat')
                            Executive Doctorate of Engineering
                        @break
                    @endswitch
                </h1>
                
                {{-- Nom de la filière --}}
                <h2 class="text-sm xs:text-base sm:text-lg md:text-2xl lg:text-3xl xl:text-4xl font-extrabold mt-0.5 sm:mt-1 md:mt-2 uppercase break-words text-balance">
                    @switch($filiere->niveau)
                        @case('Bachelor') EBE @break
                        @case('Master')   EME @break
                        @case('Doctorat')  @break
                    @endswitch
                    {{ strtolower($filiere->nom) === 'comportemental'
                        ? 'Psychologie Sociale Appliquée'
                        : $filiere->nom
                    }}
                </h2>
                
            </div>
            @endisset
            
            {{-- Logo droit --}}
            <div class="flex-shrink-0">
                <img src="{{ asset('assets/upload/img/logo-1-remove.png') }}"
                     class="w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 lg:w-28 lg:h-28 object-contain rounded-full"
                     alt="{{ $ecole->nom ?? 'Logo ABL' }}"
                     loading="lazy">
            </div>
            
        </div>
    </div>
</header>

{{-- ========================================================= --}}
{{-- CONTENU DYNAMIQUE --}}
{{-- ========================================================= --}}
<div class="w-[95%] sm:w-[92%] max-w-7xl mx-auto my-4 sm:my-6 bg-[#f24c21] p-3 sm:p-4 md:p-5 border-t border-b border-white/70 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-24 sm:w-32 md:w-48 h-24 sm:h-32 md:h-48 bg-gradient-to-br from-white/5 to-transparent rounded-full -mr-12 sm:-mr-16 md:-mr-24 -mt-12 sm:-mt-16 md:-mt-24"></div>
    <div class="absolute bottom-0 left-0 w-24 sm:w-32 md:w-48 h-24 sm:h-32 md:h-48 bg-gradient-to-tr from-white/5 to-transparent rounded-full -ml-12 sm:-ml-16 md:-ml-24 -mb-12 sm:-mb-16 md:-mb-24"></div>
    
    {{-- Contenu principal --}}
    <div class="space-y-2 sm:space-y-3 relative z-10 px-2 sm:px-4 md:px-6 lg:px-10 text-sm sm:text-base">
        @yield('content')
    </div>
</div>

{{-- ========================================================= --}}
{{-- ESPACE POUR CONTENU SUPPLEMENTAIRE --}}
{{-- ========================================================= --}}



</body>
</html>