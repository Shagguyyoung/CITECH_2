@extends('dashboard.layouts.dashboard')
 
@section('title', 'Prospects')
 
@section('content')
 
@php
    // Sécurisation des variables
    $classes = $classes ?? collect();
    $ecoleChoisie = $ecoleChoisie ?? null;
 
    // Filtrage selon l'école
    $classesEcole = $ecoleChoisie
        ? $classes->filter(fn($classe) => optional($classe->filiere)->ecole_id === $ecoleChoisie->id)
        : $classes;
 
    // Séparer promotions ouvertes et anciennes promotions
    $promotionsOuvertes = collect();
    $anciennesPromotions = collect();
    $classesSansPromotion = collect();
 
    foreach ($classesEcole as $classe) {
        $promotion = $classe->promotion;
 
        if (!$promotion) {
            // Classes sans promotion
            $classesSansPromotion->push($classe);
            continue;
        }
 
        if ($promotion->is_open && $classe->is_open) {
            // promotion ouverte ET classe ouverte
            if (!$promotionsOuvertes->has($promotion->id)) {
                $promotionsOuvertes->put($promotion->id, [
                    'promotion' => $promotion,
                    'classes' => collect()
                ]);
            }
            $promotionsOuvertes->get($promotion->id)['classes']->push($classe);
        } else {
            // promotion fermée OU classe fermée → anciennes promotions
            if (!$anciennesPromotions->has($promotion->id)) {
                $anciennesPromotions->put($promotion->id, [
                    'promotion' => $promotion,
                    'classes' => collect()
                ]);
            }
            $anciennesPromotions->get($promotion->id)['classes']->push($classe);
        }
    }
 
    // la promotion la plus récente en premier
    $promotionsOuvertes = $promotionsOuvertes->sortByDesc(fn($g) => (string) $g['promotion']->annee_debut);
 
    // l'accordéon s'ouvre tout seul si la classe sélectionnée s'y trouve
    $ancienneActive = $anciennesPromotions->contains(
        fn($g) => $g['classes']->contains('id', (int) request('classe_id'))
    );
 
    // Classes où l'on peut réinscrire : classe ouverte ET promotion ouverte
    $classesReinscription = $classesEcole->filter(fn($c) => $c->is_open && optional($c->promotion)->is_open);
@endphp
 
