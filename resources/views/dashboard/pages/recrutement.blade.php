@extends('dashboard.layouts.dashboard')

@section('title', 'Recrutement')

@section('content')

<div x-data="recrutementApp({
    selectedClasseId: '{{ request('classe_id') }}',
    searchTerm: '{{ request('search') }}',
    sortField: '{{ $sortField }}',
    sortDirection: '{{ $sortDirection }}',
    period: '{{ $period }}',
    dossierStatus: '{{ $dossierStatus }}'
})" class="p-2 space-y-4 bg-gray-50 min-h-screen">

    <form id="filterForm" action="{{ url()->current() }}" method="GET" class="hidden">
        <input type="hidden" name="ecole"          value="{{ $ecoleId }}">
        <input type="hidden" name="classe_id"      :value="selectedClasseId">
        <input type="hidden" name="search"         :value="searchTerm">
        <input type="hidden" name="sort_field"     :value="sortField">
        <input type="hidden" name="sort_direction" :value="sortDirection">
        <input type="hidden" name="period"         :value="period">
        <input type="hidden" name="dossier_status" :value="dossierStatus">
    </form>

    {{-- NOTIFICATION TOAST --}}
    <div x-show="showToast"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed top-4 right-4 z-50 max-w-sm w-full bg-white rounded-lg shadow-2xl border-l-4 border-green-500 overflow-hidden"
         style="display: none;">
        <div class="p-4 flex items-center space-x-3">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-gray-900" x-text="toastMessage"></p>
            </div>
            <button @click="showToast = false" class="flex-shrink-0 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-lg shadow-sm px-3 py-1.5 inline-flex items-center gap-1.5">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <span class="text-sm font-semibold text-white">Recrutement</span>
    </div>

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">

        {{-- BARRE RECHERCHE + EXPORTS --}}
        <div class="px-2 py-1 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex items-center gap-1.5">
                <div class="relative w-48">
                    <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           x-model="searchTerm"
                           @keydown.enter.prevent="submitFilters()"
                           placeholder="Rechercher..."
                           class="w-full pl-6 pr-2 py-1 text-xs border border-gray-200 rounded focus:outline-none focus:border-[#b31c79]">
                </div>
                <button @click="searchTerm = ''; selectedClasseId = ''; period = ''; dossierStatus = ''; submitFilters()"
                        x-show="searchTerm || selectedClasseId || period || dossierStatus"
                        x-transition
                        class="px-1.5 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded transition-all text-xs"
                        title="Réinitialiser tous les filtres">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>
                <div class="flex gap-0.5">
                    <button @click="exportExcel()" class="bg-green-500 hover:bg-green-600 text-white px-1.5 py-1 rounded text-xs">Excel</button>
                    <button @click="exportPDF()"   class="bg-red-500   hover:bg-red-600   text-white px-1.5 py-1 rounded text-xs">PDF</button>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             SOUS-FILTRES : PÉRIODE + ÉTAT DOSSIER
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="px-3 py-2 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
            <div class="flex flex-wrap items-center gap-3">

                {{-- Filtre Période --}}
                <div class="flex items-center gap-1.5">
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wide flex items-center gap-1">
                        <svg class="w-3 h-3 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Période
                    </span>
                    <div class="flex gap-0.5">
                        <button @click="period = (period === '' ? '' : ''); period = ''; submitFilters()"
                                :class="period === '' ? 'bg-[#b31c79] text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-[#b31c79] hover:text-[#b31c79]'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Tout
                        </button>
                        <button @click="period = 'week'; submitFilters()"
                                :class="period === 'week' ? 'bg-[#b31c79] text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-[#b31c79] hover:text-[#b31c79]'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Semaine
                        </button>
                        <button @click="period = 'month'; submitFilters()"
                                :class="period === 'month' ? 'bg-[#b31c79] text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-[#b31c79] hover:text-[#b31c79]'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Mois
                        </button>
                        <button @click="period = 'trimestre'; submitFilters()"
                                :class="period === 'trimestre' ? 'bg-[#b31c79] text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-[#b31c79] hover:text-[#b31c79]'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Trimestre
                        </button>
                    </div>
                </div>

                {{-- Séparateur vertical --}}
                <div class="h-6 w-px bg-gray-300"></div>

                {{-- Filtre État Dossier --}}
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wide flex items-center gap-1">
                        <svg class="w-3 h-3 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Dossier
                    </span>
                    <div class="flex flex-wrap gap-0.5">
                        {{-- Tous --}}
                        <button @click="dossierStatus = ''; submitFilters()"
                                :class="dossierStatus === '' ? 'bg-gray-700 text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-gray-600 hover:text-gray-700'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Tous
                        </button>

                        {{-- Incomplet (0 et 1) --}}
                        <button @click="dossierStatus = '0,1'; submitFilters()"
        :class="dossierStatus === '0,1' ? 'bg-red-500 text-white shadow' : 'bg-white text-red-600 border border-red-300 hover:bg-red-50'"
        class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
    <i class="fas fa-times-circle text-[8px]"></i> Incomplet
</button>
                        {{-- Commencé (5) --}}
                        <button @click="dossierStatus = '5'; submitFilters()"
                                :class="dossierStatus === '5' ? 'bg-blue-500 text-white shadow' : 'bg-white text-blue-600 border border-blue-300 hover:bg-blue-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-spinner text-[8px]"></i> Commencé
                        </button>
                        {{-- Rempli (2) --}}
                        <button @click="dossierStatus = '2'; submitFilters()"
                                :class="dossierStatus === '2' ? 'bg-orange-500 text-white shadow' : 'bg-white text-orange-600 border border-orange-300 hover:bg-orange-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-folder text-[8px]"></i> Rempli
                        </button>
                        {{-- Forcé (3) --}}
                        <button @click="dossierStatus = '3'; submitFilters()"
                                :class="dossierStatus === '3' ? 'bg-yellow-500 text-white shadow' : 'bg-white text-yellow-600 border border-yellow-300 hover:bg-yellow-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-exclamation-triangle text-[8px]"></i> Forcé
                        </button>
                        {{-- Validé (4) --}}
                        <button @click="dossierStatus = '4'; submitFilters()"
                                :class="dossierStatus === '4' ? 'bg-green-500 text-white shadow' : 'bg-white text-green-600 border border-green-300 hover:bg-green-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-check-circle text-[8px]"></i> Validé
                        </button>
                    </div>
                </div>

                {{-- Indicateur filtres actifs --}}
                <template x-if="period || dossierStatus !== ''">
                    <div class="ml-auto flex items-center gap-1">
                        <span class="text-[10px] text-[#b31c79] font-semibold flex items-center gap-1 bg-pink-50 border border-pink-200 px-2 py-0.5 rounded-full">
                            <i class="fas fa-filter text-[8px]"></i>
                            Filtres actifs
                        </span>
                        <button @click="period = ''; dossierStatus = ''; submitFilters()"
                                class="text-[10px] text-gray-500 hover:text-red-500 transition underline">
                            Effacer
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- FILTRES CLASSE / PROMOTION --}}
        <div x-data="{ open: {{ request('classe_id') ? 'true' : 'false' }} }" class="border-b px-3 py-2 bg-gray-50">

            <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
                <h3 class="text-xs font-bold text-gray-800 flex items-center">
                    <svg class="w-3 h-3 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrer par Promotion
                </h3>
                <svg :class="open ? 'rotate-180' : ''" class="w-3 h-3 text-gray-600 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            @php
    $classesEcole = $ecoleChoisie
        ? $classes->filter(fn($c) => optional($c->filiere)->ecole_id === $ecoleChoisie->id)
        : $classes;

    $promotionsOuvertes   = collect();
    $anciennesPromotions  = collect();
    $classesSansPromotion = collect();

    foreach ($classesEcole as $classe) {
        $promotion = $classe->promotion;

        if (!$promotion) {
            $classesSansPromotion->push($classe);
            continue;
        }

        if ($promotion->is_open && $classe->is_open) {
    // promotion ouverte ET classe ouverte
    if (!$promotionsOuvertes->has($promotion->id)) {
        $promotionsOuvertes->put($promotion->id, ['promotion' => $promotion, 'classes' => collect()]);
    }
    $promotionsOuvertes->get($promotion->id)['classes']->push($classe);
} else {
    // promotion fermée OU classe fermée → anciennes promotions
    if (!$anciennesPromotions->has($promotion->id)) {
        $anciennesPromotions->put($promotion->id, ['promotion' => $promotion, 'classes' => collect()]);
    }
    $anciennesPromotions->get($promotion->id)['classes']->push($classe);
}
    }

    // la promotion la plus récente en premier
    $promotionsOuvertes = $promotionsOuvertes->sortByDesc(fn($g) => (string) $g['promotion']->annee_debut);
