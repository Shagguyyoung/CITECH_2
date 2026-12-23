<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $evenement->nom_eve }} – Inscription</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('assets/upload/dash_img/logo-1.png') }}" type="image/png">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .flash-message {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>

{{-- Flash Message --}}
@if(session('success'))
    <div class="flash-message bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
        {{ session('success') }}
    </div>
@endif

<!-- Wrapper unique avec l'image de fond -->
<div class="bg-[url('{{ asset('assets/upload/img/free-event-listing-sites.jpg') }}')] bg-no-repeat bg-cover min-h-96 shadow-var relative">
    <!-- Overlay blanc flou sur tout le haut -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm pointer-events-none z-0"></div>

    <header class="relative z-10">
        <nav class="py-4 px-4 sm:px-8 md:px-16 lg:px-32">
            <a href="#">
                <div>
<img
    class="w-20 h-20 sm:w-28 sm:h-28 md:w-32 md:h-32"
    src="{{ asset('assets/upload/img/logo-new.png') }}"
    alt="Logo"
>                </div>
            </a>
        </nav>
    </header>

    <!-- SECTION principale -->
    <section class="">
        <div class="absolute inset-0"></div>
        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center max-w-7xl mx-auto px-4 sm:px-6 md:px-8 pb-10 pt-3 gap-6 lg:gap-8 min-h-[75vh]">

            <!-- Titre avec infos événement -->
            <div class="text-center">
                <div class="inline-flex bg-black/10 backdrop-blur-sm text-black px-4 py-2 rounded-full mb-4 text-sm">
                    <span class="mx-2">📅 {{ $evenement->date->format('d/m/Y') }}</span>
                    @if($evenement->lieu)
                    <span class="mx-2">📍 {{ $evenement->lieu }}</span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl text-black uppercase font-semibold text-center lg:text-center max-w-xs sm:max-w-4xl lg:max-w-4xl self-center">
                    {{ strtoupper($evenement->nom_eve) }}
                </h1>
            </div>


            

            <!-- Formulaire flottant -->
            <div class="bg-white rounded-2xl shadow-2xl p-4 sm:p-6 w-full max-w-sm lg:-mb-48 z-20 relative flex-shrink-0 self-end">

                <form method="POST" action="{{ route('inscription.store', $evenement->id) }}" class="flex flex-col gap-3 py-3">
                    @csrf

                    <input type="text" name="nom" placeholder="Nom en majuscule"
                           value="{{ old('nom') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('nom') border-red-500 @enderror" required>
                    @error('nom') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <input type="text" name="prenom" placeholder="Prénom en majuscule"
                           value="{{ old('prenom') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('prenom') border-red-500 @enderror" required>
                    @error('prenom') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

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
                    @error('pays') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <input type="email" name="email" placeholder="Votre adresse email"
                           value="{{ old('email') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('email') border-red-500 @enderror" required>
                    @error('email') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <div class="grid grid-cols-2 gap-3">
                        <input id="indicatif" type="text" name="indicatif_pays" placeholder="+225"
                               value="{{ old('indicatif_pays') }}"
                               class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('indicatif_pays') border-red-500 @enderror" readonly>
                        <input type="tel" name="telephone" placeholder="Mobile : 00-00-00-00"
                               value="{{ old('telephone') }}"
                               class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('telephone') border-red-500 @enderror" required>
                    </div>
                    @error('indicatif_pays') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror
                    @error('telephone') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <input type="tel" name="telephone_confirmation" placeholder="Confirmer le mobile : 00-00-00-00"
                           value="{{ old('telephone_confirmation') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('telephone_confirmation') border-red-500 @enderror" required>
                    @error('telephone_confirmation') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    {{-- reCAPTCHA --}}
                    <div class="flex items-center gap-3 py-2">
                        <input type="checkbox" class="w-5 h-5" required>
                        <span class="text-sm text-gray-700">Je ne suis pas un robot</span>
                        <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" class="w-8 ml-auto" alt="reCAPTCHA">
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg text-xs uppercase tracking-wider transition-colors duration-300 cursor-pointer mt-1 leading-snug">
                        ✅ VALIDER MON INSCRIPTION DE LA REUNION DE PRESENTATION
                    </button>
                </form>
            </div>
        </div>
    </section>

</div>

<!-- FOOTER -->
<footer class="w-full bg-white text-black pt-16 sm:pt-24 md:pt-32 lg:pt-40 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">

        <!-- Copyright -->
        <div class="border-t border-black mt-10 pt-6 text-center text-gray-500 text-xs">
            <p class="text-black text-sm">L'équipe d'ISAE-ISM Paris Executive Education 📞 +225 07 14209291</p>
            Copyright 2026 © Blearn
        </div>
    </div>
</footer>

