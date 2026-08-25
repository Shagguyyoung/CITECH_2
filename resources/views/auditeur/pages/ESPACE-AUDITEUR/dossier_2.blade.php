@extends('auditeur.layouts.app')

@section('title', 'Parcours Professionnel')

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

<div class="  p-4">
    <div class="flex items-center justify-center space-x-4 md:space-x-6">
        <!-- Logo gauche -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
        
        <!-- Titre -->
        <h1 class="text-lg md:text-2xl font-bold text-white text-center">
            Parcour Professionnel 
        </h1>
        
        <!-- Logo droit -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
    </div>
</div>
</div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- SECTION PRINCIPALE --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- NAVIGATION CARDS --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Card État Civil -->
                    <a href="{{ route('auditeur.dossier') }}"
                       class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="bg-[#f24c21] p-5 group-hover:bg-black transition-colors">
                            <div class="flex items-center justify-between">
                                <h6 class="text-white font-bold text-sm md:text-base">ÉTAT CIVIL</h6>
                                <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Card Parcours Professionnel (Active) -->
                    <a href="{{ route('auditeur.dossier.2') }}"
                       class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 scale-105 ring-4 ring-black/10">
                        <div class="bg-black p-5">
                            <div class="flex items-center justify-between">
                                <h6 class="text-white font-bold text-xs md:text-sm leading-tight">
                                    PARCOURS<br>PROFESSIONNEL
                                </h6>
                                <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                    <i class="fas fa-briefcase text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Card Parcours Universitaire -->
                    <a href="{{ route('auditeur.dossier.3') }}"
                       class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="bg-[#f24c21] p-5 group-hover:bg-black transition-colors">
                            <div class="flex items-center justify-between">
                                <h6 class="text-white font-bold text-xs md:text-sm leading-tight">
                                    PARCOURS<br>UNIVERSITAIRE
                                </h6>
                                <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Card Récapitulatif -->
                    <a href="{{ route('auditeur.dossier.4') }}"
                       class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="bg-[#f24c21] p-5 group-hover:bg-black transition-colors">
                            <div class="flex items-center justify-between">
                                <h6 class="text-white font-bold text-sm md:text-base">RÉCAPITULATIF</h6>
                                <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                    <i class="fas fa-clipboard-list text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- FORMULAIRE INFORMATIONS PROFESSIONNELLES --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-briefcase text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-black">Informations Professionnelles</h2>
                    </div>

                    {{-- Message de succès --}}
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded rounded-r-xl relative" role="alert">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-check-circle text-xl"></i>
                                <span class="block sm:inline">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Message d'erreur --}}
                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded rounded-r-xl relative" role="alert">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="fas fa-exclamation-circle text-xl"></i>
                                <span class="font-semibold">Veuillez corriger les erreurs suivantes :</span>
                            </div>
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('auditeur.dossier.2.save') }}" method="POST">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-6">
                            {{-- Nom de l'employeur --}}
                            <div>
                                <label for="nom_employeur" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-building text-[#f24c21] mr-2"></i>Nom de l'employeur
                                </label>
                                <input type="text" id="nom_employeur" name="nom_employeur"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                                       placeholder="Nom de l'employeur"
                                       value="{{ old('nom_employeur', $parcoursPro->nom_employeur ?? '') }}" required>
                            </div>

                            {{-- Fonction occupée --}}
                            <div>
                                <label for="fonction" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-user-tie text-[#f24c21] mr-2"></i>Fonction occupée
                                </label>
                                <input type="text" id="fonction" name="fonction"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                                       placeholder="Votre fonction"
                                       value="{{ old('fonction', $parcoursPro->fonction_occupee ?? '') }}" required>
                            </div>

                            {{-- Adresse employeur --}}
                            <div>
                                <label for="adresse_employeur" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-map-marker-alt text-[#f24c21] mr-2"></i>Adresse employeur
                                </label>
                                <input type="text" id="adresse_employeur" name="adresse_employeur"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                                       placeholder="Adresse de l'employeur"
                                       value="{{ old('adresse_employeur', $parcoursPro->adresse_employeur ?? '') }}" required>
                            </div>

                            {{-- Email employeur --}}
                            <div>
                                <label for="email_employeur" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-envelope text-[#f24c21] mr-2"></i>Adresse mail employeur
                                </label>
                                <input type="email" id="email_employeur" name="email_employeur"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                                       placeholder="email@employeur.com"
                                       value="{{ old('email_employeur', $parcoursPro->email_employeur ?? '') }}" required>
                            </div>

                            {{-- Indicatif + Téléphone bureau --}}
                            <div>
                                <label for="indicatif_bureau" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-phone text-[#f24c21] mr-2"></i>Téléphone bureau
                                </label>
                             <div class="flex gap-3">
    <select id="indicatif_bureau" name="indicatif_bureau"
            class="w-32 px-3 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all">
        @php
            // Liste complète de tous les indicatifs téléphoniques par ordre numérique
            $indicatifs = [
                '+1', '+7', '+20', '+27', '+30', '+31', '+32', '+33', '+34', '+36', '+39', '+40', '+41', '+43', '+44', '+45', '+46', '+47', '+48', '+49',
                '+51', '+52', '+53', '+54', '+55', '+56', '+57', '+58', '+60', '+61', '+62', '+63', '+64', '+65', '+66', '+81', '+82', '+84', '+86', '+90',
                '+91', '+92', '+93', '+94', '+95', '+98', '+211', '+212', '+213', '+216', '+218', '+220', '+221', '+222', '+223', '+224', '+225', '+226',
                '+227', '+228', '+229', '+230', '+231', '+232', '+233', '+234', '+235', '+236', '+237', '+238', '+239', '+240', '+241', '+242', '+243',
                '+244', '+245', '+246', '+248', '+249', '+250', '+251', '+252', '+253', '+254', '+255', '+256', '+257', '+258', '+260', '+261', '+262',
                '+263', '+264', '+265', '+266', '+267', '+268', '+269', '+290', '+291', '+297', '+298', '+299', '+350', '+351', '+352', '+353', '+354',
                '+355', '+356', '+357', '+358', '+359', '+370', '+371', '+372', '+373', '+374', '+375', '+376', '+377', '+378', '+379', '+380', '+381',
                '+382', '+383', '+385', '+386', '+387', '+389', '+420', '+421', '+423', '+500', '+501', '+502', '+503', '+504', '+505', '+506', '+507',
                '+508', '+509', '+590', '+591', '+592', '+593', '+594', '+595', '+596', '+597', '+598', '+599', '+670', '+672', '+673', '+674', '+675',
                '+676', '+677', '+678', '+679', '+680', '+681', '+682', '+683', '+685', '+686', '+687', '+688', '+689', '+690', '+691', '+692', '+800',
                '+808', '+850', '+852', '+853', '+855', '+856', '+870', '+878', '+880', '+881', '+882', '+883', '+886', '+888', '+960', '+961', '+962',
                '+963', '+964', '+965', '+966', '+967', '+968', '+970', '+971', '+972', '+973', '+974', '+975', '+976', '+977', '+992', '+993', '+994',
                '+995', '+996', '+998'
            ];
            
            // Trier numériquement pour être sûr
            usort($indicatifs, function($a, $b) {
                return intval(substr($a, 1)) - intval(substr($b, 1));
            });
            
            $selectedIndicatif = old('indicatif_bureau', $parcoursPro->indicatif_tel_bureau ?? '+225');
        @endphp
        @foreach($indicatifs as $ind)
            <option value="{{ $ind }}" {{ $ind == $selectedIndicatif ? 'selected' : '' }}>{{ $ind }}</option>
        @endforeach
    </select>
    <input type="text" id="tel_bureau" name="tel_bureau"
           class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
           placeholder="Numéro de téléphone"
           value="{{ old('tel_bureau', $parcoursPro->telephone_bureau ?? '') }}" required>
</div>
                            </div>

                            {{-- Nombre d'années d'expérience --}}
                            <div>
                                <label for="annees_experience" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt text-[#f24c21] mr-2"></i>Nombre d'années d'expérience
                                </label>
                                <select id="annees_experience" name="annees_experience"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#db6344] focus:ring-2 focus:ring-[#db6344]/20 transition-all">
                                    @php
                                        $selectedExp = old('annees_experience', $parcoursPro->annees_experience ?? 0);
                                    @endphp
                                    @for($i = 0; $i <= 40; $i++)
                                        <option value="{{ $i }}" {{ $i == $selectedExp ? 'selected' : '' }}>{{ $i }} {{ $i > 1 ? 'ans' : 'an' }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        {{-- Bouton enregistrer --}}
                        <div class="mt-8">
                            <button type="submit"
                                    class="w-full bg-[#f24c21] hover:bg-black text-white px-6 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-3">
                                <i class="fas fa-save text-lg"></i>
                                <span>ENREGISTRER CETTE ÉTAPE</span>
                            </button>
                        </div>

                        <p class="text-gray-500 text-sm mt-4 flex items-start gap-2">
                            <i class="fas fa-info-circle text-[#f24c21] mt-0.5"></i>
                            <span>Pour valider votre dossier, rendez-vous dans RÉCAPITULATIF</span>
                        </p>
                    </form>
                </div>

                {{-- LISTE DES PARCOURS PROFESSIONNELS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-100">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-list text-[#f24c21] text-2xl"></i>
                            <h2 class="text-2xl font-bold text-black">Parcours professionnels</h2>
                        </div>
                        <button id="open-popup"
                                class="px-6 py-3 bg-[#f24c21] hover:bg-black text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2">
                            <i class="fas fa-plus"></i>
                            <span>Ajouter</span>
                        </button>
                    </div>

                    {{-- Barre de recherche --}}
                    <div class="mb-6">
                        <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-search text-[#f24c21] mr-2"></i>Rechercher
                        </label>
                        <input type="search" id="search"
                               class="w-full sm:w-80 px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                               placeholder="Rechercher...">
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-building mr-2"></i>Employeur
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-2"></i>Période
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-user-tie mr-2"></i>Fonction
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-clock mr-2"></i>Années
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-file-alt mr-2"></i>Documents
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-cog mr-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($experiences as $experience)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $experience->institution }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $experience->periode }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $experience->fonction }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $experience->annees }} an(s)</td>
                                        <td class="px-4 py-4 text-sm">
                                                            <div class="flex gap-2">
                                                            @if($experience->certificat_travail)
                                                                {{-- Afficher le chemin pour debug --}}
                                                                {{-- {{ $experience->certificat_travail }} --}}

                                                                <a href="{{ asset('storage/' . str_replace('public/', '', $experience->certificat_travail)) }}"
                                                                target="_blank"
                                                                class="inline-flex items-center px-2 py-1 bg-[#f24c21] text-white rounded text-xs hover:bg-black transition-all">
                                                                    <i class="fas fa-file-pdf mr-1"></i>Certificat
                                                                </a>
                                                            @endif
                                                            @if($experience->lettre_recommandation)
                                                                <a href="{{ asset('storage/' . str_replace('public/', '', $experience->lettre_recommandation)) }}"
                                                                target="_blank"
                                                                class="inline-flex items-center px-2 py-1 bg-green-100 text-green-700 rounded text-xs hover:bg-green-200 transition-all">
                                                                    <i class="fas fa-file-pdf mr-1"></i>Lettre
                                                                </a>
                                                            @endif
                                                        </div>
                                        </td>
                                        <td class="px-4 py-4 text-sm">
                                            <div class="flex gap-2">
                                                <button type="button" onclick='editExperience(@json($experience->id), @json($experience->institution), @json($experience->periode), @json($experience->fonction), @json($experience->annees))'
                                                        class="w-8 h-8 bg-[#f24c21] hover:bg-black text-white rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form id="delete-form-{{ $experience->id }}" action="{{ route('auditeur.experience.delete', $experience->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick='confirmDelete({{ $experience->id }}, @json($experience->institution))'
                                                            class="w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center"
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                            <p>Aucune expérience professionnelle ajoutée</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="flex flex-col sm:flex-row justify-between items-center mt-6 gap-4 text-sm text-gray-600">
                        <div>Affichage de {{ $experiences->count() }} sur {{ $experiences->count() }} entrées</div>
                    </div>
                </div>

            </div>

            {{-- SIDEBAR PROFIL --}}
            <div class="space-y-6">
                {{-- CARTE PROFIL --}}
                <div class="bg-[#f24c21] rounded-xl shadow-lg p-6 text-white">
                    <div class="text-center mb-4">
                        <div class="mx-auto w-36 h-36 rounded-full overflow-hidden
            bg-gray-100
            border-4 border-white
            shadow-2xl
            flex items-center justify-center
            mb-6">

    @if(!empty($user->photo) && Storage::disk('public')->exists($user->photo))
        <img
            src="{{ asset('storage/' . $user->photo) }}"
            alt="Photo de {{ $user->nom }}"
            class="w-full h-full object-cover"
        >
    @else
        <div class="w-full h-full bg-[#f24c21] flex items-center justify-center">
            <span class="text-white text-4xl font-bold">
                {{ strtoupper(substr($user->nom, 0, 1)) }}{{ strtoupper(substr($user->prenoms, 0, 1)) }}
            </span>
        </div>
    @endif

</div>

                        <h3 class="font-bold text-lg">{{ $user->nom }} {{ $user->prenoms }}</h3>
                        <p class="text-orange-200 text-sm">Auditeur</p>
                    </div>
                </div>

                {{-- INFORMATIONS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-info-circle text-[#f24c21]"></i>
                        Mes Informations
                    </h4>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-id-card text-[#f24c21] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Matricule</p>
                                <p class="font-semibold text-gray-800">{{ $user->Matricule ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-envelope text-[#f24c21] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Email</p>
                                <p class="font-semibold text-gray-800 break-all">{{ $user->mail }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-phone text-[#f24c21] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Téléphone</p>
                                <p class="font-semibold text-gray-800">{{ $user->indicatif_pays }} {{ $user->contact_tel }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-cog text-[#f24c21]"></i>
                        Actions Rapides
                    </h4>
                    <div class="space-y-3">
                        <a href="{{ route('auditeur.profil') }}"
                           class="flex items-center gap-3 px-4 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg hover:shadow-lg transition-all">
                            <i class="fas fa-user-edit"></i>
                            <span class="font-medium">Modifier Mon Profil</span>
                        </a>
                        <a href="{{ route('auditeur.modifier.acces') }}"
                           class="flex items-center gap-3 px-4 py-3 bg-black text-white rounded-lg hover:shadow-lg hover:bg-gray-800 transition-all">
                            <i class="fas fa-key"></i>
                            <span class="font-medium">Modifier Mes Accès</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL CONFIRMATION SUPPRESSION --}}
<div id="delete-modal" class="fixed inset-0 hidden items-center justify-center z-50">
    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

    {{-- Contenu --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6 transform transition-all">
        {{-- Header avec icône --}}
        <div class="flex flex-col items-center mb-6">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 text-center">Confirmer la suppression</h3>
        </div>

        {{-- Message --}}
        <div class="text-center mb-6">
            <p class="text-gray-600 mb-2">Êtes-vous sûr de vouloir supprimer cette expérience ?</p>
            <p class="text-gray-800 font-semibold" id="delete-experience-name"></p>
            <p class="text-sm text-red-600 mt-3">
                <i class="fas fa-info-circle mr-1"></i>
                Cette action est irréversible
            </p>
        </div>

        {{-- Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3">
            <button type="button" id="cancel-delete"
                    class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                <i class="fas fa-times"></i>
                <span>Annuler</span>
            </button>
            <button type="button" id="confirm-delete"
                    class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                <i class="fas fa-trash"></i>
                <span>Supprimer</span>
            </button>
        </div>
    </div>
</div>

{{-- POPUP MODAL --}}
<div id="popup" class="fixed inset-0 hidden items-center justify-center z-50">
    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

    {{-- Contenu --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 p-6 sm:p-8 transform transition-all">
        {{-- Header --}}
        <div class="flex justify-between items-start mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#f24c21] rounded-lg flex items-center justify-center">
                    <i class="fas fa-briefcase text-white text-xl"></i>
                </div>
                <div>
                    <h3 id="popup-title" class="text-2xl font-bold text-gray-800">Ajouter une expérience</h3>
                    <p class="text-sm text-gray-500">Complétez les informations ci-dessous</p>
                </div>
            </div>
            <button class="close-popup text-gray-400 hover:text-gray-600 text-3xl leading-none transition-colors">
                &times;
            </button>
        </div>

        {{-- Form --}}
        <form id="experience-form" action="{{ route('auditeur.experience.add') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <input type="hidden" id="experience-id" name="experience_id" value="">
            <input type="hidden" id="form-method" name="_method" value="POST">
            {{-- Institution --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-building text-[#f24c21] mr-2"></i>Institution / Employeur
                </label>
                <input type="text" id="institution" name="institution"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Nom de l'institution" required>
            </div>

            {{-- Période --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-calendar text-[#f24c21] mr-2"></i>Période
                </label>
                <input type="text" id="periode" name="periode"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Ex: 2018 - 2022" required>
            </div>

            {{-- Fonction --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user-tie text-[#f24c21] mr-2"></i>Fonction
                </label>
                <input type="text" id="fonction2" name="fonction"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Votre fonction" required>
            </div>

            {{-- Nombre d'années --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-clock text-[#f24c21] mr-2"></i>Nombre d'années
                </label>
                <input type="number" id="annees" name="annees"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Années d'expérience" min="0" required>
            </div>

            {{-- Upload documents --}}
            <div class="grid sm:grid-cols-2 gap-4">
                {{-- Certificat de travail --}}
                <div class="relative">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-alt text-[#f24c21] mr-2"></i>Certificat de travail
                    </label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-xl h-32 flex items-center justify-center cursor-pointer hover:border-[#f24c21] transition-all bg-gray-50">
                        <div class="upload-text text-center">
                            <i class="fas fa-cloud-upload-alt text-[#f24c21] text-3xl mb-2"></i>
                            <p class="text-sm text-gray-600">Cliquez pour ajouter</p>
                        </div>
                        <input type="file" name="certificat_travail" accept="image/*,.pdf"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                               data-preview="preview1">
                        <img id="preview1" class="hidden absolute inset-0 w-full h-full object-cover rounded-xl">
                        <button type="button"
                                class="delete-btn hidden absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs transition-all shadow-lg">
                            <i class="fas fa-times mr-1"></i>Supprimer
                        </button>
                    </div>
                </div>

                {{-- Lettre de recommandation --}}
                <div class="relative">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-alt text-[#f24c21] mr-2"></i>Lettre de recommandation
                    </label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-xl h-32 flex items-center justify-center cursor-pointer hover:border-[#f24c21] transition-all bg-gray-50">
                        <div class="upload-text text-center">
                            <i class="fas fa-cloud-upload-alt text-[#f24c21] text-3xl mb-2"></i>
                            <p class="text-sm text-gray-600">Cliquez pour ajouter</p>
                        </div>
                        <input type="file" name="lettre_recommandation" accept="image/*,.pdf"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                               data-preview="preview2">
                        <img id="preview2" class="hidden absolute inset-0 w-full h-full object-cover rounded-xl">
                        <button type="button"
                                class="delete-btn hidden absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs transition-all shadow-lg">
                            <i class="fas fa-times mr-1"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="button"
                        class="close-popup flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all">
                    <i class="fas fa-times mr-2"></i>Fermer
                </button>
                <button type="submit"
                        class="flex-1 px-6 py-3 bg-[#f24c21] hover:bg-black text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-plus mr-2"></i>Ajouter
                </button>
            </div>
        </form>
    </div>
</div>

{{-- JAVASCRIPT --}}
<script>
// Variables globales pour la suppression
let deleteFormId = null;

// Fonction pour confirmer la suppression
function confirmDelete(id, institution) {
    deleteFormId = id;
    document.getElementById('delete-experience-name').textContent = institution;
    document.getElementById('delete-modal').classList.remove('hidden');
    document.getElementById('delete-modal').classList.add('flex');
}

// Fonction pour éditer une expérience
function editExperience(id, institution, periode, fonction, annees) {
    // Changer le titre du popup
    document.getElementById('popup-title').textContent = 'Modifier une expérience';

    // Remplir le formulaire
    document.getElementById('experience-id').value = id;
    document.getElementById('institution').value = institution;
    document.getElementById('periode').value = periode;
    document.getElementById('fonction2').value = fonction;
    document.getElementById('annees').value = annees;

    // Changer l'action et la méthode du formulaire
    const form = document.getElementById('experience-form');
    form.action = "{{ route('auditeur.experience.add') }}".replace('/add', '/' + id);
    document.getElementById('form-method').value = 'PUT';

    // Ouvrir le popup
    document.getElementById('popup').classList.remove('hidden');
    document.getElementById('popup').classList.add('flex');
}

// Fonction pour réinitialiser le formulaire (mode ajout)
function resetForm() {
    document.getElementById('popup-title').textContent = 'Ajouter une expérience';
    document.getElementById('experience-id').value = '';
    document.getElementById('institution').value = '';
    document.getElementById('periode').value = '';
    document.getElementById('fonction').value = '';
    document.getElementById('annees').value = '';

    const form = document.getElementById('experience-form');
    form.action = "{{ route('auditeur.experience.add') }}";
    document.getElementById('form-method').value = 'POST';

    // Réinitialiser les previews d'images
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.value = '';
        const preview = document.getElementById(input.dataset.preview);
        const container = input.closest('.relative');
        const text = container.querySelector('.upload-text');
        const deleteBtn = container.querySelector('.delete-btn');

        if (preview) {
            preview.src = '';
            preview.classList.add('hidden');
        }
        if (deleteBtn) deleteBtn.classList.add('hidden');
        if (text) text.classList.remove('hidden');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Modal de suppression
    const deleteModal = document.getElementById('delete-modal');
    const cancelDeleteBtn = document.getElementById('cancel-delete');
    const confirmDeleteBtn = document.getElementById('confirm-delete');

    // Annuler la suppression
    cancelDeleteBtn.addEventListener('click', () => {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        deleteFormId = null;
    });

    // Confirmer la suppression
    confirmDeleteBtn.addEventListener('click', () => {
        if (deleteFormId) {
            document.getElementById('delete-form-' + deleteFormId).submit();
        }
    });

    // Fermer le modal en cliquant sur l'overlay
    deleteModal.addEventListener('click', e => {
        if (e.target === deleteModal) {
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
            deleteFormId = null;
        }
    });

    // Popup d'ajout/modification
    const popup = document.getElementById('popup');
    const openBtn = document.getElementById('open-popup');
    const closeBtns = document.querySelectorAll('.close-popup');

    openBtn.addEventListener('click', () => {
        resetForm(); // Réinitialiser le formulaire en mode ajout
        popup.classList.remove('hidden');
        popup.classList.add('flex');
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            popup.classList.add('hidden');
            popup.classList.remove('flex');
            resetForm();
        });
    });

    popup.addEventListener('click', e => {
        if (e.target === popup) {
            popup.classList.add('hidden');
            popup.classList.remove('flex');
            resetForm();
        }
    });

    // File upload preview
    document.querySelectorAll('input[type="file"]').forEach(input => {
        const container = input.closest('.relative');
        const text = container.querySelector('.upload-text');
        const preview = document.getElementById(input.dataset.preview);
        const deleteBtn = container.querySelector('.delete-btn');

        input.addEventListener('change', () => {
            const file = input.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    deleteBtn.classList.remove('hidden');
                    text.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        deleteBtn.addEventListener('click', () => {
            input.value = '';
            preview.src = '';
            preview.classList.add('hidden');
            deleteBtn.classList.add('hidden');
            text.classList.remove('hidden');
        });
    });
});
</script>

@endsection
