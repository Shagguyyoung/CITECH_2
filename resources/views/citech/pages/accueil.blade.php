    @extends('citech.layouts.app2')

@section('title', ($filiere->nom ?? 'Formation') )

@section('content')
    <!-- Section principale avec grille responsive -->
    <div class="mb-6 sm:mb-8 px-2 sm:px-4 lg:px-0">
        
        <!-- Layout Mobile/Tablet : Tout sur une ligne si possible -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-6">
            
            <!-- ===================== -->
            <!-- Colonne 1 : Espace Auditeurs -->
            <!-- ===================== -->
            <div class="w-full sm:col-span-2 lg:col-span-1 order-1">
                <!-- Formulaire de connexion -->
                <form action="{{ route('auditeur.login.submit') }}" method="POST" 
                      class="rounded-xl shadow-lg overflow-hidden h-full">
                    @csrf
                    
                    <div class="p-3 sm:p-4 lg:p-6 h-full flex flex-col">
                        <!-- Titre -->
                        <div class="mb-3 sm:mb-4 text-base sm:text-lg md:text-xl font-bold text-white text-center lg:text-left">
                            Espace Auditeurs
                        </div>
                        
                        <!-- Layout horizontal : Labels + Inputs + Bouton -->
                        <div class="block sm:flex-row sm:items-end gap-2 sm:gap-3 lg:gap-4 flex-grow">
                            
                            <!-- Colonne Identifiant -->
                            <div class="flex-1 min-w-0">
                                <label for="matricule" class="block text-white text-xs sm:text-sm font-semibold mb-1.5 sm:mb-2">
                                    Identifiant
                                </label>
                                <input type="text" 
                                       name="matricule" 
                                       id="matricule" 
                                       value="{{ old('matricule') }}"
                                       placeholder="Votre identifiant"
                                       class="w-full px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm lg:text-base rounded-md border-2 border-white bg-white/90 focus:outline-none focus:ring-2 focus:ring-white focus:bg-white transition-all"
                                       required>
                            </div>
                            
                            <!-- Colonne Mot de passe -->
                            <div class="flex-1 min-w-0">
                                <label for="password_login" class="block text-white text-xs sm:text-sm font-semibold mb-1.5 sm:mb-2">
                                    Mot de passe
                                </label>
                                <input type="password" 
                                       name="mot_de_passe" 
                                       id="password_login" 
                                       placeholder="••••••••"
                                       class="w-full px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm lg:text-base rounded-md border-2 border-white bg-white/90 focus:outline-none focus:ring-2 focus:ring-white focus:bg-white transition-all"
                                       required>
                            </div>
                            
                            <!-- Bouton de connexion -->
                            <div class="flex justify-center items-center mt-2 self-center sm:self-end">
                                <button type="submit" 
                                        class="group relative block mx-auto sm:mx-0">
                                    <img class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 transition-transform duration-300 group-hover:scale-110" 
                                         src="{{ asset('assets/upload/img/button-1.png') }}" 
                                         alt="Connexion">
                                </button>
                            </div>
                        </div>
                        
                        <!-- Message d'erreur -->
                        @error('error')
                            <div class="text-red-600 text-xs sm:text-sm bg-red-100 px-3 py-2 rounded-md mt-3">
                                {{ $message }}
                            </div>
                        @enderror
                        
                        <!-- Mot de passe oublié -->
                        <div class="text-white text-xs sm:text-sm mt-3 sm:mt-4">
                            <p class="text-center">
                                Mot de passe oublié? 
                                <a href="{{ route('reset') }}" class="underline hover:text-gray-300 transition-colors duration-300">
                                    Cliquez ici
                                </a>
                            </p>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ===================== -->
            <!-- Colonne 2: Média -->
            <!-- ===================== -->
            @isset($filiere)
                @php
                    $imagesParFiliere = [
                        'COMPLEXITE' => asset('assets/upload/img/complexe.jpeg'),
                        'LOGISTIQUE' => asset('assets/upload/img/logistique.jpeg'),
                        'FINANCE'    => asset('assets/upload/img/finance.jpeg'),
                        'DATA'       => asset('assets/upload/img/banne234.jpg'),
                    ];
                    $nomFiliere = strtoupper($filiere->nom ?? '');
                @endphp

                <div class="overflow-hidden  shadow-lg order-2 sm:col-span-2 lg:col-span-1">
                    @if(array_key_exists($nomFiliere, $imagesParFiliere))
                        {{-- IMAGE --}}
                        <img
                            src="{{ $imagesParFiliere[$nomFiliere] }}"
                            alt="Filière {{ $nomFiliere }}"
                            class="hidden w-full h-[300px] sm:h-[250px] lg:h-full object-cover"
                        />
                    @else
                        {{-- VIDEO --}}
                        <div class="relative w-full h-[200px] sm:h-[250px] lg:h-full">
                            <iframe
                                class="absolute top-0 left-0 w-full h-full"
                                src="https://www.youtube.com/embed/AfluK5jiWSQ"
                                title="Vidéo de présentation"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                    @endif
                </div>
            @endisset

            <!-- ===================== -->
            <!-- Colonne 3: Boutons d'inscription -->
            <!-- ===================== -->
            <div class="space-y-2 sm:space-y-2.5 order-3 sm:col-span-2 lg:col-span-1">
                <!-- Bouton S'inscrire principal -->
                <a href="#"
                   class="block min-h-[45px] sm:min-h-[50px] lg:min-h-[60px] flex items-center justify-center text-black text-center font-bold 
                          rounded-xl hover:shadow-xl transform transition duration-300
                          hover:scale-[1.02] shadow-lg border-2 border-black bg-white">
                    <span class="text-sm sm:text-base lg:text-lg px-4 text-blue-950">S'inscrire</span>
                </a>

                @if($niveau === 'Master')
                    @php
                        $nomFiliere = strtolower($filiere->nom) === 'comportemental' ? 'PSA' : $filiere->nom;
                    @endphp

                    {{-- EME 1 --}}
                    @if($classeEme1)
                        @php $token1 = base_convert(crc32($classeEme1->id), 10, 36); @endphp
                        <a href="{{ route('inscription', $token1) }}"
                           class="block min-h-[45px] sm:min-h-[50px] lg:min-h-[60px] flex items-center justify-center bg-white text-[#2f3348]
                                  text-center  rounded-xl border-2 border-[#2f3348] transition-all duration-300 hover:scale-[1.02]">
                            <span class="px-3 sm:px-4 text-xs sm:text-sm lg:text-base">EME1 {{ $nomFiliere }}</span>
                        </a>
                    @endif

                    {{-- EME 2 --}}
                    @if($classesEme2)
                        @if($specialisations->isNotEmpty())
                            @foreach($specialisations as $specialisation)
                                @php 
                                    $classeEme2 = $classesEme2->get($specialisation->id);
                                @endphp

                                @if($classeEme2)
                                    @php $token2 = base_convert(crc32($classeEme2->id), 10, 36); @endphp
                                    <a href="{{ route('inscription', $token2) }}"
                                       class="block min-h-[55px] sm:min-h-[60px] lg:min-h-[70px] flex items-center justify-center bg-white text-[#2f3348] 
                                              text-center  rounded-xl border-2 border-[#2f3348]
                                               transition-all duration-300 hover:scale-[1.02]">
                                        <div class="px-3 sm:px-4 text-center w-full py-2">
                                            <div class="text-xs sm:text-sm lg:text-base leading-tight">EME2 {{ $nomFiliere }} spécialité</div>
                                            <div class="text-[13px] sm:text-xs lg:text-base font-bold  mt-1">{{ $specialisation->nom }}</div>
                                        </div>
                                    </a>
                                @endif
                            @endforeach
                        @else
                            @php $classeEme2 = $classesEme2->first(); @endphp
                            @if($classeEme2)
                                @php $token2 = base_convert(crc32($classeEme2->id), 10, 36); @endphp
                                <a href="{{ route('inscription', $token2) }}"
                                   class="block min-h-[45px] sm:min-h-[50px] lg:min-h-[60px] flex items-center justify-center bg-white text-[#2f3348] 
                                          text-center rounded-xl border-2 border-[#2f3348]
                                           transition-all duration-300 hover:scale-[1.02]">
                                    <span class="px-3 sm:px-4 text-xs sm:text-sm lg:text-base">EME2 {{ $nomFiliere }}</span>
                                </a>
                            @endif
                        @endif
                    @endif
                @endif

                {{-- Bachelor --}}
                @if($classeEbe)
                    @php $tokenBachelor = base_convert(crc32($classeEbe->id), 10, 36); @endphp
                    <a href="{{ route('inscription', $tokenBachelor) }}"
                       class="block min-h-[55px] sm:min-h-[60px] lg:min-h-[70px] flex items-center justify-center bg-white text-[#2f3348] 
                              text-center font-bold rounded-xl border-2 border-[#2f3348]
                               transition-all duration-300 hover:scale-[1.02]">
                        <div class="px-3 sm:px-4 text-center w-full py-2">
                            <div class="text-xs sm:text-sm lg:text-base leading-tight">{{ $classeEbe->nom }}</div>
                            <div class="text-[10px] sm:text-xs lg:text-sm font-normal opacity-90 mt-1">Executive Bachelor</div>
                        </div>
                    </a>
                @endif

                {{-- Doctorat --}}
                @if($classeEde)
    @php
        $tokenDoctorat = base_convert(crc32($classeEde->id), 10, 36);
    @endphp

    <a href="{{ route('verification') }}"
       class="block min-h-[45px] sm:min-h-[50px] lg:min-h-[60px] flex items-center justify-center bg-white text-[#2f3348]
              text-center font-bold rounded-xl border-2 border-[#2f3348]
              transition-all duration-300 hover:scale-[1.02]">
        <div class="px-3 sm:px-4 text-center w-full">
            <div class="text-xs sm:text-sm lg:text-base">
                {{ $nomFiliere }}
            </div>
        </div>
    </a>
@endif
            </div>
        </div>
    </div>

    <!-- Boutons de navigation -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 mb-6 px-2 sm:px-4 lg:px-0">
        <a href="{{ route('programme', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
           class="bg-gray-800 text-white text-center font-bold py-2.5 sm:py-3 px-2 sm:px-4 rounded-lg 
                  hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow text-xs sm:text-sm">
            Programme
        </a>
        <a href="{{ route('equipe', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
           class="bg-gray-800 text-white text-center font-bold py-2.5 sm:py-3 px-2 sm:px-4 rounded-lg 
                  hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow text-xs sm:text-sm">
            L'Équipe pédagogique
        </a>
        <a href="{{ route('conditions', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
           class="bg-gray-800 text-white text-center font-bold py-2.5 sm:py-3 px-2 sm:px-4 rounded-lg 
                  hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow text-xs sm:text-sm">
            Conditions
        </a>
        <a href="{{ route('modalites', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
           class="bg-gray-800 text-white text-center font-bold py-2.5 sm:py-3 px-2 sm:px-4 rounded-lg 
                  hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow text-xs sm:text-sm">
            Modalités
        </a>
    </div>

    <!-- Contenu spécifique à la filière -->
    <div class="border-2 sm:border-4 border-black p-4 sm:p-6 my-6 sm:my-8 bg-white shadow-lg rounded-lg mx-2 sm:mx-4 lg:mx-0">
        @isset($filiere)
            @php
                $includesParFiliere = [
                    'COMPORTEMENTAL' => 'citech.inc.accueil.accueilComport',
                    'COMPLEXITE'     => 'citech.inc.accueil.accueilComplex',
                    'LOGISTIQUE'     => 'citech.inc.accueil.accueilLog',
                    'FINANCE'        => 'citech.inc.accueil.accueilFin',
                    'DATA'           => 'citech.inc.accueil.accueilData',
                    'EDE'            => 'citech.inc.accueil.accueilEde',
                ];
                $nomFiliere = strtoupper($filiere->nom ?? '');
            @endphp

            @if(array_key_exists($nomFiliere, $includesParFiliere))
                @include($includesParFiliere[$nomFiliere])
            @else
                <div class="text-center py-8">
                    <p class="text-gray-600 italic text-sm sm:text-base">Contenu spécifique à la filière non disponible</p>
                </div>
            @endif
        @else
            @include('citech.inc.accueil.default')
        @endisset
    </div>

    <!-- Section classes avec dates et contact -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 sm:gap-6 items-start px-2 sm:px-4 lg:px-0">
        
        {{-- ================= COLONNE 1-3 : GRILLE DES CLASSES ================= --}}
        <div class="lg:col-span-3 space-y-3 sm:space-y-4">
            
        

            {{-- ===== EN-TÊTES ===== --}}
<div class=" grid grid-cols-3 gap-3 text-center font-bold">
    <div class="h-[50px] sm:h-[60px] flex items-center justify-center text-blue-950 font-bold 
              rounded-xl shadow-lg border-2 border-black bg-white text-[10px] sm:text-sm lg:text-base px-1">
        S'inscrire
    </div>
    <div class="h-[50px] sm:h-[60px] rounded-xl shadow-lg border-2 border-white
                flex items-center justify-center text-white bg-gradient-to-r from-[#f24c21] via-[#e63e1a] to-[#f24c21] text-[10px] sm:text-sm lg:text-base px-1 text-center">
        Prochaine rentrée
    </div>
    <div class="h-[50px] sm:h-[60px] rounded-xl shadow-lg border-2 border-white
                flex items-center justify-center text-white bg-gradient-to-r from-[#f24c21] via-[#e63e1a] to-[#f24c21] text-[10px] sm:text-sm lg:text-base px-1 text-center">
        Limite candidatures
    </div>
</div>

{{-- ===== LIGNES PAR CLASSE ===== --}}
@foreach($classesAffichees as $classe)
    @php
        $info = $infosPedagogiques->get($classe->id);
        $token = base_convert(crc32($classe->id), 10, 36);
        $nomFiliere = strtolower($filiere->nom) === 'comportemental' ? 'PSA' : $filiere->nom;
    @endphp

    <div class="grid grid-cols-3 gap-3 items-stretch">

        {{-- Bouton filière --}}
        <a href="{{ route('inscription', $token) }}"
           class="flex items-center justify-center bg-white text-[#2f3348] 
                  text-center font-normal rounded-xl border-2 border-[#2f3348]
                  transition-all p-2 sm:p-4 min-h-[70px] sm:min-h-[80px]">
            <div class="w-full break-words">
                @if($classe->niveau === 'Master')
                    @if($specialisations->isNotEmpty() && $classe->specialisation_id)
                        @php $specialisation = $specialisations->firstWhere('id', $classe->specialisation_id); @endphp
                        <div class="text-[10px] sm:text-sm lg:text-base leading-tight">EME{{ $classe->numero_classe }} {{ $nomFiliere }} Spécialité</div>
                        <div class="text-[10px] sm:text-xs lg:text-lg font-bold mt-1">{{ $specialisation->nom }}</div>
                    @else
                        <div class="text-[10px] sm:text-sm lg:text-base">EME{{ $classe->numero_classe }} {{ $nomFiliere }}</div>
                    @endif
                @elseif($classe->niveau === 'Bachelor')
                    <div class="text-[10px] sm:text-sm lg:text-base">{{ $classe->nom }}</div>
                    <div class="text-[10px] sm:text-xs lg:text-sm mt-1">Executive Bachelor</div>
                @elseif($classe->niveau === 'Doctorat')
                    <div class="text-[10px] sm:text-sm lg:text-base">{{ $nomFiliere }}</div>
                @else
                    <div class="text-[10px] sm:text-sm lg:text-base">{{ $nomFiliere }}</div>
                @endif
            </div>
        </a>

        {{-- Date rentrée --}}
        <div class="min-h-[70px] sm:min-h-[80px] flex items-center justify-center rounded-xl shadow-lg p-2 sm:p-4 border-2 border-white
                    text-center text-white
                    {{ $info && $info->rentree_pedagogique
                        ? 'bg-gradient-to-r from-[#f24c21] via-[#e63e1a] to-[#f24c21]'
                        : 'bg-gradient-to-r from-gray-400 via-gray-500 to-gray-400' }}">
            <p class="text-[10px] sm:text-sm font-medium">
                {{ $info && $info->rentree_pedagogique
                    ? \Carbon\Carbon::parse($info->rentree_pedagogique)->locale('fr')->translatedFormat('d F Y')
                    : 'Dates à venir' }}
            </p>
        </div>

        {{-- Date limite --}}
        <div class="min-h-[70px] sm:min-h-[80px] flex items-center justify-center rounded-xl shadow-lg p-2 sm:p-4 border-2 border-white
                    text-center text-white
                    {{ $info && $info->limite_candidature
                        ? 'bg-gradient-to-r from-[#f24c21] via-[#e63e1a] to-[#f24c21]'
                        : 'bg-gradient-to-r from-gray-400 via-gray-500 to-gray-400' }}">
            <p class="text-[10px] sm:text-sm font-medium">
                {{ $info && $info->limite_candidature
                    ? \Carbon\Carbon::parse($info->limite_candidature)->locale('fr')->translatedFormat('d F Y')
                    : 'Dates à venir' }}
            </p>
        </div>

    </div>
@endforeach
        </div>

        {{-- ================= COLONNE 4 : CONTACT ================= --}}
        <div class="bg-gradient-to-br from-[#f24c21] via-[#e63e1a] to-[#f24c21]
                    rounded-2xl shadow-2xl p-6 sm:p-8  
                    text-white flex flex-col items-center justify-center space-y-6 sm:space-y-8
                    min-h-[300px] lg:min-h-[400px]">
            <h3 class="text-lg sm:text-xl font-bold text-center">Nous contacter</h3>

            <svg class="w-16 h-16 sm:w-20 sm:h-20 lg:w-24 lg:h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8.111 16.803a4.5 4.5 0 017.778 0M5.053 13.318a9 9 0 0113.894 0M2.5 9.5a13 13 0 0119 0M12 20h.01"/>
            </svg>

            <div class="flex gap-4 sm:gap-6">
                <a href="https://www.facebook.com/ismparisfrance" target="_blank" rel="noopener"
                   class="bg-white/20 hover:bg-white/40 p-3 sm:p-4 rounded-full transition-all duration-300 transform hover:scale-110">
                    <img src="{{ asset('assets/upload/img/facebook.png') }}" 
                         class="w-8 h-8 sm:w-10 sm:h-10" 
                         alt="Facebook">
                </a>
                <a href="https://www.linkedin.com/company/ism-paris-executive-education" target="_blank" rel="noopener"
                   class="bg-white/20 hover:bg-white/40 p-3 sm:p-4 rounded-full transition-all duration-300 transform hover:scale-110">
                    <img src="{{ asset('assets/upload/img/linkedin.png') }}" 
                         class="w-8 h-8 sm:w-10 sm:h-10" 
                         alt="LinkedIn">
                </a>
            </div>
        </div>
    </div>

    <!-- Bouton Retour -->
    <div class="mt-6 sm:mt-8 text-center px-2 sm:px-4 lg:px-0">
        <a href="{{ url()->previous() }}"
           class="inline-block px-4 sm:px-6 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 
                  text-gray-800 rounded-lg font-semibold transition-all duration-300 
                  text-sm sm:text-base transform hover:scale-105">
            ← Retour
        </a>
    </div>
@endsection