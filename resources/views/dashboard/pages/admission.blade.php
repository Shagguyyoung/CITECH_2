@extends('dashboard.layouts.dashboard')

@section('title', 'Admission')

@section('content')
<div class="p-3 space-y-3 bg-gray-50 min-h-screen"
     x-data="admissionApp({
        selectedClasseId: '{{ request('classe_id') }}',
        searchTerm: '{{ request('search') }}',
        sortField: '{{ $sortField }}',
        sortDirection: '{{ $sortDirection }}',
        period: '{{ $period }}',
        decisionFilter: '{{ $decisionFilter }}'
     })">

    {{-- ═══════════════════════════════════════════════════════
         TOAST
    ═══════════════════════════════════════════════════════ --}}
    <div x-show="showToast"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed top-4 right-4 z-50 max-w-sm w-full bg-white rounded-lg shadow-2xl border-l-4 border-green-500 overflow-hidden"
         style="display: none;">
        <div class="p-3 flex items-center space-x-2">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-xs font-semibold text-gray-900 flex-1" x-text="toastMessage"></p>
            <button @click="showToast = false" class="flex-shrink-0 text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════
         HEADER
    ═══════════════════════════════════════════════════════ --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-lg shadow-sm px-3 py-1.5 inline-flex items-center gap-1.5">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <span class="text-sm font-semibold text-white">Admission</span>
    </div>

    {{-- ═══════════════════════════════════════════════════════
         CARTE PRINCIPALE
    ═══════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">

        {{-- ── BARRE RECHERCHE + EXPORTS ────────────────────────── --}}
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
                <button @click="searchTerm = ''; selectedClasseId = ''; period = ''; decisionFilter = ''; submitFilters()"
                        x-show="searchTerm || selectedClasseId || period || decisionFilter !== ''"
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

        {{-- ══════════════════════════════════════════════════════
             SOUS-FILTRES : PÉRIODE + DÉCISION
        ══════════════════════════════════════════════════════ --}}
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
                        <button @click="period = ''; submitFilters()"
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

                {{-- Filtre Décision --}}
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wide flex items-center gap-1">
                        <svg class="w-3 h-3 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7l2 2 4-4"/>
                        </svg>
                        Décision
                    </span>
                    <div class="flex flex-wrap gap-0.5">
                        {{-- Toutes --}}
                        <button @click="decisionFilter = ''; submitFilters()"
                                :class="decisionFilter === '' ? 'bg-gray-700 text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-gray-600 hover:text-gray-700'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Toutes
                        </button>
                        {{-- Aucune décision (0) --}}
                        <button @click="decisionFilter = '0'; submitFilters()"
                                :class="decisionFilter === '0' ? 'bg-gray-400 text-white shadow' : 'bg-white text-gray-500 border border-gray-300 hover:border-gray-400'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-minus-circle text-[8px]"></i> Aucune
                        </button>
                        {{-- Favorable (1) --}}
                        <button @click="decisionFilter = '1'; submitFilters()"
                                :class="decisionFilter === '1' ? 'bg-green-500 text-white shadow' : 'bg-white text-green-600 border border-green-300 hover:bg-green-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-check-circle text-[8px]"></i> Favorable
                        </button>
                        {{-- Abandon (2) --}}
                        <button @click="decisionFilter = '2'; submitFilters()"
                                :class="decisionFilter === '2' ? 'bg-yellow-500 text-white shadow' : 'bg-white text-yellow-600 border border-yellow-300 hover:bg-yellow-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-exclamation-triangle text-[8px]"></i> Abandon
                        </button>
                        {{-- Repêchage (3) --}}
                        <button @click="decisionFilter = '3'; submitFilters()"
                                :class="decisionFilter === '3' ? 'bg-blue-500 text-white shadow' : 'bg-white text-blue-600 border border-blue-300 hover:bg-blue-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-redo text-[8px]"></i> Repêchage
                        </button>
                        {{-- Défavorable (4) --}}
                        <button @click="decisionFilter = '4'; submitFilters()"
                                :class="decisionFilter === '4' ? 'bg-red-500 text-white shadow' : 'bg-white text-red-600 border border-red-300 hover:bg-red-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-times-circle text-[8px]"></i> Défavorable
                        </button>
                    </div>
                </div>

                {{-- Indicateur filtres actifs --}}
                <template x-if="period || decisionFilter !== ''">
                    <div class="ml-auto flex items-center gap-1">
                        <span class="text-[10px] text-[#b31c79] font-semibold flex items-center gap-1 bg-pink-50 border border-pink-200 px-2 py-0.5 rounded-full">
                            <i class="fas fa-filter text-[8px]"></i>
                            Filtres actifs
                        </span>
                        <button @click="period = ''; decisionFilter = ''; submitFilters()"
                                class="text-[10px] text-gray-500 hover:text-red-500 transition underline">
                            Effacer
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- ── FILTRES CLASSE / PROMOTION ───────────────────────── --}}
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

            <div x-show="open" x-transition class="mt-2">

                <button @click="selectedClasseId = ''; submitFilters()"
                        :class="!selectedClasseId ? 'bg-[#b31c79] text-white shadow' : 'bg-gray-200 text-gray-700'"
                        class="mb-2 px-2 py-1.5 rounded-lg hover:bg-[#b31c79] hover:text-white transition font-medium text-xs">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Toutes les classes
                </button>

                {{-- Anciennes Promotions --}}
                @if($anciennesPromotions->isNotEmpty())
                    <div class="mb-3" x-data="{ anciennesOpen: false }">
                        <button @click="anciennesOpen = !anciennesOpen"
                                class="w-full text-left font-bold text-xs px-2 py-1.5 border-l-4 border-gray-400 rounded-r-lg flex items-center justify-between bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1 transition-transform duration-200" :class="anciennesOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Anciennes promotions
                            </span>
                            <span class="bg-gray-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">{{ $anciennesPromotions->count() }}</span>
                        </button>

                        <div x-show="anciennesOpen" x-transition class="mt-1 pl-2 space-y-1.5">
                            @foreach ($anciennesPromotions as $promotionId => $promoData)
                                <div x-data="{ promoOpen: false }">
                                    <button @click="promoOpen = !promoOpen"
                                            class="w-full text-left font-semibold text-xs px-2 py-1 border-l-4 border-gray-300 rounded-r-lg flex items-center justify-between bg-gray-50 text-gray-600 hover:bg-gray-100 transition-all">
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1 transition-transform duration-200" :class="promoOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                            {{ $promoData['promotion']->nom }}
                                            @if($promoData['promotion']->is_open)
                                                <span class="ml-1 text-[8px] font-semibold text-red-600">(classes fermées)</span>
                                            @endif
                                        </span>
                                        <span class="bg-gray-400 text-white text-[9px] font-semibold px-1.5 py-0.5 rounded-full">
                                            {{ $promoData['classes']->count() }} {{ $promoData['classes']->count() > 1 ? 'classes' : 'classe' }}
                                        </span>
                                    </button>
                                    <div x-show="promoOpen" x-transition class="mt-1 ml-1">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1.5">
                                            @foreach ($promoData['classes'] as $classe)
                                                    @php
                                            $auditeursCount = $classe->auditeurs()
                                                ->whereHas('admission', fn($q) =>
                                                    $q->where(fn($sub) =>
                                                        $sub->whereIn('Dec_co', [1, 2])->orWhere('decision', 1)
                                                    )
                                                )
                                                ->where(function($q) {
                                                    $q->where('etape', '!=', 1)
                                                    ->orWhereNull('etape');
                                                })
                                                ->count();
                                        @endphp
                                                <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                                        :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow' : 'border-gray-200 bg-white'"
                                                        class="flex items-center justify-between border rounded-lg py-1.5 px-2 hover:bg-purple-50 hover:shadow transition-all w-full">
                                                    <div class="flex items-center">
                                                        <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-700 text-[10px]">{{ $classe->nom }}</span>
                                                    </div>
                                                    <span class="bg-[#b31c79] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">{{ $auditeursCount }}</span>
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
                    <div class="mb-2">
                        <div class="font-bold text-xs px-2 py-1.5 border-l-4 border-[#b31c79] rounded-r-lg bg-purple-100 text-purple-900 flex items-center justify-between">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                {{ $promotionOuverte['promotion']->nom }}
                            </span>
                            <span class="bg-purple-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">Ouverte</span>
                        </div>
                        <div class="mt-1.5">
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1.5">
                                @foreach ($promotionOuverte['classes'] as $classe)
                                    @php
    $auditeursCount = $classe->auditeurs()
        ->whereHas('admission', fn($q) =>
            $q->where(fn($sub) =>
                $sub->whereIn('Dec_co', [1, 2])->orWhere('decision', 1)
            )
        )
        ->where(function($q) {
            $q->where('etape', '!=', 1)
              ->orWhereNull('etape');
        })
        ->count();