<script>
// Auto-dismiss flash message
setTimeout(() => {
    document.querySelector('.flash-message')?.remove();
}, 4000);

// Données des pays avec indicatifs téléphoniques
const paysData = {
    'Côte d\'Ivoire': { indicatif: '+225' },
    'France': { indicatif: '+33' },
    'Canada': { indicatif: '+1' },
    'Sénégal': { indicatif: '+221' },
    'Belgique': { indicatif: '+32' },
    'Suisse': { indicatif: '+41' },
    'Luxembourg': { indicatif: '+352' },
    'Maroc': { indicatif: '+212' },
    'Tunisie': { indicatif: '+216' },
    'Algérie': { indicatif: '+213' },
    'Mali': { indicatif: '+223' },
    'Burkina Faso': { indicatif: '+226' },
    'Niger': { indicatif: '+227' },
    'Togo': { indicatif: '+228' },
    'Bénin': { indicatif: '+229' },
    'Mauritanie': { indicatif: '+222' },
    'Guinée': { indicatif: '+224' },
    'Cameroun': { indicatif: '+237' },
    'Gabon': { indicatif: '+241' },
    'RDC': { indicatif: '+243' },
    'Rwanda': { indicatif: '+250' },
    'Burundi': { indicatif: '+257' },
    'Djibouti': { indicatif: '+253' },
    'Tchad': { indicatif: '+235' },
    'Centrafrique': { indicatif: '+236' },
    'Égypte': { indicatif: '+20' },
    'Tunisie': { indicatif: '+216' },
    'Algérie': { indicatif: '+213' },
    'Libye': { indicatif: '+218' },
    'Maurice': { indicatif: '+230' },
    'Comores': { indicatif: '+269' },
    'Madagascar': { indicatif: '+261' },
    'Angola': { indicatif: '+244' },
    'Cap-Vert': { indicatif: '+238' },
    'Seychelles': { indicatif: '+248' },
    'São Tomé-et-Principe': { indicatif: '+239' },
    'Guinée équatoriale': { indicatif: '+240' },
    'Ghana': { indicatif: '+233' },
    'Nigéria': { indicatif: '+234' },
    'Sierra Leone': { indicatif: '+232' },
    'Libéria': { indicatif: '+231' },
    'Gambie': { indicatif: '+220' },
    'Guinée-Bissau': { indicatif: '+245' },
    'Afrique du Sud': { indicatif: '+27' },
    'Namibie': { indicatif: '+264' },
    'Botswana': { indicatif: '+267' },
    'Zimbabwe': { indicatif: '+263' },
    'Zambie': { indicatif: '+260' },
    'Malawi': { indicatif: '+265' },
    'Mozambique': { indicatif: '+258' },
    'Eswatini': { indicatif: '+268' },
    'Lesotho': { indicatif: '+266' },
    'Éthiopie': { indicatif: '+251' },
    'Érythrée': { indicatif: '+291' },
    'Soudan': { indicatif: '+249' },
    'Soudan du Sud': { indicatif: '+211' },
    'Ouganda': { indicatif: '+256' },
    'Kenya': { indicatif: '+254' },
    'Tanzanie': { indicatif: '+255' },
    'Rwanda': { indicatif: '+250' },
    'Burundi': { indicatif: '+257' },
    'Allemagne': { indicatif: '+49' },
    'Autriche': { indicatif: '+43' },
    'Pays-Bas': { indicatif: '+31' },
    'Espagne': { indicatif: '+34' },
    'Portugal': { indicatif: '+351' },
    'Italie': { indicatif: '+39' },
    'Royaume-Uni': { indicatif: '+44' },
    'Irlande': { indicatif: '+353' },
    'Danemark': { indicatif: '+45' },
    'Suède': { indicatif: '+46' },
    'Norvège': { indicatif: '+47' },
    'Finlande': { indicatif: '+358' },
    'Pologne': { indicatif: '+48' },
    'République tchèque': { indicatif: '+420' },
    'Slovaquie': { indicatif: '+421' },
    'Hongrie': { indicatif: '+36' },
    'Roumanie': { indicatif: '+40' },
    'Bulgarie': { indicatif: '+359' },
    'Grèce': { indicatif: '+30' },
    'Turquie': { indicatif: '+90' },
    'États-Unis': { indicatif: '+1' },
    'Mexique': { indicatif: '+52' },
    'Brésil': { indicatif: '+55' },
    'Argentine': { indicatif: '+54' },
    'Chili': { indicatif: '+56' },
    'Colombie': { indicatif: '+57' },
    'Pérou': { indicatif: '+51' },
    'Venezuela': { indicatif: '+58' },
    'Équateur': { indicatif: '+593' },
    'Bolivie': { indicatif: '+591' },
    'Paraguay': { indicatif: '+595' },
    'Uruguay': { indicatif: '+598' },
    'Guyana': { indicatif: '+592' },
    'Suriname': { indicatif: '+597' },
    'Guyane française': { indicatif: '+594' },
    'Haïti': { indicatif: '+509' },
    'Cuba': { indicatif: '+53' },
    'République dominicaine': { indicatif: '+1-809' },
    'Porto Rico': { indicatif: '+1-787' },
    'Jamaïque': { indicatif: '+1-876' },
    'Trinité-et-Tobago': { indicatif: '+1-868' },
    'Bahamas': { indicatif: '+1-242' },
    'Barbade': { indicatif: '+1-246' },
    'Saint-Christophe-et-Niévès': { indicatif: '+1-869' },
    'Antigua-et-Barbuda': { indicatif: '+1-268' },
    'Dominique': { indicatif: '+1-767' },
    'Sainte-Lucie': { indicatif: '+1-758' },
    'Saint-Vincent-et-les-Grenadines': { indicatif: '+1-784' },
    'Grenade': { indicatif: '+1-473' },
    'Belize': { indicatif: '+501' },
    'Costa Rica': { indicatif: '+506' },
    'Salvador': { indicatif: '+503' },
    'Guatemala': { indicatif: '+502' },
    'Honduras': { indicatif: '+504' },
    'Nicaragua': { indicatif: '+505' },
    'Panama': { indicatif: '+507' },
    'Chine': { indicatif: '+86' },
    'Japon': { indicatif: '+81' },
    'Corée du Sud': { indicatif: '+82' },
    'Inde': { indicatif: '+91' },
    'Indonésie': { indicatif: '+62' },
    'Malaisie': { indicatif: '+60' },
    'Singapour': { indicatif: '+65' },
    'Thaïlande': { indicatif: '+66' },
    'Vietnam': { indicatif: '+84' },
    'Philippines': { indicatif: '+63' },
    'Birmanie': { indicatif: '+95' },
    'Cambodge': { indicatif: '+855' },
    'Laos': { indicatif: '+856' },
    'Bangladesh': { indicatif: '+880' },
    'Pakistan': { indicatif: '+92' },
    'Sri Lanka': { indicatif: '+94' },
    'Népal': { indicatif: '+977' },
    'Bhoutan': { indicatif: '+975' },
    'Maldives': { indicatif: '+960' },
    'Afghanistan': { indicatif: '+93' },
    'Iran': { indicatif: '+98' },
    'Irak': { indicatif: '+964' },
    'Arabie saoudite': { indicatif: '+966' },
    'Émirats arabes unis': { indicatif: '+971' },
    'Qatar': { indicatif: '+974' },
    'Koweït': { indicatif: '+965' },
    'Bahreïn': { indicatif: '+973' },
    'Oman': { indicatif: '+968' },
    'Yémen': { indicatif: '+967' },
    'Jordanie': { indicatif: '+962' },
    'Liban': { indicatif: '+961' },
    'Syrie': { indicatif: '+963' },
    'Israël': { indicatif: '+972' },
    'Palestine': { indicatif: '+970' },
    'Chypre': { indicatif: '+357' },
    'Russie': { indicatif: '+7' },
    'Ukraine': { indicatif: '+380' },
    'Biélorussie': { indicatif: '+375' },
    'Moldavie': { indicatif: '+373' },
    'Géorgie': { indicatif: '+995' },
    'Arménie': { indicatif: '+374' },
    'Azerbaïdjan': { indicatif: '+994' },
    'Kazakhstan': { indicatif: '+7' },
    'Ouzbékistan': { indicatif: '+998' },
    'Turkménistan': { indicatif: '+993' },
    'Kirghizistan': { indicatif: '+996' },
    'Tadjikistan': { indicatif: '+992' },
    'Mongolie': { indicatif: '+976' },
    'Australie': { indicatif: '+61' },
    'Nouvelle-Zélande': { indicatif: '+64' },
    'Fidji': { indicatif: '+679' },
    'Papouasie-Nouvelle-Guinée': { indicatif: '+675' },
};

document.addEventListener('DOMContentLoaded', function() {
    const paysSelect = document.getElementById('pays');
    const indicatifInput = document.getElementById('indicatif');

    if (paysSelect) {
        const ancienPays = paysSelect.value;
        if (ancienPays && paysData[ancienPays]) {
            indicatifInput.value = paysData[ancienPays].indicatif;
        }

        paysSelect.addEventListener('change', function() {
            const paysSelectionne = this.value;
            if (paysData[paysSelectionne]) {
                indicatifInput.value = paysData[paysSelectionne].indicatif;
            } else {
                indicatifInput.value = '';
            }
        });
    }
});
</script>

</body>
</html>
