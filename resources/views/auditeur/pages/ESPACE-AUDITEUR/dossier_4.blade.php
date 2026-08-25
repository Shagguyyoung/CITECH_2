@extends('auditeur.layouts.app')

@section('title', 'Récapitulatif')

@section('content')

@php
    $typeInscription = strtoupper($user->type_inscription ?? 'DIRECT');

    // 1. VÉRIFICATION ÉTAT CIVIL (Obligatoire pour tous)
    $champsEtatCivil = [
        'genre' => 'Genre',
        'pays_residence' => 'Pays de résidence',
        'ville_naissance' => 'Ville de naissance',
        'pays_naissance' => 'Pays de naissance',
        'date_naissance' => 'Date de naissance',
        'nom' => 'Nom',
        'prenoms' => 'Prénom(s)',
        'ville_residence' => 'Ville de résidence',
        'mail' => 'Email',
        'contact_tel' => 'Téléphone',
        'nationalite' => 'Nationalité',
        'adresse' => 'Adresse',
        'numero_whatsapp' => 'Numéro WhatsApp'
    ];

    $champsManquantsEtatCivil = [];
    foreach ($champsEtatCivil as $champ => $label) {
        if (empty($user->$champ)) {
            $champsManquantsEtatCivil[] = $label;
        }
    }

    $etatCivilComplet = count($champsManquantsEtatCivil) === 0;

    // 2. RÉCUPÉRATION DES DONNÉES (CES VARIABLES MANQUENT !)
    $parcours = \App\Models\ParcoursUniversitaire::where('auditeur_id', $user->id_auditeur)->get();
    $experiences = \App\Models\ExperienceProfessionnelle::where('auditeur_id', $user->id_auditeur)->get();
    $parcoursPro = \App\Models\ParcoursProfessionnel::where('auditeur_id', $user->id_auditeur)->first();
    $recrutement = \App\Models\Recrutement::where('auditeur_id', $user->id_auditeur)->first();

    // 3. CALCUL EXPÉRIENCE PROFESSIONNELLE POUR VAP
    $experienceValide = false;
    $messageExperience = 'Non applicable (inscription DIRECT)';

    if ($typeInscription === 'VAP') {
        $anneesExperiences = $experiences->sum('annees') ?? 0;
        $anneesParcoursPro = $parcoursPro->annees_experience ?? 0;
        $totalAnneesExperience = $anneesExperiences + $anneesParcoursPro;

        // Conditions pour VAP (au choix)
        if ($anneesExperiences >= 5) {
            $experienceValide = true;
            $messageExperience = 'Expériences : ' . $anneesExperiences . ' an(s) (≥ 5 ans)';
        } elseif ($anneesParcoursPro >= 5) {
            $experienceValide = true;
            $messageExperience = 'Parcours pro : ' . $anneesParcoursPro . ' an(s) (≥ 5 ans)';
        } elseif ($totalAnneesExperience >= 5) {
            $experienceValide = true;
            $messageExperience = 'Total : ' . $totalAnneesExperience . ' an(s) (≥ 5 ans)';
        } else {
            $messageExperience = 'Expérience insuffisante : ' . $totalAnneesExperience . ' an(s) sur 5 requis';
        }
    }

    // 4. CALCUL PROGRESSION (CORRIGER LA LOGIQUE)
    $total = 0;
    $completed = 0;
    $missing = [];

    if ($typeInscription === 'VAP') {
        // VAP : 6 éléments à vérifier
        $total = 6;

        // 1. État civil
        if ($etatCivilComplet) {
            $completed++;
        } else {
            $missing[] = 'État civil incomplet (' . count($champsManquantsEtatCivil) . ' champ(s) manquant(s))';
        }

        // 2. Parcours professionnel
        if ($parcoursPro) {
            $completed++;
        } else {
            $missing[] = 'Parcours professionnel non renseigné';
        }

        // 3. Expériences professionnelles
        if ($experiences->count() > 0) {
            $completed++;
        } else {
            $missing[] = 'Expériences professionnelles non renseignées';
        }

        // 4. Parcours universitaire
        if ($parcours->count() > 0) {
            $completed++;
        } else {
            $missing[] = 'Parcours universitaire non renseigné';
        }

        // 5. Lettre de motivation
        if (!empty($user->lettre_motivation)) {
            $completed++;
        } else {
            $missing[] = 'Lettre de motivation non remplie';
        }

        // 6. Validation candidature
        if ($user->validation_candidature) {
            $completed++;
        } else {
            $missing[] = 'Demande de candidature non validée';
        }

        // Vérification supplémentaire pour l'expérience (condition complexe)
        if (!$experienceValide) {
            // Si expérience insuffisante, considérer comme incomplet
            $missing[] = 'Expérience professionnelle insuffisante (minimum 5 ans requis)';
        }

    } else {
        // DIRECT : 4 éléments (état civil + parcours + lettre + validation)
        $total = 4;

        // 1. État civil
        if ($etatCivilComplet) {
            $completed++;
        } else {
            $missing[] = 'État civil incomplet (' . count($champsManquantsEtatCivil) . ' champ(s) manquant(s))';
        }

        // 2. Parcours universitaire
        if ($parcours->count() > 0) {
            $completed++;
        } else {
            $missing[] = 'Parcours universitaire non renseigné';
        }

        // 3. Lettre de motivation
        if (!empty($user->lettre_motivation)) {
            $completed++;
        } else {
            $missing[] = 'Lettre de motivation non remplie';
        }

        // 4. Validation candidature
        if ($user->validation_candidature) {
            $completed++;
        } else {
            $missing[] = 'Demande de candidature non validée';
        }
    }

    // Calcul final
    $progress = ($total > 0) ? round(($completed / $total) * 100) : 0;
    $isComplete = $progress == 100;

    // Pour le bouton de soumission, on utilise une logique différente
    // (même si progress=100, il faut aussi vérifier l'expérience pour VAP)
    $canSubmit = false;

    if ($typeInscription === 'VAP') {
        $canSubmit = $etatCivilComplet &&
                     $parcours->count() > 0 &&
                     !empty($user->lettre_motivation) &&
                     $user->validation_candidature &&
                     $experienceValide;
    } else {
        $canSubmit = $etatCivilComplet &&
                     $parcours->count() > 0 &&
                     !empty($user->lettre_motivation) &&
                     $user->validation_candidature;
    }
