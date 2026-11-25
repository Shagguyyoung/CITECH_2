@extends('citech.layouts.app')
@section('title', 'Inscription - ' . ($classe->nom ?? 'Formation'))

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush

@section('content')
<div class="min-h-screen py-6 px-4 sm:px-6 lg:px-8 bg-[#f24c21]">

    <div>
    <!-- Header Section with Logos -->
    @if(isset($classe))
        @php
            // Déterminer le titre selon le niveau
            $niveauTitle = match($classe->niveau) {
                'Bachelor' => 'Executive Bachelor of Engineering',
                'Master' => 'Executive Masterium of Engineering',
                'Doctorat' => 'Executive Doctorat of Engineering',
                default => 'Formation Executive'
            };

            // Déterminer l'abréviation
            $abreviation = match($classe->niveau) {
                'Bachelor' => 'EBE',
                'Master' => 'EME',
                'Doctorat' => 'EDE',
                default => ''
            };

            // Obtenir le nom de la filière et la spécialisation
            $filiereNom = $classe->filiere->nom ?? '';
            $classeNom = $classe->nom ?? '';
        @endphp

        <div class="max-w-5xl mx-auto mb-8">
            <div class="rounded-2xl px-8 py-6 flex items-center justify-between shadow-2xl">
                <!-- Logo ISM Paris (gauche) -->
                <div class="flex items-center">
                    <img src="{{ asset('assets/upload/img/logo_1.jpeg') }}"
                         alt="ISM Paris"
                         class="h-12 md:h-16 object-contain p-1">
                </div>

                <!-- Titre central -->
                <div class="flex-1 text-center px-4">
                    <h1 class="text-gray-900 font-bold text-[7px] md:text-lg lg:text-xl italic uppercase tracking-tighter">
                        {{ $niveauTitle }}
                    </h1>
                    <h2 class="text-white font-black text-[9px] md:text-xl lg:text-2xl mt-1">
                        {{ $abreviation }} {{ $filiereNom }}
                    </h2>
                </div>

                <!-- Logo CiTech (droite) -->
                <div class="flex items-center">
                    <img src="{{ asset('assets/upload/img/logo-1-remove.png') }}"
                         alt="CiTech"
                         class="h-12 md:h-16 object-contain p-1">
                </div>
            </div>
        </div>
    @endif

    <!-- Main Form Section -->
    <div class="max-w-5xl mx-auto">
        <div class="bg-[#f24c21]/90 backdrop-blur-sm rounded-2xl shadow-2xl overflow-hidden border-2 border-white/20">
            @if(session('error'))
                <div class="max-w-5xl mx-auto mb-4 bg-white text-red-600 font-bold text-sm rounded-xl px-4 py-3 shadow">
                    {{ session('error') }}
                </div>
            @endif
            <form action="{{ route('storeinscription', isset($classe) ? base_convert(crc32($classe->id), 10, 36) : '') }}"
                  method="post"
                  class="p-6 space-y-6"
                  id="inscriptionForm">
                @csrf

                <!-- Personal Information -->
                <div class="space-y-6">
                    <h3 class="text-xl font-bold text-gray-800 border-l-4 border-[#f24c21] pl-4">
                    <h3 class="text-sm font-black text-white border-l-4 border-white pl-3 uppercase tracking-wider">
                        Informations personnelles
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nom -->
                        <div class="space-y-2">
                            <label for="nom" class="block text-sm font-bold text-white uppercase tracking-tight">
                                Nom <span class="text-white/80">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input type="text"
                                       id="nom"
                                       name="nom"
                                       required
                                       value="{{ old('nom') }}"
                                       class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-white focus:ring-2 focus:ring-white/20 transition duration-300"
                                       placeholder="Ex: Dubois">
                            </div>
                            @error('nom')
                                <p class="text-sm text-white mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Prénom -->
                        <div class="space-y-2">
                            <label for="prenom" class="block text-sm font-bold text-white uppercase tracking-tight">
                                Prénom <span class="text-white/80">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input type="text"
                                       id="prenom"
                                       name="prenom"
                                       required
                                       value="{{ old('prenom') }}"
                                       class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-white focus:ring-2 focus:ring-white/20 transition duration-300"
                                       placeholder="Ex: Philip">
                            </div>
                            @error('prenom')
                                <p class="text-sm text-white mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
    
