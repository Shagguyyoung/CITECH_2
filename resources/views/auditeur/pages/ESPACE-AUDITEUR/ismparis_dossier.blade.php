@extends('auditeur.layouts.app')

@section('title', 'Dossier d\'Inscription')

@section('content')

<div class="min-h-screen bg-gray-50">

    {{-- EN-TÊTE AVEC GRADIENT --}}
    <div class="bg-[#f24c21] shadow-md p-4">
        @php
            $user = session('auditeur');

            if (!$user) {
                $ecoleNom = 'CITECH';
                $ecoleLogo = asset('assets/upload/img/logo-1.jpeg');
            } else {
                $auditeur = \App\Models\Auditeur::with([
                    'classes.filiere.ecole'
                ])->find($user->id_auditeur ?? $user->id);

                $ecoleNom = 'CITECH';
                $ecoleLogo = asset('assets/upload/img/logo-1.jpeg');

                if ($auditeur && $auditeur->classes && $auditeur->classes->isNotEmpty()) {
                    $classe = $auditeur->classes->first();

                    if ($classe->filiere && $classe->filiere->ecole) {
                        $ecole = $classe->filiere->ecole;
                        $ecoleNom = $ecole->nom ?? 'CITECH';

                        $image = \App\Models\Image::whereRaw('UPPER(related_type) = ?', ['ECOLE'])
                            ->where('related_id', $ecole->id)
                            ->first();

                        if ($image && $image->path) {
                            $ecoleLogo = asset($image->path);
                        }
                    }
                }
            }
        @endphp

        <div class="p-4">
            <div class="flex items-center justify-center space-x-4 md:space-x-6">
                <img src="{{ $ecoleLogo }}"
                     alt="{{ $ecoleNom }}"
                     class="w-12 h-12 md:w-16 md:h-16 rounded-lg p-1 shadow-md">

                <h1 class="text-lg md:text-2xl font-bold text-white text-center">
                    Dossier d'Inscription
                </h1>

                <img src="{{ $ecoleLogo }}"
                     alt="{{ $ecoleNom }}"
                     class="w-12 h-12 md:w-16 md:h-16 rounded-lg p-1 shadow-md">
            </div>
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 border border-gray-200">

            {{-- NAVIGATION CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <a href="{{ route('auditeur.dossier') }}"
                   class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl ring-2 ring-black ring-offset-2">
                    <div class="bg-black p-5">
                        <div class="flex items-center justify-between">
                            <h6 class="text-white font-bold text-sm md:text-base">ÉTAT CIVIL</h6>
                            <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('auditeur.dossier.2') }}"
                   class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                    <div class="bg-[#f24c21] p-5">
                        <div class="flex items-center justify-between">
                            <h6 class="text-white font-bold text-sm md:text-base">
                                PARCOURS<br>PROFESSIONNEL
                            </h6>
                            <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                <i class="fas fa-briefcase text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('auditeur.dossier.3') }}"
                   class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                    <div class="bg-[#f24c21] p-5">
                        <div class="flex items-center justify-between">
                            <h6 class="text-white font-bold text-sm md:text-base">
                                PARCOURS<br>UNIVERSITAIRE
                            </h6>
                            <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('auditeur.dossier.4') }}"
                   class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                    <div class="bg-[#f24c21] p-5">
                        <div class="flex items-center justify-between">
                            <h6 class="text-white font-bold text-sm md:text-base">RÉCAPITULATIF</h6>
                            <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                <i class="fas fa-clipboard-list text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Messages --}}
            @if(session('success'))
                <div class="bg-[#f24c21] border-l-4 border-gray-700 p-4 mb-6 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white mr-3 text-xl"></i>
                        <p class="text-white font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-[#f24c21] border-l-4 border-[#c13d1b] p-4 mb-6 rounded-lg">
                    <div class="flex items-center">
                         <i class="fas fa-exclamation-circle text-white mr-3 text-xl"></i>
                        <p class="text-white font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-[#f24c21]/10 border-l-4 border-[#f24c21] p-4 mb-6 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-[#f24c21] text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-[#f24c21]">
                                Veuillez corriger les erreurs suivantes :
                            </h3>
                            <div class="mt-2 text-sm text-gray-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li class="text-gray-800">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Formulaire Principal --}}
            <form action="{{ route('auditeur.dossier.save') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="dossierForm">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Colonne Gauche -->
                    <div class="space-y-8">
                        <!-- Photo Upload -->
                        <div class="w-full">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Photo d'identité*</label>
                            <div class="relative cursor-pointer border-2 border-dashed border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#f24c21] hover:bg-gray-50" id="photo-upload-container">
                                <div class="text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600 upload-text">Format JPEG, taille 35x45mm, maximum 1Mo</p>
                                    <p class="mt-1 text-xs text-gray-500">Dimensions: 35x45mm</p>
                                    <p class="mt-1 text-xs text-gray-500">Taille max: 1Mo</p>
                                </div>

                                <input type="file" name="photo" id="photo-upload" accept="image/*" data-max-size="1" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">

                                <img id="photo-preview" class="hidden absolute inset-0 w-full h-full object-contain bg-white rounded-lg p-2">

                                <button type="button" data-delete="photo" class="hidden absolute top-2 right-2 z-10 text-xs bg-white border border-gray-300 rounded px-3 py-1 hover:bg-[#f24c21] hover:text-white hover:border-[#f24c21] transition-colors duration-200">
                                    Supprimer
                                </button>
                            </div>

                            @if($user->photo ?? false)
                                <div class="mt-2 flex items-center justify-center gap-3">
                                    <a href="{{ asset('storage/' . $user->photo) }}" target="_blank" class="text-sm text-[#f24c21] hover:underline">
                                        <i class="fas fa-eye mr-1"></i> Voir la photo existante
                                    </a>
                                    <span class="text-gray-300">|</span>
                                    <button type="button" id="delete-photo-btn" class="text-sm text-red-500 hover:text-red-700 hover:underline">
                                        <i class="fas fa-trash mr-1"></i> Supprimer la photo
                                    </button>
                                </div>
                                <input type="hidden" name="delete_photo" id="delete_photo" value="0">
                            @endif

                            @error('photo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Informations de dossier -->
                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-xl p-4 border-2 border-[#f24c21]">
                                <label class="block text-sm font-semibold text-[#f24c21] mb-2">
                                    <i class="fas fa-hashtag mr-2"></i>Numéro de dossier
                                </label>
                                <div class="text-xl font-bold text-gray-800">{{ $user->Matricule ?? 'N/A' }}</div>
                            </div>

                            <!-- Type d'inscription -->
                            <div>
                                <label for="type_inscription" class="block text-sm font-semibold text-gray-700 mb-2">Accès*</label>
                                <select id="type_inscription" name="type_inscription" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                    <option value="">Sélectionnez un type</option>
                                    <option value="direct" {{ ($user->type_inscription ?? old('type_inscription')) == 'direct' ? 'selected' : '' }}>DIRECT</option>
                                    <option value="vap" {{ ($user->type_inscription ?? old('type_inscription')) == 'vap' ? 'selected' : '' }}>VAP</option>
                                </select>
                                @error('type_inscription')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Centre de séminaire -->
                            <div>
                                <label for="centre_seminaire" class="block text-sm font-semibold text-gray-700 mb-2">Centre de séminaire souhaité*</label>
                                <select id="centre_seminaire" name="centre_seminaire" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                    <option value="">Sélectionnez d'abord votre pays de résidence</option>
                                </select>
                                <input type="hidden" id="centre" name="centre" value="{{ $user->centre ?? '' }}">
                                <p class="text-xs text-gray-500 mt-1">Vous pouvez modifier le centre de séminaire manuellement après avoir sélectionné votre pays</p>
                                @error('centre_seminaire')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Colonne Droite -->
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Genre -->
                            <div>
                                <label for="genre" class="block text-sm font-semibold text-gray-700 mb-2">Genre*</label>
                                <select id="genre" name="genre" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                    <option value="">Sélectionnez...</option>
                                    <option value="M" {{ ($user->genre ?? old('genre')) == 'M' ? 'selected' : '' }}>Monsieur</option>
                                    <option value="F" {{ ($user->genre ?? old('genre')) == 'F' ? 'selected' : '' }}>Madame</option>
                                </select>
                                @error('genre')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pays de résidence -->
                            <div>
                                <label for="pays_residence" class="block text-sm font-semibold text-gray-700 mb-2">Pays de résidence*</label>
                                <select id="pays_residence" name="pays_residence" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                    <option value="">Sélectionnez votre pays</option>
                                </select>
                                @error('pays_residence')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Ville de naissance -->
                            <div>
                                <label for="ville_naissance" class="block text-sm font-semibold text-gray-700 mb-2">Ville de naissance*</label>
                                <input type="text" id="ville_naissance" name="ville_naissance" value="{{ $user->ville_naissance ?? old('ville_naissance') }}" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="Ville de naissance">
                                @error('ville_naissance')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Code indicatif -->
                            <div>
                                <label for="code_indicatif" class="block text-sm font-semibold text-gray-700 mb-2">Indicatif téléphonique*</label>
                                <select id="code_indicatif" name="code_indicatif" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                    <option value="">Sélectionnez votre pays de résidence d'abord</option>
                                </select>
                                @error('code_indicatif')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pays de naissance -->
                            <div>
                                <label for="pays_naissance" class="block text-sm font-semibold text-gray-700 mb-2">Pays de naissance*</label>
                                <select id="pays_naissance" name="pays_naissance" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                    <option value="">Sélectionnez votre pays</option>
                                </select>
                                @error('pays_naissance')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Date de naissance -->
                            <div>
                                <label for="date_naissance" class="block text-sm font-semibold text-gray-700 mb-2">Date de naissance*</label>
                                <input type="date" id="date_naissance" name="date_naissance" value="{{ $user->date_naissance ?? old('date_naissance') }}" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                @error('date_naissance')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nom -->
                            <div>
                                <label for="nom" class="block text-sm font-semibold text-gray-700 mb-2">Nom*</label>
                                <input type="text" id="nom" name="nom" value="{{ $user->nom ?? old('nom') }}" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="Votre nom">
                                @error('nom')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Prénoms -->
                            <div>
                                <label for="prenom" class="block text-sm font-semibold text-gray-700 mb-2">Prénoms*</label>
                                <input type="text" id="prenom" name="prenom" value="{{ $user->prenoms ?? old('prenom') }}" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="Vos prénoms">
                                @error('prenom')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Coordonnées -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="ville_residence" class="block text-sm font-semibold text-gray-700 mb-2">Ville de résidence*</label>
                                <input type="text" id="ville_residence" name="ville_residence" value="{{ $user->ville_residence ?? old('ville_residence') }}" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="Ville de résidence">
                                @error('ville_residence')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email*</label>
                                <input type="email" id="email" name="email" value="{{ $user->mail ?? old('email') }}" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="votre@email.com">
                                @error('email')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="telephone" class="block text-sm font-semibold text-gray-700 mb-2">Téléphone (Format: 0701234567)*</label>
                                <input type="text" name="telephone" id="telephone" value="{{ $user->contact_tel ?? old('telephone') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="Numéro de téléphone" required>
                                @error('telephone')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nationalite" class="block text-sm font-semibold text-gray-700 mb-2">Nationalité*</label>
                                <select id="nationalite" name="nationalite" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                    <option value="">Sélectionnez...</option>
                                </select>
                                @error('nationalite')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="adresse" class="block text-sm font-semibold text-gray-700 mb-2">Adresse complète*</label>
                                <textarea id="adresse" name="adresse" required rows="2" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="Votre adresse complète">{{ $user->adresse ?? old('adresse') }}</textarea>
                                @error('adresse')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">WhatsApp*</label>
                                <div class="flex gap-2">
                                    <select id="indicatif_whatsapp" name="indicatif_whatsapp" class="w-32 px-3 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
                                        <option value="">...</option>
                                    </select>
                                    <input type="text" name="whatsapp" value="{{ $user->numero_whatsapp ?? old('whatsapp') }}" class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all" placeholder="Numéro WhatsApp" required>
                                </div>
                                @error('whatsapp')
                                    <p class="mt-1 text-sm text-[#f24c21]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6">
                    <!-- Extrait de naissance -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Extrait de naissance* (PDF ou image, max 2Mo)
                        </label>
                        <div class="relative cursor-pointer border-2 border-dashed border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#f24c21] hover:bg-gray-50" id="extrait-upload-container">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="mt-2 text-sm text-gray-600 upload-text">Cliquez pour télécharger le fichier</p>
                                <p class="mt-1 text-xs text-gray-500">Taille max: 2Mo</p>
                            </div>

                            <input type="file" name="extrait_naissance" id="extrait-upload" accept=".pdf,.jpg,.jpeg,.png" data-max-size="2" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">

                            <img id="extrait-preview" class="hidden absolute inset-0 w-full h-full object-contain bg-white rounded-lg p-2">

                            <button type="button" data-delete="extrait" class="hidden absolute top-2 right-2 z-10 text-xs bg-white border border-gray-300 rounded px-3 py-1 hover:bg-[#f24c21] hover:text-white hover:border-[#f24c21] transition-colors duration-200">
                                Supprimer
                            </button>
                        </div>

                        @if($user->extrait ?? false)
                            <div class="mt-2 flex items-center justify-center gap-3">
                                <a href="{{ asset('storage/' . $user->extrait) }}" target="_blank" class="text-sm text-[#f24c21] hover:underline">
                                    <i class="fas fa-file-pdf mr-1"></i> Voir l'extrait existant
                                </a>
                                <span class="text-gray-300">|</span>
                                <button type="button" id="delete-extrait-btn" class="text-sm text-red-500 hover:text-red-700 hover:underline">
                                    <i class="fas fa-trash mr-1"></i> Supprimer
                                </button>
                            </div>
                            <input type="hidden" name="delete_extrait" id="delete_extrait" value="0">
                        @endif

                        @error('extrait_naissance')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Carte d'identité -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Carte nationale d'identité* (PDF ou image, max 2Mo)
                        </label>
                        <div class="relative cursor-pointer border-2 border-dashed border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#f24c21] hover:bg-gray-50" id="carte-upload-container">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="mt-2 text-sm text-gray-600 upload-text">Cliquez pour télécharger le fichier</p>
                                <p class="mt-1 text-xs text-gray-500">Taille max: 2Mo</p>
                            </div>

                            <input type="file" name="carte_identite" id="carte-upload" accept=".pdf,.jpg,.jpeg,.png" data-max-size="2" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">

                            <img id="carte-preview" class="hidden absolute inset-0 w-full h-full object-contain bg-white rounded-lg p-2">

                            <button type="button" data-delete="carte" class="hidden absolute top-2 right-2 z-10 text-xs bg-white border border-gray-300 rounded px-3 py-1 hover:bg-[#f24c21] hover:text-white hover:border-[#f24c21] transition-colors duration-200">
                                Supprimer
                            </button>
                        </div>

                        @if($user->carte_nationalite ?? false)
                            <div class="mt-2 flex items-center justify-center gap-3">
                                <a href="{{ asset('storage/' . $user->carte_nationalite) }}" target="_blank" class="text-sm text-[#f24c21] hover:underline">
                                    <i class="fas fa-id-card mr-1"></i> Voir la carte existante
                                </a>
                                <span class="text-gray-300">|</span>
                                <button type="button" id="delete-carte-btn" class="text-sm text-red-500 hover:text-red-700 hover:underline">
                                    <i class="fas fa-trash mr-1"></i> Supprimer
                                </button>
                            </div>
                            <input type="hidden" name="delete_carte" id="delete_carte" value="0">
                        @endif

                        @error('carte_identite')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Boutons de soumission -->
                <div class="pt-8 space-y-6">
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <button type="submit" class="w-full md:w-2/3 mx-auto block bg-[#f24c21] hover:bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-[#f24c21] focus:ring-offset-2">
                            <i class="fas fa-save mr-2"></i>ENREGISTRER CETTE ÉTAPE
                        </button>

                        <div class="mt-4 text-center">
                            <p class="text-sm text-gray-600 flex items-center justify-center gap-2">
                                <i class="fas fa-info-circle text-[#f24c21]"></i>
                                Pour valider votre dossier, rendez-vous dans <strong class="text-[#f24c21]">RÉCAPITULATIF</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// ===================== DONNÉES COMPLÈTES DES PAYS =====================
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
    "Côte d'Ivoire": { indicatif: '+225', centre: 'UB', centre_regional: 'Abidjan' },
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
    'RDC': { indicatif: '+243', centre: 'UC', centre_regional: 'Kinshasa' },
    'Rwanda': { indicatif: '+250', centre: 'UC', centre_regional: 'Kigali' },
    'Sao Tomé-et-Principe': { indicatif: '+239', centre: 'UC', centre_regional: 'São Tomé' },
    'Sénégal': { indicatif: '+221', centre: 'UB', centre_regional: 'Dakar' },
    'Seychelles': { indicatif: '+248', centre: 'UI', centre_regional: 'Victoria' },
    'Sierra Leone': { indicatif: '+232', centre: 'UB', centre_regional: 'Freetown' },
    'Somalie': { indicatif: '+252', centre: 'UC', centre_regional: 'Mogadiscio' },
    'Soudan': { indicatif: '+249', centre: 'UC', centre_regional: 'Khartoum' },
    'Soudan du Sud': { indicatif: '+211', centre: 'UC', centre_regional: 'Juba' },
    'Tanzanie': { indicatif: '+255', centre: 'UC', centre_regional: 'Dodoma' },
    'Tchad': { indicatif: '+235', centre: 'UC', centre_regional: "N'Djaména" },
    'Togo': { indicatif: '+228', centre: 'UB', centre_regional: 'Lomé' },
    'Tunisie': { indicatif: '+216', centre: 'UM', centre_regional: 'Tunis' },
    'Zambie': { indicatif: '+260', centre: 'UC', centre_regional: 'Lusaka' },
    'Zimbabwe': { indicatif: '+263', centre: 'UC', centre_regional: 'Harare' },

    // ===================== AMÉRIQUES =====================
    'Antigua-et-Barbuda': { indicatif: '+1268', centre: 'UA', centre_regional: "Saint John's" },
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
    'États-Unis': { indicatif: '+1', centre: 'UA', centre_regional: 'Washington' },
    'Grenade': { indicatif: '+1473', centre: 'UA', centre_regional: 'Saint-Georges' },
    'Guatemala': { indicatif: '+502', centre: 'UA', centre_regional: 'Guatémala' },
    'Guyana': { indicatif: '+592', centre: 'UA', centre_regional: 'Georgetown' },
    'Haïti': { indicatif: '+509', centre: 'UA', centre_regional: 'Port-au-Prince' },
    'Honduras': { indicatif: '+504', centre: 'UA', centre_regional: 'Tégucigalpa' },
    'Jamaïque': { indicatif: '+1876', centre: 'UA', centre_regional: 'Kingston' },
    'Mexique': { indicatif: '+52', centre: 'UA', centre_regional: 'Mexico' },
    'Nicaragua': { indicatif: '+505', centre: 'UA', centre_regional: 'Managua' },
    'Panama': { indicatif: '+507', centre: 'UA', centre_regional: 'Panama' },
    'Paraguay': { indicatif: '+595', centre: 'UA', centre_regional: 'Assomption (Asuncion)' },
    'Pérou': { indicatif: '+51', centre: 'UA', centre_regional: 'Lima' },
    'République dominicaine': { indicatif: '+1809', centre: 'UA', centre_regional: 'Saint-Domingue' },
    'Salvador': { indicatif: '+503', centre: 'UA', centre_regional: 'San Salvador' },
    'Suriname': { indicatif: '+597', centre: 'UA', centre_regional: 'Paramaribo' },
    'Trinité-et-Tobago': { indicatif: '+1868', centre: 'UA', centre_regional: "Port-d'Espagne" },
    'Uruguay': { indicatif: '+598', centre: 'UA', centre_regional: 'Montévidéo' },
    'Venezuela': { indicatif: '+58', centre: 'UA', centre_regional: 'Caracas' },

    // ===================== EUROPE =====================
    'Albanie': { indicatif: '+355', centre: 'UE', centre_regional: 'Tirana' },
    'Allemagne': { indicatif: '+49', centre: 'UE', centre_regional: 'Berlin' },
    'Andorre': { indicatif: '+376', centre: 'UE', centre_regional: 'Andorre-la-Vieille' },
    'Autriche': { indicatif: '+43', centre: 'UE', centre_regional: 'Vienne' },
    'Belgique': { indicatif: '+32', centre: 'UE', centre_regional: 'Bruxelles' },
    'Bulgarie': { indicatif: '+359', centre: 'UE', centre_regional: 'Sofia' },
    'Croatie': { indicatif: '+385', centre: 'UE', centre_regional: 'Zagreb' },
    'Danemark': { indicatif: '+45', centre: 'UE', centre_regional: 'Copenhague' },
    'Espagne': { indicatif: '+34', centre: 'UE', centre_regional: 'Madrid' },
    'France': { indicatif: '+33', centre: 'UE', centre_regional: 'Paris' },
    'Italie': { indicatif: '+39', centre: 'UE', centre_regional: 'Rome' },
    'Portugal': { indicatif: '+351', centre: 'UE', centre_regional: 'Lisbonne' },
    'Royaume-Uni': { indicatif: '+44', centre: 'UE', centre_regional: 'Londres' },
    'Suisse': { indicatif: '+41', centre: 'UE', centre_regional: 'Berne' },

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
    'Israël': { indicatif: '+972', centre: 'UM', centre_regional: 'Tel-aviv' },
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
    'Yémen': { indicatif: '+967', centre: 'UM', centre_regional: 'Sanaa' }
};

const nationaliteMapping = {
    "Afghanistan": "Afghane",
    "Afrique du Sud": "Sud-Africaine",
    "Albanie": "Albanaise",
    "Algérie": "Algérienne",
    "Allemagne": "Allemande",
    "Andorre": "Andorrane",
    "Angola": "Angolaise",
    "Antigua-et-Barbuda": "Antiguaise-et-Barbudienne",
    "Arabie saoudite": "Saoudienne",
    "Argentine": "Argentine",
    "Arménie": "Arménienne",
    "Australie": "Australienne",
    "Autriche": "Autrichienne",
    "Azerbaïdjan": "Azerbaïdjanaise",
    "Bahamas": "Bahamienne",
    "Bahreïn": "Bahreïnienne",
    "Bangladesh": "Bangladaise",
    "Barbade": "Barbadienne",
    "Belgique": "Belge",
    "Belize": "Bélizienne",
    "Bénin": "Béninoise",
    "Bhoutan": "Bhoutanaise",
    "Biélorussie": "Biélorusse",
    "Birmanie": "Birmane",
    "Bolivie": "Bolivienne",
    "Bosnie-Herzégovine": "Bosnienne",
    "Botswana": "Botswanaise",
    "Brésil": "Brésilienne",
    "Brunei": "Brunéienne",
    "Bulgarie": "Bulgare",
    "Burkina Faso": "Burkinabé",
    "Burundi": "Burundaise",
    "Cambodge": "Cambodgienne",
    "Cameroun": "Camerounaise",
    "Canada": "Canadienne",
    "Cap-Vert": "Cap-Verdienne",
    "Centrafrique": "Centrafricaine",
    "Chili": "Chilienne",
    "Chine": "Chinoise",
    "Chypre": "Chypriote",
    "Colombie": "Colombienne",
    "Comores": "Comorienne",
    "Congo": "Congolaise",
    "République démocratique du Congo": "Congolaise",
    "Corée du Nord": "Nord-Coréenne",
    "Corée du Sud": "Sud-Coréenne",
    "Costa Rica": "Costaricaine",
    "Côte d'Ivoire": "Ivoirienne",
    "Croatie": "Croate",
    "Cuba": "Cubaine",
    "Danemark": "Danoise",
    "Djibouti": "Djiboutienne",
    "Dominique": "Dominiquaise",
    "Égypte": "Égyptienne",
    "Émirats arabes unis": "Émirienne",
    "Équateur": "Équatorienne",
    "Érythrée": "Érythréenne",
    "Espagne": "Espagnole",
    "Estonie": "Estonienne",
    "Eswatini": "Eswatinienne",
    "États-Unis": "Américaine",
    "Éthiopie": "Éthiopienne",
    "Fidji": "Fidjienne",
    "Finlande": "Finlandaise",
    "France": "Française",
    "Gabon": "Gabonaise",
    "Gambie": "Gambienne",
    "Géorgie": "Géorgienne",
    "Ghana": "Ghanéenne",
    "Grèce": "Grecque",
    "Grenade": "Grenadienne",
    "Guatemala": "Guatémaltèque",
    "Guinée": "Guinéenne",
    "Guinée-Bissau": "Bissau-Guinéenne",
    "Guinée équatoriale": "Équato-Guinéenne",
    "Guyana": "Guyanienne",
    "Haïti": "Haïtienne",
    "Honduras": "Hondurienne",
    "Hongrie": "Hongroise",
    "Inde": "Indienne",
    "Indonésie": "Indonésienne",
    "Irak": "Irakienne",
    "Iran": "Iranienne",
    "Irlande": "Irlandaise",
    "Islande": "Islandaise",
    "Israël": "Israélienne",
    "Italie": "Italienne",
    "Jamaïque": "Jamaïcaine",
    "Japon": "Japonaise",
    "Jordanie": "Jordanienne",
    "Kazakhstan": "Kazakhe",
    "Kenya": "Kényane",
    "Kirghizistan": "Kirghize",
    "Kiribati": "Kiribatienne",
    "Koweït": "Koweïtienne",
    "Laos": "Laotienne",
    "Lesotho": "Lésothienne",
    "Lettonie": "Lettone",
    "Liban": "Libanaise",
    "Libéria": "Libérienne",
    "Libye": "Libyenne",
    "Liechtenstein": "Liechtensteinoise",
    "Lituanie": "Lituanienne",
    "Luxembourg": "Luxembourgeoise",
    "Macédoine du Nord": "Macédonienne",
    "Madagascar": "Malgache",
    "Malaisie": "Malaisienne",
    "Malawi": "Malawienne",
    "Maldives": "Maldivienne",
    "Mali": "Malienne",
    "Malte": "Maltaise",
    "Maroc": "Marocaine",
    "Maurice": "Mauricienne",
    "Mauritanie": "Mauritanienne",
    "Mexique": "Mexicaine",
    "Moldavie": "Moldave",
    "Monaco": "Monégasque",
    "Mongolie": "Mongole",
    "Monténégro": "Monténégrine",
    "Mozambique": "Mozambicaine",
    "Namibie": "Namibienne",
    "Népal": "Népalaise",
    "Nicaragua": "Nicaraguayenne",
    "Niger": "Nigérienne",
    "Nigéria": "Nigériane",
    "Norvège": "Norvégienne",
    "Nouvelle-Zélande": "Néo-Zélandaise",
    "Oman": "Omanaise",
    "Ouganda": "Ougandaise",
    "Ouzbékistan": "Ouzbèke",
    "Pakistan": "Pakistanaise",
    "Panama": "Panaméenne",
    "Papouasie-Nouvelle-Guinée": "Papouasienne",
    "Paraguay": "Paraguayenne",
    "Pays-Bas": "Néerlandaise",
    "Pérou": "Péruvienne",
    "Philippines": "Philippine",
    "Pologne": "Polonaise",
    "Portugal": "Portugaise",
    "Qatar": "Qatarienne",
    "Roumanie": "Roumaine",
    "Royaume-Uni": "Britannique",
    "Russie": "Russe",
    "Rwanda": "Rwandaise",
    "Saint-Kitts-et-Nevis": "Kittitienne-et-Névicienne",
    "Saint-Marin": "Saint-Marinaise",
    "Saint-Vincent-et-les-Grenadines": "Vincentaise",
    "Sainte-Lucie": "Saint-Lucienne",
    "Salvador": "Salvadorienne",
    "Samoa": "Samoane",
    "Sao Tomé-et-Principe": "Santoméenne",
    "Sénégal": "Sénégalaise",
    "Serbie": "Serbe",
    "Seychelles": "Seychelloise",
    "Sierra Leone": "Sierra-Léonaise",
    "Singapour": "Singapourienne",
    "Slovaquie": "Slovaque",
    "Slovénie": "Slovène",
    "Somalie": "Somalienne",
    "Soudan": "Soudanaise",
    "Soudan du Sud": "Sud-Soudanaise",
    "Sri Lanka": "Sri-Lankaise",
    "Suède": "Suédoise",
    "Suisse": "Suisse",
    "Suriname": "Surinamaise",
    "Syrie": "Syrienne",
    "Tadjikistan": "Tadjike",
    "Tanzanie": "Tanzanienne",
    "Tchad": "Tchadienne",
    "Thaïlande": "Thaïlandaise",
    "Timor oriental": "Timoraise",
    "Togo": "Togolaise",
    "Tonga": "Tongienne",
    "Trinité-et-Tobago": "Trinidadienne",
    "Tunisie": "Tunisienne",
    "Turkménistan": "Turkmène",
    "Turquie": "Turque",
    "Tuvalu": "Tuvaluane",
    "Ukraine": "Ukrainienne",
    "Uruguay": "Uruguayenne",
    "Vanuatu": "Vanuataise",
    "Vatican": "Vaticane",
    "Venezuela": "Vénézuélienne",
    "Vietnam": "Vietnamienne",
    "Yémen": "Yéménite",
    "Zambie": "Zambienne",
    "Zimbabwe": "Zimbabwéenne"
};

// Valeurs pré-sélectionnées depuis le backend
const selectedPaysRes = "{{ $user->pays_residence ?? '' }}";
const selectedPaysNais = "{{ $user->pays_naissance ?? '' }}";
const selectedNat = "{{ $user->nationalite ?? '' }}";
const selectedIndicatif = "{{ $user->indicatif_pays ?? '' }}";
const selectedIndicatifWhatsapp = "{{ $user->indicatif_whatsapp ?? '' }}";
const selectedCentre = "{{ $user->centre ?? '' }}";
const selectedCentreRegional = "{{ $user->centre_seminaire ?? '' }}";

document.addEventListener('DOMContentLoaded', function() {
    const paysResSelect = document.getElementById('pays_residence');
    const paysNaisSelect = document.getElementById('pays_naissance');
    const natSelect = document.getElementById('nationalite');
    const indicatifSelect = document.getElementById('code_indicatif');
    const indicatifWhatsappSelect = document.getElementById('indicatif_whatsapp');
    const centreInput = document.getElementById('centre');
    const centreSeminaireSelect = document.getElementById('centre_seminaire');

    // Trier les pays alphabétiquement
    const countries = Object.keys(paysData).sort();

    // Fonction pour peupler les selects de pays
    function populateCountrySelect(select, selectedValue) {
        if (!select) return;
        select.innerHTML = '<option value="">Sélectionnez un pays</option>';
        countries.forEach(country => {
            const option = document.createElement('option');
            option.value = country;
            option.text = country;
            if (country === selectedValue) option.selected = true;
            select.appendChild(option);
        });
    }

    // Peupler les pays
    populateCountrySelect(paysResSelect, selectedPaysRes);
    populateCountrySelect(paysNaisSelect, selectedPaysNais);

    // Peupler les nationalités
    if (natSelect) {
        natSelect.innerHTML = '<option value="">Sélectionnez...</option>';
        const nationalities = Array.from(new Set(Object.values(nationaliteMapping))).sort();
        nationalities.forEach(nat => {
            const option = document.createElement('option');
            option.value = nat;
            option.text = nat;
            if (nat === selectedNat) option.selected = true;
            natSelect.appendChild(option);
        });
    }

    // Peupler les indicatifs pour WhatsApp
    if (indicatifWhatsappSelect) {
        const indicatifs = Array.from(new Set(Object.values(paysData).map(d => d.indicatif))).sort((a, b) => {
            return parseInt(a.replace('+', '')) - parseInt(b.replace('+', ''));
        });

        indicatifWhatsappSelect.innerHTML = '<option value="">Sélectionnez...</option>';
        indicatifs.forEach(ind => {
            const option = document.createElement('option');
            option.value = ind;
            option.text = ind;
            if (ind === selectedIndicatifWhatsapp) option.selected = true;
            indicatifWhatsappSelect.appendChild(option);
        });
    }

    // Fonction pour mettre à jour les centres régionaux
    function updateRegionalCenters(centreCode, selectedRegionalValue = null) {
        if (!centreSeminaireSelect) return;

        const regionalCenters = [];
        Object.entries(paysData).forEach(([pays, info]) => {
            if (info.centre === centreCode) {
                const regional = info.centre_regional;
                if (!regionalCenters.includes(regional)) {
                    regionalCenters.push(regional);
                }
            }
        });

        regionalCenters.sort();

        centreSeminaireSelect.innerHTML = '<option value="">Sélectionnez votre centre</option>';
        regionalCenters.forEach(regional => {
            const option = document.createElement('option');
            option.value = regional;
            option.text = `📍 ${regional}`;
            if (regional === selectedRegionalValue || (selectedRegionalValue === null && regional === selectedCentreRegional)) {
                option.selected = true;
            }
            centreSeminaireSelect.appendChild(option);
        });

        if (!centreSeminaireSelect.value && regionalCenters.length > 0) {
            centreSeminaireSelect.value = regionalCenters[0];
        }
    }

    // Fonction pour mettre à jour les champs liés au pays de résidence
    function updateResidenceFields(countryName) {
        const data = paysData[countryName];
        if (!data) return;

        if (indicatifSelect) {
            indicatifSelect.innerHTML = '';
            const opt = document.createElement('option');
            opt.value = data.indicatif;
            opt.text = `${data.indicatif} (${countryName})`;
            opt.selected = true;
            indicatifSelect.appendChild(opt);
        }

        if (indicatifWhatsappSelect && !indicatifWhatsappSelect.value) {
            indicatifWhatsappSelect.value = data.indicatif;
        }

        if (centreInput) {
            centreInput.value = data.centre;
        }

        const currentRegional = centreSeminaireSelect.value || selectedCentreRegional;
        updateRegionalCenters(data.centre, currentRegional);
    }

    // Événement sur le pays de résidence
    if (paysResSelect) {
        paysResSelect.addEventListener('change', function() {
            updateResidenceFields(this.value);
        });

        if (paysResSelect.value && paysData[paysResSelect.value]) {
            updateResidenceFields(paysResSelect.value);
        } else if (selectedCentre) {
            updateRegionalCenters(selectedCentre, selectedCentreRegional);
        }
    }

    // Événement sur le pays de naissance pour la nationalité
    if (paysNaisSelect) {
        paysNaisSelect.addEventListener('change', function() {
            const country = this.value;
            const mappedNat = nationaliteMapping[country];
            if (mappedNat && natSelect) {
                natSelect.value = mappedNat;
            }
        });

        if (paysNaisSelect.value && nationaliteMapping[paysNaisSelect.value]) {
            natSelect.value = nationaliteMapping[paysNaisSelect.value];
        }
    }

    // ===================== GESTION DE LA SUPPRESSION DE PHOTO =====================
    const deletePhotoBtn = document.getElementById('delete-photo-btn');
    const deletePhotoInput = document.getElementById('delete_photo');

    if (deletePhotoBtn && deletePhotoInput) {
        deletePhotoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Êtes-vous sûr de vouloir supprimer votre photo ?')) {
                deletePhotoInput.value = '1';
                this.style.display = 'none';
                const viewLink = this.previousElementSibling;
                if (viewLink && viewLink.tagName === 'A') {
                    viewLink.style.display = 'none';
                }
                const container = this.closest('.mt-2');
                const message = document.createElement('p');
                message.className = 'text-sm text-green-600 text-center mt-2';
                message.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Photo marquée pour suppression. Enregistrez pour confirmer.';
                container.appendChild(message);
            }
        });
    }

    // ===================== GESTION DE LA SUPPRESSION DE L'EXTRAIT =====================
    const deleteExtraitBtn = document.getElementById('delete-extrait-btn');
    const deleteExtraitInput = document.getElementById('delete_extrait');

    if (deleteExtraitBtn && deleteExtraitInput) {
        deleteExtraitBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Êtes-vous sûr de vouloir supprimer votre extrait de naissance ?')) {
                deleteExtraitInput.value = '1';
                this.style.display = 'none';
                const viewLink = this.previousElementSibling;
                if (viewLink && viewLink.tagName === 'A') {
                    viewLink.style.display = 'none';
                }
                const container = this.closest('.mt-2');
                const message = document.createElement('p');
                message.className = 'text-sm text-green-600 text-center mt-2';
                message.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Extrait marqué pour suppression. Enregistrez pour confirmer.';
                container.appendChild(message);
            }
        });
    }

    // ===================== GESTION DE LA SUPPRESSION DE LA CARTE =====================
    const deleteCarteBtn = document.getElementById('delete-carte-btn');
    const deleteCarteInput = document.getElementById('delete_carte');

    if (deleteCarteBtn && deleteCarteInput) {
        deleteCarteBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Êtes-vous sûr de vouloir supprimer votre carte d\'identité ?')) {
                deleteCarteInput.value = '1';
                this.style.display = 'none';
                const viewLink = this.previousElementSibling;
                if (viewLink && viewLink.tagName === 'A') {
                    viewLink.style.display = 'none';
                }
                const container = this.closest('.mt-2');
                const message = document.createElement('p');
                message.className = 'text-sm text-green-600 text-center mt-2';
                message.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Carte marquée pour suppression. Enregistrez pour confirmer.';
                container.appendChild(message);
            }
        });
    }

    // ===================== GESTION DES UPLOADS =====================
    class FileUploadManager {
        constructor(inputId, containerId, previewId, existingFileUrl = null) {
            this.input = document.getElementById(inputId);
            this.container = document.getElementById(containerId);
            this.preview = document.getElementById(previewId);
            this.deleteBtn = this.container?.querySelector('[data-delete]');
            this.textElements = this.container?.querySelectorAll('.upload-text');
            this.existingFileUrl = existingFileUrl;

            if (this.existingFileUrl) {
                this.showExistingFile();
            }

            this.init();
        }

        init() {
            if (this.input) {
                this.input.addEventListener('change', (e) => this.handleFileSelect(e));
            }
            if (this.deleteBtn) {
                this.deleteBtn.addEventListener('click', () => this.reset());
            }
        }

        showExistingFile() {
            if (this.preview && this.existingFileUrl) {
                this.preview.src = this.existingFileUrl;
                this.preview.classList.remove('hidden');
                this.toggleElements(true);

                const existingIndicator = document.createElement('div');
                existingIndicator.className = 'absolute bottom-2 left-2 z-10 text-xs bg-green-500 text-white rounded px-2 py-1';
                existingIndicator.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Fichier existant';
                this.container?.appendChild(existingIndicator);
            }
        }

        handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (!this.validateFile(file)) {
                alert('Fichier invalide. Veuillez vérifier le format et la taille.');
                this.reset();
                return;
            }

            this.previewFile(file);
            this.toggleElements(true);

            const existingIndicator = this.container?.querySelector('.absolute.bottom-2');
            if (existingIndicator) existingIndicator.remove();
        }

        validateFile(file) {
            const maxSize = parseInt(this.input.dataset.maxSize) * 1024 * 1024;
            const acceptTypes = this.input.accept.split(',').map(type => type.trim());

            let isValidType = false;
            for (const type of acceptTypes) {
                if (type === '*/*') {
                    isValidType = true;
                    break;
                }
                if (type.startsWith('.')) {
                    if (file.name.toLowerCase().endsWith(type)) {
                        isValidType = true;
                        break;
                    }
                } else {
                    if (file.type.match(new RegExp(type.replace('*', '.*')))) {
                        isValidType = true;
                        break;
                    }
                }
            }

            return isValidType && file.size <= maxSize;
        }

        previewFile(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                this.preview.src = e.target.result;
                this.preview.classList.remove('hidden');

                if (file.type === 'application/pdf') {
                    const pdfIndicator = document.createElement('div');
                    pdfIndicator.className = 'absolute inset-0 flex items-center justify-center bg-black/10 rounded-lg';
                    pdfIndicator.innerHTML = `
                        <div class="bg-white p-2 rounded-lg shadow-lg">
                            <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-xs mt-1">${file.name}</p>
                        </div>
                    `;
                    this.container?.appendChild(pdfIndicator);
                    setTimeout(() => pdfIndicator.remove(), 3000);
                }
            };
            reader.readAsDataURL(file);
        }

        toggleElements(showPreview) {
            if (showPreview) {
                this.textElements?.forEach(el => el.classList.add('hidden'));
                this.deleteBtn?.classList.remove('hidden');
                this.container?.classList.add('border-[#f24c21]', 'bg-gray-50');
            } else {
                this.textElements?.forEach(el => el.classList.remove('hidden'));
                this.deleteBtn?.classList.add('hidden');
                this.container?.classList.remove('border-[#f24c21]', 'bg-gray-50');
            }
        }

        reset() {
            this.input.value = '';
            this.preview.src = '';
            this.preview.classList.add('hidden');

            const pdfIndicator = this.container?.querySelector('.absolute.inset-0');
            if (pdfIndicator) pdfIndicator.remove();

            this.toggleElements(false);
        }
    }

    // Initialisation des uploads
    const existingPhoto = "{{ $user->photo ? asset('storage/' . $user->photo) : '' }}";
    const existingExtrait = "{{ $user->extrait ? asset('storage/' . $user->extrait) : '' }}";
    const existingCarte = "{{ $user->carte_nationalite ? asset('storage/' . $user->carte_nationalite) : '' }}";

    new FileUploadManager('photo-upload', 'photo-upload-container', 'photo-preview', existingPhoto);
    new FileUploadManager('extrait-upload', 'extrait-upload-container', 'extrait-preview', existingExtrait);
    new FileUploadManager('carte-upload', 'carte-upload-container', 'carte-preview', existingCarte);

    // Validation email
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailRegex.test(this.value)) {
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Date de naissance - pas de date future
    const dateNaissance = document.getElementById('date_naissance');
    if (dateNaissance) {
        const today = new Date().toISOString().split('T')[0];
        dateNaissance.max = today;
    }

    // Validation du formulaire
    const form = document.getElementById('dossierForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires (marqués d\'un *).');
                document.querySelector('.border-red-500')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });
    }
});
</script>

@endsection