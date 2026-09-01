<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $evenement->nom_eve }} – Inscription</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('assets/upload/dash_img/logo-1.png') }}" type="image/png">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Couleur orange principale #f24c21 */
        .bg-orange-principal { background-color: #f24c21; }
        .border-orange-principal { border-color: #f24c21; }
        .text-orange-principal { color: #f24c21; }
        .hover\:bg-orange-fonce:hover { background-color: #d63e1a; }
        .focus\:border-orange-principal:focus { border-color: #f24c21; }
        .ring-orange-principal:focus { --tw-ring-color: #f24c21; }

        /* Bouton & accents */
        .btn-orange {
            background-color: #f24c21;
            color: white;
            font-weight: 700;
            padding: 0.6rem 0.8rem;
            border-radius: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: background-color 0.2s ease;
            border: 2px solid #d63e1a;
            box-shadow: 3px 3px 0 #a83214;
            font-size: 0.7rem;
        }
        .btn-orange:hover {
            background-color: #d63e1a;
            box-shadow: 2px 2px 0 #8a2a10;
            transform: translate(2px, 2px);
        }
        .btn-orange:active {
            transform: translate(4px, 4px);
            box-shadow: 0 0 0 #8a2a10;
        }

        /* Bouton désactivé */
        .btn-orange.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: 3px 3px 0 #a83214 !important;
        }
        .btn-orange.disabled:hover {
            background-color: #f24c21;
            transform: none !important;
            box-shadow: 3px 3px 0 #a83214 !important;
        }

        /* Flash message avec bordure orange */
        .flash-message {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideIn 0.5s ease;
            border-left: 6px solid #f24c21;
            background: white;
            color: #1e1e1e;
            padding: 0.5rem 1.2rem;
            border-radius: 0.5rem;
            box-shadow: 4px 4px 0 rgba(0,0,0,0.08);
            font-weight: 500;
            font-size: 0.85rem;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* Style des champs : bords francs, pas de dégradé, pas d'effet "IA" */
        input, select {
            border: 2px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            background-color: white;
            transition: border-color 0.15s ease;
            box-shadow: none !important;
            backdrop-filter: none !important;
            background: white !important;
        }
        input:focus, select:focus {
            border-color: #f24c21;
            outline: none;
            box-shadow: none !important;
            ring: 0 !important;
        }

        /* Suppression des effets de flou / backdrop sur les éléments */
        .no-ia-effect {
            backdrop-filter: none !important;
            background: transparent !important;
        }

        /* Badge date/lieu avec bordure simple */
        .badge-orange {
            border: 2px solid #f24c21;
            background: rgba(242, 76, 33, 0.10);
            color: #1e1e1e;
            padding: 0.15rem 0.8rem;
            border-radius: 9999px;
            font-weight: 500;
        }

        /* Fond carte formulaire : orange franc, sans dégradé ni transparence */
        .card-orange {
            background-color: #f24c21;
            border: 4px solid #c93512;
            box-shadow: 6px 6px 0 #a83214;
        }

        /* Footer avec bordures franches */
        .footer-border {
            border-top: 3px solid #f24c21;
        }

        /* suppression de tout backdrop/blur sur les éléments qui en avaient */
        .no-blur {
            backdrop-filter: none !important;
            background: transparent !important;
        }

        /* Titre avec contour simple */
        .titre-evenement {
            text-shadow: 2px 2px 0 rgba(0,0,0,0.2);
            letter-spacing: 0.02em;
        }

        /* petites améliorations visuelles "non IA" */
        .border-epais {
            border-width: 3px;
            border-style: solid;
        }
        .shadow-custom {
            box-shadow: 4px 4px 0 rgba(0,0,0,0.1);
        }

        /* lien footer */
        .footer-link {
            color: #f24c21;
            text-decoration: underline;
            text-underline-offset: 2px;
        }
        .footer-link:hover {
            color: #d63e1a;
        }

        /* Nouveau style pour centrer le formulaire et organiser en colonne */
        .form-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 75vh;
            padding: 1.5rem 1rem;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            max-width: 400px;
        }

        .event-header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .event-header h1 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #000;
            text-shadow: 2px 2px 0 rgba(0,0,0,0.15);
            letter-spacing: 0.02em;
            font-family: Calibri, Arial, sans-serif;
            text-transform: uppercase;
        }

        .event-meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #1e1e1e;
        }

        .event-meta span {
            background: rgba(255, 255, 255, 0.85);
            padding: 0.15rem 0.8rem;
            border-radius: 9999px;
            border: 2px solid #f24c21;
            font-size: 0.7rem;
        }

        /* Ajustement du footer pour qu'il soit plus haut */
        footer {
            padding-top: 1.5rem !important;
            padding-bottom: 1.5rem !important;
        }

        /* Réduction des logos */
        .logo-img {
            width: 3.5rem;
            height: 3.5rem;
        }

        /* Réduction du padding des champs */
        .form-container input,
        .form-container select {
            padding: 0.35rem 0.7rem;
            font-size: 0.75rem;
        }

        /* Réduction des gaps */
        .form-container .gap-3 {
            gap: 0.6rem;
        }

        /* Réduction du padding du formulaire */
        .card-orange {
            padding: 0.8rem !important;
        }

        .card-orange form {
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
        }

        /* Réduction du texte d'erreur */
        .text-white.text-xs {
            font-size: 0.6rem !important;
        }

        /* Réduction du reCAPTCHA */
        .form-container .text-sm {
            font-size: 0.7rem !important;
        }

        /* Réduction du footer */
        footer .text-2xl {
            font-size: 1.3rem !important;
        }

        footer .text-sm {
            font-size: 0.7rem !important;
        }

        footer .text-xs {
            font-size: 0.6rem !important;
        }

        /* ===== POPUP DE CONFIRMATION SIMPLE ===== */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease;
        }

        .popup-overlay.active {
            display: flex;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .popup-content {
            background: white;
            border-radius: 1rem;
            padding: 2rem 1.8rem;
            max-width: 400px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 4px solid #f24c21;
            animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .popup-icon {
            font-size: 3.5rem;
            margin-bottom: 0.3rem;
        }

        .popup-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e1e1e;
            margin-bottom: 0.5rem;
        }

        .popup-title .highlight {
            color: #f24c21;
        }

        .popup-message {
            font-size: 0.9rem;
            color: #4a4a4a;
            line-height: 1.5;
            margin-bottom: 1.2rem;
        }

        .popup-message strong {
            color: #f24c21;
        }

        .popup-btn {
            background-color: #f24c21;
            color: white;
            font-weight: 700;
            padding: 0.6rem 2rem;
            border-radius: 0.75rem;
            border: 2px solid #d63e1a;
            box-shadow: 3px 3px 0 #a83214;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.15s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .popup-btn:hover {
            background-color: #d63e1a;
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0 #a83214;
        }

        .popup-btn:active {
            transform: translate(4px, 4px);
            box-shadow: 0 0 0 #a83214;
        }
    </style>
</head>
<body>

{{-- Flash Message --}}
@if(session('success'))
    <div class="flash-message">
        {{ session('success') }}
    </div>
@endif

<!-- ===== POPUP DE CONFIRMATION SIMPLE ===== -->
<div id="confirmationPopup" class="popup-overlay">
    <div class="popup-content">
        <div class="popup-icon">✅</div>
        <h2 class="popup-title">
            Merci pour votre <span class="highlight">inscription</span> !
        </h2>
        <p class="popup-message">
            Vous recevrez par <strong>email</strong> toutes les informations concernant la réunion.
        </p>
        <button class="popup-btn" onclick="closePopup()">OK</button>
    </div>
</div>

<!-- Wrapper avec image de fond -->
<div class="bg-white bg-no-repeat bg-cover bg-center min-h-screen flex flex-col">
<header class="relative z-10">
    <nav class="flex items-center justify-center gap-6 py-3 px-4 sm:px-8 md:px-16 lg:mx-32">
        <a href="#">
            <img
                class="w-20 h-20 sm:w-24 sm:h-24 object-contain"
                src="{{ asset('assets/upload/img/logo_1.jpeg') }}"
                alt="Logo CAF">
        </a>

        <a href="#">
            <img
                class="w-20 h-20 sm:w-24 sm:h-24 object-contain"
                src="{{ asset('assets/upload/img/logo_abl_ok.png') }}"
                alt="Logo ABL">
        </a>
    </nav>
</header>

    <!-- SECTION principale : formulaire centré en colonne -->
    <section class="flex-1 flex items-center justify-center">
        <div class="form-wrapper w-full">
            <div class="form-container">

                <!-- Nom de l'événement en haut, centré -->
              <div class="event-header">
<div class="flex flex-col items-center text-center">
    
    <!-- Sous-titre -->
    <span class="text-sm md:text-base font-medium tracking-[0.25em]  text-black drop-shadow-lg">
        Réunion de présentation
    </span>


    <!-- Nom de l'événement -->
    <h1 class="text-2xl md:text-3xl font-extrabold uppercase tracking-wide text-[#b31c79] drop-shadow-[0_3px_8px_rgba(0,0,0,0.45)]">
        {{ strtoupper($evenement->nom_eve) }}
    </h1>

</div>

    <div class="event-meta mt-2">
        <span>📅 {{ $evenement->date->format('d/m/Y') }}  🕒 Heure : {{ \Carbon\Carbon::parse($evenement->heure)->format('H\hi') }} GMT</span>

        @if($evenement->lieu)
            <span>📍 {{ $evenement->lieu }}</span>
        @endif


    </div>
</div>

                <!-- Formulaire : carte orange -->
                <div class="card-orange rounded-2xl p-3 w-full z-20 relative">
                    <form method="POST" action="{{ route('inscription.store', $evenement->id) }}" class="flex flex-col gap-2 py-2" id="inscriptionForm">
                        @csrf

                        <input type="text" name="nom" placeholder="Nom en majuscule"
                               value="{{ old('nom') }}"
                               class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:border-orange-principal transition-colors @error('nom') border-red-500 @enderror" required>
                        @error('nom') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror

                        <input type="text" name="prenom" placeholder="Prénom en majuscule"
                               value="{{ old('prenom') }}"
                               class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:border-orange-principal transition-colors @error('prenom') border-red-500 @enderror" required>
                        @error('prenom') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror

                        <!-- Pays avec TOUS les pays et indicatifs -->
                        <select name="pays" id="pays"
                                class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 focus:border-orange-principal transition-colors @error('pays') border-red-500 @enderror" required>
                            <option value="">🌍 Sélectionner votre pays de residence</option>

                            <!-- ===================== AFRIQUE ===================== -->
                            <optgroup label="🌍 Afrique">
                                <option value="Afrique du Sud" {{ old('pays') == 'Afrique du Sud' ? 'selected' : '' }}>🇿🇦 Afrique du Sud</option>
                                <option value="Algérie" {{ old('pays') == 'Algérie' ? 'selected' : '' }}>🇩🇿 Algérie</option>
                                <option value="Angola" {{ old('pays') == 'Angola' ? 'selected' : '' }}>🇦🇴 Angola</option>
                                <option value="Bénin" {{ old('pays') == 'Bénin' ? 'selected' : '' }}>🇧🇯 Bénin</option>
                                <option value="Botswana" {{ old('pays') == 'Botswana' ? 'selected' : '' }}>🇧🇼 Botswana</option>
                                <option value="Burkina Faso" {{ old('pays') == 'Burkina Faso' ? 'selected' : '' }}>🇧🇫 Burkina Faso</option>
                                <option value="Burundi" {{ old('pays') == 'Burundi' ? 'selected' : '' }}>🇧🇮 Burundi</option>
                                <option value="Cameroun" {{ old('pays') == 'Cameroun' ? 'selected' : '' }}>🇨🇲 Cameroun</option>
                                <option value="Cap-Vert" {{ old('pays') == 'Cap-Vert' ? 'selected' : '' }}>🇨🇻 Cap-Vert</option>
                                <option value="Centrafrique" {{ old('pays') == 'Centrafrique' ? 'selected' : '' }}>🇨🇫 Centrafrique</option>
                                <option value="Comores" {{ old('pays') == 'Comores' ? 'selected' : '' }}>🇰🇲 Comores</option>
                                <option value="Congo" {{ old('pays') == 'Congo' ? 'selected' : '' }}>🇨🇬 Congo</option>
                                <option value="Côte d'Ivoire" {{ old('pays') == "Côte d'Ivoire" ? 'selected' : '' }}>🇨🇮 Côte d'Ivoire</option>
                                <option value="Djibouti" {{ old('pays') == 'Djibouti' ? 'selected' : '' }}>🇩🇯 Djibouti</option>
                                <option value="Égypte" {{ old('pays') == 'Égypte' ? 'selected' : '' }}>🇪🇬 Égypte</option>
                                <option value="Érythrée" {{ old('pays') == 'Érythrée' ? 'selected' : '' }}>🇪🇷 Érythrée</option>
                                <option value="Eswatini" {{ old('pays') == 'Eswatini' ? 'selected' : '' }}>🇸🇿 Eswatini</option>
                                <option value="Éthiopie" {{ old('pays') == 'Éthiopie' ? 'selected' : '' }}>🇪🇹 Éthiopie</option>
                                <option value="Gabon" {{ old('pays') == 'Gabon' ? 'selected' : '' }}>🇬🇦 Gabon</option>
                                <option value="Gambie" {{ old('pays') == 'Gambie' ? 'selected' : '' }}>🇬🇲 Gambie</option>
                                <option value="Ghana" {{ old('pays') == 'Ghana' ? 'selected' : '' }}>🇬🇭 Ghana</option>
                                <option value="Guinée" {{ old('pays') == 'Guinée' ? 'selected' : '' }}>🇬🇳 Guinée</option>
                                <option value="Guinée-Bissau" {{ old('pays') == 'Guinée-Bissau' ? 'selected' : '' }}>🇬🇼 Guinée-Bissau</option>
                                <option value="Guinée équatoriale" {{ old('pays') == 'Guinée équatoriale' ? 'selected' : '' }}>🇬🇶 Guinée équatoriale</option>
                                <option value="Kenya" {{ old('pays') == 'Kenya' ? 'selected' : '' }}>🇰🇪 Kenya</option>
                                <option value="Lesotho" {{ old('pays') == 'Lesotho' ? 'selected' : '' }}>🇱🇸 Lesotho</option>
                                <option value="Libéria" {{ old('pays') == 'Libéria' ? 'selected' : '' }}>🇱🇷 Libéria</option>
                                <option value="Libye" {{ old('pays') == 'Libye' ? 'selected' : '' }}>🇱🇾 Libye</option>
                                <option value="Madagascar" {{ old('pays') == 'Madagascar' ? 'selected' : '' }}>🇲🇬 Madagascar</option>
                                <option value="Malawi" {{ old('pays') == 'Malawi' ? 'selected' : '' }}>🇲🇼 Malawi</option>
                                <option value="Mali" {{ old('pays') == 'Mali' ? 'selected' : '' }}>🇲🇱 Mali</option>
                                <option value="Maroc" {{ old('pays') == 'Maroc' ? 'selected' : '' }}>🇲🇦 Maroc</option>
                                <option value="Maurice" {{ old('pays') == 'Maurice' ? 'selected' : '' }}>🇲🇺 Maurice</option>
                                <option value="Mauritanie" {{ old('pays') == 'Mauritanie' ? 'selected' : '' }}>🇲🇷 Mauritanie</option>
                                <option value="Mozambique" {{ old('pays') == 'Mozambique' ? 'selected' : '' }}>🇲🇿 Mozambique</option>
                                <option value="Namibie" {{ old('pays') == 'Namibie' ? 'selected' : '' }}>🇳🇦 Namibie</option>
                                <option value="Niger" {{ old('pays') == 'Niger' ? 'selected' : '' }}>🇳🇪 Niger</option>
                                <option value="Nigéria" {{ old('pays') == 'Nigéria' ? 'selected' : '' }}>🇳🇬 Nigéria</option>
                                <option value="Ouganda" {{ old('pays') == 'Ouganda' ? 'selected' : '' }}>🇺🇬 Ouganda</option>
                                <option value="République démocratique du Congo" {{ old('pays') == 'République démocratique du Congo' ? 'selected' : '' }}>🇨🇩 RDC</option>
                                <option value="Rwanda" {{ old('pays') == 'Rwanda' ? 'selected' : '' }}>🇷🇼 Rwanda</option>
                                <option value="Sao Tomé-et-Principe" {{ old('pays') == 'Sao Tomé-et-Principe' ? 'selected' : '' }}>🇸🇹 Sao Tomé-et-Principe</option>
                                <option value="Sénégal" {{ old('pays') == 'Sénégal' ? 'selected' : '' }}>🇸🇳 Sénégal</option>
                                <option value="Seychelles" {{ old('pays') == 'Seychelles' ? 'selected' : '' }}>🇸🇨 Seychelles</option>
                                <option value="Sierra Leone" {{ old('pays') == 'Sierra Leone' ? 'selected' : '' }}>🇸🇱 Sierra Leone</option>
                                <option value="Somalie" {{ old('pays') == 'Somalie' ? 'selected' : '' }}>🇸🇴 Somalie</option>
                                <option value="Soudan" {{ old('pays') == 'Soudan' ? 'selected' : '' }}>🇸🇩 Soudan</option>
                                <option value="Soudan du Sud" {{ old('pays') == 'Soudan du Sud' ? 'selected' : '' }}>🇸🇸 Soudan du Sud</option>
                                <option value="Tanzanie" {{ old('pays') == 'Tanzanie' ? 'selected' : '' }}>🇹🇿 Tanzanie</option>
                                <option value="Tchad" {{ old('pays') == 'Tchad' ? 'selected' : '' }}>🇹🇩 Tchad</option>
                                <option value="Togo" {{ old('pays') == 'Togo' ? 'selected' : '' }}>🇹🇬 Togo</option>
                                <option value="Tunisie" {{ old('pays') == 'Tunisie' ? 'selected' : '' }}>🇹🇳 Tunisie</option>
                                <option value="Zambie" {{ old('pays') == 'Zambie' ? 'selected' : '' }}>🇿🇲 Zambie</option>
                                <option value="Zimbabwe" {{ old('pays') == 'Zimbabwe' ? 'selected' : '' }}>🇿🇼 Zimbabwe</option>
                            </optgroup>

                            <!-- ===================== AMÉRIQUES ===================== -->
                            <optgroup label="🌎 Amériques">
                                <option value="Antigua-et-Barbuda" {{ old('pays') == 'Antigua-et-Barbuda' ? 'selected' : '' }}>🇦🇬 Antigua-et-Barbuda</option>
                                <option value="Argentine" {{ old('pays') == 'Argentine' ? 'selected' : '' }}>🇦🇷 Argentine</option>
                                <option value="Bahamas" {{ old('pays') == 'Bahamas' ? 'selected' : '' }}>🇧🇸 Bahamas</option>
                                <option value="Barbade" {{ old('pays') == 'Barbade' ? 'selected' : '' }}>🇧🇧 Barbade</option>
                                <option value="Belize" {{ old('pays') == 'Belize' ? 'selected' : '' }}>🇧🇿 Belize</option>
                                <option value="Bolivie" {{ old('pays') == 'Bolivie' ? 'selected' : '' }}>🇧🇴 Bolivie</option>
                                <option value="Brésil" {{ old('pays') == 'Brésil' ? 'selected' : '' }}>🇧🇷 Brésil</option>
                                <option value="Canada" {{ old('pays') == 'Canada' ? 'selected' : '' }}>🇨🇦 Canada</option>
                                <option value="Chili" {{ old('pays') == 'Chili' ? 'selected' : '' }}>🇨🇱 Chili</option>
                                <option value="Colombie" {{ old('pays') == 'Colombie' ? 'selected' : '' }}>🇨🇴 Colombie</option>
                                <option value="Costa Rica" {{ old('pays') == 'Costa Rica' ? 'selected' : '' }}>🇨🇷 Costa Rica</option>
                                <option value="Cuba" {{ old('pays') == 'Cuba' ? 'selected' : '' }}>🇨🇺 Cuba</option>
                                <option value="Dominique" {{ old('pays') == 'Dominique' ? 'selected' : '' }}>🇩🇲 Dominique</option>
                                <option value="Équateur" {{ old('pays') == 'Équateur' ? 'selected' : '' }}>🇪🇨 Équateur</option>
                                <option value="États-Unis" {{ old('pays') == 'États-Unis' ? 'selected' : '' }}>🇺🇸 États-Unis</option>
                                <option value="Grenade" {{ old('pays') == 'Grenade' ? 'selected' : '' }}>🇬🇩 Grenade</option>
                                <option value="Guatemala" {{ old('pays') == 'Guatemala' ? 'selected' : '' }}>🇬🇹 Guatemala</option>
                                <option value="Guyana" {{ old('pays') == 'Guyana' ? 'selected' : '' }}>🇬🇾 Guyana</option>
                                <option value="Haïti" {{ old('pays') == 'Haïti' ? 'selected' : '' }}>🇭🇹 Haïti</option>
                                <option value="Honduras" {{ old('pays') == 'Honduras' ? 'selected' : '' }}>🇭🇳 Honduras</option>
                                <option value="Jamaïque" {{ old('pays') == 'Jamaïque' ? 'selected' : '' }}>🇯🇲 Jamaïque</option>
                                <option value="Mexique" {{ old('pays') == 'Mexique' ? 'selected' : '' }}>🇲🇽 Mexique</option>
                                <option value="Nicaragua" {{ old('pays') == 'Nicaragua' ? 'selected' : '' }}>🇳🇮 Nicaragua</option>
                                <option value="Panama" {{ old('pays') == 'Panama' ? 'selected' : '' }}>🇵🇦 Panama</option>
                                <option value="Paraguay" {{ old('pays') == 'Paraguay' ? 'selected' : '' }}>🇵🇾 Paraguay</option>
                                <option value="Pérou" {{ old('pays') == 'Pérou' ? 'selected' : '' }}>🇵🇪 Pérou</option>
                                <option value="République dominicaine" {{ old('pays') == 'République dominicaine' ? 'selected' : '' }}>🇩🇴 République dominicaine</option>
                                <option value="Saint-Christophe-et-Niévès" {{ old('pays') == 'Saint-Christophe-et-Niévès' ? 'selected' : '' }}>🇰🇳 Saint-Christophe-et-Niévès</option>
                                <option value="Sainte-Lucie" {{ old('pays') == 'Sainte-Lucie' ? 'selected' : '' }}>🇱🇨 Sainte-Lucie</option>
                                <option value="Saint-Vincent-et-les-Grenadines" {{ old('pays') == 'Saint-Vincent-et-les-Grenadines' ? 'selected' : '' }}>🇻🇨 Saint-Vincent-et-les-Grenadines</option>
                                <option value="Salvador" {{ old('pays') == 'Salvador' ? 'selected' : '' }}>🇸🇻 Salvador</option>
                                <option value="Suriname" {{ old('pays') == 'Suriname' ? 'selected' : '' }}>🇸🇷 Suriname</option>
                                <option value="Trinité-et-Tobago" {{ old('pays') == 'Trinité-et-Tobago' ? 'selected' : '' }}>🇹🇹 Trinité-et-Tobago</option>
                                <option value="Uruguay" {{ old('pays') == 'Uruguay' ? 'selected' : '' }}>🇺🇾 Uruguay</option>
                                <option value="Venezuela" {{ old('pays') == 'Venezuela' ? 'selected' : '' }}>🇻🇪 Venezuela</option>
                            </optgroup>

                            <!-- ===================== ASIE ===================== -->
                            <optgroup label="🌏 Asie">
                                <option value="Afghanistan" {{ old('pays') == 'Afghanistan' ? 'selected' : '' }}>🇦🇫 Afghanistan</option>
                                <option value="Arabie saoudite" {{ old('pays') == 'Arabie saoudite' ? 'selected' : '' }}>🇸🇦 Arabie saoudite</option>
                                <option value="Arménie" {{ old('pays') == 'Arménie' ? 'selected' : '' }}>🇦🇲 Arménie</option>
                                <option value="Azerbaïdjan" {{ old('pays') == 'Azerbaïdjan' ? 'selected' : '' }}>🇦🇿 Azerbaïdjan</option>
                                <option value="Bahreïn" {{ old('pays') == 'Bahreïn' ? 'selected' : '' }}>🇧🇭 Bahreïn</option>
                                <option value="Bangladesh" {{ old('pays') == 'Bangladesh' ? 'selected' : '' }}>🇧🇩 Bangladesh</option>
                                <option value="Bhoutan" {{ old('pays') == 'Bhoutan' ? 'selected' : '' }}>🇧🇹 Bhoutan</option>
                                <option value="Birmanie" {{ old('pays') == 'Birmanie' ? 'selected' : '' }}>🇲🇲 Birmanie</option>
                                <option value="Brunei" {{ old('pays') == 'Brunei' ? 'selected' : '' }}>🇧🇳 Brunei</option>
                                <option value="Cambodge" {{ old('pays') == 'Cambodge' ? 'selected' : '' }}>🇰🇭 Cambodge</option>
                                <option value="Chine" {{ old('pays') == 'Chine' ? 'selected' : '' }}>🇨🇳 Chine</option>
                                <option value="Corée du Nord" {{ old('pays') == 'Corée du Nord' ? 'selected' : '' }}>🇰🇵 Corée du Nord</option>
                                <option value="Corée du Sud" {{ old('pays') == 'Corée du Sud' ? 'selected' : '' }}>🇰🇷 Corée du Sud</option>
                                <option value="Émirats arabes unis" {{ old('pays') == 'Émirats arabes unis' ? 'selected' : '' }}>🇦🇪 Émirats arabes unis</option>
                                <option value="Géorgie" {{ old('pays') == 'Géorgie' ? 'selected' : '' }}>🇬🇪 Géorgie</option>
                                <option value="Inde" {{ old('pays') == 'Inde' ? 'selected' : '' }}>🇮🇳 Inde</option>
                                <option value="Indonésie" {{ old('pays') == 'Indonésie' ? 'selected' : '' }}>🇮🇩 Indonésie</option>
                                <option value="Irak" {{ old('pays') == 'Irak' ? 'selected' : '' }}>🇮🇶 Irak</option>
                                <option value="Iran" {{ old('pays') == 'Iran' ? 'selected' : '' }}>🇮🇷 Iran</option>
                                <option value="Israël" {{ old('pays') == 'Israël' ? 'selected' : '' }}>🇮🇱 Israël</option>
                                <option value="Japon" {{ old('pays') == 'Japon' ? 'selected' : '' }}>🇯🇵 Japon</option>
                                <option value="Jordanie" {{ old('pays') == 'Jordanie' ? 'selected' : '' }}>🇯🇴 Jordanie</option>
                                <option value="Kazakhstan" {{ old('pays') == 'Kazakhstan' ? 'selected' : '' }}>🇰🇿 Kazakhstan</option>
                                <option value="Kirghizistan" {{ old('pays') == 'Kirghizistan' ? 'selected' : '' }}>🇰🇬 Kirghizistan</option>
                                <option value="Koweït" {{ old('pays') == 'Koweït' ? 'selected' : '' }}>🇰🇼 Koweït</option>
                                <option value="Laos" {{ old('pays') == 'Laos' ? 'selected' : '' }}>🇱🇦 Laos</option>
                                <option value="Liban" {{ old('pays') == 'Liban' ? 'selected' : '' }}>🇱🇧 Liban</option>
                                <option value="Malaisie" {{ old('pays') == 'Malaisie' ? 'selected' : '' }}>🇲🇾 Malaisie</option>
                                <option value="Maldives" {{ old('pays') == 'Maldives' ? 'selected' : '' }}>🇲🇻 Maldives</option>
                                <option value="Mongolie" {{ old('pays') == 'Mongolie' ? 'selected' : '' }}>🇲🇳 Mongolie</option>
                                <option value="Népal" {{ old('pays') == 'Népal' ? 'selected' : '' }}>🇳🇵 Népal</option>
                                <option value="Oman" {{ old('pays') == 'Oman' ? 'selected' : '' }}>🇴🇲 Oman</option>
                                <option value="Ouzbékistan" {{ old('pays') == 'Ouzbékistan' ? 'selected' : '' }}>🇺🇿 Ouzbékistan</option>
                                <option value="Pakistan" {{ old('pays') == 'Pakistan' ? 'selected' : '' }}>🇵🇰 Pakistan</option>
                                <option value="Palestine" {{ old('pays') == 'Palestine' ? 'selected' : '' }}>🇵🇸 Palestine</option>
                                <option value="Philippines" {{ old('pays') == 'Philippines' ? 'selected' : '' }}>🇵🇭 Philippines</option>
                                <option value="Qatar" {{ old('pays') == 'Qatar' ? 'selected' : '' }}>🇶🇦 Qatar</option>
                                <option value="Singapour" {{ old('pays') == 'Singapour' ? 'selected' : '' }}>🇸🇬 Singapour</option>
                                <option value="Sri Lanka" {{ old('pays') == 'Sri Lanka' ? 'selected' : '' }}>🇱🇰 Sri Lanka</option>
                                <option value="Syrie" {{ old('pays') == 'Syrie' ? 'selected' : '' }}>🇸🇾 Syrie</option>
                                <option value="Tadjikistan" {{ old('pays') == 'Tadjikistan' ? 'selected' : '' }}>🇹🇯 Tadjikistan</option>
                                <option value="Taïwan" {{ old('pays') == 'Taïwan' ? 'selected' : '' }}>🇹🇼 Taïwan</option>
                                <option value="Thaïlande" {{ old('pays') == 'Thaïlande' ? 'selected' : '' }}>🇹🇭 Thaïlande</option>
                                <option value="Timor oriental" {{ old('pays') == 'Timor oriental' ? 'selected' : '' }}>🇹🇱 Timor oriental</option>
                                <option value="Turkménistan" {{ old('pays') == 'Turkménistan' ? 'selected' : '' }}>🇹🇲 Turkménistan</option>
                                <option value="Turquie" {{ old('pays') == 'Turquie' ? 'selected' : '' }}>🇹🇷 Turquie</option>
                                <option value="Viêt Nam" {{ old('pays') == 'Viêt Nam' ? 'selected' : '' }}>🇻🇳 Viêt Nam</option>
                                <option value="Yémen" {{ old('pays') == 'Yémen' ? 'selected' : '' }}>🇾🇪 Yémen</option>
                            </optgroup>

                            <!-- ===================== EUROPE ===================== -->
                            <optgroup label="🌍 Europe">
                                <option value="Albanie" {{ old('pays') == 'Albanie' ? 'selected' : '' }}>🇦🇱 Albanie</option>
                                <option value="Allemagne" {{ old('pays') == 'Allemagne' ? 'selected' : '' }}>🇩🇪 Allemagne</option>
                                <option value="Andorre" {{ old('pays') == 'Andorre' ? 'selected' : '' }}>🇦🇩 Andorre</option>
                                <option value="Autriche" {{ old('pays') == 'Autriche' ? 'selected' : '' }}>🇦🇹 Autriche</option>
                                <option value="Belgique" {{ old('pays') == 'Belgique' ? 'selected' : '' }}>🇧🇪 Belgique</option>
                                <option value="Biélorussie" {{ old('pays') == 'Biélorussie' ? 'selected' : '' }}>🇧🇾 Biélorussie</option>
                                <option value="Bosnie-Herzégovine" {{ old('pays') == 'Bosnie-Herzégovine' ? 'selected' : '' }}>🇧🇦 Bosnie-Herzégovine</option>
                                <option value="Bulgarie" {{ old('pays') == 'Bulgarie' ? 'selected' : '' }}>🇧🇬 Bulgarie</option>
                                <option value="Croatie" {{ old('pays') == 'Croatie' ? 'selected' : '' }}>🇭🇷 Croatie</option>
                                <option value="Danemark" {{ old('pays') == 'Danemark' ? 'selected' : '' }}>🇩🇰 Danemark</option>
                                <option value="Espagne" {{ old('pays') == 'Espagne' ? 'selected' : '' }}>🇪🇸 Espagne</option>
                                <option value="Estonie" {{ old('pays') == 'Estonie' ? 'selected' : '' }}>🇪🇪 Estonie</option>
                                <option value="Finlande" {{ old('pays') == 'Finlande' ? 'selected' : '' }}>🇫🇮 Finlande</option>
                                <option value="France" {{ old('pays') == 'France' ? 'selected' : '' }}>🇫🇷 France</option>
                                <option value="Grèce" {{ old('pays') == 'Grèce' ? 'selected' : '' }}>🇬🇷 Grèce</option>
                                <option value="Hongrie" {{ old('pays') == 'Hongrie' ? 'selected' : '' }}>🇭🇺 Hongrie</option>
                                <option value="Irlande" {{ old('pays') == 'Irlande' ? 'selected' : '' }}>🇮🇪 Irlande</option>
                                <option value="Islande" {{ old('pays') == 'Islande' ? 'selected' : '' }}>🇮🇸 Islande</option>
                                <option value="Italie" {{ old('pays') == 'Italie' ? 'selected' : '' }}>🇮🇹 Italie</option>
                                <option value="Kosovo" {{ old('pays') == 'Kosovo' ? 'selected' : '' }}>🇽🇰 Kosovo</option>
                                <option value="Lettonie" {{ old('pays') == 'Lettonie' ? 'selected' : '' }}>🇱🇻 Lettonie</option>
                                <option value="Liechtenstein" {{ old('pays') == 'Liechtenstein' ? 'selected' : '' }}>🇱🇮 Liechtenstein</option>
                                <option value="Lituanie" {{ old('pays') == 'Lituanie' ? 'selected' : '' }}>🇱🇹 Lituanie</option>
                                <option value="Luxembourg" {{ old('pays') == 'Luxembourg' ? 'selected' : '' }}>🇱🇺 Luxembourg</option>
                                <option value="Macédoine du Nord" {{ old('pays') == 'Macédoine du Nord' ? 'selected' : '' }}>🇲🇰 Macédoine du Nord</option>
                                <option value="Malte" {{ old('pays') == 'Malte' ? 'selected' : '' }}>🇲🇹 Malte</option>
                                <option value="Moldavie" {{ old('pays') == 'Moldavie' ? 'selected' : '' }}>🇲🇩 Moldavie</option>
                                <option value="Monaco" {{ old('pays') == 'Monaco' ? 'selected' : '' }}>🇲🇨 Monaco</option>
                                <option value="Monténégro" {{ old('pays') == 'Monténégro' ? 'selected' : '' }}>🇲🇪 Monténégro</option>
                                <option value="Norvège" {{ old('pays') == 'Norvège' ? 'selected' : '' }}>🇳🇴 Norvège</option>
                                <option value="Pays-Bas" {{ old('pays') == 'Pays-Bas' ? 'selected' : '' }}>🇳🇱 Pays-Bas</option>
                                <option value="Pologne" {{ old('pays') == 'Pologne' ? 'selected' : '' }}>🇵🇱 Pologne</option>
                                <option value="Portugal" {{ old('pays') == 'Portugal' ? 'selected' : '' }}>🇵🇹 Portugal</option>
                                <option value="République tchèque" {{ old('pays') == 'République tchèque' ? 'selected' : '' }}>🇨🇿 République tchèque</option>
                                <option value="Roumanie" {{ old('pays') == 'Roumanie' ? 'selected' : '' }}>🇷🇴 Roumanie</option>
                                <option value="Royaume-Uni" {{ old('pays') == 'Royaume-Uni' ? 'selected' : '' }}>🇬🇧 Royaume-Uni</option>
                                <option value="Russie" {{ old('pays') == 'Russie' ? 'selected' : '' }}>🇷🇺 Russie</option>
                                <option value="Saint-Marin" {{ old('pays') == 'Saint-Marin' ? 'selected' : '' }}>🇸🇲 Saint-Marin</option>
                                <option value="Serbie" {{ old('pays') == 'Serbie' ? 'selected' : '' }}>🇷🇸 Serbie</option>
                                <option value="Slovaquie" {{ old('pays') == 'Slovaquie' ? 'selected' : '' }}>🇸🇰 Slovaquie</option>
                                <option value="Slovénie" {{ old('pays') == 'Slovénie' ? 'selected' : '' }}>🇸🇮 Slovénie</option>
                                <option value="Suède" {{ old('pays') == 'Suède' ? 'selected' : '' }}>🇸🇪 Suède</option>
                                <option value="Suisse" {{ old('pays') == 'Suisse' ? 'selected' : '' }}>🇨🇭 Suisse</option>
                                <option value="Ukraine" {{ old('pays') == 'Ukraine' ? 'selected' : '' }}>🇺🇦 Ukraine</option>
                                <option value="Vatican" {{ old('pays') == 'Vatican' ? 'selected' : '' }}>🇻🇦 Vatican</option>
                            </optgroup>

                            <!-- ===================== OCÉANIE ===================== -->
                            <optgroup label="🌏 Océanie">
                                <option value="Australie" {{ old('pays') == 'Australie' ? 'selected' : '' }}>🇦🇺 Australie</option>
                                <option value="Fidji" {{ old('pays') == 'Fidji' ? 'selected' : '' }}>🇫🇯 Fidji</option>
                                <option value="Îles Marshall" {{ old('pays') == 'Îles Marshall' ? 'selected' : '' }}>🇲🇭 Îles Marshall</option>
                                <option value="Îles Salomon" {{ old('pays') == 'Îles Salomon' ? 'selected' : '' }}>🇸🇧 Îles Salomon</option>
                                <option value="Kiribati" {{ old('pays') == 'Kiribati' ? 'selected' : '' }}>🇰🇮 Kiribati</option>
                                <option value="Micronésie" {{ old('pays') == 'Micronésie' ? 'selected' : '' }}>🇫🇲 Micronésie</option>
                                <option value="Nauru" {{ old('pays') == 'Nauru' ? 'selected' : '' }}>🇳🇷 Nauru</option>
                                <option value="Nouvelle-Zélande" {{ old('pays') == 'Nouvelle-Zélande' ? 'selected' : '' }}>🇳🇿 Nouvelle-Zélande</option>
                                <option value="Palaos" {{ old('pays') == 'Palaos' ? 'selected' : '' }}>🇵🇼 Palaos</option>
                                <option value="Papouasie-Nouvelle-Guinée" {{ old('pays') == 'Papouasie-Nouvelle-Guinée' ? 'selected' : '' }}>🇵🇬 Papouasie-Nouvelle-Guinée</option>
                                <option value="Samoa" {{ old('pays') == 'Samoa' ? 'selected' : '' }}>🇼🇸 Samoa</option>
                                <option value="Tonga" {{ old('pays') == 'Tonga' ? 'selected' : '' }}>🇹🇴 Tonga</option>
                                <option value="Tuvalu" {{ old('pays') == 'Tuvalu' ? 'selected' : '' }}>🇹🇻 Tuvalu</option>
                                <option value="Vanuatu" {{ old('pays') == 'Vanuatu' ? 'selected' : '' }}>🇻🇺 Vanuatu</option>
                            </optgroup>
                        </select>
                        @error('pays') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror

                        <input type="email" name="email" placeholder="Votre adresse email"
                               value="{{ old('email') }}"
                               class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:border-orange-principal transition-colors @error('email') border-red-500 @enderror" required>
                        @error('email') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror

                        <!-- Numéro de téléphone avec indicatif -->
                        <div class="grid grid-cols-[90px_1fr] gap-2">
                            <input id="indicatif" type="text" name="indicatif_pays" placeholder="+225"
                                   value="{{ old('indicatif_pays') }}"
                                   class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:border-orange-principal transition-colors @error('indicatif_pays') border-red-500 @enderror"
                                   readonly>

                            <input type="tel" id="telephone" name="telephone" placeholder="Mobile"
                                   value="{{ old('telephone') }}"
                                   class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:border-orange-principal transition-colors @error('telephone') border-red-500 @enderror"
                                   required>
                        </div>
                        @error('indicatif_pays') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror
                        @error('telephone') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror

                        <!-- Numéro de confirmation avec indicatif -->
                        <div class="grid grid-cols-[90px_1fr] gap-2">
                            <input id="indicatif_confirmation" type="text" name="indicatif_confirmation" placeholder="+225"
                                   value="{{ old('indicatif_confirmation') }}"
                                   class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:border-orange-principal transition-colors @error('indicatif_confirmation') border-red-500 @enderror"
                                   readonly>

                            <input type="tel" id="telephone_confirmation" name="telephone_confirmation" placeholder="Confirmer le mobile"
                                   value="{{ old('telephone_confirmation') }}"
                                   class="border-2 border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:border-orange-principal transition-colors @error('telephone_confirmation') border-red-500 @enderror" required>
                        </div>
                        @error('indicatif_confirmation') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror
                        @error('telephone_confirmation') <small class="text-white text-xs font-bold">{{ $message }}</small> @enderror

                        {{-- Message d'erreur de confirmation --}}
                        <div id="confirmationError" class="text-red-200 text-xs font-bold text-center hidden">
                            ⚠️ L'indicatif et le numéro de confirmation ne correspondent pas
                        </div>



                        <!-- Bouton de validation - caché par défaut, affiché uniquement si confirmation OK -->
                        <button id="submitBtn" type="submit"
                                class="btn-orange w-full mt-0.5 hidden">
                            ✅ VALIDER MON INSCRIPTION
                        </button>

                        <!-- Message d'attente de confirmation -->
                        <div id="waitingMessage" class="text-white text-xs text-center font-bold py-1">
                            ⏳ Veuillez confirmer votre numéro de téléphone
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- FOOTER remonté (padding réduit) -->
<footer class="w-full bg-gray-900 text-white pt-3 pb-6 footer-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <div class="max-w-sm">
            <h2 class="text-xl font-bold mb-3 border-b-2 border-orange-principal pb-1.5 inline-block">Contacts</h2>
            <p class="text-gray-300 text-xs mt-2">Executive Masterium of Engineering  de l’ISAE-ISM Paris</p>
            <p class="text-gray-300 text-xs mt-1 flex items-center gap-1">📞 <span class="text-orange-principal font-medium">{{ $evenement->contact}}</span></p>
        </div>

    </div>
</footer>

<script>
// Auto-dismiss flash message
setTimeout(() => {
    document.querySelector('.flash-message')?.remove();
}, 4000);

// ============================================================
// DONNÉES COMPLÈTES : TOUS LES PAYS AVEC LEUR INDICATIF
// ============================================================
const paysData = {
    // ===================== AFRIQUE =====================
    'Afrique du Sud': { indicatif: '+27' },
    'Algérie': { indicatif: '+213' },
    'Angola': { indicatif: '+244' },
    'Bénin': { indicatif: '+229' },
    'Botswana': { indicatif: '+267' },
    'Burkina Faso': { indicatif: '+226' },
    'Burundi': { indicatif: '+257' },
    'Cameroun': { indicatif: '+237' },
    'Cap-Vert': { indicatif: '+238' },
    'Centrafrique': { indicatif: '+236' },
    'Comores': { indicatif: '+269' },
    'Congo': { indicatif: '+242' },
    "Côte d'Ivoire": { indicatif: '+225' },
    'Djibouti': { indicatif: '+253' },
    'Égypte': { indicatif: '+20' },
    'Érythrée': { indicatif: '+291' },
    'Eswatini': { indicatif: '+268' },
    'Éthiopie': { indicatif: '+251' },
    'Gabon': { indicatif: '+241' },
    'Gambie': { indicatif: '+220' },
    'Ghana': { indicatif: '+233' },
    'Guinée': { indicatif: '+224' },
    'Guinée-Bissau': { indicatif: '+245' },
    'Guinée équatoriale': { indicatif: '+240' },
    'Kenya': { indicatif: '+254' },
    'Lesotho': { indicatif: '+266' },
    'Libéria': { indicatif: '+231' },
    'Libye': { indicatif: '+218' },
    'Madagascar': { indicatif: '+261' },
    'Malawi': { indicatif: '+265' },
    'Mali': { indicatif: '+223' },
    'Maroc': { indicatif: '+212' },
    'Maurice': { indicatif: '+230' },
    'Mauritanie': { indicatif: '+222' },
    'Mozambique': { indicatif: '+258' },
    'Namibie': { indicatif: '+264' },
    'Niger': { indicatif: '+227' },
    'Nigéria': { indicatif: '+234' },
    'Ouganda': { indicatif: '+256' },
    'République démocratique du Congo': { indicatif: '+243' },
    'Rwanda': { indicatif: '+250' },
    'Sao Tomé-et-Principe': { indicatif: '+239' },
    'Sénégal': { indicatif: '+221' },
    'Seychelles': { indicatif: '+248' },
    'Sierra Leone': { indicatif: '+232' },
    'Somalie': { indicatif: '+252' },
    'Soudan': { indicatif: '+249' },
    'Soudan du Sud': { indicatif: '+211' },
    'Tanzanie': { indicatif: '+255' },
    'Tchad': { indicatif: '+235' },
    'Togo': { indicatif: '+228' },
    'Tunisie': { indicatif: '+216' },
    'Zambie': { indicatif: '+260' },
    'Zimbabwe': { indicatif: '+263' },

    // ===================== AMÉRIQUES =====================
    'Antigua-et-Barbuda': { indicatif: '+1268' },
    'Argentine': { indicatif: '+54' },
    'Bahamas': { indicatif: '+1242' },
    'Barbade': { indicatif: '+1246' },
    'Belize': { indicatif: '+501' },
    'Bolivie': { indicatif: '+591' },
    'Brésil': { indicatif: '+55' },
    'Canada': { indicatif: '+1' },
    'Chili': { indicatif: '+56' },
    'Colombie': { indicatif: '+57' },
    'Costa Rica': { indicatif: '+506' },
    'Cuba': { indicatif: '+53' },
    'Dominique': { indicatif: '+1767' },
    'Équateur': { indicatif: '+593' },
    'États-Unis': { indicatif: '+1' },
    'Grenade': { indicatif: '+1473' },
    'Guatemala': { indicatif: '+502' },
    'Guyana': { indicatif: '+592' },
    'Haïti': { indicatif: '+509' },
    'Honduras': { indicatif: '+504' },
    'Jamaïque': { indicatif: '+1876' },
    'Mexique': { indicatif: '+52' },
    'Nicaragua': { indicatif: '+505' },
    'Panama': { indicatif: '+507' },
    'Paraguay': { indicatif: '+595' },
    'Pérou': { indicatif: '+51' },
    'République dominicaine': { indicatif: '+1809' },
    'Saint-Christophe-et-Niévès': { indicatif: '+1869' },
    'Sainte-Lucie': { indicatif: '+1758' },
    'Saint-Vincent-et-les-Grenadines': { indicatif: '+1784' },
    'Salvador': { indicatif: '+503' },
    'Suriname': { indicatif: '+597' },
    'Trinité-et-Tobago': { indicatif: '+1868' },
    'Uruguay': { indicatif: '+598' },
    'Venezuela': { indicatif: '+58' },

    // ===================== ASIE =====================
    'Afghanistan': { indicatif: '+93' },
    'Arabie saoudite': { indicatif: '+966' },
    'Arménie': { indicatif: '+374' },
    'Azerbaïdjan': { indicatif: '+994' },
    'Bahreïn': { indicatif: '+973' },
    'Bangladesh': { indicatif: '+880' },
    'Bhoutan': { indicatif: '+975' },
    'Birmanie': { indicatif: '+95' },
    'Brunei': { indicatif: '+673' },
    'Cambodge': { indicatif: '+855' },
    'Chine': { indicatif: '+86' },
    'Corée du Nord': { indicatif: '+850' },
    'Corée du Sud': { indicatif: '+82' },
    'Émirats arabes unis': { indicatif: '+971' },
    'Géorgie': { indicatif: '+995' },
    'Inde': { indicatif: '+91' },
    'Indonésie': { indicatif: '+62' },
    'Irak': { indicatif: '+964' },
    'Iran': { indicatif: '+98' },
    'Israël': { indicatif: '+972' },
    'Japon': { indicatif: '+81' },
    'Jordanie': { indicatif: '+962' },
    'Kazakhstan': { indicatif: '+7' },
    'Kirghizistan': { indicatif: '+996' },
    'Koweït': { indicatif: '+965' },
    'Laos': { indicatif: '+856' },
    'Liban': { indicatif: '+961' },
    'Malaisie': { indicatif: '+60' },
    'Maldives': { indicatif: '+960' },
    'Mongolie': { indicatif: '+976' },
    'Népal': { indicatif: '+977' },
    'Oman': { indicatif: '+968' },
    'Ouzbékistan': { indicatif: '+998' },
    'Pakistan': { indicatif: '+92' },
    'Palestine': { indicatif: '+970' },
    'Philippines': { indicatif: '+63' },
    'Qatar': { indicatif: '+974' },
    'Singapour': { indicatif: '+65' },
    'Sri Lanka': { indicatif: '+94' },
    'Syrie': { indicatif: '+963' },
    'Tadjikistan': { indicatif: '+992' },
    'Taïwan': { indicatif: '+886' },
    'Thaïlande': { indicatif: '+66' },
    'Timor oriental': { indicatif: '+670' },
    'Turkménistan': { indicatif: '+993' },
    'Turquie': { indicatif: '+90' },
    'Viêt Nam': { indicatif: '+84' },
    'Yémen': { indicatif: '+967' },

    // ===================== EUROPE =====================
    'Albanie': { indicatif: '+355' },
    'Allemagne': { indicatif: '+49' },
    'Andorre': { indicatif: '+376' },
    'Autriche': { indicatif: '+43' },
    'Belgique': { indicatif: '+32' },
    'Biélorussie': { indicatif: '+375' },
    'Bosnie-Herzégovine': { indicatif: '+387' },
    'Bulgarie': { indicatif: '+359' },
    'Croatie': { indicatif: '+385' },
    'Danemark': { indicatif: '+45' },
    'Espagne': { indicatif: '+34' },
    'Estonie': { indicatif: '+372' },
    'Finlande': { indicatif: '+358' },
    'France': { indicatif: '+33' },
    'Grèce': { indicatif: '+30' },
    'Hongrie': { indicatif: '+36' },
    'Irlande': { indicatif: '+353' },
    'Islande': { indicatif: '+354' },
    'Italie': { indicatif: '+39' },
    'Kosovo': { indicatif: '+383' },
    'Lettonie': { indicatif: '+371' },
    'Liechtenstein': { indicatif: '+423' },
    'Lituanie': { indicatif: '+370' },
    'Luxembourg': { indicatif: '+352' },
    'Macédoine du Nord': { indicatif: '+389' },
    'Malte': { indicatif: '+356' },
    'Moldavie': { indicatif: '+373' },
    'Monaco': { indicatif: '+377' },
    'Monténégro': { indicatif: '+382' },
    'Norvège': { indicatif: '+47' },
    'Pays-Bas': { indicatif: '+31' },
    'Pologne': { indicatif: '+48' },
    'Portugal': { indicatif: '+351' },
    'République tchèque': { indicatif: '+420' },
    'Roumanie': { indicatif: '+40' },
    'Royaume-Uni': { indicatif: '+44' },
    'Russie': { indicatif: '+7' },
    'Saint-Marin': { indicatif: '+378' },
    'Serbie': { indicatif: '+381' },
    'Slovaquie': { indicatif: '+421' },
    'Slovénie': { indicatif: '+386' },
    'Suède': { indicatif: '+46' },
    'Suisse': { indicatif: '+41' },
    'Ukraine': { indicatif: '+380' },
    'Vatican': { indicatif: '+379' },

    // ===================== OCÉANIE =====================
    'Australie': { indicatif: '+61' },
    'Fidji': { indicatif: '+679' },
    'Îles Marshall': { indicatif: '+692' },
    'Îles Salomon': { indicatif: '+677' },
    'Kiribati': { indicatif: '+686' },
    'Micronésie': { indicatif: '+691' },
    'Nauru': { indicatif: '+674' },
    'Nouvelle-Zélande': { indicatif: '+64' },
    'Palaos': { indicatif: '+680' },
    'Papouasie-Nouvelle-Guinée': { indicatif: '+675' },
    'Samoa': { indicatif: '+685' },
    'Tonga': { indicatif: '+676' },
    'Tuvalu': { indicatif: '+688' },
    'Vanuatu': { indicatif: '+678' }
};

// ============================================================
// GESTION DE LA CONFIRMATION DU NUMÉRO DE TÉLÉPHONE
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const paysSelect = document.getElementById('pays');
    const indicatifInput = document.getElementById('indicatif');
    const indicatifConfirmation = document.getElementById('indicatif_confirmation');
    const telephoneInput = document.getElementById('telephone');
    const telephoneConfirmation = document.getElementById('telephone_confirmation');
    const submitBtn = document.getElementById('submitBtn');
    const waitingMessage = document.getElementById('waitingMessage');
    const confirmationError = document.getElementById('confirmationError');

    // Fonction pour vérifier si les indicatifs et numéros correspondent
    function checkConfirmation() {
        const indicatif = indicatifInput.value.trim();
        const indicatifConfirm = indicatifConfirmation.value.trim();
        const telephone = telephoneInput.value.trim();
        const telephoneConfirm = telephoneConfirmation.value.trim();

        // On vérifie que les deux champs sont remplis
        if (indicatif && indicatifConfirm && telephone && telephoneConfirm) {
            // Comparaison exacte : indicatif + numéro
            const fullNumber = indicatif + telephone;
            const fullNumberConfirm = indicatifConfirm + telephoneConfirm;

            if (fullNumber === fullNumberConfirm) {
                // Correspondance parfaite : on affiche le bouton
                submitBtn.classList.remove('hidden');
                waitingMessage.classList.add('hidden');
                confirmationError.classList.add('hidden');
                return;
            } else {
                // Les numéros ne correspondent pas
                submitBtn.classList.add('hidden');
                waitingMessage.classList.add('hidden');
                confirmationError.classList.remove('hidden');
                return;
            }
        }

        // Si un champ est vide, on affiche le message d'attente
        submitBtn.classList.add('hidden');
        waitingMessage.classList.remove('hidden');
        confirmationError.classList.add('hidden');
    }

    // Gestion automatique de l'indicatif téléphonique selon le pays sélectionné
    if (paysSelect) {
        const ancienPays = paysSelect.value;
        if (ancienPays && paysData[ancienPays]) {
            indicatifInput.value = paysData[ancienPays].indicatif;
            indicatifConfirmation.value = paysData[ancienPays].indicatif;
        }

        paysSelect.addEventListener('change', function() {
            const paysSelectionne = this.value;
            if (paysData[paysSelectionne]) {
                const indicatif = paysData[paysSelectionne].indicatif;
                indicatifInput.value = indicatif;
                indicatifConfirmation.value = indicatif;
            } else {
                indicatifInput.value = '';
                indicatifConfirmation.value = '';
            }
            // On vérifie la confirmation après changement de pays
            checkConfirmation();
        });
    }

    // Écouteurs d'événements sur les champs de téléphone
    telephoneInput.addEventListener('input', checkConfirmation);
    telephoneConfirmation.addEventListener('input', checkConfirmation);

    // Vérification initiale
    checkConfirmation();
});

// ============================================================
// GESTION DU POPUP - AFFICHAGE UNIQUEMENT SI SUCCÈS EN BDD
// ============================================================
// Le popup s'affiche automatiquement si un flash message "success" est présent
// Cela signifie que l'inscription a été enregistrée avec succès en base de données

document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si un flash message de succès existe
    const flashMessage = document.querySelector('.flash-message');
    if (flashMessage) {
        // Le flash message indique un succès en base de données
        // On affiche le popup de confirmation
        setTimeout(function() {
            document.getElementById('confirmationPopup').classList.add('active');
            // On masque le flash pour éviter la redondance
            flashMessage.style.display = 'none';
        }, 500);
    }
});

function closePopup() {
    document.getElementById('confirmationPopup').classList.remove('active');
    // Optionnel : recharger la page pour réinitialiser le formulaire
    // window.location.reload();
}
</script>

</body>
</html>