<div class="space-y-2">
    <label for="pays" class="block text-sm font-bold text-white uppercase tracking-tight">
        Pays de résidence <span class="text-white/80">*</span>
    </label>
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <select id="pays"
                name="pays"
                required
                class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-white focus:ring-2 focus:ring-white/20 appearance-none bg-white transition duration-300">
            <option value="">Sélectionner un pays</option>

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
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
    @error('pays')
        <p class="text-sm text-white mt-1 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>

                </div>


                 <input type="hidden" id="centre_seminaire" name="centre_seminaire" value="{{ old('centre_regional') }}">
                <!-- Champs cachés pour indicatif et centre -->
                <input type="hidden" id="indicatif" name="indicatif" value="{{ old('indicatif') }}">
                <input type="hidden" id="centre" name="centre" value="{{ old('centre') }}">

                <!-- Honeypot anti-bot (champ piège invisible) -->
                <input type="text"
                       name="acces_value"
                       id="acces_value"
                       value=""
                       style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;"
                       tabindex="-1"
                       autocomplete="off"
                       aria-hidden="true">

                <!-- Contact Information -->
                <div class="space-y-6">
                    <h3 class="text-xl font-black text-white border-l-8 border-white pl-4 uppercase tracking-wider">
                        Coordonnées
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Email -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-black text-white uppercase tracking-tight">
                                Adresse mail <span class="text-white/80">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       required
                                       value="{{ old('email') }}"
                                       class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300"
                                       placeholder="dubois@gmail.com">
                            </div>
                            @error('email')
                                <p class="text-sm text-red-600 mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email Confirmation -->
                        <div class="space-y-2">
                            <label for="email_confirmation" class="block text-sm font-semibold text-gray-700">
                                Confirmer l'adresse mail <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <input type="email"
                                       id="email_confirmation"
                                       name="email_confirmation"
                                       value="{{ old('email_confirmation') }}"
                                       required
                                       class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300"
                                       placeholder="dubois@gmail.com">
                            </div>
                        </div>
                    </div>

                    <!-- Contact téléphonique -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="contact" class="block text-sm font-semibold text-gray-700">
                                Contact téléphonique ou WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <div class="flex">
                                <span id="prefix-contact" class="inline-flex items-center px-4 py-3 text-sm font-black text-[#f24c21] bg-white border-2 border-r-0 border-white/20 rounded-l-xl">
                                    +225
                                </span>
                                <input type="tel"
                                       id="contact"
                                       name="contact"
                                       required
                                       value="{{ old('contact') }}"
                                       class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-r-xl focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300"
                                       placeholder="0701234567">
                            </div>
                            @error('contact')
                                <p class="text-sm text-red-600 mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Contact Confirmation -->
                        <div class="space-y-2">
                            <label for="contact_confirmation" class="block text-sm font-semibold text-gray-700">
                                Confirmer le contact <span class="text-red-500">*</span>
                            </label>
                            <div class="flex">
                                <span id="prefix-contact-confirm" class="inline-flex items-center px-4 py-3 text-sm font-black text-[#f24c21] bg-white border-2 border-r-0 border-white/20 rounded-l-xl">
                                    +225
                                </span>
                                <input type="tel"
                                       id="contact_confirmation"
                                       name="contact_confirmation"
                                        value="{{ old('contact_confirmation') }}"
                                       required
                                       class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-r-xl focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300"
                                       placeholder="0701234567">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Information -->
                <div class="space-y-6">
                    <h3 class="text-xl font-black text-white border-l-8 border-white pl-4 uppercase tracking-wider">
                        Sécurité du compte
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Mot de passe -->
                        <div class="space-y-2">
                            <label for="password" class="block text-sm font-black text-white uppercase tracking-tight">
                                Mot de passe <span class="text-white/80">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       required
                                       class="w-full pl-10 pr-10 py-3 border-2 border-gray-200 rounded-xl focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300"
                                       placeholder="••••••••">
                                <button type="button"
                                        onclick="togglePassword('password')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg id="eye-password" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-sm text-red-600 mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password Confirmation -->
                        <div class="space-y-2">
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">
                                Confirmer le mot de passe <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required
                                       class="w-full pl-10 pr-10 py-3 border-2 border-gray-200 rounded-xl focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300"
                                       placeholder="••••••••">
                                <button type="button"
                                        onclick="togglePassword('password_confirmation')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg id="eye-password-confirmation" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
