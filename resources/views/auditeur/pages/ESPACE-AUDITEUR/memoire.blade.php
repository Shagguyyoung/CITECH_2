@extends('auditeur.layouts.app')

@section('title', 'Archives de mémoire')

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

        <div class="p-4">
            <div class="flex items-center justify-center space-x-4 md:space-x-6">
                <img src="{{ $ecoleLogo }}"
                     alt="{{ $ecoleNom }}"
                     class="w-12 h-12 md:w-16 md:h-16 rounded-lg bg-white p-1 shadow-md">

                <h1 class="text-lg md:text-2xl font-bold text-white text-center">
                    Archives des Mémoires
                </h1>

                <img src="{{ $ecoleLogo }}"
                     alt="{{ $ecoleNom }}"
                     class="w-12 h-12 md:w-16 md:h-16 rounded-lg bg-white p-1 shadow-md">
            </div>
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- SECTION PRINCIPALE --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Informations de l'auditeur --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-[#f24c21]">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Matricule</p>
                            <p class="font-semibold text-gray-800">{{ $user->Matricule ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Nom complet</p>
                            <p class="font-semibold text-gray-800">{{ $user->prenoms ?? '' }} {{ $user->nom ?? '' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Classe(s)</p>
                            <p class="font-semibold text-gray-800">
                                @foreach($user->classes as $classe)
                                    <span class="inline-block bg-orange-100 text-[#f24c21] text-xs px-2 py-1 rounded mr-1 mb-1">
                                        {{ $classe->nom ?? $classe->filiere->nom ?? 'N/A' }}
                                    </span>
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>

                {{-- STATS --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#f24c21]">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Mémoires disponibles</p>
                                <p class="text-2xl font-bold text-gray-800 stats-total">{{ $memoires->total() }}</p>
                            </div>
                            <div class="bg-orange-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#f24c21]">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Années concernées</p>
                                <p class="text-2xl font-bold text-gray-800">{{ $annees->count() }}</p>
                            </div>
                            <div class="bg-orange-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#f24c21]">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Consultations</p>
                                <p class="text-2xl font-bold text-gray-800">📖</p>
                            </div>
                            <div class="bg-orange-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filtres --}}
                <div class="bg-white rounded-xl shadow-lg p-4">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Rechercher</label>
                            <div class="relative">
                                <input type="text" id="searchInput" onkeyup="filterTable()"
                                       placeholder="Rechercher par thème, filière ou école..."
                                       class="w-full pl-10 pr-3 py-2 border-2 border-gray-200 rounded-lg text-sm focus:border-[#f24c21] outline-none">
                                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="md:w-48">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Filtrer par année</label>
                            <select id="yearFilter" onchange="filterByYear()"
                                    class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg text-sm focus:border-[#f24c21] outline-none">
                                <option value="">Toutes les années</option>
                                @foreach($annees as $annee)
                                    <option value="{{ $annee->annee }}">{{ $annee->annee }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- TABLEAU DES MÉMOIRES --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#f24c21]">
                    <div class="px-4 py-3 border-b bg-gradient-to-r from-gray-50 to-white">
                        <h2 class="text-lg font-bold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Liste des mémoires disponibles
                        </h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">#</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Thème</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Filière</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">École</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Année</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Auteur(s)</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody" class="divide-y divide-gray-200">
                                @forelse($memoires as $i => $m)
                                <tr class="hover:bg-gray-50 transition memoire-row"
                                    data-year="{{ $m->annee }}"
                                    data-search="{{ strtolower($m->theme . ' ' . ($m->filiere->nom ?? '') . ' ' . ($m->filiere->ecole->nom ?? '')) }}">
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $memoires->firstItem() + $i }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">{{ $m->theme }}</div>
                                        @if($m->description)
                                            <div class="text-xs text-gray-500 mt-1">{{ Str::limit($m->description, 80) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-[#f24c21]">
                                            {{ $m->filiere->nom ?? '—' }}
                                        </span>
                                        @if($m->filiere->abreviation)
                                            <span class="text-xs text-gray-400 ml-1">({{ $m->filiere->abreviation }})</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            {{ $m->filiere->ecole->nom ?? '—' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $m->annee ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-1">
                                            @forelse($m->auditeurs->take(2) as $a)
                                                <span class="inline-flex px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600" title="{{ $a->prenoms }} {{ $a->nom }}">
                                                    {{ $a->Matricule }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-gray-400">—</span>
                                            @endforelse
                                            @if($m->auditeurs->count() > 2)
                                                <span class="inline-flex px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600">
                                                    +{{ $m->auditeurs->count() - 2 }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($m->lien)
                                            <button onclick='openPdfModal(@json($m))'
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#f24c21] hover:bg-black text-white rounded-lg text-sm transition-all duration-300 transform hover:scale-105">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Lire
                                            </button>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Non disponible</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <p class="text-gray-500 font-medium">Aucun mémoire disponible pour votre filière</p>
                                            <p class="text-xs text-gray-400 mt-2">Les mémoires seront affichés ici une fois disponibles</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($memoires->hasPages())
                    <div class="px-4 py-3 border-t">
                        {{ $memoires->links() }}
                    </div>
                    @endif
                </div>
            </div>

            {{-- SIDEBAR PROFIL --}}
            <div class="space-y-6">
                {{-- CARTE PROFIL --}}
                <div class="bg-[#f24c21] rounded-xl shadow-lg p-6 text-white">
                    <div class="text-center mb-4">
                        <div class="mx-auto w-36 h-36 rounded-full overflow-hidden bg-gray-100 border-4 border-white shadow-2xl flex items-center justify-center mb-6">
                            @if(!empty($user->photo) && Storage::disk('public')->exists($user->photo))
                                <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo de {{ $user->nom }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#f24c21] flex items-center justify-center">
                                    <span class="text-white text-4xl font-bold">
                                        {{ strtoupper(substr($user->nom ?? 'A', 0, 1)) }}{{ strtoupper(substr($user->prenoms ?? 'U', 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <h3 class="font-bold text-lg">{{ $user->nom ?? '' }} {{ $user->prenoms ?? '' }}</h3>
                        <p class="text-white/80 text-sm">Auditeur</p>
                    </div>
                </div>

                {{-- MES CLASSES --}}
                @if(isset($auditeur) && $auditeur->classes->count() > 0)
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-graduation-cap text-[#f24c21]"></i>
                            Mes Classes
                        </h4>
                        <div class="space-y-3">
                            @foreach($auditeur->classes as $classe)
                                <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                    <div class="flex items-center gap-2 mb-1">
                                        <i class="fas fa-bookmark text-[#f24c21] text-sm"></i>
                                        <p class="font-semibold text-gray-800 text-sm">{{ $classe->nom ?? 'N/A' }}</p>
                                    </div>
                                    @if($classe->filiere)
                                        <p class="text-xs text-gray-600 ml-5">
                                            Filière: {{ $classe->filiere->nom }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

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
                                <p class="font-semibold text-gray-800 break-all">{{ $user->mail ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-phone text-[#f24c21] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Téléphone</p>
                                <p class="font-semibold text-gray-800">{{ $user->indicatif_pays ?? '' }} {{ $user->contact_tel ?? '' }}</p>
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
                           class="flex items-center gap-3 px-4 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg transition-all">
                            <i class="fas fa-user-edit"></i>
                            <span class="font-medium">Modifier Mon Profil</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DE CONSULTATION PDF PLEIN ÉCRAN --}}
<div id="pdfModal" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center">
    <div class="w-full h-full flex flex-col">
        {{-- HEADER MODAL --}}
        <div class="bg-[#f24c21] px-6 py-4 flex justify-between items-center shadow-lg">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <h2 id="pdfTitle" class="text-lg font-bold text-white">Consultation du mémoire</h2>
                    <p id="pdfTheme" class="text-white/80 text-sm"></p>
                </div>
            </div>
            <button onclick="closePdfModal()"
                    class="w-10 h-10 flex items-center justify-center bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-300 hover:rotate-90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- INFOS MÉMOIRE --}}
        <div class="bg-gray-100 px-6 py-3 flex flex-wrap gap-4 text-sm border-b">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span id="pdfFiliere" class="text-gray-700"></span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span id="pdfAnnee" class="text-gray-700"></span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span id="pdfAuteurs" class="text-gray-700"></span>
            </div>
        </div>

        {{-- ZONE PDF PLEIN ÉCRAN --}}
        <div class="flex-1 bg-gray-900">
            <iframe id="pdfIframe" src="" class="w-full h-full border-0"></iframe>
        </div>

        {{-- FOOTER --}}
        <div class="bg-gray-100 px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Utilisez les outils du navigateur pour zoomer ou imprimer</span>
            </div>
            <button onclick="closePdfModal()"
                    class="px-6 py-2 bg-[#f24c21] hover:bg-black text-white rounded-lg transition-all duration-300 font-medium">
                Fermer
            </button>
        </div>
    </div>
</div>

<script>
const BASE_URL = '{{ url("") }}';

function filterTable() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody .memoire-row');
    const yearFilter = document.getElementById('yearFilter').value;

    rows.forEach(row => {
        const searchText = row.dataset.search || '';
        const year = row.dataset.year || '';

        let matchesSearch = searchText.includes(query);
        let matchesYear = !yearFilter || year === yearFilter;

        row.style.display = (matchesSearch && matchesYear) ? '' : 'none';
    });
}

function filterByYear() {
    filterTable();
}

function openPdfModal(memoire) {
    // Remplir les informations
    document.getElementById('pdfTitle').textContent = 'Consultation du mémoire';
    document.getElementById('pdfTheme').textContent = memoire.theme;
    document.getElementById('pdfFiliere').innerHTML = `<strong>Filière :</strong> ${memoire.filiere?.nom || 'N/A'} (${memoire.filiere?.ecole?.nom || 'N/A'})`;
    document.getElementById('pdfAnnee').innerHTML = `<strong>Année :</strong> ${memoire.annee || 'Non spécifiée'}`;

    // Auteurs
    let auteursText = 'Aucun auteur';
    if (memoire.auditeurs && memoire.auditeurs.length > 0) {
        auteursText = memoire.auditeurs.map(a => `${a.prenoms} ${a.nom} (${a.Matricule})`).join(', ');
    }
    document.getElementById('pdfAuteurs').innerHTML = `<strong>Auteur(s) :</strong> ${auteursText}`;

    // Charger le PDF
    const pdfUrl = `${BASE_URL}/${memoire.lien}`;
    document.getElementById('pdfIframe').src = pdfUrl;

    // Afficher le modal
    document.getElementById('pdfModal').classList.remove('hidden');
    document.getElementById('pdfModal').classList.add('flex');
}

function closePdfModal() {
    document.getElementById('pdfIframe').src = '';
    document.getElementById('pdfModal').classList.add('hidden');
    document.getElementById('pdfModal').classList.remove('flex');
}

// Fermer avec la touche Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('pdfModal');
        if (!modal.classList.contains('hidden')) {
            closePdfModal();
        }
    }
});
</script>

<style>
    .memoire-row {
        transition: background-color 0.2s ease;
    }
    .memoire-row:hover {
        background-color: #f9fafb;
    }
</style>

@endsection