@endphp

<div class="min-h-screen bg-gray-50">

    {{-- EN-TÊTE AVEC GRADIENT ORANGE --}}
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
                    Dossier d'Inscription {{ $typeInscription === 'VAP' ? '(VAP)' : '(DIRECT)' }}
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
                        <div class="bg-[#f24c21] p-5">
                            <div class="flex items-center justify-between">
                                <h6 class="text-white font-bold text-sm md:text-base">ÉTAT CIVIL</h6>
                                <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Card Parcours Professionnel -->
                    <a href="{{ route('auditeur.dossier.2') }}"
                       class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="bg-[#f24c21] p-5">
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
                        <div class="bg-[#f24c21] p-5">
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

                    <!-- Card Récapitulatif (Active) -->
                    <a href="{{ route('auditeur.dossier.4') }}"
                       class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl ring-2 ring-black ring-offset-2">
                        <div class="bg-black p-5">
                            <div class="flex items-center justify-between">
                                <h6 class="text-white font-bold text-sm md:text-base">RÉCAPITULATIF</h6>
                                <div class="bg-white/20 backdrop-blur-sm w-12 h-12 rounded-full flex items-center justify-center">
                                    <i class="fas fa-clipboard-list text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- RÉCAPITULATIF DU DOSSIER --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-100">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-clipboard-check text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-black">Récapitulatif du dossier</h2>
                    </div>

                    {{-- VÉRIFICATION DES SECTIONS --}}
                    <div class="space-y-3">
                        {{-- Section État Civil (Obligatoire pour tous) --}}
                        @if($etatCivilComplet)
                            <div class="flex items-start gap-4 p-4 bg-white rounded-xl border-2 border-black">
                                <div class="flex-shrink-0 w-8 h-8 bg-black rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-green-800 mb-1">État Civil</h4>
                                    <p class="text-sm text-green-600">Toutes les informations personnelles sont complètes</p>
                                </div>
                                <a href="{{ route('auditeur.dossier') }}" class="text-black hover:text-gray-700">
                                    <i class="fas fa-edit text-xl"></i>
                                </a>
                            </div>
                        @else
                            <div class="flex items-start gap-4 p-4 bg-[#f24c21]/5 rounded-xl border-2 border-[#f24c21]">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#f24c21] rounded-full flex items-center justify-center">
                                    <i class="fas fa-times text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-red-800 mb-1">État Civil</h4>
                                    <p class="text-sm text-red-600 mb-2">Certaines informations personnelles sont manquantes</p>
                                    @if(count($champsManquantsEtatCivil) > 0)
                                        <div class="text-xs text-[#f24c21] bg-white p-2 rounded border border-[#f24c21]">
                                            <p class="font-semibold mb-1">Champs manquants :</p>
                                            <ul class="list-disc list-inside space-y-0.5">
                                                @foreach($champsManquantsEtatCivil as $champManquant)
                                                    <li>{{ $champManquant }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                                <a href="{{ route('auditeur.dossier') }}" class="text-[#f24c21] hover:text-orange-700">
                                    <i class="fas fa-edit text-xl"></i>
                                </a>
                            </div>
                        @endif

                        @if($typeInscription === 'VAP')
                            {{-- Section Expérience Professionnelle (VAP uniquement - Complexe) --}}
                            @if(isset($experienceValide) && $experienceValide)
                                <div class="flex items-start gap-4 p-4 bg-green-50 rounded-xl border border-green-200">
                                    <div class="flex-shrink-0 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-check text-white text-sm"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-green-800 mb-1">Expérience Professionnelle</h4>
                                        <p class="text-sm text-green-600">{{ $messageExperience }}</p>
                                    </div>
                                    <a href="{{ route('auditeur.dossier.2') }}" class="text-black hover:text-gray-700">
                                        <i class="fas fa-edit text-xl"></i>
                                    </a>
                                </div>
                            @else
                                <div class="flex items-start gap-4 p-4 bg-red-50 rounded-xl border border-red-200">
                                    <div class="flex-shrink-0 w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-times text-white text-sm"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-red-800 mb-1">Expérience Professionnelle</h4>
                                        <p class="text-sm text-red-600 mb-2">{{ $messageExperience }}</p>
                                        <div class="text-xs text-[#f24c21] bg-white p-2 rounded border border-[#f24c21]">
                                            <p class="font-semibold mb-1">Conditions requises (au choix) :</p>
                                            <ul class="list-disc list-inside space-y-0.5">
                                                <li>Expériences professionnelles ≥ 5 ans</li>
                                                <li>OU Parcours professionnel ≥ 5 ans</li>
                                                <li>OU Total (Expériences + Parcours) ≥ 5 ans</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <a href="{{ route('auditeur.dossier.2') }}" class="text-[#f24c21] hover:text-orange-700">
                                        <i class="fas fa-edit text-xl"></i>
                                    </a>
                                </div>
                            @endif
                        @endif

                        {{-- Section Parcours Universitaire (VAP et DIRECT) --}}
                        @if($parcours->count() > 0)
                            <div class="flex items-start gap-4 p-4 bg-white rounded-xl border-2 border-black">
                                <div class="flex-shrink-0 w-8 h-8 bg-black rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-green-800 mb-1">Parcours Universitaire</h4>
                                    <p class="text-sm text-green-600">{{ $parcours->count() }} parcours enregistré(s)</p>
                                </div>
                                <a href="{{ route('auditeur.dossier.3') }}" class="text-black hover:text-gray-700">
                                    <i class="fas fa-edit text-xl"></i>
                                </a>
                            </div>
                        @else
                            <div class="flex items-start gap-4 p-4 bg-[#f24c21]/5 rounded-xl border-2 border-[#f24c21]">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#f24c21] rounded-full flex items-center justify-center">
                                    <i class="fas fa-times text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-red-800 mb-1">Parcours Universitaire</h4>
                                    <p class="text-sm text-red-600">Vous avez omis de remplir le cursus universitaire</p>
                                </div>
                                <a href="{{ route('auditeur.dossier.3') }}" class="text-[#f24c21] hover:text-orange-700">
                                    <i class="fas fa-edit text-xl"></i>
                                </a>
                            </div>
                        @endif

                        {{-- Section Lettre de motivation (VAP et DIRECT) --}}
                        @if(!empty($user->lettre_motivation))
                            <div class="flex items-start gap-4 p-4 bg-white rounded-xl border-2 border-black">
                                <div class="flex-shrink-0 w-8 h-8 bg-black rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-green-800 mb-1">Lettre de Motivation</h4>
                                    <p class="text-sm text-green-600">Lettre de motivation remplie</p>
                                </div>
                                <a href="{{ route('auditeur.dossier') }}" class="text-black hover:text-gray-700">
                                    <i class="fas fa-edit text-xl"></i>
                                </a>
                            </div>
                        @else
                            <div class="flex items-start gap-4 p-4 bg-[#f24c21]/5 rounded-xl border-2 border-[#f24c21]">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#f24c21] rounded-full flex items-center justify-center">
                                    <i class="fas fa-times text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-red-800 mb-1">Lettre de Motivation</h4>
                                    <p class="text-sm text-red-600">Lettre de motivation non remplie</p>
                                </div>
                                <a href="{{ route('auditeur.dossier') }}" class="text-[#f24c21] hover:text-orange-700">
                                    <i class="fas fa-edit text-xl"></i>
                                </a>
                            </div>
                        @endif

                        {{-- Section Validation candidature (VAP et DIRECT) --}}
                        @if($user->validation_candidature)
                            <div class="flex items-start gap-4 p-4 bg-white rounded-xl border-2 border-black">
                                <div class="flex-shrink-0 w-8 h-8 bg-black rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-green-800 mb-1">Validation de Candidature</h4>
                                    <p class="text-sm text-green-600">Candidature validée</p>
                                </div>
                            </div>
                        @else
                            <div class="flex items-start gap-4 p-4 bg-[#f24c21]/5 rounded-xl border-2 border-[#f24c21]">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#f24c21] rounded-full flex items-center justify-center">
                                    <i class="fas fa-times text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-red-800 mb-1">Validation de Candidature</h4>
                                    <p class="text-sm text-red-600">Demande de candidature non validée</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- ÉLÉMENTS MANQUANTS --}}
                @if(count($missing) > 0)
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-100">
                        <div class="flex items-center gap-3 mb-6">
                             <i class="fas fa-exclamation-triangle text-[#f24c21] text-2xl"></i>
                            <h2 class="text-2xl font-bold text-black">Éléments manquants</h2>
                        </div>

                        <div class="space-y-3">
                            @foreach($missing as $item)
                                <div class="flex items-start gap-4 p-4 bg-white rounded-xl border-2 border-[#f24c21]">
                                    <div class="flex-shrink-0 w-8 h-8 bg-[#f24c21] rounded-full flex items-center justify-center">
                                        <i class="fas fa-exclamation text-white text-sm"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-gray-700 font-medium">{{ $item }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- STATUT DU DOSSIER (3 ÉTATS: VERT, ORANGE, ROUGE) --}}
                @if($recrutement && $recrutement->soumis)
                    {{-- DOSSIER DÉJÀ SOUMIS (VERT) --}}
                    <div class="bg-white rounded-xl shadow-lg p-6 border-2 border-black">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-black rounded-full flex items-center justify-center">
                                <i class="fas fa-check-double text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-black mb-2">Dossier Soumis</h3>
                                <p class="text-gray-700 font-medium">
                                    Votre dossier a été soumis le {{ \Carbon\Carbon::parse($recrutement->date_soumission)->format('d/m/Y à H:i') }} et est en cours de traitement
                                </p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-black">Progression du dossier</span>
                                <span class="text-sm font-bold text-black">100%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-black h-3 rounded-full transition-all duration-500" style="width: 100%"></div>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-700 flex items-start gap-2">
                                <i class="fas fa-info-circle mt-1"></i>
                                <span>Votre dossier est actuellement en cours de vérification par notre équipe. Vous serez notifié par email dès qu'une décision sera prise.</span>
                            </p>
                        </div>
                    </div>
                @elseif($isComplete)
                    {{-- DOSSIER COMPLET ET NON SOUMIS (ORANGE) --}}
                    <div class="bg-white rounded-xl shadow-lg p-6 border-2 border-[#f24c21]" x-data="{ showConfirmModal: false }">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-[#f24c21] rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-black mb-2">Dossier Complet</h3>
                                <p class="text-gray-700 font-medium">
                                    Votre dossier est complet et prêt à être soumis pour validation
                                </p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-black">Progression du dossier</span>
                                <span class="text-sm font-bold text-black">{{ $progress }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-[#f24c21] h-3 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <button type="button" @click="showConfirmModal = true"
                                    class="flex-1 px-6 py-3 bg-[#f24c21] hover:bg-black text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane"></i>
                                <span>Soumettre le dossier</span>
                            </button>
                            <button type="button"
                                    class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-download"></i>
                                <span>Télécharger PDF</span>
                            </button>
                        </div>

                        {{-- Modal de Confirmation --}}
                        <div x-show="showConfirmModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             @click.self="showConfirmModal = false"
                             class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
                             style="display: none;">
                            <div x-show="showConfirmModal"
                                 x-transition:enter="transition ease-out duration-300 delay-100"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden transform"
                                 @click.stop>

                                {{-- Header avec gradient orange --}}
                                <div class="bg-[#f24c21] p-6 text-white relative overflow-hidden">
                                    <div class="absolute top-0 right-0 w-40 h-40 bg-white opacity-10 rounded-full -mr-20 -mt-20"></div>
                                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-white opacity-10 rounded-full -ml-16 -mb-16"></div>
                                    <div class="relative z-10 text-center">
                                        <div class="mx-auto w-20 h-20 bg-white bg-opacity-20 backdrop-blur-sm rounded-full flex items-center justify-center mb-4 shadow-lg">
                                            <i class="fas fa-paper-plane text-white text-3xl animate-pulse"></i>
                                        </div>
                                        <h3 class="text-2xl md:text-3xl font-bold mb-2">Soumettre votre dossier</h3>
                                        <p class="text-white text-sm md:text-base">
                                            Dernière étape avant la validation
                                        </p>
                                    </div>
                                </div>

                                {{-- Contenu --}}
                                <div class="p-6">
                                    {{-- Message principal --}}
                                    <div class="text-center mb-6">
                                        <p class="text-gray-700 text-base md:text-lg font-medium mb-4">
                                            Vous êtes sur le point de soumettre votre dossier d'inscription pour validation.
                                        </p>
                                    </div>

                                    {{-- Progression --}}
                                    <div class="bg-white rounded-xl p-4 mb-6 border border-[#f24c21]">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-sm font-semibold text-black">Progression du dossier</span>
                                            <span class="text-lg font-bold text-[#f24c21]">100%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-[#f24c21] h-2.5 rounded-full shadow-lg" style="width: 100%"></div>
                                        </div>
                                        <p class="text-xs text-gray-700 mt-2 flex items-center gap-1">
                                            <i class="fas fa-check-circle"></i>
                                            Toutes les sections sont complètes
                                        </p>
                                    </div>

                                    {{-- Boutons d'action --}}
                                    <div class="flex flex-col sm:flex-row gap-3">
                                        <button type="button" @click="showConfirmModal = false"
                                                class="flex-1 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center gap-2 border-2 border-gray-300 hover:border-gray-400">
                                            <i class="fas fa-times"></i>
                                            <span>Annuler</span>
                                        </button>
                                        <form action="{{ route('auditeur.dossier.soumettre') }}" method="POST" class="flex-1">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full px-6 py-3 bg-[#f24c21] hover:bg-black text-white rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-2 transform hover:scale-105">
                                                <i class="fas fa-check-circle"></i>
                                                <span>Confirmer la soumission</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- DOSSIER INCOMPLET (ROUGE) --}}
                    <div class="bg-white rounded-xl shadow-lg p-6 border-2 border-[#f24c21]">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-[#f24c21] rounded-full flex items-center justify-center">
                                <i class="fas fa-times-circle text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-[#f24c21] mb-2">Dossier Incomplet</h3>
                                <p class="text-gray-700 font-medium">
                                    Votre dossier est incomplet, vous ne pouvez pas le soumettre à validation
                                </p>
                            </div>
                        </div>

                        {{-- Barre de progression --}}
                        <div class="mt-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-black">Progression du dossier</span>
                                <span class="text-sm font-bold text-[#f24c21]">{{ $progress }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-[#f24c21] h-3 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                            </div>
                            <p class="text-xs text-[#f24c21] mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Complétez toutes les sections pour soumettre votre dossier
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('auditeur.dossier.3') }}"
                               class="flex-1 px-6 py-3 bg-[#f24c21] hover:bg-black text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-edit"></i>
                                <span>Compléter le dossier</span>
                            </a>
                        </div>
                    </div>
                @endif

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
                        <p class="text-orange-200 text-sm">Auditeur {{ $typeInscription }}</p>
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

                {{-- STATISTIQUES --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-pie text-[#f24c21]"></i>
                        Statistiques
                    </h4>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-black">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-check-circle text-black text-xl"></i>
                                <span class="font-medium text-gray-700">Complétées</span>
                            </div>
                            <span class="font-bold text-black text-lg">{{ $completed }}/{{ $total }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-[#f24c21]">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-times-circle text-[#f24c21] text-xl"></i>
                                <span class="font-medium text-gray-700">Incomplètes</span>
                            </div>
                            <span class="font-bold text-[#f24c21] text-lg">{{ $total - $completed }}/{{ $total }}</span>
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
                        @if($recrutement && $recrutement->soumis)
                            {{-- Dossier déjà soumis --}}
                            <div class="flex items-center gap-3 px-4 py-3 bg-black text-white rounded-lg shadow-lg">
                                <i class="fas fa-check-circle"></i>
                                <span class="font-medium">Dossier Soumis le {{ \Carbon\Carbon::parse($recrutement->date_soumission)->format('d/m/Y') }}</span>
                            </div>
                        @elseif($isComplete)
                            {{-- Bouton pour soumettre le dossier (seulement si complet) --}}
                            <form action="{{ route('auditeur.dossier.soumettre') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir soumettre votre dossier pour validation ?');">
                                @csrf
                                <button type="submit"
                                   class="w-full flex items-center gap-3 px-4 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg hover:shadow-lg transition-all">
                                    <i class="fas fa-paper-plane"></i>
                                    <span class="font-medium">Soumettre le Dossier</span>
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('auditeur.profil') }}"
                           class="flex items-center gap-3 px-4 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg hover:shadow-lg transition-all">
                            <i class="fas fa-user-edit"></i>
                            <span class="font-medium">Modifier Mon Profil</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