<div class="justify-center items-center flex flex-col md:flex-row">
                <!-- Terms and Conditions -->
                <div class="bg-white/10 backdrop-blur-md rounded-xl mt-6 p-5 w-[250px] border-2 border-white/20 shadow-lg">
                    <div class="flex items-center justify-center">
                        <input type="checkbox"
                               id="terms"
                               name="terms"
                               required
                               class="h-6 w-6 text-[#f24c21] border-2 border-white/40 rounded focus:ring-white focus:ring-offset-2 mt-1 bg-white/20">
                        <label for="terms" class="ml-3 text-sm text-white">
                            <span class="font-black text-sm">Je ne suis pas un robot</span>

                        </label>
                    </div>
                </div>

                <!-- reCAPTCHA et Bouton de soumission côte à côte -->
                <div class="pt-6">
                    <div class="flex flex-col md:flex-row items-center justify-center gap-6">
                        <!-- Google reCAPTCHA -->
                        <div class="shrink-0">
                            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                            @error('g-recaptcha-response')
                                <p class="text-sm text-red-600 mt-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                            @error('recaptcha')
                                <p class="text-sm text-red-600 mt-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Bouton de soumission -->
                        <div class="flex-1 flex w-full md:w-auto justify-center items-center">
                            <button type="submit"
                                    class="w-50 bg-white text-[#2f3348] font-black py-5 px-8 rounded-2xl hover:bg-gray-100 transform transition duration-300 hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-white/50 shadow-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                <span class="text-[9px] uppercase tracking-widest">VALIDER L'INSCRIPTION</span>
                            </button>
                        </div>
                    </div>
                </div>
</div>
                    <p class="text-center text-white text-[9px] mt-6 font-bold">
                        Vous avez déjà un compte ?
                        <a href="#" class="text-white underline decoration-2 underline-offset-4 hover:text-black transition duration-300">
                            Connectez-vous ici
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
    </div>
</div>