@endphp

            <div x-show="open" x-transition class="mt-3">
                <button @click="selectedClasseId = ''; submitFilters()"
                        :class="!selectedClasseId ? 'bg-[#b31c79] text-white shadow-lg' : 'bg-gray-200 text-gray-700'"
                        class="mb-3 px-3 py-2 rounded-lg hover:bg-[#b31c79] hover:text-white transition font-medium text-sm">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Toutes les Promotions
                </button>

                {{-- Anciennes Promotions --}}
                @if($anciennesPromotions->isNotEmpty())
                    <div class="mb-4" x-data="{ anciennesOpen: false }">
                        <button @click="anciennesOpen = !anciennesOpen"
                                class="w-full text-left font-bold text-xs px-2 py-2 border-l-4 border-gray-400 rounded-r-lg transition-all duration-200 flex items-center justify-between bg-gray-100 text-gray-700 hover:bg-gray-200">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1 transition-transform duration-200" :class="anciennesOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Anciennes promotions
                            </span>
                            <span class="bg-gray-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $anciennesPromotions->count() }}</span>
                        </button>

                        <div x-show="anciennesOpen" x-transition class="mt-2 pl-3 space-y-2">
                            @foreach ($anciennesPromotions->sortBy(fn ($p) => $p['promotion']->closed_at ?? \Carbon\Carbon::createFromTimestamp(0)) as $promotionId => $promoData)
                                <div x-data="{ promoOpen: false }">
                                    <button @click="promoOpen = !promoOpen"
                                            class="w-full text-left font-semibold text-xs px-2 py-1.5 border-l-4 border-gray-300 rounded-r-lg transition-all duration-200 flex items-center justify-between bg-gray-50 text-gray-600 hover:bg-gray-100">
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1 transition-transform duration-200" :class="promoOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                            {{ $promoData['promotion']->nom }}
                                            @if($promoData['promotion']->is_open)
                                                <span class="ml-1 text-[8px] font-semibold text-red-600">(classes fermées)</span>
                                            @endif
                                        </span>
                                        <span class="bg-gray-400 text-white text-xs font-semibold px-1.5 py-0.5 rounded-full">
                                            {{ $promoData['classes']->count() }} {{ $promoData['classes']->count() > 1 ? 'classes' : 'classe' }}
                                        </span>
                                    </button>
                                    <div x-show="promoOpen" x-transition class="mt-1 ml-1">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
                                            @foreach ($promoData['classes'] as $classe)
                                                    @php
                                                        $auditeursCount = $classe->auditeurs()
                                                            ->where(function($q) {
                                                                $q->whereDoesntHave('recrutement')
                                                                ->orWhereHas('recrutement', function($q) {
                                                                    $q->where('etape', '!=', 1);
                                                                });
                                                            })
                                                            ->count();
                                                    @endphp                                                <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                                        :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow-lg' : 'border-gray-200 bg-white'"
                                                        class="flex items-center justify-between border-2 rounded-lg py-2 px-2 hover:bg-purple-50 hover:shadow-md transition-all duration-200 w-full">
                                                    <div class="flex items-center">
                                                        <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-700 text-xs">{{ $classe->nom }}</span>
                                                    </div>
                                                    <span class="bg-[#b31c79] text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $auditeursCount }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Promotion Ouverte --}}
                @foreach($promotionsOuvertes as $promotionOuverte)
                    <div class="mt-3 mb-2">
                        <div class="font-bold text-xs px-2 py-2 border-l-4 border-[#b31c79] rounded-r-lg bg-purple-100 text-purple-900 flex items-center justify-between">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                {{ $promotionOuverte['promotion']->nom }}
                            </span>
                            <span class="bg-purple-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">Ouverte</span>
                        </div>
                        <div class="mt-2">
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
                                @foreach ($promotionOuverte['classes'] as $classe) 
@php
    $auditeursCount = $classe->auditeurs()
        ->where(function($q) {
            $q->whereDoesntHave('recrutement')
              ->orWhereHas('recrutement', function($q) {
                  $q->where('etape', '!=', 1);
              });
        })
        ->count();