@endphp
                                    <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                            :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow' : 'border-gray-200 bg-white'"
                                            class="flex items-center justify-between border rounded-lg py-1.5 px-2 hover:bg-purple-50 hover:shadow transition-all w-full">
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                            </svg>
                                            <span class="font-semibold text-gray-700 text-[10px]">{{ $classe->nom }}</span>
                                        </div>
                                        <span class="bg-[#b31c79] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">{{ $auditeursCount }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Classes sans promotion --}}
                @if($classesSansPromotion->isNotEmpty())
                    <div class="mt-3 mb-1">
                        <h4 class="text-gray-700 font-bold text-xs px-2 py-1 border-l-4 border-orange-400 bg-orange-50 rounded-r-lg">
                            Classes sans promotion
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1.5">
                        @foreach ($classesSansPromotion as $classe)
                            @php
                                $auditeursCount = $classe->auditeurs()
                                    ->whereHas('admission', fn($q) =>
                                        $q->where(fn($sub) =>
                                            $sub->whereIn('Dec_co', [1, 2])->orWhere('decision', 1)
                                        )
                                    )->count();
                            @endphp
                            <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                    :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow' : 'border-gray-200 bg-white'"
                                    class="flex items-center justify-between border rounded-lg py-1.5 px-2 hover:bg-purple-50 hover:shadow transition-all w-full">
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                    </svg>
                                    <span class="font-semibold text-gray-700 text-[10px]">{{ $classe->nom }}</span>
                                </div>
                                <span class="bg-[#b31c79] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">{{ $auditeursCount }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>

        {{-- ── COMPTEUR RÉSULTATS ────────────────────────────────── --}}
        <div class="px-3 py-1.5 bg-purple-50 border-b border-purple-100 flex justify-between items-center flex-wrap gap-2">
            <p class="text-xs font-semibold text-gray-700 flex items-center">
                <svg class="w-3 h-3 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Affichage de <strong class="text-[#b31c79] mx-1">{{ $admissions->count() }}</strong>
                sur <strong class="text-[#b31c79] mx-1">{{ $admissions->total() }}</strong> admission(s)
                @if(request('classe_id'))
                    <span class="ml-2 px-1.5 py-0.5 bg-[#b31c79] text-white text-[9px] font-bold rounded-full">Filtre actif</span>
                @endif
            </p>

            {{-- Badges filtres actifs --}}
            <div class="flex flex-wrap gap-1">
                @if($period)
                    <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-purple-200">
                        <i class="fas fa-calendar text-[8px]"></i>
                        {{ ['week' => 'Semaine', 'month' => 'Mois', 'trimestre' => 'Trimestre'][$period] ?? $period }}
                    </span>
                @endif
                @if($decisionFilter !== null && $decisionFilter !== '')
                    @php
                        $decLabels = [
                            '0' => ['Aucune',      'bg-gray-100 text-gray-600'],
                            '1' => ['Favorable',   'bg-green-100 text-green-600'],
                            '2' => ['Abandon',     'bg-yellow-100 text-yellow-600'],
                            '3' => ['Repêchage',   'bg-blue-100 text-blue-600'],
                            '4' => ['Défavorable', 'bg-red-100 text-red-600'],
                        ];
                        $lbl = $decLabels[(string) $decisionFilter] ?? ['Inconnu', 'bg-gray-100 text-gray-600'];
                    @endphp
                    <span class="inline-flex items-center gap-1 {{ $lbl[1] }} text-[10px] font-semibold px-2 py-0.5 rounded-full border">
                        <i class="fas fa-gavel text-[8px]"></i>
                        {{ $lbl[0] }}
                    </span>
                @endif
            </div>

            @if(request('search') || request('classe_id') || request('period') || request('decision') !== null)
                <a href="{{ url()->current() }}?ecole={{ $ecoleId }}"
                   class="text-[10px] text-[#b31c79] hover:underline flex items-center font-bold">
                    <i class="fas fa-times-circle mr-1"></i> Réinitialiser
                </a>
            @endif
        </div>

        {{-- ── TABLEAU ───────────────────────────────────────────── --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-xs">
                <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863]">
                    <tr>
                        <th class="px-2 py-1.5 text-left text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('matricule')">
                            ID
                            <span x-show="sortField === 'matricule'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('nom')">
                            Nom
                            <span x-show="sortField === 'nom'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('prenom')">
                            Prénom
                            <span x-show="sortField === 'prenom'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('acces')">
                            Accès
                            <span x-show="sortField === 'acces'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('date')">
                            Date
                            <span x-show="sortField === 'date'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-center text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('score')">
                            Score
                            <span x-show="sortField === 'score'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-center text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('centre')">
                            Centre
                            <span x-show="sortField === 'centre'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-center text-[9px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863]"
                            @click="sort('decision')" colspan="2">
                            Décision
                            <span x-show="sortField === 'decision'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($admissions as $admission)
                    <tr x-data="{
                            decision: {{ $admission->decision ?? 0 }},
                            centre_seminaire: '{{ addslashes($admission->auditeur->centre_seminaire ?? '') }}',
                            loading: false,
                            centresRegionaux: [
                                'Prétoria','Alger','Luanda','Cotonou','Gaborone','Ouagadougou','Gitega','Praia',
                                'Yaoundé','Bangui','Moroni','Brazzaville','Abidjan','Djibouti','Égypte','Asmara',
                                'Mbabané','Addis Abeba','Libreville','Banjul','Accra','Conakry','Bissao','Malabo',
                                'Nairobi','Maséru','Monrovia','Libye','Antananarivo','Lilongwé','Bamako','Maroc',
                                'Port-Louis','Nouakchott','Maputo','Windhoek','Niamey','Abuja','Kampala','Kinshasa',
                                'Kigali','Sao Tomé','Dakar','Victoria','Freetown','Mogadiscio','Khartoum','Djouba',
                                'Dodoma','Ndjamena','Lomé','Tunisie','Lusaka','Hararé','Buenos Aires','Nassau',
                                'Bridgetown','Belmopan','La Paz','Brasilia','Ottawa','Santiago','Bogota',
                                'San José','La Havane','Roseau','Quito','Washington','Guatémala','Georgetown',
                                'Port-au-Prince','Tégucigalpa','Kingston','Mexico','Managua','Panama','Lima',
                                'Saint-Domingue','San Salvador','Paramaribo','Montévidéo','Caracas','Tirana',
                                'Berlin','Andorre-la-Vieille','Vienne','Bruxelles','Sofia','Zagreb','Copenhague',
                                'Madrid','Paris','Rome','Lisbonne','Londres','Berne','Kaboul','Pékin',
                                'New Delhi','Jakarta','Tokyo','Islamabad','Bangkok','Hanoï','Riyad',
                                'Abou Dabi','Téhéran','Bagdad','Tel-aviv','Amman','Liban','Doha','Sanaa'
                            ]
                        }"
                        class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 transition-all"
                        x-show="filterRow([{{ $admission->auditeur->classes->pluck('id')->implode(',') }}])">

                        {{-- Matricule --}}
                        <td class="px-2 py-1.5 border-r border-gray-100 whitespace-nowrap">
                            <span class="inline-flex items-center px-1.5 py-0.5 bg-gray-100 rounded text-[9px] font-bold text-[#b31c79] cursor-pointer hover:bg-gray-200"
                                  @click="openModal({{ json_encode($admission->auditeur) }})">
                                {{ $admission->auditeur->Matricule ?? 'N/A' }}
                            </span>
                        </td>

                        {{-- Nom --}}
                        <td class="px-2 py-1.5 font-semibold text-gray-800 border-r border-gray-100 whitespace-nowrap cursor-pointer hover:text-[#b31c79] text-[9px]"
                            @click="openModal({{ json_encode($admission->auditeur) }})">
                            {{ $admission->auditeur->nom ?? 'N/A' }}
                        </td>

                        {{-- Prénom --}}
                        <td class="px-2 py-1.5 text-gray-700 border-r border-gray-100 whitespace-nowrap cursor-pointer hover:text-[#b31c79] text-[9px]"
                            @click="openModal({{ json_encode($admission->auditeur) }})">
                            {{ $admission->auditeur->prenoms ?? 'N/A' }}
                        </td>

                        {{-- Accès --}}
                        <td class="px-2 py-1.5 border-r border-gray-100 whitespace-nowrap">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[8px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $admission->auditeur->genre_dossier ?? 'N/A' }}
                            </span>
                        </td>

                        {{-- Date --}}
                        <td class="px-2 py-1.5 text-gray-700 border-r border-gray-100 whitespace-nowrap text-[9px]">
                            {{ $admission->test_date ? \Carbon\Carbon::parse($admission->test_date)->format('d/m/Y') : 'N/A' }}
                        </td>

                        {{-- Score --}}
                        <td class="px-2 py-1.5 text-center border-r border-gray-100 whitespace-nowrap"
                            x-data="{
                                decCo: {{ $admission->Dec_co ?? 0 }},
                                scoreFinal: {{ $admission->test_scoreFinal ?? 0 }},
                                scoreMax: {{ $admission->test_scoreMax ?? 0 }},
                                decisionVal: {{ $admission->decision ?? 0 }},
                                afficherScore() {
                                    return [1,2].includes(this.decCo) || this.decisionVal == 1;
                                },
                                color() {
                                    if (!this.afficherScore()) return 'text-gray-400';
                                    return this.scoreFinal >= 70
                                        ? 'text-green-600'
                                        : (this.scoreFinal >= 40 ? 'text-orange-600' : 'text-red-600');
                                },
                                percentage() {
                                    return this.afficherScore() && this.scoreMax > 0
                                        ? Math.round((this.scoreFinal / this.scoreMax) * 100)
                                        : 0;
                                }
                            }">
                            <span class="text-[9px] font-bold" :class="color()"
                                  x-text="afficherScore() ? scoreFinal.toFixed(1) : '-'"></span>
                            <span class="text-[8px] text-gray-500 ml-0.5"
                                  x-show="percentage() > 0"
                                  x-text="percentage() + '%'"></span>
                        </td>

                        {{-- Centre --}}
                        <td class="px-2 py-1.5 border-r border-gray-100 whitespace-nowrap text-center">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[8px] font-semibold"
                                  :class="{
                                      'bg-blue-100 text-blue-700 border border-blue-200': centre_seminaire,
                                      'bg-gray-100 text-gray-700 border border-gray-200': !centre_seminaire
                                  }">
                                <span x-text="centre_seminaire
                                    ? centre_seminaire.substring(0,8) + (centre_seminaire.length > 8 ? '…' : '')
                                    : '-'">
                                </span>
                            </span>
                        </td>

                        {{-- Décision + Centre séminaire --}}
                        <td class="px-2 py-1.5 border-r border-gray-100 whitespace-nowrap">
                            <div class="flex flex-col gap-1 min-w-[140px]">
                                <div class="flex items-center gap-1">
                                    <select x-model="decision"
                                            :disabled="loading"
                                            class="border rounded px-1.5 py-0.5 text-[8px] font-semibold flex-1"
                                            :class="{
                                                'bg-green-50 text-green-700 border-green-300':   decision == 1,
                                                'bg-yellow-50 text-yellow-700 border-yellow-300': decision == 2,
                                                'bg-blue-50 text-blue-700 border-blue-300':      decision == 3,
                                                'bg-red-50 text-red-700 border-red-300':         decision == 4,
                                                'bg-gray-50 text-gray-700 border-gray-200':      decision == 0
                                            }">
                                        <option value="0">-</option>
                                        <option value="1">✓ Favorable</option>
                                        <option value="2">⚠ Abandon</option>
                                        <option value="3">↻ Repêchage</option>
                                        <option value="4">✗ Défavorable</option>
                                    </select>

                                    <button @click="loading = true; $dispatch('update-decision', {
                                                auditeurId: {{ $admission->auditeur->id_auditeur }},
                                                decision: decision,
                                                centreSeminaire: centre_seminaire,
                                                button: $el
                                            })"
                                            :disabled="loading"
                                            class="px-1.5 py-0.5 bg-[#b31c79] text-white text-[8px] rounded hover:bg-[#9c1863] transition-all">
                                        <i class="fas fa-check" x-show="!loading"></i>
                                        <i class="fas fa-spinner fa-spin" x-show="loading"></i>
                                    </button>
                                </div>

                                <select x-model="centre_seminaire"
                                        :disabled="loading"
                                        class="w-full px-1.5 py-0.5 rounded text-[7px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    <option value="">Centre</option>
                                    <template x-for="centre in [...centresRegionaux].sort()" :key="centre">
                                        <option :value="centre"
                                                x-text="centre.substring(0,12) + (centre.length > 12 ? '…' : '')">
                                        </option>
                                    </template>
                                </select>
                            </div>
                        </td>

                        {{-- Bouton dossier --}}
                        <td class="px-2 py-1.5 whitespace-nowrap">
                            <button @click="openModal({{ json_encode($admission->auditeur) }})"
                                    class="bg-blue-500 text-white p-1.5 rounded hover:bg-blue-600 shadow-sm"
                                    title="Voir le dossier">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-gray-500 text-xs mb-2">Aucune admission trouvée</p>
                            <button @click="searchTerm = ''; selectedClasseId = ''; period = ''; decisionFilter = ''; submitFilters()"
                                    class="inline-flex items-center px-3 py-1.5 bg-[#b31c79] text-white text-xs font-bold rounded-lg">
                                <i class="fas fa-redo mr-1"></i> Réinitialiser
                            </button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── PAGINATION ────────────────────────────────────────── --}}
        @if(!request('classe_id'))
            <div class="px-3 py-2 bg-white border-t border-gray-200 text-xs">
                {{ $admissions->withQueryString()->links() }}
            </div>
        @endif

    </div>{{-- fin carte principale --}}

    {{-- ═══════════════════════════════════════════════════════
         MODAL DOSSIER COMPLET
    ═══════════════════════════════════════════════════════ --}}
    <div x-show="showModal"
         x-transition.opacity
         @click.self="closeModal"
         class="fixed inset-0 bg-black bg-opacity-90 z-50 overflow-y-auto"
         style="display: none;">

        <div @click.stop class="min-h-screen bg-white">

            <div class="sticky top-0 z-10 bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] px-4 py-2 shadow-xl">
                <div class="max-w-7xl mx-auto flex justify-between items-center">
                    <div>
                        <h2 class="text-base font-bold text-white flex items-center">
                            <i class="fas fa-user-graduate mr-2"></i>Dossier Complet de l'Auditeur
                        </h2>
                        <p class="text-white/90 text-[10px] mt-0.5">
                            Matricule : <span x-text="selectedAuditeur.Matricule" class="font-semibold"></span> |
                            <span x-text="selectedAuditeur.nom + ' ' + selectedAuditeur.prenoms"></span>
                        </p>
                    </div>
                    <button @click="closeModal" class="text-white hover:text-gray-200 text-2xl font-bold transition transform hover:rotate-90 duration-300">&times;</button>
                </div>
            </div>

            <div class="max-w-7xl mx-auto p-4 space-y-4" x-show="selectedAuditeur" x-cloak>

                {{-- SECTION 1 : ÉTAT CIVIL --}}
                <div class="bg-white rounded-lg shadow border-l-4 border-blue-500">
                    <div class="px-4 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                        <h3 class="text-sm font-bold text-gray-800 flex items-center">
                            <i class="fas fa-id-card mr-2 text-blue-600"></i>État Civil et Informations Personnelles
                        </h3>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="col-span-1 flex justify-center">
                                <div class="text-center">
                                    <img :src="selectedAuditeur.photo ? `/storage/${selectedAuditeur.photo}` : `/assets/upload/img/defaut.jpg`"
                                         alt="Photo"
                                         class="w-28 h-32 object-cover rounded shadow border-2 border-blue-200 cursor-pointer"
                                         @click="showDocumentModal(selectedAuditeur.photo ? `/storage/${selectedAuditeur.photo}` : `/assets/upload/img/defaut.jpg`, 'Photo - ' + selectedAuditeur.Matricule)">
                                    <p class="text-[9px] text-gray-500 mt-1">Cliquer pour agrandir</p>
                                </div>
                            </div>
                            <div class="col-span-3 grid grid-cols-2 md:grid-cols-3 gap-3">
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase block">Nom</label><p class="text-sm font-bold" x-text="selectedAuditeur.nom || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase block">Prénoms</label><p class="text-sm font-semibold" x-text="selectedAuditeur.prenoms || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase block">Date naissance</label><p class="text-xs" x-text="selectedAuditeur.date_naissance ? new Date(selectedAuditeur.date_naissance).toLocaleDateString('fr-FR') : 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase block">Lieu naissance</label><p class="text-xs" x-text="selectedAuditeur.lieu_naissance || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase block">Nationalité</label><p class="text-xs" x-text="selectedAuditeur.nationalite || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase block">Sexe</label><p class="text-xs" x-text="selectedAuditeur.sexe || 'N/A'"></p></div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t">
                            <h4 class="text-xs font-bold text-gray-800 mb-3 flex items-center"><i class="fas fa-map-marker-alt mr-2 text-green-600"></i>Résidence et Contact</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Pays</label><p class="text-xs" x-text="selectedAuditeur.pays_residence || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Ville</label><p class="text-xs" x-text="selectedAuditeur.ville_residence || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Adresse</label><p class="text-xs truncate" x-text="selectedAuditeur.adresse || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Email</label><p class="text-xs truncate" x-text="selectedAuditeur.mail || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Téléphone</label><p class="text-xs" x-text="(selectedAuditeur.indicatif_pays || '') + ' ' + (selectedAuditeur.contact_tel || 'N/A')"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">WhatsApp</label><p class="text-xs" x-text="selectedAuditeur.numero_whatsapp ? (selectedAuditeur.indicatif_whatsapp || '') + ' ' + selectedAuditeur.numero_whatsapp : 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Centre</label><p class="text-xs" x-text="selectedAuditeur.centre || 'N/A'"></p></div>
                                <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Type inscription</label><p class="text-xs uppercase" x-text="selectedAuditeur.type_inscription || 'N/A'"></p></div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t">
                            <h4 class="text-xs font-bold text-gray-800 mb-3 flex items-center"><i class="fas fa-file-alt mr-2 text-purple-600"></i>Documents Administratifs</h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                <template x-if="selectedAuditeur.photo">
                                    <div class="bg-gray-50 p-2 rounded text-center cursor-pointer hover:bg-gray-100 border border-gray-200 hover:border-blue-500 transition"
                                         @click="showDocumentModal(`/storage/${selectedAuditeur.photo}`, 'Photo - ' + selectedAuditeur.Matricule)">
                                        <i class="fas fa-image text-blue-500 text-lg mb-1"></i>
                                        <p class="text-[9px] font-semibold">Photo d'identité</p>
                                    </div>
                                </template>
                                <template x-if="selectedAuditeur.extrait">
                                    <div class="bg-gray-50 p-2 rounded text-center cursor-pointer hover:bg-gray-100 border border-gray-200 hover:border-red-500 transition"
                                         @click="showDocumentModal(`/storage/${selectedAuditeur.extrait}`, 'Extrait - ' + selectedAuditeur.Matricule)">
                                        <i class="fas fa-file-pdf text-red-500 text-lg mb-1"></i>
                                        <p class="text-[9px] font-semibold">Extrait de naissance</p>
                                    </div>
                                </template>
                                <template x-if="selectedAuditeur.carte_nationalite">
                                    <div class="bg-gray-50 p-2 rounded text-center cursor-pointer hover:bg-gray-100 border border-gray-200 hover:border-green-500 transition"
                                         @click="showDocumentModal(`/storage/${selectedAuditeur.carte_nationalite}`, 'Carte - ' + selectedAuditeur.Matricule)">
                                        <i class="fas fa-id-card text-green-500 text-lg mb-1"></i>
                                        <p class="text-[9px] font-semibold">Carte de nationalité</p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2 : PARCOURS PROFESSIONNEL --}}
                <div class="bg-white rounded-lg shadow border-l-4 border-orange-500">
                    <div class="px-4 py-2 bg-gradient-to-r from-orange-50 to-amber-50 border-b">
                        <h3 class="text-sm font-bold text-gray-800 flex items-center">
                            <i class="fas fa-briefcase mr-2 text-orange-600"></i>Parcours Professionnel
                        </h3>
                    </div>
                    <div class="p-4">
                        <template x-if="selectedAuditeur.parcours_professionnel">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800 mb-2">Informations Actuelles</h4>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Employeur</label><p class="text-xs" x-text="selectedAuditeur.parcours_professionnel.nom_employeur || 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Fonction</label><p class="text-xs" x-text="selectedAuditeur.parcours_professionnel.fonction_occupee || 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Expérience</label><p class="text-xs" x-text="selectedAuditeur.parcours_professionnel.annees_experience ? selectedAuditeur.parcours_professionnel.annees_experience + ' ans' : 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded md:col-span-2"><label class="text-[9px] font-semibold text-gray-600 uppercase">Adresse</label><p class="text-xs" x-text="selectedAuditeur.parcours_professionnel.adresse_employeur || 'N/A'"></p></div>
                                    <div class="bg-gray-50 p-2 rounded"><label class="text-[9px] font-semibold text-gray-600 uppercase">Tél bureau</label><p class="text-xs" x-text="selectedAuditeur.parcours_professionnel.telephone_bureau ? (selectedAuditeur.parcours_professionnel.indicatif_tel_bureau || '') + ' ' + selectedAuditeur.parcours_professionnel.telephone_bureau : 'N/A'"></p></div>
                                </div>
                            </div>
                        </template>
                        <template x-if="selectedAuditeur.experiences_professionnelles && selectedAuditeur.experiences_professionnelles.length > 0">
                            <div class="mt-4 pt-4 border-t">
                                <h4 class="text-xs font-bold text-gray-800 mb-2">Expériences Antérieures</h4>
                                <div class="space-y-2">
                                    <template x-for="(exp, index) in selectedAuditeur.experiences_professionnelles" :key="index">
                                        <div class="bg-orange-50 p-2 rounded border-l-2 border-orange-500">
                                            <div class="grid grid-cols-2 gap-2">
                                                <div><p class="text-[9px] font-bold" x-text="exp.institution || 'N/A'"></p><p class="text-[8px]" x-text="exp.fonction || 'N/A'"></p></div>
                                                <div><p class="text-[8px]"><span class="font-semibold">Période:</span> <span x-text="exp.periode || 'N/A'"></span></p></div>
                                            </div>
                                            <div class="mt-1 pt-1 border-t border-orange-200 flex flex-wrap gap-1">
                                                <template x-if="exp.certificat_travail">
                                                    <a :href="'/storage/' + exp.certificat_travail.replace('public/', '')" target="_blank" class="text-[8px] bg-[#f24c21] text-white px-1.5 py-0.5 rounded">Certificat</a>
                                                </template>
                                                <template x-if="exp.lettre_recommandation">
                                                    <a :href="'/storage/' + exp.lettre_recommandation.replace('public/', '')" target="_blank" class="text-[8px] bg-green-600 text-white px-1.5 py-0.5 rounded">Recommandation</a>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="!selectedAuditeur.parcours_professionnel && (!selectedAuditeur.experiences_professionnelles || selectedAuditeur.experiences_professionnelles.length === 0)">
                            <div class="text-center py-4 text-gray-500">
                                <i class="fas fa-briefcase text-3xl mb-2 opacity-30"></i>
                                <p class="text-xs">Aucune information professionnelle</p>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- SECTION 3 : PARCOURS UNIVERSITAIRE --}}
                <div class="bg-white rounded-lg shadow border-l-4 border-green-500">
                    <div class="px-4 py-2 bg-gradient-to-r from-green-50 to-emerald-50 border-b">
                        <h3 class="text-sm font-bold text-gray-800 flex items-center">
                            <i class="fas fa-graduation-cap mr-2 text-green-600"></i>Parcours Universitaire et Formations
                        </h3>
                    </div>
                    <div class="p-4">
                        <template x-if="selectedAuditeur.parcours_universitaires && selectedAuditeur.parcours_universitaires.length > 0">
                            <div>
                                <h4 class="text-xs font-bold text-gray-800 mb-2">Diplômes Universitaires</h4>
                                <div class="space-y-2">
                                    <template x-for="(p, index) in selectedAuditeur.parcours_universitaires" :key="index">
                                        <div class="bg-green-50 p-2 rounded border-l-2 border-green-500">
                                            <div class="grid grid-cols-2 gap-2">
                                                <div><p class="text-[9px] font-bold" x-text="p.diplome || 'N/A'"></p><p class="text-[8px]" x-text="p.universite || 'N/A'"></p></div>
                                                <div><p class="text-[8px]" x-text="p.annee ? 'Année : ' + p.annee : ''"></p><p class="text-[8px]" x-text="p.niveau_bac ? 'Bac +' + p.niveau_bac : ''"></p></div>
                                            </div>
                                            <template x-if="p.diplome_fichier">
                                                <div class="mt-1 pt-1 border-t border-green-200">
                                                    <a :href="'/storage/' + p.diplome_fichier.replace('public/', '')" target="_blank" class="text-[8px] bg-[#f24c21] text-white px-1.5 py-0.5 rounded">Voir le diplôme</a>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="selectedAuditeur.formations_certificats && selectedAuditeur.formations_certificats.length > 0">
                            <div class="mt-4 pt-4 border-t">
                                <h4 class="text-xs font-bold text-gray-800 mb-2">Formations et Certificats</h4>
                                <div class="space-y-2">
                                    <template x-for="(f, index) in selectedAuditeur.formations_certificats" :key="index">
                                        <div class="bg-blue-50 p-2 rounded border-l-2 border-blue-500">
                                            <div class="grid grid-cols-2 gap-2">
                                                <div><p class="text-[9px] font-bold" x-text="f.diplome || 'N/A'"></p><p class="text-[8px]" x-text="f.institution || 'N/A'"></p></div>
                                                <div><p class="text-[8px]" x-text="f.annee_obtention ? 'Année : ' + f.annee_obtention : ''"></p></div>
                                            </div>
                                            <template x-if="f.attestation">
                                                <div class="mt-1 pt-1 border-t border-blue-200">
                                                    <a :href="'/storage/' + f.attestation.replace('public/', '')" target="_blank" class="text-[8px] bg-[#f24c21] text-white px-1.5 py-0.5 rounded">Voir l'attestation</a>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="selectedAuditeur.lettre_motivation">
                            <div class="mt-4 pt-4 border-t">
                                <h4 class="text-xs font-bold text-gray-800 mb-2">Lettre de Motivation</h4>
                                <div class="bg-gray-50 p-3 rounded max-h-32 overflow-y-auto text-[9px]">
                                    <p x-text="selectedAuditeur.lettre_motivation"></p>
                                </div>
                            </div>
                        </template>
                        <template x-if="(!selectedAuditeur.parcours_universitaires || !selectedAuditeur.parcours_universitaires.length) && (!selectedAuditeur.formations_certificats || !selectedAuditeur.formations_certificats.length) && !selectedAuditeur.lettre_motivation">
                            <div class="text-center py-4 text-gray-500">
                                <i class="fas fa-graduation-cap text-3xl mb-2 opacity-30"></i>
                                <p class="text-xs">Aucune information universitaire</p>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="pt-4 border-t flex justify-end">
                    <button @click="closeModal" class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded font-semibold text-xs">
                        <i class="fas fa-times mr-1"></i>Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════
         MODAL DOCUMENT
    ═══════════════════════════════════════════════════════ --}}
    <div x-show="showDocument"
         x-transition.opacity
         @click.self="showDocument = false"
         class="fixed inset-0 bg-black bg-opacity-80 z-[60] flex items-center justify-center p-2"
         style="display: none;">
        <div class="bg-white p-2 rounded-lg shadow max-w-2xl w-full relative">
            <button @click="showDocument = false" class="absolute top-1 right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm">&times;</button>
            <h2 class="text-xs font-semibold mb-2 text-center" x-text="documentTitle"></h2>
            <template x-if="!isDocumentPdf">
                <img :src="documentSrc" alt="Document" class="w-full h-auto rounded max-h-[50vh] object-contain">
            </template>
            <template x-if="isDocumentPdf">
                <div>
                    <iframe :src="documentSrc" class="w-full rounded" style="height:50vh;" frameborder="0"></iframe>
                    <div class="text-center mt-2">
                        <a :href="documentSrc" target="_blank" class="text-[9px] bg-[#b31c79] text-white px-2 py-1 rounded">Ouvrir</a>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>{{-- fin x-data --}}