<script>
// Mapping des pays avec leurs indicatifs et centres
const paysData = {
    // ===================== AFRIQUE =====================
    'Afrique du Sud': { indicatif: '+27', centre: 'UC', centre_regional: 'Prétoria' },
    'Algérie': { indicatif: '+213', centre: 'UM', centre_regional: 'Alger' },
    'Angola': { indicatif: '+244', centre: 'UC', centre_regional: 'Luanda' },
    'Bénin': { indicatif: '+229', centre: 'UB', centre_regional: 'Cotonou' },
    'Botswana': { indicatif: '+267', centre: 'UC', centre_regional: 'Gaborone' },
    'Burkina Faso': { indicatif: '+226', centre: 'UB', centre_regional: 'Ouagadougou' },
    'Burundi': { indicatif: '+257', centre: 'UC', centre_regional: 'Gitega' },
    'Cameroun': { indicatif: '+237', centre: 'UC', centre_regional: 'Yaoundé' },
    'Cap-Vert': { indicatif: '+238', centre: 'UB', centre_regional: 'Praia' },
    'Centrafrique': { indicatif: '+236', centre: 'UC', centre_regional: 'Bangui' },
    'Comores': { indicatif: '+269', centre: 'UC', centre_regional: 'Moroni' },
    'Congo': { indicatif: '+242', centre: 'UC', centre_regional: 'Brazzaville' },
    'Côte d\'Ivoire': { indicatif: '+225', centre: 'UB', centre_regional: 'Abidjan' },
    'Djibouti': { indicatif: '+253', centre: 'UC', centre_regional: 'Djibouti' },
    'Égypte': { indicatif: '+20', centre: 'UM', centre_regional: 'Le Caire' },
    'Érythrée': { indicatif: '+291', centre: 'UC', centre_regional: 'Asmara' },
    'Eswatini': { indicatif: '+268', centre: 'UC', centre_regional: 'Mbabané' },
    'Éthiopie': { indicatif: '+251', centre: 'UC', centre_regional: 'Addis-Abeba' },
    'Gabon': { indicatif: '+241', centre: 'UC', centre_regional: 'Libreville' },
    'Gambie': { indicatif: '+220', centre: 'UB', centre_regional: 'Banjul' },
    'Ghana': { indicatif: '+233', centre: 'UB', centre_regional: 'Accra' },
    'Guinée': { indicatif: '+224', centre: 'UB', centre_regional: 'Conakry' },
    'Guinée-Bissau': { indicatif: '+245', centre: 'UB', centre_regional: 'Bissau' },
    'Guinée équatoriale': { indicatif: '+240', centre: 'UC', centre_regional: 'Malabo' },
    'Kenya': { indicatif: '+254', centre: 'UC', centre_regional: 'Nairobi' },
    'Lesotho': { indicatif: '+266', centre: 'UC', centre_regional: 'Maseru' },
    'Libéria': { indicatif: '+231', centre: 'UB', centre_regional: 'Monrovia' },
    'Libye': { indicatif: '+218', centre: 'UM', centre_regional: 'Tripoli' },
    'Madagascar': { indicatif: '+261', centre: 'UC', centre_regional: 'Antananarivo' },
    'Malawi': { indicatif: '+265', centre: 'UC', centre_regional: 'Lilongwe' },
    'Mali': { indicatif: '+223', centre: 'UB', centre_regional: 'Bamako' },
    'Maroc': { indicatif: '+212', centre: 'UM', centre_regional: 'Rabat' },
    'Maurice': { indicatif: '+230', centre: 'UC', centre_regional: 'Port-Louis' },
    'Mauritanie': { indicatif: '+222', centre: 'UB', centre_regional: 'Nouakchott' },
    'Mozambique': { indicatif: '+258', centre: 'UC', centre_regional: 'Maputo' },
    'Namibie': { indicatif: '+264', centre: 'UC', centre_regional: 'Windhoek' },
    'Niger': { indicatif: '+227', centre: 'UB', centre_regional: 'Niamey' },
    'Nigéria': { indicatif: '+234', centre: 'UB', centre_regional: 'Abuja' },
    'Ouganda': { indicatif: '+256', centre: 'UC', centre_regional: 'Kampala' },
    'République démocratique du Congo': { indicatif: '+243', centre: 'UC', centre_regional: 'Kinshasa' },
    'Rwanda': { indicatif: '+250', centre: 'UC', centre_regional: 'Kigali' },
    'Sao Tomé-et-Principe': { indicatif: '+239', centre: 'UC', centre_regional: 'São Tomé' },
    'Sénégal': { indicatif: '+221', centre: 'UB', centre_regional: 'Dakar' },
    'Seychelles': { indicatif: '+248', centre: 'UI', centre_regional: 'Victoria' },
    'Sierra Leone': { indicatif: '+232', centre: 'UB', centre_regional: 'Freetown' },
    'Somalie': { indicatif: '+252', centre: 'UC', centre_regional: 'Mogadiscio' },
    'Soudan': { indicatif: '+249', centre: 'UC', centre_regional: 'Khartoum' },
    'Soudan du Sud': { indicatif: '+211', centre: 'UC', centre_regional: 'Juba' },
    'Tanzanie': { indicatif: '+255', centre: 'UC', centre_regional: 'Dodoma' },
    'Tchad': { indicatif: '+235', centre: 'UC', centre_regional: 'N\'Djaména' },
    'Togo': { indicatif: '+228', centre: 'UB', centre_regional: 'Lomé' },
    'Tunisie': { indicatif: '+216', centre: 'UM', centre_regional: 'Tunis' },
    'Zambie': { indicatif: '+260', centre: 'UC', centre_regional: 'Lusaka' },
    'Zimbabwe': { indicatif: '+263', centre: 'UC', centre_regional: 'Harare' },

    // ===================== AMÉRIQUES =====================
    'Antigua-et-Barbuda': { indicatif: '+1268', centre: 'UA', centre_regional: 'Saint John\'s' },
    'Argentine': { indicatif: '+54', centre: 'UA', centre_regional: 'Buenos Aires' },
    'Bahamas': { indicatif: '+1242', centre: 'UA', centre_regional: 'Nassau' },
    'Barbade': { indicatif: '+1246', centre: 'UA', centre_regional: 'Bridgetown' },
    'Belize': { indicatif: '+501', centre: 'UA', centre_regional: 'Belmopan' },
    'Bolivie': { indicatif: '+591', centre: 'UA', centre_regional: 'La Paz' },
    'Brésil': { indicatif: '+55', centre: 'UA', centre_regional: 'Brasilia' },
    'Canada': { indicatif: '+1', centre: 'UA', centre_regional: 'Ottawa' },
    'Chili': { indicatif: '+56', centre: 'UA', centre_regional: 'Santiago' },
    'Colombie': { indicatif: '+57', centre: 'UA', centre_regional: 'Bogota' },
    'Costa Rica': { indicatif: '+506', centre: 'UA', centre_regional: 'San José' },
    'Cuba': { indicatif: '+53', centre: 'UA', centre_regional: 'La Havane' },
    'Dominique': { indicatif: '+1767', centre: 'UA', centre_regional: 'Roseau' },
    'Équateur': { indicatif: '+593', centre: 'UA', centre_regional: 'Quito' },
    'États-Unis': { indicatif: '+1', centre: 'UA', centre_regional: 'Washington, D.C.' },
    'Grenade': { indicatif: '+1473', centre: 'UA', centre_regional: 'Saint-Georges' },
    'Guatemala': { indicatif: '+502', centre: 'UA', centre_regional: 'Guatemala' },
    'Guyana': { indicatif: '+592', centre: 'UA', centre_regional: 'Georgetown' },
    'Haïti': { indicatif: '+509', centre: 'UA', centre_regional: 'Port-au-Prince' },
    'Honduras': { indicatif: '+504', centre: 'UA', centre_regional: 'Tegucigalpa' },
    'Jamaïque': { indicatif: '+1876', centre: 'UA', centre_regional: 'Kingston' },
    'Mexique': { indicatif: '+52', centre: 'UA', centre_regional: 'Mexico' },
    'Nicaragua': { indicatif: '+505', centre: 'UA', centre_regional: 'Managua' },
    'Panama': { indicatif: '+507', centre: 'UA', centre_regional: 'Panama' },
    'Paraguay': { indicatif: '+595', centre: 'UA', centre_regional: 'Asunción' },
    'Pérou': { indicatif: '+51', centre: 'UA', centre_regional: 'Lima' },
    'République dominicaine': { indicatif: '+1809', centre: 'UA', centre_regional: 'Saint-Domingue' },
    'Saint-Christophe-et-Niévès': { indicatif: '+1869', centre: 'UA', centre_regional: 'Basseterre' },
    'Sainte-Lucie': { indicatif: '+1758', centre: 'UA', centre_regional: 'Castries' },
    'Saint-Vincent-et-les-Grenadines': { indicatif: '+1784', centre: 'UA', centre_regional: 'Kingstown' },
    'Salvador': { indicatif: '+503', centre: 'UA', centre_regional: 'San Salvador' },
    'Suriname': { indicatif: '+597', centre: 'UA', centre_regional: 'Paramaribo' },
    'Trinité-et-Tobago': { indicatif: '+1868', centre: 'UA', centre_regional: 'Port-d\'Espagne' },
    'Uruguay': { indicatif: '+598', centre: 'UA', centre_regional: 'Montevideo' },
    'Venezuela': { indicatif: '+58', centre: 'UA', centre_regional: 'Caracas' },

    // ===================== ASIE =====================
    'Afghanistan': { indicatif: '+93', centre: 'UI', centre_regional: 'Kaboul' },
    'Arabie saoudite': { indicatif: '+966', centre: 'UM', centre_regional: 'Riyad' },
    'Arménie': { indicatif: '+374', centre: 'UI', centre_regional: 'Erevan' },
    'Azerbaïdjan': { indicatif: '+994', centre: 'UI', centre_regional: 'Bakou' },
    'Bahreïn': { indicatif: '+973', centre: 'UM', centre_regional: 'Manama' },
    'Bangladesh': { indicatif: '+880', centre: 'UI', centre_regional: 'Dacca' },
    'Bhoutan': { indicatif: '+975', centre: 'UI', centre_regional: 'Thimphou' },
    'Birmanie': { indicatif: '+95', centre: 'UI', centre_regional: 'Naypyidaw' },
    'Brunei': { indicatif: '+673', centre: 'UI', centre_regional: 'Bandar Seri Begawan' },
    'Cambodge': { indicatif: '+855', centre: 'UI', centre_regional: 'Phnom Penh' },
    'Chine': { indicatif: '+86', centre: 'UI', centre_regional: 'Pékin' },
    'Corée du Nord': { indicatif: '+850', centre: 'UI', centre_regional: 'Pyongyang' },
    'Corée du Sud': { indicatif: '+82', centre: 'UI', centre_regional: 'Séoul' },
    'Émirats arabes unis': { indicatif: '+971', centre: 'UM', centre_regional: 'Abou Dabi' },
    'Géorgie': { indicatif: '+995', centre: 'UI', centre_regional: 'Tbilissi' },
    'Inde': { indicatif: '+91', centre: 'UI', centre_regional: 'New Delhi' },
    'Indonésie': { indicatif: '+62', centre: 'UI', centre_regional: 'Jakarta' },
    'Irak': { indicatif: '+964', centre: 'UM', centre_regional: 'Bagdad' },
    'Iran': { indicatif: '+98', centre: 'UM', centre_regional: 'Téhéran' },
    'Israël': { indicatif: '+972', centre: 'UM', centre_regional: 'Jérusalem' },
    'Japon': { indicatif: '+81', centre: 'UI', centre_regional: 'Tokyo' },
    'Jordanie': { indicatif: '+962', centre: 'UM', centre_regional: 'Amman' },
    'Kazakhstan': { indicatif: '+7', centre: 'UI', centre_regional: 'Astana' },
    'Kirghizistan': { indicatif: '+996', centre: 'UI', centre_regional: 'Bichkek' },
    'Koweït': { indicatif: '+965', centre: 'UM', centre_regional: 'Koweït' },
    'Laos': { indicatif: '+856', centre: 'UI', centre_regional: 'Vientiane' },
    'Liban': { indicatif: '+961', centre: 'UM', centre_regional: 'Beyrouth' },
    'Malaisie': { indicatif: '+60', centre: 'UI', centre_regional: 'Kuala Lumpur' },
    'Maldives': { indicatif: '+960', centre: 'UI', centre_regional: 'Malé' },
    'Mongolie': { indicatif: '+976', centre: 'UI', centre_regional: 'Oulan-Bator' },
    'Népal': { indicatif: '+977', centre: 'UI', centre_regional: 'Katmandou' },
    'Oman': { indicatif: '+968', centre: 'UM', centre_regional: 'Mascate' },
    'Ouzbékistan': { indicatif: '+998', centre: 'UI', centre_regional: 'Tachkent' },
    'Pakistan': { indicatif: '+92', centre: 'UI', centre_regional: 'Islamabad' },
    'Palestine': { indicatif: '+970', centre: 'UM', centre_regional: 'Ramallah' },
    'Philippines': { indicatif: '+63', centre: 'UI', centre_regional: 'Manille' },
    'Qatar': { indicatif: '+974', centre: 'UM', centre_regional: 'Doha' },
    'Singapour': { indicatif: '+65', centre: 'UI', centre_regional: 'Singapour' },
    'Sri Lanka': { indicatif: '+94', centre: 'UI', centre_regional: 'Sri Jayawardenapura Kotte' },
    'Syrie': { indicatif: '+963', centre: 'UM', centre_regional: 'Damas' },
    'Tadjikistan': { indicatif: '+992', centre: 'UI', centre_regional: 'Douchanbé' },
    'Taïwan': { indicatif: '+886', centre: 'UI', centre_regional: 'Taipei' },
    'Thaïlande': { indicatif: '+66', centre: 'UI', centre_regional: 'Bangkok' },
    'Timor oriental': { indicatif: '+670', centre: 'UI', centre_regional: 'Dili' },
    'Turkménistan': { indicatif: '+993', centre: 'UI', centre_regional: 'Achgabat' },
    'Turquie': { indicatif: '+90', centre: 'UM', centre_regional: 'Ankara' },
    'Viêt Nam': { indicatif: '+84', centre: 'UI', centre_regional: 'Hanoï' },
    'Yémen': { indicatif: '+967', centre: 'UM', centre_regional: 'Sanaa' },

    // ===================== EUROPE =====================
    'Albanie': { indicatif: '+355', centre: 'UE', centre_regional: 'Tirana' },
    'Allemagne': { indicatif: '+49', centre: 'UE', centre_regional: 'Berlin' },
    'Andorre': { indicatif: '+376', centre: 'UE', centre_regional: 'Andorre-la-Vieille' },
    'Autriche': { indicatif: '+43', centre: 'UE', centre_regional: 'Vienne' },
    'Belgique': { indicatif: '+32', centre: 'UE', centre_regional: 'Bruxelles' },
    'Biélorussie': { indicatif: '+375', centre: 'UE', centre_regional: 'Minsk' },
    'Bosnie-Herzégovine': { indicatif: '+387', centre: 'UE', centre_regional: 'Sarajevo' },
    'Bulgarie': { indicatif: '+359', centre: 'UE', centre_regional: 'Sofia' },
    'Croatie': { indicatif: '+385', centre: 'UE', centre_regional: 'Zagreb' },
    'Danemark': { indicatif: '+45', centre: 'UE', centre_regional: 'Copenhague' },
    'Espagne': { indicatif: '+34', centre: 'UE', centre_regional: 'Madrid' },
    'Estonie': { indicatif: '+372', centre: 'UE', centre_regional: 'Tallinn' },
    'Finlande': { indicatif: '+358', centre: 'UE', centre_regional: 'Helsinki' },
    'France': { indicatif: '+33', centre: 'UE', centre_regional: 'Paris' },
    'Grèce': { indicatif: '+30', centre: 'UE', centre_regional: 'Athènes' },
    'Hongrie': { indicatif: '+36', centre: 'UE', centre_regional: 'Budapest' },
    'Irlande': { indicatif: '+353', centre: 'UE', centre_regional: 'Dublin' },
    'Islande': { indicatif: '+354', centre: 'UE', centre_regional: 'Reykjavik' },
    'Italie': { indicatif: '+39', centre: 'UE', centre_regional: 'Rome' },
    'Kosovo': { indicatif: '+383', centre: 'UE', centre_regional: 'Pristina' },
    'Lettonie': { indicatif: '+371', centre: 'UE', centre_regional: 'Riga' },
    'Liechtenstein': { indicatif: '+423', centre: 'UE', centre_regional: 'Vaduz' },
    'Lituanie': { indicatif: '+370', centre: 'UE', centre_regional: 'Vilnius' },
    'Luxembourg': { indicatif: '+352', centre: 'UE', centre_regional: 'Luxembourg' },
    'Macédoine du Nord': { indicatif: '+389', centre: 'UE', centre_regional: 'Skopje' },
    'Malte': { indicatif: '+356', centre: 'UE', centre_regional: 'La Valette' },
    'Moldavie': { indicatif: '+373', centre: 'UE', centre_regional: 'Chișinău' },
    'Monaco': { indicatif: '+377', centre: 'UE', centre_regional: 'Monaco' },
    'Monténégro': { indicatif: '+382', centre: 'UE', centre_regional: 'Podgorica' },
    'Norvège': { indicatif: '+47', centre: 'UE', centre_regional: 'Oslo' },
    'Pays-Bas': { indicatif: '+31', centre: 'UE', centre_regional: 'Amsterdam' },
    'Pologne': { indicatif: '+48', centre: 'UE', centre_regional: 'Varsovie' },
    'Portugal': { indicatif: '+351', centre: 'UE', centre_regional: 'Lisbonne' },
    'République tchèque': { indicatif: '+420', centre: 'UE', centre_regional: 'Prague' },
    'Roumanie': { indicatif: '+40', centre: 'UE', centre_regional: 'Bucarest' },
    'Royaume-Uni': { indicatif: '+44', centre: 'UE', centre_regional: 'Londres' },
    'Russie': { indicatif: '+7', centre: 'UE', centre_regional: 'Moscou' },
    'Saint-Marin': { indicatif: '+378', centre: 'UE', centre_regional: 'Saint-Marin' },
    'Serbie': { indicatif: '+381', centre: 'UE', centre_regional: 'Belgrade' },
    'Slovaquie': { indicatif: '+421', centre: 'UE', centre_regional: 'Bratislava' },
    'Slovénie': { indicatif: '+386', centre: 'UE', centre_regional: 'Ljubljana' },
    'Suède': { indicatif: '+46', centre: 'UE', centre_regional: 'Stockholm' },
    'Suisse': { indicatif: '+41', centre: 'UE', centre_regional: 'Berne' },
    'Ukraine': { indicatif: '+380', centre: 'UE', centre_regional: 'Kiev' },
    'Vatican': { indicatif: '+379', centre: 'UE', centre_regional: 'Vatican' },

    // ===================== OCÉANIE =====================
    'Australie': { indicatif: '+61', centre: 'UI', centre_regional: 'Canberra' },
    'Fidji': { indicatif: '+679', centre: 'UI', centre_regional: 'Suva' },
    'Îles Marshall': { indicatif: '+692', centre: 'UI', centre_regional: 'Majuro' },
    'Îles Salomon': { indicatif: '+677', centre: 'UI', centre_regional: 'Honiara' },
    'Kiribati': { indicatif: '+686', centre: 'UI', centre_regional: 'Tarawa-Sud' },
    'Micronésie': { indicatif: '+691', centre: 'UI', centre_regional: 'Palikir' },
    'Nauru': { indicatif: '+674', centre: 'UI', centre_regional: 'Yaren' },
    'Nouvelle-Zélande': { indicatif: '+64', centre: 'UI', centre_regional: 'Wellington' },
    'Palaos': { indicatif: '+680', centre: 'UI', centre_regional: 'Ngerulmud' },
    'Papouasie-Nouvelle-Guinée': { indicatif: '+675', centre: 'UI', centre_regional: 'Port Moresby' },
    'Samoa': { indicatif: '+685', centre: 'UI', centre_regional: 'Apia' },
    'Tonga': { indicatif: '+676', centre: 'UI', centre_regional: 'Nuku\'alofa' },
    'Tuvalu': { indicatif: '+688', centre: 'UI', centre_regional: 'Funafuti' },
    'Vanuatu': { indicatif: '+678', centre: 'UI', centre_regional: 'Port-Vila' }
};
document.addEventListener('DOMContentLoaded', function() {
    const paysSelect = document.getElementById('pays');
    const indicatifInput = document.getElementById('indicatif');
    const centreInput = document.getElementById('centre');
    const centreSeminaireInput = document.getElementById('centre_seminaire');
    const prefixContact = document.getElementById('prefix-contact');
    const prefixContactConfirm = document.getElementById('prefix-contact-confirm');

    if (paysSelect) {
        // Initialiser avec l'ancienne valeur si elle existe
        const ancienPays = paysSelect.value;
        if (ancienPays && paysData[ancienPays]) {
            const { indicatif, centre, centre_regional } = paysData[ancienPays];
            updateIndicatifs(indicatif, centre, centre_regional);
        }

        paysSelect.addEventListener('change', function() {
            const paysSelectionne = this.value;

            if (paysData[paysSelectionne]) {
                const { indicatif, centre, centre_regional } = paysData[paysSelectionne];
                updateIndicatifs(indicatif, centre, centre_regional);
            } else {
                // Réinitialiser si pays non trouvé
                updateIndicatifs('', '', '');
            }
        });
    }

    function updateIndicatifs(indicatif, centre, centre_regional) {
        // Mettre à jour l'indicatif (input hidden)
        if (indicatifInput) {
            indicatifInput.value = indicatif;
        }

        // Mettre à jour le centre (input hidden)
        if (centreInput) {
            centreInput.value = centre;
        }

        // Mettre à jour le centre de séminaire (input hidden ou visible)
        if (centreSeminaireInput) {
            centreSeminaireInput.value = centre_regional;
        }

        // Mettre à jour les préfixes visuels des contacts
        if (prefixContact) {
            prefixContact.textContent = indicatif || '+';
        }
        if (prefixContactConfirm) {
            prefixContactConfirm.textContent = indicatif || '+';
        }
    }
});

// Fonction pour basculer l'affichage du mot de passe
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const eyeIcon = document.getElementById(`eye-${inputId}`);

    if (input.type === 'password') {
        input.type = 'text';
        eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`;
    } else {
        input.type = 'password';
        eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
    }
}
</script>
@endsection