@endphp                                    <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                            :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow-lg' : 'border-gray-200 bg-white'"
                                            class="flex items-center justify-between border-2 rounded-lg py-2 px-2 hover:bg-purple-50 hover:shadow-md transition-all duration-200 w-full">
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                            </svg>
                                            <span class="font-semibold text-gray-700 text-xs">{{ $classe->nom }}</span>
                                        </div>
                                        <span class="bg-[#b31c79] text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $auditeursCount }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Classes sans promotion --}}
                @if($classesSansPromotion->isNotEmpty())
                    <div class="mt-4 mb-2">
                        <h4 class="text-gray-700 font-bold text-xs px-2 py-1.5 border-l-4 border-orange-400 bg-orange-50 rounded-r-lg">
                            Classes sans promotion
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
                        @foreach ($classesSansPromotion as $classe)
                            @php $auditeursCount = $classe->auditeurs()->count(); @endphp
                            <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                    :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow-lg' : 'border-gray-200 bg-white'"
                                    class="flex items-center justify-between border-2 rounded-lg py-2 px-2 hover:bg-purple-50 hover:shadow-md transition-all duration-200 w-full">
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                    </svg>
                                    <span class="font-semibold text-gray-700 text-xs">{{ $classe->nom }}</span>
                                </div>
                                <span class="bg-[#b31c79] text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $auditeursCount }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- COMPTEUR RÉSULTATS --}}
        <div id="ajax-counter-container" class="px-4 py-2 bg-purple-50 border-b border-purple-100 flex justify-between items-center flex-wrap gap-2">
            <p class="text-xs font-semibold text-gray-700 flex items-center">
                <svg class="w-4 h-4 mr-2 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Affichage de <strong class="text-[#b31c79] mx-1">{{ $auditeurs->count() }}</strong> sur <strong class="text-[#b31c79] mx-1">{{ $auditeurs->total() }}</strong> auditeur(s)
            </p>

            {{-- Badges filtres actifs --}}
            <div class="flex flex-wrap gap-1">
                @if($period)
                    <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-purple-200">
                        <i class="fas fa-calendar text-[8px]"></i>
                        {{ ['week'=>'Semaine','month'=>'Mois','trimestre'=>'Trimestre'][$period] ?? $period }}
                    </span>
                @endif
                @if($dossierStatus !== null && $dossierStatus !== '')
                    @php
                        $labels = [
                            '-1' => ['Non soumis','bg-gray-100 text-gray-600'],
                            '0'  => ['Incomplet','bg-red-100 text-red-600'],
                            '1'  => ['Incomplet','bg-red-100 text-red-600'],
                            '2'  => ['Rempli','bg-orange-100 text-orange-600'],
                            '3'  => ['Forcé','bg-yellow-100 text-yellow-600'],
                            '4'  => ['Validé','bg-green-100 text-green-600'],
                            '5'  => ['Commencé','bg-blue-100 text-blue-600'],
                        ];
                        $lbl = $labels[(string)$dossierStatus] ?? ['Inconnu','bg-gray-100 text-gray-600'];
                    @endphp
                    <span class="inline-flex items-center gap-1 {{ $lbl[1] }} text-[10px] font-semibold px-2 py-0.5 rounded-full border">
                        <i class="fas fa-folder text-[8px]"></i>
                        {{ $lbl[0] }}
                    </span>
                @endif
            </div>

            @if(request('search') || request('classe_id') || request('period') || request('dossier_status') !== null)
                <a href="{{ url()->current() }}?ecole={{ $ecoleId }}" class="text-xs text-[#b31c79] hover:underline flex items-center font-bold">
                    <i class="fas fa-times-circle mr-1"></i> Réinitialiser les filtres
                </a>
            @endif

            <script id="ajax-auditeurs-data" type="application/json">@json($auditeurs instanceof \Illuminate\Pagination\LengthAwarePaginator ? $auditeurs->items() : $auditeurs)</script>
        </div>

        {{-- TABLEAU AUDITEURS --}}
        <div id="ajax-table-container" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863]">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('date')">
                            Inscription
                            <span x-show="sortField === 'date'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('matricule')">
                            Identifiants
                            <span x-show="sortField === 'matricule'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('nom')">
                            Nom
                            <span x-show="sortField === 'nom'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('prenom')">
                            Prénoms
                            <span x-show="sortField === 'prenom'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('telephone')">
                            Tel
                            <span x-show="sortField === 'telephone'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('email')">
                            Email
                            <span x-show="sortField === 'email'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('ajout')">
                            Ajout
                            <span x-show="sortField === 'ajout'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors" @click="sort('dossier')">
                            Etat Dossier
                            <span x-show="sortField === 'dossier'" class="ml-1">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-3 py-2 text-center text-xs font-bold text-white uppercase whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($auditeurs as $auditeur)
                        <tr x-show="filterRow([{{ $auditeur->classes->pluck('id')->implode(',') }}])"
                            class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 transition-all duration-200">

                            <td class="px-2 py-1 text-xs text-gray-700 border-r border-gray-200">{{ $auditeur->created_at ? $auditeur->created_at->format('d/m/Y') : 'N/A' }}</td>

                            @php
                                $r = $auditeur->recrutement;
                                $statusMap = [
                                    0 => ['text' => 'Incomplet', 'class' => 'bg-red-100 text-red-700 border border-red-300',    'icon' => 'fa-times-circle'],
                                    1 => ['text' => 'Incomplet', 'class' => 'bg-red-100 text-red-700 border border-red-300',    'icon' => 'fa-times-circle'],
                                    2 => ['text' => 'Rempli',    'class' => 'bg-orange-500 text-white',                         'icon' => 'fa-folder'],
                                    3 => ['text' => 'Forcé',     'class' => 'bg-yellow-100 text-yellow-700 border border-yellow-300', 'icon' => 'fa-exclamation-triangle'],
                                    4 => ['text' => 'Validé',    'class' => 'bg-green-500 text-white',                          'icon' => 'fa-check-circle'],
                                    5 => ['text' => 'Commencé',  'class' => 'bg-blue-500 text-white',                           'icon' => 'fa-spinner fa-spin'],
                                ];
                                $spanBgClass = 'bg-gray-100';
                                if ($r && isset($statusMap[$r->dossier])) {
                                    $spanBgClass = match((int)$r->dossier) {
                                        0, 1 => 'bg-red-200',
                                        2    => 'bg-orange-200',
                                        3    => 'bg-yellow-200',
                                        4    => 'bg-green-200',
                                        5    => 'bg-blue-200',
                                        default => 'bg-gray-100',
                                    };
                                }
                            @endphp

                            <td class="px-2 py-1 border-r border-gray-200 align-middle text-center">
                                <button @click="openModal({{ json_encode($auditeur) }})"
                                    class="w-full text-[#b31c79] hover:text-[#9c1863] font-bold hover:underline transition flex items-center justify-center">
                                    <span class="inline-flex items-center px-1.5 py-0.5 text-xs {{ $spanBgClass }} rounded">
                                        {{ $auditeur->Matricule }}
                                    </span>
                                </button>
                            </td>

                            <td class="px-2 py-1 font-semibold text-gray-800 border-r border-gray-200 text-xs">
                                {{ explode(' ', $auditeur->nom ?? '')[0] ?? 'N/A' }}
                            </td>

                            <td class="px-2 py-1 text-gray-700 border-r border-gray-200 text-xs">
                                {{ explode(' ', $auditeur->prenoms ?? '')[0] ?? 'N/A' }}
                            </td>

                            <td class="px-2 py-1 text-gray-700 border-r border-gray-200">
                                <div class="inline-flex items-center gap-1 bg-gray-50 px-1.5 py-1 rounded group hover:bg-green-50">
                                    @if(!empty($auditeur->indicatif_pays))
                                        <span class="text-[10px] font-semibold text-white bg-purple-600/70 px-1 py-0.5 rounded">{{ $auditeur->indicatif_pays }}</span>
                                    @endif
                                    @if($auditeur->contact_tel)
                                        @php
                                            $numero   = preg_replace('/[^0-9]/', '', $auditeur->contact_tel);
                                            $indicatif = preg_replace('/[^0-9]/', '', $auditeur->indicatif_pays);
                                            $fullNumber = $indicatif . $numero;
                                        @endphp
                                        <a href="https://wa.me/{{ $fullNumber }}" target="_blank"
                                           class="text-xs font-medium transition-all group-hover:text-green-600 relative">
                                            {{ $auditeur->contact_tel }}
                                            <span class="absolute left-0 -bottom-0.5 w-0 h-[1px] bg-green-500 transition-all group-hover:w-full"></span>
                                        </a>
                                    @else
                                        <span class="text-xs">N/A</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-2 py-1 text-gray-700 border-r border-gray-200">
                                <div class="flex items-center gap-1 bg-gray-50 px-1.5 py-1 rounded group hover:bg-[#fde8f4]">
                                    <svg class="w-3 h-3 text-[#b31c79] flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    @if($auditeur->mail)
                                        <a href="https://outlook.office.com/mail/deeplink/compose?to={{ $auditeur->mail }}" target="_blank"
                                           class="text-xs truncate max-w-[120px] transition-all text-gray-700 group-hover:text-[#b31c79] group-hover:underline">
                                            {{ $auditeur->mail }}
                                        </a>
                                    @else
                                        <span class="text-xs">N/A</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-2 py-1 border-r border-gray-200">
                                <span class="px-1.5 py-0.5 text-[10px] rounded-full font-semibold {{ $auditeur->statut === 0 ? 'bg-blue-100 text-blue-700' : ($auditeur->statut === 1 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ $auditeur->statut === 0 ? 'Inscription' : ($auditeur->statut === 1 ? 'Import' : 'Nouveau') }}
                                </span>
                            </td>

                            <td class="px-2 py-1 border-r border-gray-200">
                                @php
                                    if (!$r) {
                                        $statusText  = 'Non soumis';
                                        $statusClass = 'bg-gray-100 text-gray-600 border border-gray-300';
                                        $icon        = null;
                                    } elseif (isset($statusMap[$r->dossier])) {
                                        $statusText  = $statusMap[$r->dossier]['text'];
                                        $statusClass = $statusMap[$r->dossier]['class'];
                                        $icon        = $statusMap[$r->dossier]['icon'];
                                    } else {
                                        $statusText  = 'Inconnu';
                                        $statusClass = 'bg-purple-100 text-purple-700 border border-purple-300';
                                        $icon        = 'fa-question-circle';
                                    }
                                @endphp
                                <button @click="openModal({{ json_encode($auditeur) }})"
                                    class="px-1.5 py-0.5 rounded text-[10px] font-semibold transition-all cursor-pointer flex items-center gap-1 {{ $statusClass }}">
                                    @if($icon)<i class="fas {{ $icon }} text-[10px]"></i>@endif
                                    <span>{{ $statusText }}</span>
                                </button>
                            </td>

                            <td class="px-2 py-1">
                                <div class="flex items-center justify-center gap-0.5">
                                    <div class="relative group inline-block">
                                        <form action="{{ route('auditeur.login.as') }}?auditeur_id={{ $auditeur->id_auditeur }}" method="POST" target="_blank">
                                            @csrf
                                            <input type="hidden" name="auditeur_id" value="{{ $auditeur->id_auditeur }}">
                                            <button type="submit" class="bg-blue-500 text-white p-1 rounded hover:bg-blue-600 transition-all">
                                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                                </svg>
                                            </button>
                                        </form>
                                        <div class="absolute left-1/2 -translate-x-1/2 bottom-full mb-1 px-2 py-0.5 bg-gray-800 text-white text-[10px] rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                                            Connecter
                                        </div>
                                    </div>

                                    @permission('recrutement.delete')
                                        <div class="relative group inline-block">
                                            <button @click="confirmDelete('{{ $auditeur->id_auditeur }}', '{{ $auditeur->Matricule }}')"
                                                    class="bg-red-500 text-white p-1 rounded hover:bg-red-600 transition-all">
                                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                            <div class="absolute left-1/2 -translate-x-1/2 bottom-full mb-1 px-2 py-0.5 bg-gray-800 text-white text-[10px] rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                                                Supprimer
                                            </div>
                                        </div>
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center">
                                <div class="max-w-md mx-auto">
                                    <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <h4 class="text-md font-bold text-gray-700">Aucun auditeur trouvé</h4>
                                    <p class="text-gray-500 text-xs mt-1">Aucun résultat ne correspond à vos critères.</p>
                                    <button @click="searchTerm = ''; selectedClasseId = ''; period = ''; dossierStatus = ''; submitFilters()"
                                            class="mt-2 inline-flex items-center px-3 py-1.5 bg-[#b31c79] hover:bg-[#9c1863] text-white text-xs font-bold rounded transition-all">
                                        <i class="fas fa-redo mr-1"></i> Rétablir
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="ajax-pagination-container">
            @if(!request('classe_id'))
                <div class="px-4 py-2 bg-white border-t border-gray-200 text-xs">
                    {{ $auditeurs->links() }}
                </div>
            @endif
        </div>
    </div><!-- Fin carte principale -->

    {{-- ═══════════════════════════════════════════════════════════════════
         MODAL FULLPAGE DÉTAILS AUDITEUR
    ═══════════════════════════════════════════════════════════════════ --}}
    <div x-show="showModal"
         x-transition.opacity
         @click.self="closeModal"
         class="fixed inset-0 bg-black bg-opacity-90 z-50 overflow-y-auto"
         style="display: none;">

        <div @click.stop class="min-h-screen bg-white">

            {{-- HEADER FIXE --}}
            <div class="sticky top-0 z-10 bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] px-4 py-2 shadow-xl">
                <div class="max-w-7xl mx-auto flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-user-graduate mr-2"></i>
                            Dossier Complet de l'Auditeur
                        </h2>
                        <p class="text-white/90 text-xs mt-1">
                            Matricule: <span x-text="selectedAuditeur.Matricule" class="font-semibold"></span> |
                            <span x-text="selectedAuditeur.nom + ' ' + selectedAuditeur.prenoms"></span>
                        </p>
                    </div>
                    <button @click="closeModal" class="text-white hover:text-gray-200 text-xl font-bold transition transform hover:rotate-90 duration-300">&times;</button>
                </div>
            </div>

            {{-- CONTENU PRINCIPAL --}}
            <div class="max-w-7xl mx-auto p-4 space-y-4">

                {{-- SECTION 1: ÉTAT CIVIL --}}
                <div class="bg-white rounded-lg shadow-lg border-l-4 border-blue-500">
                    <div class="px-4 py-3 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-id-card mr-2 text-blue-600"></i>
                            État Civil et Informations Personnelles
                        </h3>
                    </div>
                    <div class="p-4">
                        <div class="col-span-1 md:col-span-2 lg:col-span-1 flex justify-center">
                            <div class="text-center">
                                <img :src="selectedAuditeur.photo ? `/storage/${selectedAuditeur.photo}` : `/assets/upload/img/defaut.jpg`"
                                     alt="Photo"
                                     class="w-32 h-40 object-cover rounded-lg shadow-lg border-4 border-blue-200 cursor-pointer"
                                     @click="showImageModal(selectedAuditeur.photo ? `/storage/${selectedAuditeur.photo}` : `/assets/upload/img/defaut.jpg`, 'Photo - ' + selectedAuditeur.Matricule)">
                                <p class="text-xs text-gray-500 mt-2">Cliquer pour agrandir</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                            <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Nom</label><p class="text-sm font-bold text-gray-900" x-text="selectedAuditeur.nom || 'N/A'"></p></div>
                            <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Prénoms</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.prenoms || 'N/A'"></p></div>
                            <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Date de naissance</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.date_naissance ? new Date(selectedAuditeur.date_naissance).toLocaleDateString('fr-FR') : 'N/A'"></p></div>
                            <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Lieu de naissance</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.lieu_naissance || 'N/A'"></p></div>
                            <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Nationalité</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.nationalite || 'N/A'"></p></div>
                            <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Sexe</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.sexe || 'N/A'"></p></div>
                        </div>

                        <div class="mt-4 pt-4 border-t">
                            <h4 class="text-base font-bold text-gray-800 mb-3 flex items-center"><i class="fas fa-map-marker-alt mr-2 text-green-600"></i>Résidence et Contact</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Pays de résidence</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.pays_residence || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Ville de résidence</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.ville_residence || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Adresse</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.adresse || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Email</label><p class="text-xs font-semibold text-gray-900 break-all" x-text="selectedAuditeur.mail || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Téléphone</label><p class="text-sm font-semibold text-gray-900" x-text="(selectedAuditeur.indicatif_pays || '') + ' ' + (selectedAuditeur.contact_tel || 'N/A')"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">WhatsApp</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.numero_whatsapp ? (selectedAuditeur.indicatif_whatsapp || '') + ' ' + selectedAuditeur.numero_whatsapp : 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Centre</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.centre || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Centre de séminaire</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.centre_seminaire || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Type d'inscription</label><p class="text-sm font-semibold text-gray-900 uppercase" x-text="selectedAuditeur.type_inscription || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded-lg">
                                    <label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Mot de passe (statut)</label>
                                    <div class="flex items-center">
                                        <span class="text-sm font-semibold text-gray-900 mr-2">••••••••</span>
                                        <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-800">Haché sécurisé</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t">
                            <h4 class="text-base font-bold text-gray-800 mb-3 flex items-center"><i class="fas fa-file-alt mr-2 text-purple-600"></i>Documents Administratifs</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <template x-if="selectedAuditeur.photo">
                                    <div class="bg-gray-50 p-3 rounded-lg text-center cursor-pointer hover:bg-gray-100 transition border-2 border-gray-200 hover:border-blue-500"
                                         @click="showImageModal(`/storage/${selectedAuditeur.photo}`, 'Photo - ' + selectedAuditeur.Matricule)">
                                        <i class="fas fa-image text-blue-500 text-2xl mb-2"></i>
                                        <p class="text-xs font-semibold text-gray-700">Photo d'identité</p>
                                    </div>
                                </template>
                                <template x-if="selectedAuditeur.extrait">
                                    <div class="bg-gray-50 p-3 rounded-lg text-center cursor-pointer hover:bg-gray-100 transition border-2 border-gray-200 hover:border-red-500"
                                         @click="showImageModal(`/storage/${selectedAuditeur.extrait}`, 'Extrait - ' + selectedAuditeur.Matricule)">
                                        <i class="fas fa-file-pdf text-red-500 text-2xl mb-2"></i>
                                        <p class="text-xs font-semibold text-gray-700">Extrait de naissance</p>
                                    </div>
                                </template>
                                <template x-if="selectedAuditeur.carte_nationalite">
                                    <div class="bg-gray-50 p-3 rounded-lg text-center cursor-pointer hover:bg-gray-100 transition border-2 border-gray-200 hover:border-green-500"
                                         @click="showImageModal(`/storage/${selectedAuditeur.carte_nationalite}`, 'Carte - ' + selectedAuditeur.Matricule)">
                                        <i class="fas fa-id-card text-green-500 text-2xl mb-2"></i>
                                        <p class="text-xs font-semibold text-gray-700">Carte de nationalité</p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: PARCOURS PROFESSIONNEL --}}
                <div class="bg-white rounded-lg shadow-lg border-l-4 border-orange-500">
                    <div class="px-4 py-3 bg-gradient-to-r from-orange-50 to-amber-50 border-b">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-briefcase mr-2 text-orange-600"></i>Parcours Professionnel
                        </h3>
                    </div>
                    <div class="p-4">
                        <template x-if="selectedAuditeur.parcours_professionnel">
                            <div class="mb-4">
                                <h4 class="text-base font-bold text-gray-800 mb-3">Informations Actuelles</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                    <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Employeur</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.parcours_professionnel.nom_employeur || 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Fonction</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.parcours_professionnel.fonction_occupee || 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Années d'expérience</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.parcours_professionnel.annees_experience ? selectedAuditeur.parcours_professionnel.annees_experience + ' ans' : 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded-lg md:col-span-2"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Adresse employeur</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.parcours_professionnel.adresse_employeur || 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Email employeur</label><p class="text-xs font-semibold text-gray-900 break-all" x-text="selectedAuditeur.parcours_professionnel.email_employeur || 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded-lg"><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Téléphone bureau</label><p class="text-sm font-semibold text-gray-900" x-text="selectedAuditeur.parcours_professionnel.telephone_bureau ? (selectedAuditeur.parcours_professionnel.indicatif_tel_bureau || '') + ' ' + selectedAuditeur.parcours_professionnel.telephone_bureau : 'N/A'"></p></div>
                                </div>
                            </div>
                        </template>

                        <template x-if="selectedAuditeur.experiences_professionnelles && selectedAuditeur.experiences_professionnelles.length > 0">
                            <div class="mt-4 pt-4 border-t">
                                <h4 class="text-base font-bold text-gray-800 mb-3">Expériences Professionnelles Antérieures</h4>
                                <div class="space-y-3">
                                    <template x-for="(exp, index) in selectedAuditeur.experiences_professionnelles" :key="index">
                                        <div class="bg-gradient-to-r from-orange-50 to-amber-50 p-3 rounded-lg border-l-4 border-orange-500">
                                            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Institution</label><p class="text-sm font-bold text-gray-900" x-text="exp.institution || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Fonction</label><p class="text-sm font-semibold text-gray-900" x-text="exp.fonction || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Période</label><p class="text-sm font-semibold text-gray-900" x-text="exp.periode || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Durée</label><p class="text-sm font-semibold text-gray-900" x-text="exp.annees ? exp.annees + ' ans' : 'N/A'"></p></div>
                                            </div>
                                            <div class="mt-2 pt-2 border-t border-orange-200">
                                                <div class="flex flex-wrap gap-2">
                                                    <template x-if="exp.certificat_travail">
                                                        <a :href="'/storage/' + exp.certificat_travail.replace('public/', '')" target="_blank" class="inline-flex items-center px-2 py-1 bg-[#f24c21] text-white rounded text-xs hover:bg-black transition-all shadow-sm">
                                                            <i class="fas fa-file-pdf mr-1"></i>Certificat de travail
                                                        </a>
                                                    </template>
                                                    <template x-if="exp.lettre_recommandation">
                                                        <a :href="'/storage/' + exp.lettre_recommandation.replace('public/', '')" target="_blank" class="inline-flex items-center px-2 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700 transition-all shadow-sm">
                                                            <i class="fas fa-file-pdf mr-1"></i>Lettre de recommandation
                                                        </a>
                                                    </template>
                                                    <template x-if="!exp.certificat_travail && !exp.lettre_recommandation">
                                                        <span class="text-gray-400 text-xs italic">Aucun document joint</span>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <template x-if="!selectedAuditeur.parcours_professionnel && (!selectedAuditeur.experiences_professionnelles || selectedAuditeur.experiences_professionnelles.length === 0)">
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-briefcase text-5xl mb-3 opacity-30"></i>
                                <p class="text-lg font-semibold">Aucune information professionnelle renseignée</p>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- SECTION 3: PARCOURS UNIVERSITAIRE --}}
                <div class="bg-white rounded-xl shadow-lg border-l-4 border-green-500">
                    <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b">
                        <h3 class="text-xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-graduation-cap mr-3 text-green-600"></i>Parcours Universitaire et Formations
                        </h3>
                    </div>
                    <div class="p-6">
                        <template x-if="selectedAuditeur.parcours_universitaires && selectedAuditeur.parcours_universitaires.length > 0">
                            <div class="mb-6">
                                <h4 class="text-lg font-bold text-gray-800 mb-4">Diplômes Universitaires</h4>
                                <div class="space-y-4">
                                    <template x-for="(parcours, index) in selectedAuditeur.parcours_universitaires" :key="index">
                                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-lg border-l-4 border-green-500">
                                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Diplôme</label><p class="text-base font-bold text-gray-900" x-text="parcours.diplome || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Université</label><p class="text-base font-semibold text-gray-900" x-text="parcours.universite || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Année</label><p class="text-base font-semibold text-gray-900" x-text="parcours.annee || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Niveau (Bac +)</label><p class="text-base font-semibold text-gray-900" x-text="parcours.niveau_bac ? 'Bac +' + parcours.niveau_bac : 'N/A'"></p></div>
                                            </div>
                                            <div class="mt-3 pt-3 border-t border-green-200">
                                                <template x-if="parcours.diplome_fichier">
                                                    <div class="mt-3">
                                                        <a :href="'/storage/' + parcours.diplome_fichier.replace('public/', '')" target="_blank"
                                                           class="inline-flex items-center px-4 py-2 bg-[#f24c21] text-white rounded-lg text-sm hover:bg-black transition-all shadow-md">
                                                            <i class="fas fa-external-link-alt mr-2"></i>Voir le diplôme
                                                        </a>
                                                        <template x-if="parcours.diplome_fichier.match(/\.(jpg|jpeg|png|gif|webp)$/i)">
                                                            <img :src="'/storage/' + parcours.diplome_fichier.replace('public/', '')"
                                                                 class="mt-3 max-h-40 rounded-lg border-2 border-gray-200 cursor-pointer hover:opacity-80 transition"
                                                                 @click="showImageModal('/storage/' + parcours.diplome_fichier.replace('public/', ''), parcours.diplome + ' - ' + parcours.universite)">
                                                        </template>
                                                        <template x-if="parcours.diplome_fichier.match(/\.pdf$/i)">
                                                            <iframe :src="'/storage/' + parcours.diplome_fichier.replace('public/', '')" class="mt-3 w-full rounded-lg border" style="height: 200px;" frameborder="0"></iframe>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="!parcours.diplome_fichier">
                                                    <span class="text-gray-400 text-xs italic">Aucun document joint</span>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <template x-if="selectedAuditeur.formations_certificats && selectedAuditeur.formations_certificats.length > 0">
                            <div class="mt-6 pt-6 border-t">
                                <h4 class="text-lg font-bold text-gray-800 mb-4">Formations et Certificats</h4>
                                <div class="space-y-4">
                                    <template x-for="(formation, index) in selectedAuditeur.formations_certificats" :key="index">
                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-lg border-l-4 border-blue-500">
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Diplôme/Certificat</label><p class="text-base font-bold text-gray-900" x-text="formation.diplome || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Institution</label><p class="text-base font-semibold text-gray-900" x-text="formation.institution || 'N/A'"></p></div>
                                                <div><label class="text-xs font-semibold text-gray-600 uppercase block mb-1">Année</label><p class="text-base font-semibold text-gray-900" x-text="formation.annee_obtention || 'N/A'"></p></div>
                                            </div>
                                            <div class="mt-3 pt-3 border-t border-blue-200">
                                                <template x-if="formation.attestation">
                                                    <div>
                                                        <div class="flex flex-wrap items-center gap-3">
                                                            <a :href="'/storage/' + (formation.attestation.replace('public/', ''))" target="_blank"
                                                               class="inline-flex items-center px-4 py-2 bg-[#f24c21] text-white rounded-lg text-sm hover:bg-black transition-all shadow-md">
                                                                <i class="fas fa-external-link-alt mr-2"></i>Voir l'attestation
                                                            </a>
                                                            <span class="text-xs px-2 py-1 rounded-full"
                                                                  :class="formation.attestation.match(/\.(jpg|jpeg|png|gif|webp)$/i) ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700'">
                                                                <i :class="formation.attestation.match(/\.(jpg|jpeg|png|gif|webp)$/i) ? 'fa-image' : 'fa-file-pdf'" class="mr-1"></i>
                                                                <span x-text="formation.attestation.match(/\.(jpg|jpeg|png|gif|webp)$/i) ? 'Image' : 'PDF'"></span>
                                                            </span>
                                                        </div>
                                                        <template x-if="formation.attestation.match(/\.(jpg|jpeg|png|gif|webp)$/i)">
                                                            <div class="mt-3">
                                                                <p class="text-xs font-semibold text-gray-600 mb-2">Aperçu :</p>
                                                                <img :src="'/storage/' + (formation.attestation.replace('public/', ''))"
                                                                     :alt="formation.diplome"
                                                                     class="max-w-full h-auto max-h-40 rounded-lg border-2 border-gray-200 cursor-pointer hover:opacity-80 transition"
                                                                     @click="showImageModal('/storage/' + (formation.attestation.replace('public/', '')), formation.diplome + ' - ' + formation.institution)">
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="!formation.attestation">
                                                    <span class="text-gray-400 text-xs italic">Aucun document joint</span>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <template x-if="selectedAuditeur.lettre_motivation">
                            <div class="mt-6 pt-6 border-t">
                                <h4 class="text-lg font-bold text-gray-800 mb-4">Lettre de Motivation</h4>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-sm text-gray-800 whitespace-pre-line" x-text="selectedAuditeur.lettre_motivation"></p>
                                </div>
                            </div>
                        </template>

                        <template x-if="(!selectedAuditeur.parcours_universitaires || selectedAuditeur.parcours_universitaires.length === 0) && (!selectedAuditeur.formations_certificats || selectedAuditeur.formations_certificats.length === 0) && !selectedAuditeur.lettre_motivation">
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-graduation-cap text-5xl mb-3 opacity-30"></i>
                                <p class="text-lg font-semibold">Aucune information universitaire renseignée</p>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- FOOTER ACTIONS --}}
                <div class="mt-8 pb-6 border-t pt-6">
                    <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-tasks text-purple-600"></i>Actions sur le Dossier
                    </h4>
                    <div class="flex flex-wrap gap-3 justify-between items-center">
                        <div class="flex flex-wrap gap-3">
                            <form :action="`/admin/Recrutement/{{ $ecoleChoisie?->id ?? 0 }}/${selectedAuditeur.id_auditeur}`" method="POST" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="dossier" value="3">
                                <button type="submit" class="px-4 py-2 bg-yellow-100 text-yellow-700 border border-yellow-300 hover:bg-yellow-200 rounded-lg font-semibold transition">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Dossier Forcé
                                </button>
                            </form>
                            <form :action="`/admin/Recrutement/{{ $ecoleChoisie?->id ?? 0 }}/${selectedAuditeur.id_auditeur}`" method="POST" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="dossier" value="4">
                                <button type="submit" class="px-4 py-2 bg-green-500 text-white hover:bg-green-600 rounded-lg font-semibold transition">
                                    <i class="fas fa-check-circle mr-1"></i>Dossier Validé
                                </button>
                            </form>
                        </div>
                        <button @click="closeModal" class="px-8 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <i class="fas fa-times mr-2"></i>Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DOCUMENT (Image ou PDF) --}}
    <div x-show="showImage"
         x-transition.opacity
         @click.self="showImage = false"
         class="fixed inset-0 bg-black bg-opacity-80 z-[60] flex items-center justify-center p-4"
         style="display: none;">
        <div class="bg-white p-4 rounded-lg shadow-lg max-w-4xl w-full relative">
            <button @click="showImage = false" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold text-xl transition z-10">&times;</button>
            <h2 class="text-lg font-semibold mb-3 text-center text-gray-800" x-text="imageTitle"></h2>
            <template x-if="!isDocPdf">
                <img :src="imageSrc" alt="Document" class="w-full h-auto rounded-lg border max-h-[70vh] object-contain">
            </template>
            <template x-if="isDocPdf">
                <div class="space-y-3">
                    <iframe :src="imageSrc" class="w-full rounded-lg border" style="height: 65vh;" frameborder="0"></iframe>
                    <div class="text-center">
                        <a :href="imageSrc" target="_blank" class="inline-flex items-center px-4 py-2 bg-[#b31c79] text-white rounded-lg text-sm hover:bg-[#9c1863] transition font-semibold">
                            <i class="fas fa-external-link-alt mr-2"></i>Ouvrir dans un nouvel onglet
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>{{-- fin x-data --}}