<script>
function admissionApp(config) {
    return {
        /* ── DONNÉES ── */
        selectedClasseId: config.selectedClasseId || '',
        searchTerm:       config.searchTerm       || '',
        sortField:        config.sortField        || 'nom',
        sortDirection:    config.sortDirection    || 'asc',
        period:           config.period           || '',
        decisionFilter:   config.decisionFilter   || '',
        admissions:       @json($admissions->items()),
        showToast:        false,
        toastMessage:     '',

        /* ── MODALS ── */
        showModal:        false,
        selectedAuditeur: {},
        showDocument:     false,
        documentSrc:      '',
        documentTitle:    '',
        isDocumentPdf:    false,

        /* ── TRI ── */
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

        /* ── NOTIFICATION ── */
        showNotification(message, type = 'success') {
            this.toastMessage = message;
            this.showToast    = true;
            setTimeout(() => { this.showToast = false; }, 3000);
        },

        /* ── MISE À JOUR DÉCISION ── */
        async updateDecision(auditeurId, decision, centreSeminaire, buttonElement) {
            if (!auditeurId) return;
            if (buttonElement) { buttonElement.disabled = true; buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>'; }
            try {
                const response = await fetch("{{ route('admission.updateDecision') }}", {
                    method:  'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ auditeur_id: auditeurId, decision: decision, centre_seminaire: centreSeminaire }),
                });
                if (!response.ok) throw new Error('Erreur réseau');
                const data = await response.json();
                if (data.success) this.showNotification('✅ Mise à jour réussie');
            } catch (e) {
                console.error(e);
                this.showNotification('❌ Erreur', 'error');
            } finally {
                if (buttonElement) { buttonElement.disabled = false; buttonElement.innerHTML = '<i class="fas fa-check"></i>'; }
            }
        },

        /* ── FILTRAGE ── */
        submitFilters() {
            const url = new URL(window.location.href);
            url.searchParams.set('classe_id',      this.selectedClasseId);
            url.searchParams.set('search',         this.searchTerm);
            url.searchParams.set('sort_field',     this.sortField);
            url.searchParams.set('sort_direction', this.sortDirection);
            url.searchParams.set('period',         this.period);
            url.searchParams.set('decision',       this.decisionFilter);
            window.location.href = url.toString();
        },

        filterRow(classes) {
            if (!this.selectedClasseId) return true;
            return classes.includes(Number(this.selectedClasseId));
        },

        /* ── MODALS ── */
        openModal(auditeur) {
            this.selectedAuditeur        = auditeur;
            this.showModal               = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.showModal               = false;
            this.selectedAuditeur        = {};
            document.body.style.overflow = 'auto';
        },
        showDocumentModal(src, title) {
            this.documentSrc   = src;
            this.documentTitle = title;
            this.isDocumentPdf = /\.pdf$/i.test(src);
            this.showDocument  = true;
        },

        /* ── EXPORT EXCEL ── */
        exportExcel() {
            const wb   = XLSX.utils.book_new();
            const labels = { 1:'Favorable', 2:'Abandon', 3:'Repêchage', 4:'Défavorable', 0:'Aucune' };
            const rows = [["Matricule","Nom","Prénom","Email","Date","Score","Centre","Décision"]];
            this.admissions.forEach(a => {
                const aud = a.auditeur;
                rows.push([
                    aud?.Matricule||'', aud?.nom||'', aud?.prenoms||'', aud?.mail||'',
                    a.test_date ? new Date(a.test_date).toLocaleDateString('fr-FR') : '',
                    a.test_scoreFinal !== null ? parseFloat(a.test_scoreFinal).toFixed(1) : '-',
                    aud?.centre_seminaire||'',
                    labels[a.decision]||'Aucune',
                ]);
            });
            const ws = XLSX.utils.aoa_to_sheet(rows);
            ws['!cols'] = [15,15,15,30,12,10,15,15].map(w => ({ wch: w }));
            XLSX.utils.book_append_sheet(wb, ws, "Admissions");
            XLSX.writeFile(wb, `Admissions_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.xlsx`);
            this.showNotification('Export Excel réussi');
        },

        /* ── EXPORT PDF ── */
        exportPDF() {
            const { jsPDF } = window.jspdf;
            const doc    = new jsPDF('l','mm','a4');
            const W      = doc.internal.pageSize.getWidth();
            const labels = { 1:'Favorable', 2:'Abandon', 3:'Repêchage', 4:'Défavorable', 0:'Aucune' };
            doc.setFontSize(14); doc.setTextColor(179,28,121);
            doc.text("Liste des Admissions", W/2, 10, { align:"center" });
            doc.setFontSize(9); doc.setTextColor(100);
            doc.text(`Exporté le : ${new Date().toLocaleDateString('fr-FR')}`, 14, 18);
            doc.text(`Nombre : ${this.admissions.length}`, 14, 23);
            const rows = this.admissions.map(a => {
                const aud = a.auditeur;
                return [
                    aud?.Matricule||'N/A', aud?.nom||'N/A', aud?.prenoms||'N/A', aud?.mail||'N/A',
                    a.test_date ? new Date(a.test_date).toLocaleDateString('fr-FR') : 'N/A',
                    a.test_scoreFinal !== null ? parseFloat(a.test_scoreFinal).toFixed(1) : '-',
                    aud?.centre_seminaire||'N/A',
                    labels[a.decision]||'Aucune',
                ];
            });
            doc.autoTable({
                head: [["Matricule","Nom","Prénom","Email","Date","Score","Centre","Décision"]],
                body: rows, startY: 28,
                styles: { fontSize:7, cellPadding:1.5 },
                headStyles: { fillColor:[179,28,121], textColor:255, fontStyle:'bold' },
                alternateRowStyles: { fillColor:[240,248,255] },
                margin: { left:14, right:14 },
            });
            const pages = doc.internal.getNumberOfPages();
            for (let i=1;i<=pages;i++) {
                doc.setPage(i); doc.setFontSize(8); doc.setTextColor(150);
                doc.text(`Page ${i}/${pages}`, W-14, doc.internal.pageSize.getHeight()-8, { align:"right" });
            }
            doc.save(`Admissions_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.pdf`);
            this.showNotification('Export PDF réussi');
        },

        /* ── INIT ── */
        init() {
            this.$watch('showToast', v => { if (v) setTimeout(() => { this.showToast = false; }, 3000); });
            window.addEventListener('update-decision', (event) => {
                const { auditeurId, decision, centreSeminaire, button } = event.detail;
                this.updateDecision(auditeurId, decision, centreSeminaire, button);
            });
        }
    };
}
</script>

{{-- Scripts export --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

@push('styles')
<style>
[x-cloak] { display: none !important; }
.rotate-180 { transform: rotate(180deg); }
.rotate-90  { transform: rotate(90deg);  }
th { cursor: pointer; user-select: none; transition: all .2s ease; }
th:hover { background-color: #9c1863 !important; }
tbody tr { transition: all .15s ease; }
tbody tr:hover { background: linear-gradient(to right, #faf5ff, #fdf2f8); transform: translateX(2px); }
select { transition: all .3s ease; }
select:focus { transform: translateY(-1px); }
.overflow-y-auto { scrollbar-width: thin; scrollbar-color: #b31c79 #f3f4f6; }
.overflow-y-auto::-webkit-scrollbar { width: 6px; }
.overflow-y-auto::-webkit-scrollbar-track { background: #f3f4f6; border-radius: 3px; }
.overflow-y-auto::-webkit-scrollbar-thumb { background: #b31c79; border-radius: 3px; }
</style>
@endpush

@endsection