<div x-data="prospereApp({
    selectedClasseId: '{{ request('classe_id') }}',
    searchTerm: '{{ request('search') }}'
})" class="p-2 space-y-2 bg-gray-50 min-h-screen">
 
    <form id="filterForm" action="{{ url()->current() }}" method="GET" class="hidden">
        <input type="hidden" name="ecole" value="{{ $ecoleId }}">
        <input type="hidden" name="classe_id" :value="selectedClasseId">
        <input type="hidden" name="search" :value="searchTerm">
    </form>
 
    {{-- NOTIFICATION TOAST RÉDUIT --}}
    <div x-show="showToast"
         x-transition
         class="fixed top-4 right-4 z-50 max-w-sm w-full bg-white rounded-lg shadow-xl border-l-4 border-green-500 overflow-hidden"
         style="display: none;">
        <div class="p-2 flex items-center gap-2">
            <div class="flex-shrink-0">
                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-[10px] font-semibold text-gray-900" x-text="toastMessage"></p>
            </div>
            <button @click="showToast = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
 
    {{-- HEADER RÉDUIT --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-1.5 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Gestion des Prospects</h1>
                    <p class="text-white/80 text-[10px]">Réinscription et suivi des auditeurs prospects</p>
                </div>
            </div>
            <div class="flex gap-1.5">
                <button @click="exportExcel()"
                        :disabled="filteredAuditeurs.length === 0"
                        class="bg-green-500 hover:bg-green-600 disabled:bg-gray-400 disabled:cursor-not-allowed text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Excel</span>
                </button>
                <button @click="exportPDF()"
                        :disabled="filteredAuditeurs.length === 0"
                        class="bg-red-500 hover:bg-red-600 disabled:bg-gray-400 disabled:cursor-not-allowed text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>PDF</span>
                </button>
            </div>
        </div>
    </div>
 
    {{-- CARTE PRINCIPALE RÉDUITE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-2 border-[#b31c79]">
 
        {{-- BARRE RECHERCHE RÉDUITE --}}
        <div class="px-3 py-2 border-b bg-gray-50 flex items-center gap-2">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-2 flex items-center">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       x-model="searchTerm"
                       @keydown.enter.prevent="submitFilters()"
                       placeholder="Rechercher un prospect..."
                       class="w-full pl-7 pr-2 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-[#b31c79]">
            </div>
            <button @click="searchTerm = ''; selectedClasseId = ''; submitFilters()"
                    x-show="searchTerm || selectedClasseId"
                    x-transition
                    class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs font-medium flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Reset</span>
            </button>
        </div>
 
        {{-- FILTRES CLASSE / PROMOTION RÉDUITS --}}
        <div x-data="{ open: {{ request('classe_id') ? 'true' : 'false' }} }" class="border-b px-3 py-2 bg-gray-50/50">
 
            <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
                <h3 class="text-xs font-bold text-gray-800 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrer par Promotion
                </h3>
                <svg :class="open ? 'rotate-180' : ''" class="w-3.5 h-3.5 text-gray-600 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
 
            <div x-show="open" x-transition class="mt-2">
 
                {{-- Bouton Tous les prospects --}}
                <button @click="selectedClasseId = ''; submitFilters()"
                        :class="!selectedClasseId ? 'bg-[#b31c79] text-white shadow' : 'bg-gray-200 text-gray-700'"
                        class="mb-2 px-3 py-1.5 rounded-lg hover:bg-[#b31c79] hover:text-white transition text-xs font-semibold">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Tous les prospects
                </button>
 
                {{-- Accordéon Anciennes Promotions --}}
                @if($anciennesPromotions->isNotEmpty())
                    <div class="mb-3" x-data="{ anciennesOpen: {{ $ancienneActive ? 'true' : 'false' }} }">
                        <button @click="anciennesOpen = !anciennesOpen"
                                class="w-full text-left font-semibold text-[10px] px-2 py-1.5 border-l-2 border-gray-400 rounded-r-lg flex items-center justify-between bg-gray-100 text-gray-700 hover:bg-gray-200">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1 transition-transform" :class="anciennesOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                Anciennes promotions
                            </span>
                            <span class="bg-gray-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full">
                                {{ $anciennesPromotions->count() }}
                            </span>
                        </button>
 
                        <div x-show="anciennesOpen"
                             x-transition
                             class="mt-1 pl-2 space-y-2">
 
                            @foreach ($anciennesPromotions as $promotionId => $promoData)
                                @php
                                    $contientActive = $promoData['classes']->contains('id', (int) request('classe_id'));
                                @endphp
                                <div x-data="{ promoOpen: {{ $contientActive ? 'true' : 'false' }} }">
                                    <button @click="promoOpen = !promoOpen"
                                            class="w-full text-left font-medium text-[10px] px-2 py-1 border-l-2 border-gray-300 rounded-r-lg flex items-center justify-between bg-gray-50 text-gray-600 hover:bg-gray-100">
                                        <span class="flex items-center">
                                            <svg class="w-2.5 h-2.5 mr-1 transition-transform" :class="promoOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                            {{ $promoData['promotion']->nom }}
                                            @if($promoData['promotion']->is_open)
                                                <span class="ml-1 text-[8px] font-semibold text-red-600">(classes fermées)</span>
                                            @endif
                                        </span>
                                        <span class="bg-gray-400 text-white text-[7px] font-semibold px-1 py-0.5 rounded-full">
                                            {{ $promoData['classes']->count() }}
                                        </span>
                                    </button>
 
                                    <div x-show="promoOpen"
                                         x-transition
                                         class="mt-1 ml-2">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                            @foreach ($promoData['classes'] as $classe)
                                                <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                                        :class="selectedClasseId == '{{ $classe->id }}'
                                                            ? 'border-[#b31c79] bg-purple-50 shadow'
                                                            : 'border-gray-200 bg-white'"
                                                        class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[9px] w-full">
                                                    <div class="flex items-center">
                                                        <svg class="w-3.5 h-3.5 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-700 text-[9px]">{{ $classe->nom }}</span>
                                                    </div>
                                                    <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full">{{ $classe->auditeurs_count ?? 0 }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
 
                {{-- Promotions Ouvertes --}}
                @foreach($promotionsOuvertes as $promotionOuverte)
                    <div class="mt-2 mb-2">
                        <div class="font-semibold text-[10px] px-2 py-1 border-l-2 border-[#b31c79] rounded-r-lg bg-purple-100 text-purple-900 flex items-center justify-between">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                {{ $promotionOuverte['promotion']->nom }}
                            </span>
                            <span class="bg-purple-600 text-white text-[7px] font-bold px-1.5 py-0.5 rounded-full">Ouverte</span>
                        </div>
                        <div class="mt-1">
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                @foreach ($promotionOuverte['classes'] as $classe)
                                    <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                            :class="selectedClasseId == '{{ $classe->id }}'
                                                ? 'border-[#b31c79] bg-purple-50 shadow'
                                                : 'border-gray-200 bg-white'"
                                            class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[9px] w-full">
                                        <div class="flex items-center">
                                            <svg class="w-3.5 h-3.5 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                            </svg>
                                            <span class="font-semibold text-gray-700 text-[9px]">{{ $classe->nom }}</span>
                                        </div>
                                        <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full">{{ $classe->auditeurs_count ?? 0 }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
 
                {{-- Classes sans promotion --}}
                @if($classesSansPromotion->isNotEmpty())
                    <div class="mt-3 mb-1">
                        <h4 class="text-[10px] font-semibold text-gray-700 px-2 py-1 border-l-2 border-orange-400 bg-orange-50 rounded-r-lg">
                            Sans promotion
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                        @foreach ($classesSansPromotion as $classe)
                            <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                    :class="selectedClasseId == '{{ $classe->id }}'
                                        ? 'border-[#b31c79] bg-purple-50 shadow'
                                        : 'border-gray-200 bg-white'"
                                    class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[9px] w-full">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                    </svg>
                                    <span class="font-semibold text-gray-700 text-[9px]">{{ $classe->nom }}</span>
                                </div>
                                <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full">{{ $classe->auditeurs_count ?? 0 }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
 
        {{-- COMPTEUR RÉSULTATS RÉDUIT --}}
        <div id="ajax-counter-container" class="px-3 py-1.5 bg-purple-50 border-b flex justify-between items-center">
            <p class="text-[10px] font-semibold text-gray-700 flex items-center">
                <svg class="w-3.5 h-3.5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <strong class="text-[#b31c79] mx-0.5">{{ $auditeurs->count() }}</strong>/<strong class="text-[#b31c79] mx-0.5">{{ $auditeurs->total() }}</strong> prospect(s)
                @if(request('classe_id'))
                    <span class="ml-1 px-1.5 py-0.5 bg-[#b31c79] text-white text-[7px] font-bold rounded-full">Filtre</span>
                @endif
            </p>
            @if(request('search') || request('classe_id'))
                <a href="{{ url()->current() }}?ecole={{ $ecoleId }}" class="text-[9px] text-[#b31c79] hover:underline flex items-center font-bold">
                    <i class="fas fa-times-circle mr-0.5 text-[8px]"></i> Reset
                </a>
            @endif
 
            {{-- DATA SYNC --}}
            <script id="ajax-auditeurs-data" type="application/json">@json($auditeurs instanceof \Illuminate\Pagination\LengthAwarePaginator ? $auditeurs->items() : $auditeurs)</script>
        </div>
 
        {{-- TABLEAU AUDITEURS RÉDUIT --}}
        <div id="ajax-table-container" class="overflow-x-auto">
            <table class="min-w-full text-[9px]">
                <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863]">
                    <tr>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">ID</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Centre</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Pays</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Nom</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Prénoms</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Téléphone</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Email</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white">Réinscription</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($auditeurs as $auditeur)
                        <tr x-show="filterRow([{{ $auditeur->classes->pluck('id')->implode(',') }}])"
                            class="hover:bg-purple-50 transition border-b border-gray-100">
                            <td class="px-1.5 py-1 font-semibold text-[#b31c79] border-r border-gray-100 text-[9px]">{{ $auditeur->Matricule ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 text-gray-600 border-r border-gray-100 text-[8px]">{{ $auditeur->centre ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 text-gray-600 border-r border-gray-100 text-[8px]">{{ $auditeur->pays_residence ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 font-medium text-gray-700 border-r border-gray-100 text-[9px]">{{ $auditeur->nom ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 text-gray-600 border-r border-gray-100 text-[8px]">{{ $auditeur->prenoms ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 text-gray-600 border-r border-gray-100 text-[8px]">
                                <div class="flex flex-col bg-gray-50 px-1 py-0.5 rounded">
                                    @if(!empty($auditeur->indicatif_pays))
                                        <span class="text-[6px] font-semibold text-white bg-purple-600/70 px-1 rounded-t">{{ $auditeur->indicatif_pays }}</span>
                                    @endif
                                    <span>{{ $auditeur->contact_tel ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="px-1.5 py-1 text-gray-600 border-r border-gray-100 text-[8px]">
                                <div class="flex items-center gap-1 bg-gray-50 px-1 py-0.5 rounded truncate max-w-[100px]">
                                    <svg class="w-2.5 h-2.5 text-[#b31c79] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="truncate" title="{{ $auditeur->mail }}">{{ $auditeur->mail ?? 'N/A' }}</span>
                                </div>
                            </td>
 
                            {{-- RÉINSCRIPTION RÉDUITE --}}
                            <td class="px-1.5 py-1">
                                <form action="{{ route('auditeur.Prospere', ['id' => $auditeur->id_auditeur]) }}"
                                      method="POST"
                                      @submit.prevent="submitReinscription($event, {{ json_encode($auditeur) }})">
                                    @csrf
 
                                    <div class="flex items-center gap-1">
                                        <select name="classe_id"
                                                required
                                                :disabled="isSubmitting"
                                                class="border border-gray-200 rounded px-1 py-0.5 text-[8px] focus:outline-none focus:border-[#b31c79] w-24">
                                            <option value="">Choisir</option>
                                            @foreach ($classesReinscription as $classe)
                                                <option value="{{ $classe->id }}">
                                                    {{ $classe->nom }}
                                                </option>
                                            @endforeach
                                        </select>
 
                                        <button type="submit"
                                                :disabled="isSubmitting"
                                                class="bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white px-1.5 py-0.5 rounded text-[8px] font-medium flex items-center gap-0.5 whitespace-nowrap">
                                            <template x-if="!isSubmitting">
                                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                                </svg>
                                            </template>
                                            <template x-if="isSubmitting">
                                                <svg class="w-2.5 h-2.5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                            </template>
                                            <span x-text="isSubmitting ? '...' : 'OK'"></span>
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-3 py-6 text-center">
                                <p class="text-gray-400 text-[9px]">Aucun prospect trouvé</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
 
        {{-- Pagination --}}
        <div id="ajax-pagination-container">
            @if(!request('classe_id'))
                <div class="px-0.5 py-0.5 bg-white border-t flex justify-center">
                    <div class="scale-[0.65] text-[8px] leading-none">
                        {{ $auditeurs->links() }}
                    </div>
                </div>
            @endif
        </div>
 
    </div>
 
</div>
 
<script>
function prospereApp(config) {
    return {
        /* -------------------- DONNÉES -------------------- */
        selectedClasseId: config.selectedClasseId || '',
        searchTerm: config.searchTerm || '',
        auditeurs: @json($auditeurs->items()),
        isSubmitting: false,
        showToast: false,
        toastMessage: '',
 
        /* -------------------- STATISTIQUES -------------------- */
        get stats() {
            const list = this.auditeurs;
            const total = list.length;
            return {
                total: total
            };
        },
 
        /* -------------------- NOTIFICATION -------------------- */
        showNotification(message, type = 'success') {
            this.toastMessage = message;
            this.showToast = true;
            setTimeout(() => { this.showToast = false; }, 3000);
        },
 
        /* -------------------- FILTRAGE -------------------- */
        submitFilters() {
            const url = new URL(window.location.href);
            url.searchParams.set('classe_id', this.selectedClasseId);
            url.searchParams.set('search', this.searchTerm);
            window.history.pushState({}, '', url);
 
            fetch(url.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
 
                    ['ajax-counter-container', 'ajax-table-container', 'ajax-pagination-container'].forEach(id => {
                        const newEl = doc.getElementById(id);
                        const curEl = document.getElementById(id);
                        if (newEl && curEl) curEl.innerHTML = newEl.innerHTML;
                    });
 
                    const dataEl = document.getElementById('ajax-auditeurs-data');
                    if (dataEl) this.auditeurs = JSON.parse(dataEl.textContent);
                })
                .catch(err => console.error('Erreur AJAX:', err));
        },
 
        filterRow(classes) {
            if (!this.selectedClasseId) return true;
            return classes.includes(Number(this.selectedClasseId));
        },
 
        get filteredAuditeurs() {
            return this.auditeurs;
        },
 
        /* -------------------- RÉINSCRIPTION -------------------- */
        async submitReinscription(event, auditeur) {
            if (this.isSubmitting) return;
 
            const form = event.target;
            const formData = new FormData(form);
 
            if (!formData.get('classe_id')) {
                this.showNotification('Sélectionnez une classe', 'error');
                return;
            }
 
            if (!confirm(`Réinscrire ${auditeur.nom} ${auditeur.prenoms} ?`)) {
                return;
            }
 
            this.isSubmitting = true;
 
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: formData
                });
 
                if (response.ok) {
                    const result = await response.json();
                    this.showNotification('Réinscription réussie !', 'success');
 
                    setTimeout(() => {
                        this.auditeurs = this.auditeurs.filter(a => a.id_auditeur !== auditeur.id_auditeur);
                        this.updatePagination();
                    }, 1500);
                } else {
                    this.showNotification('Erreur', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                this.isSubmitting = false;
            }
        },
 
        /* -------------------- EXPORT EXCEL -------------------- */
        exportExcel() {
            if (this.filteredAuditeurs.length === 0) {
                this.showNotification('Aucune donnée', 'error');
                return;
            }
 
            try {
                const wb = XLSX.utils.book_new();
                const ws_data = [
                    ["Matricule", "Centre", "Pays", "Nom", "Prénoms", "Téléphone", "Email"]
                ];
 
                this.filteredAuditeurs.forEach(a => {
                    ws_data.push([
                        a.Matricule || '', a.centre || '', a.pays_residence || '',
                        a.nom || '', a.prenoms || '', a.contact_tel || '', a.mail || ''
                    ]);
                });
 
                const ws = XLSX.utils.aoa_to_sheet(ws_data);
                XLSX.utils.book_append_sheet(wb, ws, "Prospects");
                XLSX.writeFile(wb, `Prospects_${new Date().toLocaleDateString('fr-FR').replace(/\//g, '-')}.xlsx`);
                this.showNotification('Export Excel réussi');
            } catch (error) {
                this.showNotification('Erreur export Excel', 'error');
            }
        },
 
        /* -------------------- EXPORT PDF -------------------- */
        exportPDF() {
            if (this.filteredAuditeurs.length === 0) {
                this.showNotification('Aucune donnée', 'error');
                return;
            }
 
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('l', 'mm', 'a4');
                doc.setFontSize(12);
                doc.setTextColor(179, 28, 121);
                doc.text('Liste des Prospects', 105, 10, { align: 'center' });
 
                const columns = ["Matricule", "Centre", "Pays", "Nom", "Prénoms", "Téléphone", "Email"];
                const rows = this.filteredAuditeurs.map(a => [
                    a.Matricule || 'N/A', a.centre || 'N/A', a.pays_residence || 'N/A',
                    a.nom || 'N/A', a.prenoms || 'N/A', a.contact_tel || 'N/A', a.mail || 'N/A'
                ]);
 
                doc.autoTable({
                    head: [columns],
                    body: rows,
                    startY: 15,
                    styles: { fontSize: 6, cellPadding: 1 },
                    headStyles: { fillColor: [179,28,121], fontSize: 6.5 }
                });
 
                doc.save(`Prospects_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.pdf`);
                this.showNotification('Export PDF réussi');
            } catch(err) {
                this.showNotification('Erreur export PDF', 'error');
            }
        },
 
        /* -------------------- UTILITAIRES -------------------- */
        updatePagination() {
            const counterContainer = document.getElementById('ajax-counter-container');
            if (counterContainer) {
                const countElement = counterContainer.querySelector('strong:first-child');
                const totalElement = counterContainer.querySelector('strong:last-child');
                if (countElement) countElement.textContent = this.auditeurs.length;
                if (totalElement) totalElement.textContent = this.auditeurs.length;
            }
        },
 
        /* -------------------- INITIALISATION -------------------- */
        init() {
            this.$watch('showToast', (value) => {
                if (value) setTimeout(() => { this.showToast = false; }, 3000);
            });
        }
    }
}
</script>
 
{{-- SCRIPTS EXTERNES POUR EXPORT --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
 
@push('styles')
<style>
    [x-cloak] { display: none !important; }
    .rotate-180 { transform: rotate(180deg); }
    .rotate-90 { transform: rotate(90deg); }
    tbody tr { transition: all 0.1s ease; }
    .scale-\[0\.65\] { transform: scale(0.65); }
    .scale-\[0\.65\] nav { margin: -10px; }
</style>
@endpush
 
@endsection