<script>
function recrutementApp(config) {
    return {
        /* ── ÉTAT ─────────────────────────────────────────────────────── */
        selectedClasseId: config.selectedClasseId || '',
        searchTerm:       config.searchTerm       || '',
        sortField:        config.sortField        || 'nom',
        sortDirection:    config.sortDirection    || 'asc',
        period:           config.period           || '',
        dossierStatus:    config.dossierStatus    || '',
        auditeurs:        @json($auditeurs->items()),
        showToast:        false,
        toastMessage:     '',

        /* ── MODALS ────────────────────────────────────────────────────── */
        showModal:        false,
        selectedAuditeur: {},
        showImage:        false,
        imageSrc:         '',
        imageTitle:       '',
        isDocPdf:         false,

        /* ── STATS ─────────────────────────────────────────────────────── */
        get stats() {
            const list  = this.auditeurs;
            const total = list.length;
            const dossierValide = list.filter(a => a.recrutement?.dossier == 4).length;
            const enAttente     = list.filter(a => a.recrutement?.dossier == 2).length;
            const recus         = list.filter(a => a.recrutement?.recu).length;
            return {
                total, dossierValide,
                dossierValidePercent: total > 0 ? ((dossierValide / total) * 100).toFixed(1) : 0,
                enAttente,
                enAttentePercent: total > 0 ? ((enAttente / total) * 100).toFixed(1) : 0,
                recus,
                recusPercent: total > 0 ? ((recus / total) * 100).toFixed(1) : 0,
            };
        },

        /* ── TRI ────────────────────────────────────────────────────────── */
        sort(field) {
            if (this.sortField === field) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortField     = field;
                this.sortDirection = 'asc';
            }
            const url = new URL(window.location.href);
            url.searchParams.set('sort_field',     this.sortField);
            url.searchParams.set('sort_direction', this.sortDirection);
            window.location.href = url.toString();
        },

        /* ── NOTIFICATION ───────────────────────────────────────────────── */
        showNotification(message, type = 'success') {
            this.toastMessage = message;
            this.showToast    = true;
            const toast = document.querySelector('[x-show="showToast"]');
            if (toast) {
                toast.classList.remove('border-green-500', 'border-red-500');
                toast.classList.add(type === 'success' ? 'border-green-500' : 'border-red-500');
            }
            setTimeout(() => { this.showToast = false; }, 3000);
        },

        /* ── FILTRAGE AJAX ──────────────────────────────────────────────── */
        submitFilters() {
            const url = new URL(window.location.href);
            url.searchParams.set('classe_id',      this.selectedClasseId);
            url.searchParams.set('search',         this.searchTerm);
            url.searchParams.set('sort_field',     this.sortField);
            url.searchParams.set('sort_direction', this.sortDirection);
            url.searchParams.set('period',         this.period);
            url.searchParams.set('dossier_status', this.dossierStatus);
            window.history.pushState({}, '', url);

            fetch(url.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    const newCounter = doc.getElementById('ajax-counter-container');
                    if (newCounter) {
                        document.getElementById('ajax-counter-container').innerHTML = newCounter.innerHTML;
                        const newData = newCounter.querySelector('#ajax-auditeurs-data');
                        if (newData) this.auditeurs = JSON.parse(newData.textContent);
                    }

                    const newTable = doc.getElementById('ajax-table-container');
                    if (newTable) document.getElementById('ajax-table-container').innerHTML = newTable.innerHTML;

                    const newPagination = doc.getElementById('ajax-pagination-container');
                    if (newPagination) document.getElementById('ajax-pagination-container').innerHTML = newPagination.innerHTML;

                    this.showNotification('Filtres appliqués avec succès');
                })
                .catch(err => {
                    console.error('Erreur filtrage:', err);
                    this.showNotification("Erreur lors de l'application des filtres", 'error');
                });
        },

        filterRow(classes) {
            if (!this.selectedClasseId) return true;
            return classes.includes(Number(this.selectedClasseId));
        },

        get filteredAuditeurs() { return this.auditeurs; },

        /* ── MODALS ─────────────────────────────────────────────────────── */
        openModal(auditeur) {
            this.selectedAuditeur      = auditeur;
            this.showModal             = true;
            document.body.style.overflow = 'hidden';
        },

        closeModal() {
            this.showModal             = false;
            this.selectedAuditeur      = {};
            document.body.style.overflow = 'auto';
        },

        showDocumentModal(src, title) {
            this.imageSrc   = src;
            this.imageTitle = title;
            this.isDocPdf   = /\.pdf$/i.test(src);
            this.showImage  = true;
        },

        showImageModal(src, title) { this.showDocumentModal(src, title); },

        /* ── SUPPRESSION ────────────────────────────────────────────────── */
        confirmDelete(id, matricule) {
            if (!confirm(`Êtes-vous sûr de vouloir supprimer l'auditeur ${matricule} ? Cette action est irréversible.`)) return;
            fetch(`/admin/recrutement/auditeur/${id}/delete`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    this.showNotification('Auditeur supprimé avec succès');
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    this.showNotification(data.message || 'Erreur lors de la suppression', 'error');
                }
            })
            .catch(() => this.showNotification('Erreur de connexion', 'error'));
        },

        /* ── UTILITAIRES ────────────────────────────────────────────────── */
        formatDate(date) {
            if (!date) return 'N/A';
            return new Date(date).toLocaleDateString('fr-FR');
        },

        getDossierStatus(recrutement) {
            if (!recrutement || !recrutement.soumis) return 'Non soumis';
            const map = { 4:'Validé', 3:'Forcé', 5:'Commencé', 2:'Rempli', 1:'Incomplet' };
            return map[recrutement.dossier] ?? 'Non soumis';
        },

        /* ── EXPORT EXCEL ───────────────────────────────────────────────── */
        exportExcel() {
            try {
                const wb      = XLSX.utils.book_new();
                const ws_data = [["Date","Matricule","Centre","Nom","Prénoms","Pays","Téléphone","Email","Statut","Reçu","Dossier"]];
                const labels  = { 0:'Inscription', 1:'Import', 2:'Nouveau' };
                this.filteredAuditeurs.forEach(a => {
                    const r = a.recrutement || {};
                    ws_data.push([
                        this.formatDate(a.created_at), a.Matricule||'', a.centre||'',
                        a.nom||'', a.prenoms||'', a.pays_residence||'',
                        a.contact_tel||'', a.mail||'',
                        labels[a.statut]||'Nouveau',
                        r.recu ? 'Reçu' : 'Pas de reçu',
                        this.getDossierStatus(r)
                    ]);
                });
                const ws = XLSX.utils.aoa_to_sheet(ws_data);
                ws['!cols'] = [{wch:12},{wch:12},{wch:15},{wch:15},{wch:15},{wch:15},{wch:15},{wch:30},{wch:12},{wch:12},{wch:15}];
                XLSX.utils.book_append_sheet(wb, ws, "Auditeurs");
                XLSX.writeFile(wb, `Recrutement_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.xlsx`);
                this.showNotification('Export Excel réussi');
            } catch (e) { this.showNotification('Erreur export Excel','error'); }
        },

        /* ── EXPORT PDF ─────────────────────────────────────────────────── */
        exportPDF() {
            try {
                const { jsPDF } = window.jspdf;
                const doc       = new jsPDF('l','mm','a4');
                doc.setFontSize(18); doc.setTextColor(179,28,121);
                doc.text("Liste des Auditeurs – Recrutement", doc.internal.pageSize.getWidth()/2, 15, { align:"center" });
                doc.setFontSize(10); doc.setTextColor(100);
                doc.text(`Exporté le: ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}`, 14, 25);
                doc.text(`Nombre d'auditeurs: ${this.filteredAuditeurs.length}`, 14, 30);
                const columns = ["Date","Matricule","Centre","Nom","Prénoms","Pays","Téléphone","Email","Statut","Reçu","Dossier"];
                const labels  = { 0:'Inscription', 1:'Import', 2:'Nouveau' };
                const rows    = this.filteredAuditeurs.map(a => {
                    const r = a.recrutement || {};
                    return [
                        this.formatDate(a.created_at), a.Matricule||'N/A', a.centre||'N/A',
                        a.nom||'N/A', a.prenoms||'N/A', a.pays_residence||'N/A',
                        a.contact_tel||'N/A', a.mail||'N/A',
                        labels[a.statut]||'Nouveau',
                        r.recu ? 'Reçu' : 'Pas de reçu',
                        this.getDossierStatus(r)
                    ];
                });
                doc.autoTable({
                    head: [columns], body: rows, startY: 35,
                    styles: { fontSize:8, cellPadding:2, overflow:'linebreak', lineColor:[200,200,200], lineWidth:0.1 },
                    headStyles: { fillColor:[179,28,121], textColor:255, fontStyle:'bold', halign:'center', fontSize:9 },
                    alternateRowStyles: { fillColor:[240,248,255] },
                    columnStyles: {0:{cellWidth:20},1:{cellWidth:20},2:{cellWidth:20},3:{cellWidth:22},4:{cellWidth:22},5:{cellWidth:20},6:{cellWidth:20},7:{cellWidth:35},8:{cellWidth:18},9:{cellWidth:18},10:{cellWidth:20}},
                    margin: { top:35, left:14, right:14 }
                });
                const pageCount = doc.internal.getNumberOfPages();
                for (let i=1;i<=pageCount;i++){
                    doc.setPage(i); doc.setFontSize(8); doc.setTextColor(150);
                    doc.text(`Page ${i} / ${pageCount}`, doc.internal.pageSize.getWidth()-20, doc.internal.pageSize.getHeight()-10, { align:"right" });
                }
                doc.save(`Recrutement_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.pdf`);
                this.showNotification('Export PDF réussi');
            } catch (e) { this.showNotification('Erreur export PDF','error'); }
        },

        /* ── INIT ───────────────────────────────────────────────────────── */
        init() {
            this.$watch('showToast', value => {
                if (value) setTimeout(() => { this.showToast = false; }, 3000);
            });
        }
    };
}
</script>

{{-- SCRIPTS EXTERNES POUR EXPORT --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

@push('styles')
<style>
[x-cloak] { display: none !important; }
.overflow-y-auto { scrollbar-width: thin; scrollbar-color: #b31c79 #f3f4f6; }
.overflow-y-auto::-webkit-scrollbar { width: 8px; }
.overflow-y-auto::-webkit-scrollbar-track { background: #f3f4f6; border-radius: 4px; }
.overflow-y-auto::-webkit-scrollbar-thumb { background: #b31c79; border-radius: 4px; }
.overflow-y-auto::-webkit-scrollbar-thumb:hover { background: #9c1863; }
.rotate-180 { transform: rotate(180deg); }
.rotate-90  { transform: rotate(90deg);  }
@keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
.animate-fade-in-up { animation: fadeInUp 0.3s ease-out; }
th { cursor: pointer; user-select: none; transition: all .2s ease; }
th:hover { background-color: #9c1863 !important; }
tbody tr { transition: all .2s ease; }
tbody tr:hover { background: linear-gradient(to right, #faf5ff, #fdf2f8); transform: translateX(5px); box-shadow: 0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06); }
</style>
@endpush

@endsection
