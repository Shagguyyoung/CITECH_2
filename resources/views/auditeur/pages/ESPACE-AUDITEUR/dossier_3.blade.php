@extends('auditeur.layouts.app')

@section('title', 'Parcours Universitaire')

@section('content')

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
            Parcour Universitaire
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

                {{-- NAVIGATION CARDS - ORANGE UNIFIÉE --}}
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

                    <!-- Card Parcours Universitaire (Active) -->
                    <a href="{{ route('auditeur.dossier.3') }}"
                       class="block group relative overflow-hidden rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl ring-2 ring-black ring-offset-2">
                        <div class="bg-black p-5">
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

                {{-- PARCOURS UNIVERSITAIRE --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-100">
                    {{-- Messages de succès/erreur --}}
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative" role="alert">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-check-circle text-xl"></i>
                                <span class="block sm:inline">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative" role="alert">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-exclamation-circle text-xl"></i>
                                <span class="block sm:inline">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-university text-[#f24c21] text-2xl"></i>
                            <h2 class="text-2xl font-bold text-black">Parcours universitaire</h2>
                        </div>
                        <button id="open-popup"
                                class="px-6 py-3 bg-[#f24c21] hover:bg-black text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2">
                            <i class="fas fa-plus"></i>
                            <span>Ajouter</span>
                        </button>
                    </div>

                    {{-- Barre de recherche --}}
                    <div class="mb-6">
                        <label for="search1" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-search text-[#f24c21] mr-2"></i>Rechercher
                        </label>
                        <input type="search" id="search1"
                               class="w-full sm:w-80 px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                               placeholder="Rechercher...">
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-graduation-cap mr-2"></i>Diplôme
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-university mr-2"></i>Université
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-2"></i>Année
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-layer-group mr-2"></i>Niveau Bac +
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-file-alt mr-2"></i>Diplôme
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-cog mr-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($parcours as $p)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $p->diplome }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $p->universite }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $p->annee }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">Bac +{{ $p->niveau_bac }}</td>
                                        <td class="px-4 py-4 text-sm">
                                            @if($p->image)
                                                <a href="{{ asset('storage/' . $p->image) }}" target="_blank"
                                                   class="inline-flex items-center px-2 py-1 bg-[#f24c21] text-white rounded text-xs hover:bg-black transition-all">
                                                    <i class="fas fa-file-pdf mr-1"></i>Voir
                                                </a>
                                            @else
                                                <span class="text-gray-400 text-xs">Aucun</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-sm">
                                            <div class="flex gap-2">
                                                <button type="button" onclick='editParcours(@json($p->id), @json($p->diplome), @json($p->universite), @json($p->annee), @json($p->niveau_bac))'
                                                        class="w-8 h-8 bg-[#f24c21] hover:bg-black text-white rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form id="delete-parcours-form-{{ $p->id }}" action="{{ route('auditeur.parcours.delete', $p->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick='confirmDeleteParcours({{ $p->id }}, @json($p->diplome))'
                                                            class="w-8 h-8 bg-black hover:bg-gray-800 text-white rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center"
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
                                            <p>Aucun parcours universitaire ajouté</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="flex flex-col sm:flex-row justify-between items-center mt-6 gap-4 text-sm text-gray-600">
                        <div>Affichage de {{ $parcours->count() }} sur {{ $parcours->count() }} entrées</div>
                    </div>
                </div>

                {{-- FORMATIONS & CERTIFICATS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-100">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-certificate text-[#f24c21] text-2xl"></i>
                            <h2 class="text-2xl font-bold text-black">Formations, Certificats, autres</h2>
                        </div>
                        <button id="open-Popup"
                                class="px-6 py-3 bg-[#f24c21] hover:bg-black text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2">
                            <i class="fas fa-plus"></i>
                            <span>Ajouter</span>
                        </button>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-certificate mr-2"></i>Diplôme
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-building mr-2"></i>Institution
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-2"></i>Année
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-file-alt mr-2"></i>Attestation
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">
                                        <i class="fas fa-cog mr-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($formations as $f)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $f->diplome }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $f->institution }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $f->annee_obtention }}</td>
                                        <td class="px-4 py-4 text-sm">
                                            @if($f->attestation)
                                                <a href="{{ asset('storage/' . $f->attestation) }}" target="_blank"
                                                   class="inline-flex items-center px-2 py-1 bg-[#f24c21] text-white rounded text-xs hover:bg-black transition-all">
                                                    <i class="fas fa-file-pdf mr-1"></i>Voir
                                                </a>
                                            @else
                                                <span class="text-gray-400 text-xs">Aucun</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-sm">
                                            <div class="flex gap-2">
                                                <button type="button" onclick='editFormation(@json($f->id), @json($f->diplome), @json($f->institution), @json($f->annee_obtention))'
                                                        class="w-8 h-8 bg-[#f24c21] hover:bg-black text-white rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form id="delete-formation-form-{{ $f->id }}" action="{{ route('auditeur.formation.delete', $f->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick='confirmDeleteFormation({{ $f->id }}, @json($f->diplome))'
                                                            class="w-8 h-8 bg-black hover:bg-gray-800 text-white rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center"
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                            <p>Aucune formation/certificat ajouté</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- FORMULAIRE LETTRE DE MOTIVATION ET VALIDATION --}}
                <form action="{{ route('auditeur.dossier.3.save') }}" method="POST">
                    @csrf

                    {{-- LETTRE DE MOTIVATION --}}
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-100">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fas fa-pen text-[#f24c21] text-xl"></i>
                            <h3 class="text-xl font-bold text-black">Lettre de motivation</h3>
                        </div>
                        <textarea name="lettre_motivation" rows="4"
                                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all resize-none"
                                  placeholder="Rédigez votre lettre de motivation...">{{ old('lettre_motivation', $user->lettre_motivation ?? '') }}</textarea>
                    </div>

                    {{-- DEMANDE DE CANDIDATURE --}}
                    {{-- DEMANDE DE CANDIDATURE --}}
{{-- DEMANDE DE CANDIDATURE --}}
{{-- DEMANDE DE CANDIDATURE --}}
<div class="bg-white rounded-xl shadow-lg p-6 border border-orange-100 mt-6">
    <div class="flex items-center gap-3 mb-4">
        <i class="fas fa-file-signature text-[#f24c21] text-xl"></i>
        <h3 class="text-xl font-bold text-black">Demande de Candidature</h3>
    </div>
    <div class="bg-orange-50 rounded-xl p-6 border-2 border-orange-200">
        @php
            // Déterminer le préfixe selon le niveau
            $prefix = match($classe->niveau ?? '') {
                'Bachelor' => 'EBE',
                'Master' => 'EME',
                'Doctorat' => 'EDE',
                default => 'EXE'
            };
            
            // Récupérer le numéro de la classe (si différent de 0)
            $numeroClasse = ($classe->numero_classe ?? 0) != 0 ? $classe->numero_classe : '';
            
            // Récupérer le nom de la filière
            $nomFiliere = $filiereInfo->nom ?? '';
            
            // Construire l'intitulé complet
            $formationIntitule = $prefix;
            
            // Ajouter le numéro seulement s'il n'est pas vide
            if (!empty($numeroClasse)) {
                $formationIntitule .= ' ' . $numeroClasse;
            }
            
            // Ajouter le nom de la filière seulement s'il n'est pas vide
            if (!empty($nomFiliere)) {
                $formationIntitule .= ' ' . $nomFiliere;
            }
            
            // Nettoyer les espaces multiples
            $formationIntitule = trim(preg_replace('/\s+/', ' ', $formationIntitule));
            
            // Année académique
            $anneeAcademique = date('Y') . '-' . (date('Y') + 1);
        @endphp
        
        <textarea readonly rows="12"
                  class="w-full bg-transparent text-gray-700 leading-relaxed focus:outline-none resize-none">Monsieur le Directeur,

J'ai l'honneur de solliciter de votre bienveillance mon inscription sur la liste des candidats à {{ $formationIntitule }} au titre de l'année académique {{ $anneeAcademique }}. J'ai pris connaissance des conditions, notamment financières, propres à cette formation et je m'engage à les respecter.

Je vous prie de bien vouloir agréer, Monsieur le Directeur, l'expression de mon profond respect.



{{ strtoupper($user->nom ?? '') }} {{ ucfirst($user->prenoms ?? '') }}</textarea>
    </div>

    {{-- Checkbox de validation --}}
    <div class="mt-6 flex items-center gap-3 p-4 bg-orange-50 rounded-xl border border-orange-200">
        <input type="checkbox" id="validation" name="validation" value="1"
               {{ old('validation', $user->validation_candidature ?? false) ? 'checked' : '' }}
               class="w-5 h-5 text-[#db6344] border-2 border-orange-300 rounded focus:ring-2 focus:ring-[#db6344]/20 cursor-pointer">
        <label for="validation" class="text-[#db6344] font-semibold cursor-pointer select-none">
            Je valide la demande de candidature pour {{ $formationIntitule }}
        </label>
    </div>
</div>
                    {{-- Bouton enregistrer --}}
                    <div class="mt-6">
                        <button type="submit"
                                class="w-full bg-[#f24c21] hover:bg-black text-white px-6 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-3">
                            <i class="fas fa-save text-lg"></i>
                            <span>ENREGISTRER CETTE ÉTAPE</span>
                        </button>
                        <p class="text-gray-500 text-sm mt-4 flex items-start gap-2">
                            <i class="fas fa-info-circle text-[#db6344] mt-0.5"></i>
                            <span>Pour valider votre dossier, rendez-vous dans RÉCAPITULATIF</span>
                        </p>
                    </div>
                </form>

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

{{-- MODAL CONFIRMATION SUPPRESSION PARCOURS --}}
<div id="delete-parcours-modal" class="fixed inset-0 hidden items-center justify-center z-50">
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
            <p class="text-gray-600 mb-2">Êtes-vous sûr de vouloir supprimer ce parcours ?</p>
            <p class="text-gray-800 font-semibold" id="delete-parcours-name"></p>
            <p class="text-sm text-red-600 mt-3">
                <i class="fas fa-info-circle mr-1"></i>
                Cette action est irréversible
            </p>
        </div>

        {{-- Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3">
            <button type="button" id="cancel-delete-parcours"
                    class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                <i class="fas fa-times"></i>
                <span>Annuler</span>
            </button>
            <button type="button" id="confirm-delete-parcours"
                    class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                <i class="fas fa-trash"></i>
                <span>Supprimer</span>
            </button>
        </div>
    </div>
</div>

{{-- POPUP 1: PARCOURS UNIVERSITAIRE --}}
<div id="popup" class="fixed inset-0 hidden items-center justify-center z-50">
    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

    {{-- Contenu --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 p-6 sm:p-8 transform transition-all">
        {{-- Header --}}
        <div class="flex justify-between items-start mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#f24c21] rounded-lg flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white text-xl"></i>
                </div>
                <div>
                    <h3 id="parcours-popup-title" class="text-2xl font-bold text-gray-800">Ajouter un parcours</h3>
                    <p class="text-sm text-gray-500">Complétez les informations ci-dessous</p>
                </div>
            </div>
            <button class="close-popup text-gray-400 hover:text-gray-600 text-3xl leading-none transition-colors">
                &times;
            </button>
        </div>

        {{-- Form --}}
        <form id="parcours-form" action="{{ route('auditeur.parcours.add') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <input type="hidden" id="parcours-id" name="parcours_id" value="">
            <input type="hidden" id="parcours-method" name="_method" value="POST">
            {{-- Diplôme --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-graduation-cap text-[#f24c21] mr-2"></i>Diplôme
                </label>
                <input type="text" id="parcours-diplome" name="diplome"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Nom du diplôme" required>
            </div>

            {{-- Université --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-university text-[#f24c21] mr-2"></i>Université
                </label>
                <input type="text" id="parcours-universite" name="universite"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Nom de l'université" required>
            </div>

            {{-- Année --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-calendar text-[#f24c21] mr-2"></i>Année d'obtention
                </label>
                <input type="text" id="parcours-annee" name="annee"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Ex: 2022" required pattern="[0-9]{4}">
            </div>

            {{-- Niveau Bac --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-layer-group text-[#f24c21] mr-2"></i>Niveau de Bac +
                </label>
                <input type="text" id="parcours-niveau" name="niveau_bac"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Ex: 3, 5, 7..." required>
            </div>

            {{-- Upload diplôme --}}
            <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-file-alt text-[#f24c21] mr-2"></i>Diplôme original certifié
                </label>
                <div class="relative border-2 border-dashed border-gray-300 rounded-xl h-32 flex items-center justify-center cursor-pointer hover:border-[#f24c21] transition-all bg-gray-50">
                    <div class="upload-text text-center">
                        <i class="fas fa-cloud-upload-alt text-[#f24c21] text-3xl mb-2"></i>
                        <p class="text-sm text-gray-600">Cliquez pour ajouter</p>
                    </div>
                    <input type="file" name="diplome_file" accept="image/*,.pdf"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                           data-preview="preview1">
                    <img id="preview1" class="hidden absolute inset-0 w-full h-full object-cover rounded-xl">
                    <button type="button"
                            class="delete-btn hidden absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs transition-all shadow-lg">
                        <i class="fas fa-times mr-1"></i>Supprimer
                    </button>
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

{{-- POPUP 2: FORMATIONS & CERTIFICATS --}}
<div id="Popup" class="fixed inset-0 hidden items-center justify-center z-50">
    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

    {{-- Contenu --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 p-6 sm:p-8 transform transition-all">
        {{-- Header --}}
        <div class="flex justify-between items-start mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#f24c21] rounded-lg flex items-center justify-center">
                    <i class="fas fa-certificate text-white text-xl"></i>
                </div>
                <div>
                    <h3 id="formation-popup-title" class="text-2xl font-bold text-gray-800">Ajouter un certificat</h3>
                    <p class="text-sm text-gray-500">Complétez les informations ci-dessous</p>
                </div>
            </div>
            <button class="close-Popup text-gray-400 hover:text-gray-600 text-3xl leading-none transition-colors">
                &times;
            </button>
        </div>

        {{-- Form --}}
        <form id="formation-form" action="{{ route('auditeur.formation.add') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <input type="hidden" id="formation-id" name="formation_id" value="">
            <input type="hidden" id="formation-method" name="_method" value="POST">

            {{-- Diplôme/Certificat --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-certificate text-[#f24c21] mr-2"></i>Diplôme ou Certificat
                </label>
                <input type="text" id="formation-diplome" name="diplome"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Nom du diplôme ou certificat" required>
            </div>

            {{-- Institution --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-building text-[#f24c21] mr-2"></i>Institution délivrante
                </label>
                <input type="text" id="formation-institution" name="institution"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Nom de l'institution" required>
            </div>

            {{-- Année --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-calendar text-[#f24c21] mr-2"></i>Année d'obtention
                </label>
                <input type="text" id="formation-annee" name="annee_obtention"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                       placeholder="Ex: 2022" required>
            </div>

            {{-- Upload attestation --}}
            <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-file-alt text-[#f24c21] mr-2"></i>Attestation
                </label>
                <div class="relative border-2 border-dashed border-gray-300 rounded-xl h-32 flex items-center justify-center cursor-pointer hover:border-[#f24c21] transition-all bg-gray-50">
                    <div class="upload-text text-center">
                        <i class="fas fa-cloud-upload-alt text-[#f24c21] text-3xl mb-2"></i>
                        <p class="text-sm text-gray-600">Cliquez pour ajouter</p>
                    </div>
                    <input type="file" id="formation-attestation" name="attestation" accept="image/*,.pdf"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                           data-preview="preview2">
                    <img id="preview2" class="hidden absolute inset-0 w-full h-full object-cover rounded-xl">
                    <button type="button"
                            class="delete-btn hidden absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs transition-all shadow-lg">
                        <i class="fas fa-times mr-1"></i>Supprimer
                    </button>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="button"
                        class="close-Popup flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all">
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

{{-- MODAL CONFIRMATION SUPPRESSION FORMATION --}}
<div id="delete-formation-modal" class="fixed inset-0 hidden items-center justify-center z-50">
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
            <p class="text-gray-600 mb-2">Êtes-vous sûr de vouloir supprimer cette formation ?</p>
            <p class="text-gray-800 font-semibold" id="delete-formation-name"></p>
            <p class="text-sm text-red-600 mt-3">
                <i class="fas fa-info-circle mr-1"></i>
                Cette action est irréversible
            </p>
        </div>

        {{-- Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3">
            <button type="button" id="cancel-delete-formation"
                    class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                <i class="fas fa-times"></i>
                <span>Annuler</span>
            </button>
            <button type="button" id="confirm-delete-formation"
                    class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                <i class="fas fa-trash"></i>
                <span>Supprimer</span>
            </button>
        </div>
    </div>
</div>

{{-- JAVASCRIPT (inchangé car pas lié aux couleurs) --}}
<script>
// Variables globales pour la suppression parcours
let deleteParcoursFormId = null;

// Variables globales pour la suppression formation
let deleteFormationFormId = null;

// Fonction pour confirmer la suppression d'un parcours
function confirmDeleteParcours(id, diplome) {
    deleteParcoursFormId = id;
    document.getElementById('delete-parcours-name').textContent = diplome;
    document.getElementById('delete-parcours-modal').classList.remove('hidden');
    document.getElementById('delete-parcours-modal').classList.add('flex');
}

// Fonction pour confirmer la suppression d'une formation
function confirmDeleteFormation(id, diplome) {
    deleteFormationFormId = id;
    document.getElementById('delete-formation-name').textContent = diplome;
    document.getElementById('delete-formation-modal').classList.remove('hidden');
    document.getElementById('delete-formation-modal').classList.add('flex');
}

// Fonction pour éditer un parcours
function editParcours(id, diplome, universite, annee, niveau_bac) {
    // Changer le titre du popup
    document.getElementById('parcours-popup-title').textContent = 'Modifier un parcours';

    // Remplir le formulaire
    document.getElementById('parcours-id').value = id;
    document.getElementById('parcours-diplome').value = diplome;
    document.getElementById('parcours-universite').value = universite;
    document.getElementById('parcours-annee').value = annee;
    document.getElementById('parcours-niveau').value = niveau_bac;

    // Changer l'action et la méthode du formulaire
    const form = document.getElementById('parcours-form');
    form.action = "{{ route('auditeur.parcours.add') }}".replace('/add', '/' + id);
    document.getElementById('parcours-method').value = 'PUT';

    // Ouvrir le popup
    document.getElementById('popup').classList.remove('hidden');
    document.getElementById('popup').classList.add('flex');
}

// Fonction pour réinitialiser le formulaire parcours (mode ajout)
function resetParcoursForm() {
    document.getElementById('parcours-popup-title').textContent = 'Ajouter un parcours';
    document.getElementById('parcours-id').value = '';
    document.getElementById('parcours-diplome').value = '';
    document.getElementById('parcours-universite').value = '';
    document.getElementById('parcours-annee').value = '';
    document.getElementById('parcours-niveau').value = '';

    const form = document.getElementById('parcours-form');
    form.action = "{{ route('auditeur.parcours.add') }}";
    document.getElementById('parcours-method').value = 'POST';

    // Réinitialiser les previews d'images
    const input = document.querySelector('#parcours-form input[type="file"]');
    if (input) {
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
    }
}

// Fonction pour éditer une formation
function editFormation(id, diplome, institution, annee) {
    // Changer le titre du popup
    document.getElementById('formation-popup-title').textContent = 'Modifier un certificat';

    // Remplir le formulaire
    document.getElementById('formation-id').value = id;
    document.getElementById('formation-diplome').value = diplome;
    document.getElementById('formation-institution').value = institution;
    document.getElementById('formation-annee').value = annee;

    // Changer l'action et la méthode du formulaire
    const form = document.getElementById('formation-form');
    form.action = "{{ route('auditeur.formation.add') }}".replace('/add', '/' + id);
    document.getElementById('formation-method').value = 'PUT';

    // Ouvrir le popup
    document.getElementById('Popup').classList.remove('hidden');
    document.getElementById('Popup').classList.add('flex');
}

// Fonction pour réinitialiser le formulaire formation (mode ajout)
function resetFormationForm() {
    document.getElementById('formation-popup-title').textContent = 'Ajouter un certificat';
    document.getElementById('formation-id').value = '';
    document.getElementById('formation-diplome').value = '';
    document.getElementById('formation-institution').value = '';
    document.getElementById('formation-annee').value = '';

    const form = document.getElementById('formation-form');
    form.action = "{{ route('auditeur.formation.add') }}";
    document.getElementById('formation-method').value = 'POST';

    // Réinitialiser les previews d'images
    const input = document.querySelector('#formation-form input[type="file"]');
    if (input) {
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
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Modal de suppression parcours
    const deleteParcoursModal = document.getElementById('delete-parcours-modal');
    const cancelDeleteParcoursBtn = document.getElementById('cancel-delete-parcours');
    const confirmDeleteParcoursBtn = document.getElementById('confirm-delete-parcours');

    // Annuler la suppression
    cancelDeleteParcoursBtn.addEventListener('click', () => {
        deleteParcoursModal.classList.add('hidden');
        deleteParcoursModal.classList.remove('flex');
        deleteParcoursFormId = null;
    });

    // Confirmer la suppression
    confirmDeleteParcoursBtn.addEventListener('click', () => {
        if (deleteParcoursFormId) {
            document.getElementById('delete-parcours-form-' + deleteParcoursFormId).submit();
        }
    });

    // Fermer le modal en cliquant sur l'overlay
    deleteParcoursModal.addEventListener('click', e => {
        if (e.target === deleteParcoursModal) {
            deleteParcoursModal.classList.add('hidden');
            deleteParcoursModal.classList.remove('flex');
            deleteParcoursFormId = null;
        }
    });

    // Modal de suppression formation
    const deleteFormationModal = document.getElementById('delete-formation-modal');
    const cancelDeleteFormationBtn = document.getElementById('cancel-delete-formation');
    const confirmDeleteFormationBtn = document.getElementById('confirm-delete-formation');

    // Annuler la suppression formation
    cancelDeleteFormationBtn.addEventListener('click', () => {
        deleteFormationModal.classList.add('hidden');
        deleteFormationModal.classList.remove('flex');
        deleteFormationFormId = null;
    });

    // Confirmer la suppression formation
    confirmDeleteFormationBtn.addEventListener('click', () => {
        if (deleteFormationFormId) {
            document.getElementById('delete-formation-form-' + deleteFormationFormId).submit();
        }
    });

    // Fermer le modal formation en cliquant sur l'overlay
    deleteFormationModal.addEventListener('click', e => {
        if (e.target === deleteFormationModal) {
            deleteFormationModal.classList.add('hidden');
            deleteFormationModal.classList.remove('flex');
            deleteFormationFormId = null;
        }
    });

    // Popup 1 - Parcours
    const popup = document.getElementById('popup');
    const openBtn = document.getElementById('open-popup');
    const closeBtns = document.querySelectorAll('.close-popup');

    openBtn.addEventListener('click', () => {
        resetParcoursForm(); // Réinitialiser le formulaire en mode ajout
        popup.classList.remove('hidden');
        popup.classList.add('flex');
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            popup.classList.add('hidden');
            popup.classList.remove('flex');
            resetParcoursForm();
        });
    });

    popup.addEventListener('click', e => {
        if (e.target === popup) {
            popup.classList.add('hidden');
            popup.classList.remove('flex');
            resetParcoursForm();
        }
    });

    // Popup 2 - Formations
    const ouvrir = document.getElementById('Popup');
    const ouvrirBtn = document.getElementById('open-Popup');
    const fermerBtns = document.querySelectorAll('.close-Popup');

    ouvrirBtn.addEventListener('click', () => {
        resetFormationForm(); // Réinitialiser le formulaire en mode ajout
        ouvrir.classList.remove('hidden');
        ouvrir.classList.add('flex');
    });

    fermerBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            ouvrir.classList.add('hidden');
            ouvrir.classList.remove('flex');
            resetFormationForm();
        });
    });

    ouvrir.addEventListener('click', e => {
        if (e.target === ouvrir) {
            ouvrir.classList.add('hidden');
            ouvrir.classList.remove('flex');
            resetFormationForm();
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
