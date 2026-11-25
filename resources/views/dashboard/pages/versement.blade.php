@extends('dashboard.layouts.dashboard')

@section('title', 'Versement')

@section('content')
<div x-data="versementsPage({
    selectedClasseId: '{{ request('classe_id') }}',
    searchTerm: '{{ request('search') }}',
    sortField: '{{ $sortField }}',
    sortDirection: '{{ $sortDirection }}',
    period: '{{ request('period', '') }}',
    echeancierStatus: '{{ request('echeancier_status', '') }}'
})" class="space-y-2 p-2">

    <form id="filterForm" action="{{ url()->current() }}" method="GET" class="hidden">
        <input type="hidden" name="ecole" value="{{ $ecoleId }}">
        <input type="hidden" name="classe_id" :value="selectedClasseId">
        <input type="hidden" name="search" :value="searchTerm">
        <input type="hidden" name="sort_field" :value="sortField">
        <input type="hidden" name="sort_direction" :value="sortDirection">
        <input type="hidden" name="period" :value="period">
        <input type="hidden" name="echeancier_status" :value="echeancierStatus">
    </form>

    {{-- HEADER RÉDUIT --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-lg shadow-sm px-3 py-1.5 inline-flex items-center gap-1.5">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <span class="text-sm font-semibold text-white">Echeanciers / Versements</span>
    </div>

    {{-- CARTE PRINCIPALE RÉDUITE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-2 border-[#b31c79]">

        {{-- BARRE RECHERCHE RÉDUITE --}}
        <div class="px-3 py-2 border-b bg-gray-50 flex items-center gap-2">
            <div class="px-2 py-1 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white w-full">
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
                    <button @click="searchTerm = ''; selectedClasseId = ''; period = ''; echeancierStatus = ''; submitFilters()"
                            x-show="searchTerm || selectedClasseId || period || echeancierStatus"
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
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             FILTRE PÉRIODE + STATUT ÉCHÉANCIER (en retard / à jour)
        ═══════════════════════════════════════════════════════════ --}}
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

                {{-- Filtre Statut Échéancier (En retard / À jour) --}}
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wide flex items-center gap-1">
                        <svg class="w-3 h-3 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Échéancier
                    </span>
                    <div class="flex flex-wrap gap-0.5">
                        {{-- Tous --}}
                        <button @click="echeancierStatus = ''; submitFilters()"
                                :class="echeancierStatus === '' ? 'bg-gray-700 text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-gray-600 hover:text-gray-700'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Tous
                        </button>
                        {{-- En retard --}}
                        <button @click="echeancierStatus = 'en_retard'; submitFilters()"
                                :class="echeancierStatus === 'en_retard' ? 'bg-red-500 text-white shadow' : 'bg-white text-red-600 border border-red-300 hover:bg-red-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            En retard
                        </button>
                        {{-- À jour --}}
                        <button @click="echeancierStatus = 'a_jour'; submitFilters()"
                                :class="echeancierStatus === 'a_jour' ? 'bg-green-500 text-white shadow' : 'bg-white text-green-600 border border-green-300 hover:bg-green-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            À jour
                        </button>
                    </div>
                </div>

                {{-- Indicateur filtres actifs --}}
                <template x-if="period || echeancierStatus !== ''">
                    <div class="ml-auto flex items-center gap-1">
                        <span class="text-[10px] text-[#b31c79] font-semibold flex items-center gap-1 bg-pink-50 border border-pink-200 px-2 py-0.5 rounded-full">
                            <i class="fas fa-filter text-[8px]"></i>
                            Filtres actifs
                        </span>
                        <button @click="period = ''; echeancierStatus = ''; submitFilters()"
                                class="text-[10px] text-gray-500 hover:text-red-500 transition underline">
                            Effacer
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             FILTRES CLASSE / PROMOTION
        ═══════════════════════════════════════════════════════════ --}}
        @php
    $classesEcole = $ecoleChoisie
        ? $classes->filter(fn($c) => optional($c->filiere)->ecole_id === $ecoleChoisie->id)
        : $classes;

    $promotionsOuvertes   = collect();
    $anciennesPromotions  = collect();
    $classesSansPromotion = collect();

    foreach ($classesEcole as $classe) {
        $promotion = $classe->promotion;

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

                {{-- Bouton Toutes les classes --}}
                <button @click="selectedClasseId = ''; submitFilters()"
                        :class="!selectedClasseId ? 'bg-[#b31c79] text-white shadow' : 'bg-gray-200 text-gray-700'"
                        class="mb-2 px-3 py-1.5 rounded-lg hover:bg-[#b31c79] hover:text-white transition text-xs font-semibold">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Toutes les classes
                </button>

                {{-- Accordéon Anciennes Promotions --}}
                @if($anciennesPromotions->isNotEmpty())
                    <div class="mb-3" x-data="{ anciennesOpen: false }">
                        <button @click="anciennesOpen = !anciennesOpen"
                                class="w-full text-left font-semibold text-[10px] px-2 py-1.5 border-l-2 border-gray-400 rounded-r-lg flex items-center justify-between bg-gray-100 text-gray-700 hover:bg-gray-200">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1 transition-transform" :class="anciennesOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Anciennes promotions
                            </span>
                            <span class="bg-gray-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full">
                                {{ $anciennesPromotions->count() }}
                            </span>
                        </button>

                        <div x-show="anciennesOpen" x-transition class="mt-1 pl-2 space-y-2">
                            @foreach ($anciennesPromotions->sortBy(fn ($p) => $p['promotion']->closed_at ?? \Carbon\Carbon::createFromTimestamp(0)) as $promotionId => $promoData)
                                <div x-data="{ promoOpen: false }">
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

                                    <div x-show="promoOpen" x-transition class="mt-1 ml-2">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                            @foreach ($promoData['classes'] as $classe)
                                                @php
                                                    // Nombre d'auditeurs basé sur les échéanciers actifs (Etat != 1 et != 2)
                                                    $auditeursCount = \App\Models\Echeancier::whereHas('auditeur.classes', function($q) use ($classe) {
                                                        $q->where('classes.id', $classe->id);
                                                    })->whereNotIn('Etat', [1, 2])->count();
                                                @endphp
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
                                                    <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full">{{ $auditeursCount }}</span>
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
                                    @php
                                        $auditeursCount = \App\Models\Echeancier::whereHas('auditeur.classes', function($q) use ($classe) {
                                            $q->where('classes.id', $classe->id);
                                        })->whereNotIn('Etat', [1, 2])->count();
                                    @endphp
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
                                        <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full">{{ $auditeursCount }}</span>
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
                            Classes sans promotion
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                        @foreach ($classesSansPromotion as $classe)
                            @php
                                $auditeursCount = \App\Models\Echeancier::whereHas('auditeur.classes', function($q) use ($classe) {
                                    $q->where('classes.id', $classe->id);
                                })->whereNotIn('Etat', [1, 2])->count();
                            @endphp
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
                                <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full">{{ $auditeursCount }}</span>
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
                <strong class="text-[#b31c79] mx-0.5">{{ $echeanciers->count() }}</strong>/<strong class="text-[#b31c79] mx-0.5">{{ $echeanciers->total() }}</strong> auditeur(s)
                @if(request('classe_id'))
                    <span class="ml-1 px-1.5 py-0.5 bg-[#b31c79] text-white text-[7px] font-bold rounded-full">Filtre</span>
                @endif
                @if(request('echeancier_status') === 'en_retard')
                    <span class="ml-1 px-1.5 py-0.5 bg-red-500 text-white text-[7px] font-bold rounded-full">En retard</span>
                @elseif(request('echeancier_status') === 'a_jour')
                    <span class="ml-1 px-1.5 py-0.5 bg-green-500 text-white text-[7px] font-bold rounded-full">À jour</span>
                @endif
                @if(request('period'))
                    <span class="ml-1 px-1.5 py-0.5 bg-blue-500 text-white text-[7px] font-bold rounded-full">{{ ucfirst(request('period')) }}</span>
                @endif
            </p>
            @if(request('search') || request('classe_id') || request('period') || request('echeancier_status'))
                <a href="{{ url()->current() }}?ecole={{ $ecoleId }}" class="text-[9px] text-[#b31c79] hover:underline flex items-center font-bold">
                    <i class="fas fa-times-circle mr-0.5 text-[8px]"></i> Reset
                </a>
            @endif

            {{-- DATA pour export JS --}}
            @php
                $echeanciersPourExport = $echeanciers->map(function($e) {
                    return [
                        'matricule'         => $e->auditeur->Matricule ?? '',
                        'nom'               => $e->auditeur->nom ?? '',
                        'prenoms'           => $e->auditeur->prenoms ?? '',
                        'centre'            => $e->auditeur->centre ?? '',
                        'statut'            => $e->auditeur->statut ?? null,
                        'contact_tel'       => $e->auditeur->contact_tel ?? '',
                        'mail'              => $e->auditeur->mail ?? '',
                        'montant_total'     => $e->montant_total ?? 0,
                        'total_paye_valide' => $e->total_paye_valide ?? 0,
                        'montant_restant'   => $e->montant_restant ?? 0,
                        'Engagement'        => $e->Engagement ?? 0,
                        'statut_paiement'   => $e->statut_paiement ?? '',
                        'Etat'              => $e->Etat ?? 0,
                    ];
                })->values()->toArray();
            @endphp
            <script id="ajax-echeanciers-data" type="application/json">{!! json_encode($echeanciersPourExport) !!}</script>
        </div>

        {{-- TABLEAU ÉCHEANCIERS RÉDUIT --}}
        <div id="ajax-table-container" class="overflow-x-auto">
            <table class="w-full text-[9px] text-gray-700">
                <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] sticky top-0 z-10">
                    <tr>
                        @php
                            $thBase = "px-1.5 py-1.5 border-r border-white/20 text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-white/10 select-none";
                            $thCols = [
                                ['field' => 'matricule',    'label' => 'ID',              'align' => 'left'],
                                ['field' => 'nom',          'label' => 'Nom',             'align' => 'left'],
                                ['field' => 'prenoms',      'label' => 'Prénoms',         'align' => 'left'],
                                ['field' => 'statut_ajout', 'label' => 'Ajout',           'align' => 'left'],
                                ['field' => 'contact',      'label' => 'Contact',         'align' => 'left'],
                                ['field' => 'scolarite',    'label' => 'Total',           'align' => 'center'],
                                ['field' => 'montant_paye', 'label' => 'Payé',            'align' => 'center'],
                                ['field' => 'reste',        'label' => 'Reste',           'align' => 'center'],
                                ['field' => 'engagement',   'label' => 'Engagement',      'align' => 'center'],
                                ['field' => 'statut_paiement','label'=> 'Statuts',        'align' => 'center'],
                            ];
                        @endphp

                        @foreach($thCols as $col)
                            <th class="{{ $thBase }} text-{{ $col['align'] }}"
                                @click="sortBy('{{ $col['field'] }}')">
                                <div class="flex items-center {{ $col['align'] === 'center' ? 'justify-center' : '' }} gap-0.5">
                                    {{ $col['label'] }}
                                    <span x-html="sortIconHtml('{{ $col['field'] }}')"></span>
                                </div>
                            </th>
                        @endforeach

                        {{-- Colonne État : pas triable --}}
                        <th class="px-1.5 py-1.5 text-center text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap">
                            État
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                @forelse($echeanciers as $echeancier)
                    <tr x-show="filterRow([{{ $echeancier->auditeur->classes->pluck('id')->implode(',') }}])"
                        class="hover:bg-purple-50 transition border-b border-gray-100">

                        {{-- MATRICULE --}}
                        {{-- MATRICULE --}}
<td class="px-1.5 py-1 border-r border-gray-100 whitespace-nowrap cursor-pointer hover:bg-purple-100 transition-colors"
    onclick="openVersementsDetailModal({{ $echeancier->auditeur->id_auditeur }}, '{{ addslashes($echeancier->auditeur->nom) }} {{ addslashes($echeancier->auditeur->prenoms) }}', '{{ $echeancier->auditeur->Matricule }}')">
    @php
        $matricule = $echeancier->auditeur->Matricule;
        $rotation = \App\Models\MatriculeRotation::where('nouveau_matricule', $matricule)->first();
    @endphp

    @if($rotation)
        <div class="flex flex-col items-start">
            <span class="font-mono text-[#b31c79] font-semibold text-[9px] hover:underline">{{ $matricule }}</span>
            <span class="font-mono text-gray-500 text-[7px] italic">
                ancien: {{ $rotation->ancien_matricule }}
            </span>
            @if($rotation->description)
                <span class="text-gray-400 text-[6px]" title="{{ $rotation->description }}">ℹ️</span>
            @endif
        </div>
    @else
        <span class="font-mono text-[#b31c79] font-semibold text-[9px] hover:underline">{{ $matricule }}</span>
    @endif
</td>



                        {{-- NOM --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 whitespace-nowrap">
                            <span class="font-medium text-gray-700 text-[9px]">{{ $echeancier->auditeur->nom }}</span>
                        </td>

                        {{-- PRÉNOMS --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 text-gray-600 whitespace-nowrap text-[9px]">{{ $echeancier->auditeur->prenoms }}</td>

                        {{-- AJOUT --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 whitespace-nowrap">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[7px] font-medium
                                {{ $echeancier->auditeur->statut === 0 ? 'bg-blue-50 text-blue-700' : ($echeancier->auditeur->statut === 1 ? 'bg-green-50 text-green-700' : 'bg-gray-50 text-gray-700') }}">
                                {{ $echeancier->auditeur->statut === 0 ? 'Inscription' : ($echeancier->auditeur->statut === 1 ? 'Import' : 'Nouveau') }}
                            </span>
                        </td>

                        {{-- CONTACT --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 whitespace-nowrap">
                            <div class="text-[7px] space-y-0.5">
                                {{-- TELEPHONE (WhatsApp) --}}
                                <div class="flex items-center text-gray-600 group transition-all duration-300 hover:text-green-600">
                                    <svg class="w-2.5 h-2.5 mr-0.5 text-[#b31c79] transition-transform duration-300 group-hover:scale-110"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    @php
                                        $tel = preg_replace('/[^0-9]/', '', $echeancier->auditeur->contact_tel ?? '');
                                        $indicatif = preg_replace('/[^0-9]/', '', $echeancier->auditeur->indicatif_pays ?? '');
                                        $fullNumber = $indicatif . $tel;
                                    @endphp
                                    @if($tel)
                                        <a href="https://wa.me/{{ $fullNumber }}" target="_blank" class="relative transition-all duration-300 hover:underline">
                                            {{ $echeancier->auditeur->contact_tel }}
                                            <span class="absolute left-0 -bottom-[1px] w-0 h-[1px] bg-green-500 transition-all duration-300 group-hover:w-full"></span>
                                        </a>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </div>

                                {{-- EMAIL (Outlook Web) --}}
                                <div class="flex items-center text-gray-600 truncate max-w-[80px] group transition-all duration-300 hover:text-[#b31c79]">
                                    <svg class="w-2.5 h-2.5 mr-0.5 text-[#b31c79] flex-shrink-0 transition-transform duration-300 group-hover:scale-110"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    @if($echeancier->auditeur->mail)
                                        <a href="https://outlook.office.com/mail/deeplink/compose?to={{ $echeancier->auditeur->mail }}" target="_blank" class="truncate relative transition-all duration-300">
                                            {{ $echeancier->auditeur->mail }}
                                            <span class="absolute left-0 -bottom-[1px] w-0 h-[1px] bg-[#b31c79] transition-all duration-300 group-hover:w-full"></span>
                                        </a>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- SCOLARITÉ --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 text-center whitespace-nowrap">
                            <span class="font-bold text-[#b31c79] text-[9px]">{{ number_format($echeancier->montant_total, 0, ',', ' ') }}</span>
                        </td>

                        {{-- MONTANT PAYÉ --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 text-center whitespace-nowrap">
                            <span class="font-bold text-[#b31c79] text-[9px]">{{ number_format($echeancier->total_paye_valide, 0, ',', ' ') }}</span>
                        </td>

                        {{-- RESTE --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 text-center whitespace-nowrap">
                            <span class="font-bold text-[#b31c79] text-[9px]">{{ number_format($echeancier->montant_restant, 0, ',', ' ') }}</span>
                        </td>

                        {{-- ENGAGEMENT --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 text-center whitespace-nowrap">
                            <div class="flex flex-col items-center gap-1">
                                @permission('versements.edit')
                                    <form action="{{ route('echeancier.toggleEngagement') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="echeancier_id" value="{{ $echeancier->id }}">
                                        <button type="submit"
                                                class="px-2 py-0.5 rounded-lg text-[7px] font-bold shadow-sm
                                                       {{ $echeancier->Engagement == 0
                                                          ? 'bg-green-100 text-green-700 border border-green-200'
                                                          : 'bg-red-100 text-red-700 border border-red-200' }}">
                                            {{ $echeancier->Engagement == 0 ? 'Valider' : 'Invalider' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2 py-0.5 rounded-lg text-[7px] font-bold
                                                 {{ $echeancier->Engagement == 0 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $echeancier->Engagement == 0 ? 'Non validé' : 'Validé' }}
                                    </span>
                                @endpermission
                              @permission('versements.edit')


                                <button onclick="openEcheancesModal({{ $echeancier->id }}, '{{ addslashes($echeancier->auditeur->nom) }} {{ addslashes($echeancier->auditeur->prenoms) }}', '{{ $echeancier->auditeur->Matricule }}')"
                                        class="px-2 py-0.5 rounded-lg text-[7px] font-bold bg-blue-100 text-blue-700 border border-blue-200 hover:bg-blue-200 transition-all flex items-center gap-0.5">
                                    <i class="fas fa-calendar-alt text-[6px]"></i>
                                    Échéancier
                                </button>
                              @endpermission
                            </div>
                        </td>

                        {{-- STATUT PAIEMENT --}}
                        <td class="px-1.5 py-1 border-r border-gray-100 text-center whitespace-nowrap">
                            @if($echeancier->statut_paiement == 'En retard')
                                <div class="flex flex-col items-center gap-0.5 leading-none">
                                    <span class="animate-blink inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-bold bg-gradient-to-r from-red-100 to-orange-50 text-red-700 border border-red-200">
                                        <svg class="w-2.5 h-2.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        Retard
                                    </span>
                                    @if($echeancier->reste_a_payer > 0)
                                        <span class="text-[7px] text-red-600 font-semibold animate-blink">
                                            {{ number_format($echeancier->reste_a_payer, 0, ',', ' ') }} F
                                        </span>
                                    @endif
                                </div>
                            @else
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-bold bg-gradient-to-r from-green-100 to-teal-50 text-green-700 border border-green-200">
                                    <svg class="w-2.5 h-2.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    À jour
                                </span>
                            @endif
                        </td>

                        {{-- ÉTAT --}}
                        {{-- ÉTAT --}}
<td class="px-1.5 py-1 text-center whitespace-nowrap">
    <div class="flex flex-col items-center gap-1">
        <div class="flex items-center gap-1">
            {{-- Bouton connexion --}}
            <form action="{{ route('auditeur.login.as') }}" method="POST" target="_blank">
                @csrf
                <input type="hidden" name="auditeur_id" value="{{ $echeancier->auditeur->id_auditeur }}">
                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white p-1 rounded shadow-sm transition"
                    title="Se connecter">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>

            @permission('versements.edit')
            {{-- CORRECTION : Utiliser un x-data unique et bien initialisé --}}
            <div x-data="{ modalOpen: false }">
                <button @click="modalOpen = true"
                    class="bg-blue-500 hover:bg-blue-600 text-white p-1 rounded shadow-sm transition"
                    title="Modifier scolarité">
                    💰
                </button>
                <div x-show="modalOpen"
                    x-cloak
                    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
                    x-transition.opacity
                    @click.self="modalOpen = false">
                    <div class="bg-white rounded-lg shadow-xl p-6 w-80" @click.stop>
                        <h2 class="text-lg font-bold mb-4 text-gray-800">Modifier la scolarité</h2>
                        <form method="POST" action="{{ route('echeancier.updateScolarite', $echeancier->id) }}">
                            @csrf
                            @method('PUT')
                            <input type="number"
                                   name="montant_total"
                                   value="{{ $echeancier->montant_total }}"
                                   required
                                   class="w-full border rounded px-3 py-2 text-sm"
                                   placeholder="Ex: 500000">
                            <div class="flex justify-end gap-2 mt-4">
                                <button type="button" @click="modalOpen = false"
                                    class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">Annuler</button>
                                <button type="submit"
                                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Valider</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endpermission
 @permission('versements.edit')
<div x-data="{ modalOpen:false, confirmEligible:false }">
    <button
        @click="modalOpen = true"
        class="p-1 rounded shadow-sm text-white
            {{ $echeancier->eligible == 1 ? 'bg-red-500 hover:bg-red-600' :
               ($echeancier->eligible == 2 ? 'bg-green-500 hover:bg-green-600' :
               'bg-indigo-500 hover:bg-indigo-600') }}">
        🎓
    </button>

    <!-- Choix -->
    <div x-show="modalOpen"
         x-cloak
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
         @click.self="modalOpen = false">
        <div class="bg-white rounded-lg p-6 w-80">
            <h2 class="font-bold text-lg mb-4">
                Décision EDE
            </h2>
            <div class="flex gap-2">
                <button
                    @click="modalOpen=false; confirmEligible=true"
                    class="flex-1 bg-green-600 text-white py-2 rounded">
                    Eligible
                </button>
                <form method="POST"
                      action="{{ route('echeancier.updateEligible', $echeancier->id) }}"
                      class="flex-1">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="eligible" value="0">
                    <button type="submit"
                            class="w-full bg-red-600 text-white py-2 rounded">
                        Non Eligible
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirmation Eligible -->
    <div x-show="confirmEligible"
         x-cloak
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
         @click.self="confirmEligible=false">
        <div class="bg-white rounded-lg p-6 w-96">
            <h2 class="font-bold text-lg mb-4">
                Confirmation
            </h2>
            <p class="mb-4">
                Cette personne est-elle éligible pour faire l'EDE ?
            </p>
            <form method="POST"
                  action="{{ route('echeancier.updateEligible', $echeancier->id) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="eligible" value="1">
                <div class="flex justify-end gap-2">
                    <button type="button"
                            @click="confirmEligible=false"
                            class="px-3 py-1 bg-gray-300 rounded">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-3 py-1 bg-green-600 text-white rounded">
                        Confirmer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpermission
        </div>
      
      @permission('users.view')


        {{-- Etat --}}
        <form action="{{ route('echeancier.updateEtat') }}" method="POST" class="flex items-center gap-1">
            @csrf
            <input type="hidden" name="echeancier_id" value="{{ $echeancier->id }}">
            <select name="Etat" class="border border-gray-300 rounded px-1 py-0.5 text-[8px] w-16">
                <option value="0" {{ $echeancier->Etat == 0 ? 'selected' : '' }}>✓ Inscrit</option>
                <option value="1" {{ $echeancier->Etat == 1 ? 'selected' : '' }}>⊘ Abandon</option>
                <option value="2" {{ $echeancier->Etat == 2 ? 'selected' : '' }}>⏸ Report</option>
                <option value="3" {{ $echeancier->Etat == 3 ? 'selected' : '' }}>⏯ Suspension</option>
            </select>
            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-1 py-0.5 rounded text-[8px]">
                Valider
            </button>
        </form>
      @endpermission
     

    </div>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="px-3 py-6 text-center">
                            <p class="text-gray-400 text-[9px]">Aucun auditeur trouvé</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination tableau 1 --}}
        <div id="ajax-pagination-container">
            @if(!request('classe_id'))
                <div class="px-0.5 py-0.5 bg-white border-t flex justify-center">
                    <div class="scale-[0.65] text-[8px] leading-none">
                        {{ $echeanciers->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>{{-- Fin carte principale --}}
{{-- MODAL VERSEMENTS DÉTAILLÉS PAR AUDITEUR --}}
<div id="versementsDetailModal"
     class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-3"
     onclick="if(event.target===this) closeVersementsDetailModal()">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-4 py-2.5 flex items-center justify-between flex-shrink-0">
            <div>
                <h3 class="text-sm font-bold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Historique des Versements
                </h3>
                <p class="text-white/80 text-[10px] mt-0.5" id="versements-detail-subtitle"></p>
            </div>
            <button onclick="closeVersementsDetailModal()" class="text-white hover:text-gray-200 text-xl font-bold leading-none">&times;</button>
        </div>

        <div class="flex-1 overflow-y-auto p-4">
            <div id="versements-detail-loading" class="flex items-center justify-center py-8">
                <i class="fas fa-spinner fa-spin text-[#b31c79] text-2xl"></i>
                <span class="ml-2 text-gray-600">Chargement des versements...</span>
            </div>
            <div id="versements-detail-content" class="hidden">
                <!-- Résumé des paiements -->
                <div class="grid grid-cols-3 gap-3 mb-4">
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-3 text-center">
                        <p class="text-[10px] text-purple-600 font-semibold uppercase">Total Scolarité</p>
                        <p class="text-lg font-bold text-[#b31c79]" id="detail-total-scolarite">—</p>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-center">
                        <p class="text-[10px] text-green-600 font-semibold uppercase">Total Payé</p>
                        <p class="text-lg font-bold text-green-700" id="detail-total-paye">—</p>
                    </div>
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 text-center">
                        <p class="text-[10px] text-orange-600 font-semibold uppercase">Reste à Payer</p>
                        <p class="text-lg font-bold text-orange-700" id="detail-reste-payer">—</p>
                    </div>
                </div>

                <!-- Tableau des versements -->
                <div class="overflow-x-auto">
                    <table class="w-full text-[11px] border-collapse">
                        <thead class="bg-gray-100">
                             <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700">Date</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700">Montant</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700">Type</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700">Référence</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700">Statut</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700">Remarques</th>
                             </tr>
                        </thead>
                        <tbody id="versements-detail-list" class="divide-y divide-gray-100">
                            <!-- Les versements seront insérés ici -->
                        </tbody>
                    </table>
                </div>

                <div id="versements-detail-empty" class="hidden text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p>Aucun versement enregistré pour cet auditeur</p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 px-4 py-2.5 flex justify-end bg-gray-50 flex-shrink-0">
            <button onclick="closeVersementsDetailModal()"
                    class="px-4 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs font-semibold transition-all">
                <i class="fas fa-times mr-1 text-[9px]"></i>Fermer
            </button>
        </div>
    </div>
</div>
    {{-- MODAL ÉCHÉANCES --}}
    <div id="echeancesModal"
         class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-3"
         onclick="if(event.target===this) closeEcheancesModal()">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-4 py-2.5 flex items-center justify-between flex-shrink-0">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-1.5">
                        <i class="fas fa-calendar-alt text-xs"></i>
                        Échéances de paiement
                    </h3>
                    <p class="text-white/80 text-[10px] mt-0.5" id="echeances-subtitle"></p>
                </div>
                <button onclick="closeEcheancesModal()" class="text-white hover:text-gray-200 text-xl font-bold leading-none">&times;</button>
            </div>
            <div class="flex-1 overflow-y-auto p-4">
                <div id="echeances-loading" class="flex items-center justify-center py-8">
                    <i class="fas fa-spinner fa-spin text-[#b31c79] text-2xl"></i>
                </div>
                <div id="echeances-content" class="hidden">
                    <div class="grid grid-cols-3 gap-2 mb-4">
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-2 text-center">
                            <p class="text-[9px] text-purple-600 font-semibold uppercase">Total scolarité</p>
                            <p class="text-sm font-bold text-[#b31c79]" id="echeances-total">—</p>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-2 text-center">
                            <p class="text-[9px] text-green-600 font-semibold uppercase">Total échéances</p>
                            <p class="text-sm font-bold text-green-700" id="echeances-somme">—</p>
                        </div>
                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-2 text-center">
                            <p class="text-[9px] text-orange-600 font-semibold uppercase">Nb. échéances</p>
                            <p class="text-sm font-bold text-orange-700" id="echeances-nb">—</p>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h4 class="text-xs font-bold text-gray-700 mb-2 flex items-center gap-1">
                            <i class="fas fa-list text-[#b31c79] text-[10px]"></i>
                            Échéances enregistrées
                        </h4>
                        <div id="echeances-list" class="space-y-1.5"></div>
                        <div id="echeances-empty" class="hidden text-center py-4 text-gray-400 text-xs">
                            <i class="fas fa-calendar-times text-2xl mb-2 opacity-40"></i>
                            <p>Aucune échéance enregistrée</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 my-4"></div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-700 mb-3 flex items-center gap-1">
                            <i class="fas fa-edit text-[#b31c79] text-[10px]"></i>
                            Modifier les échéances
                            <span class="text-[9px] text-gray-400 font-normal">(remplace toutes les échéances existantes)</span>
                        </h4>
                        <div id="echeances-form-lines" class="space-y-2"></div>
                        <button type="button" onclick="addEcheanceLine()"
                                class="mt-2 w-full flex items-center justify-center gap-1 px-3 py-1.5 border-2 border-dashed border-gray-300 rounded-lg text-[10px] text-gray-500 hover:border-[#b31c79] hover:text-[#b31c79] transition-all">
                            <i class="fas fa-plus text-[9px]"></i>
                            Ajouter une ligne
                        </button>
                        <div id="echeances-diff-alert" class="hidden mt-2 px-3 py-2 bg-orange-50 border border-orange-200 rounded-lg text-[10px] text-orange-700 flex items-center gap-1.5">
                            <i class="fas fa-exclamation-triangle text-[9px]"></i>
                            <span id="echeances-diff-msg"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-200 px-4 py-2.5 flex items-center justify-between bg-gray-50 flex-shrink-0">
                <button onclick="closeEcheancesModal()"
                        class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs font-semibold transition-all">
                    <i class="fas fa-times mr-1 text-[9px]"></i>Fermer
                </button>
                <button onclick="saveEcheances()"
                        id="echeances-save-btn"
                        class="px-4 py-1.5 bg-[#b31c79] hover:bg-[#9c1863] text-white rounded-lg text-xs font-semibold transition-all flex items-center gap-1.5 shadow">
                    <i class="fas fa-save text-[9px]"></i>
                    Enregistrer les modifications
                </button>
            </div>
        </div>
    </div>

    {{-- MODALS --}}
    @include('dashboard.inc.modal-echeancier')
    @include('dashboard.inc.modal-versements')
    @include('dashboard.inc.modal-profil-complet')

    {{-- SECTION GESTION DES VERSEMENTS --}}
    <div class="mt-4 space-y-3">
        <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-3">
            <h2 class="text-base font-bold text-white flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Gestion des Paiements
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-2 border-[#b31c79]">
            <div class="px-3 py-2 border-b bg-gray-50">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                    <input type="hidden" name="ecole" value="{{ $ecoleId }}">
                    <input type="hidden" name="classe_id" value="{{ request('classe_id') }}" id="versements-classe-id">

                    <div>
                        <label class="block text-[8px] font-bold text-gray-600 uppercase mb-1">Statut</label>
                        <select id="versements-statut" onchange="submitVersementsFilters()" class="w-full px-2 py-1 text-[9px] border border-gray-200 rounded-lg">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente">⏳ En attente</option>
                            <option value="valide">✅ Validé</option>
                            <option value="refuse">❌ Refusé</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[8px] font-bold text-gray-600 uppercase mb-1">Type</label>
                        <select id="versements-type" onchange="submitVersementsFilters()" class="w-full px-2 py-1 text-[9px] border border-gray-200 rounded-lg">
                            <option value="">Tous les types</option>
                            <option value="mobile_money">📱 Mobile Money</option>
                            <option value="virement">🏦 Virement</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[8px] font-bold text-gray-600 uppercase mb-1">Recherche</label>
                        <input type="text" id="versements-recherche" onkeyup="submitVersementsFilters()"
                               placeholder="Nom, prénom, matricule..."
                               class="w-full px-2 py-1 text-[9px] border border-gray-200 rounded-lg">
                    </div>

                    <div class="flex items-end gap-1">
                        <button type="button" onclick="resetVersementsFilters()" class="flex-1 bg-gray-500 text-white px-2 py-1 rounded-lg text-[9px] font-medium">
                            Réinitialiser
                        </button>
                    </div>
                </div>
            </div>

            <div id="ajax-versements-counter" class="px-3 py-1 bg-purple-50 border-b flex justify-between items-center">
                <p class="text-[9px] font-medium text-gray-600">
                    Total: <strong class="text-[#b31c79]">{{ $versements->total() }}</strong> versement(s)
                    <span id="versements-filter-badge" class="ml-1 px-1 py-0.5 bg-[#b31c79] text-white text-[6px] rounded-full hidden">Filtré</span>
                </p>
            </div>

            <div id="ajax-versements-table" class="overflow-x-auto">
                @include('dashboard.inc.versements-table', ['versements' => $versements])
            </div>

            <div id="ajax-versements-pagination">
                @if($versements->hasPages())
                    <div class="px-0.5 py-0.5 bg-white border-t flex justify-center">
                        <div class="scale-[0.65] text-[8px] leading-none">
                            {{ $versements->appends(request()->except('page'))->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL REFUS --}}
    <div id="refuseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-2">
        <div class="bg-white rounded-lg max-w-xs w-full p-3 shadow-xl">
            <h3 class="text-sm font-bold text-gray-900 mb-2 flex items-center">
                <i class="fas fa-times-circle text-red-500 mr-1 text-xs"></i>Refuser le paiement
            </h3>
            <form id="refuseForm" method="POST">
                @csrf
                <textarea name="remarques" rows="2" required
                          class="w-full px-2 py-1 text-xs border border-gray-300 rounded-lg mb-2"
                          placeholder="Raison du refus..."></textarea>
                <div class="flex gap-2">
                    <button type="button" onclick="closeRefuseModal()" class="flex-1 px-2 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs">Annuler</button>
                    <button type="submit" class="flex-1 px-2 py-1 bg-red-600 text-white rounded-lg text-xs">Refuser</button>
                </div>
            </form>
        </div>
    </div>

</div>{{-- Fin x-data --}}

{{-- SCRIPTS EXTERNES --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
function openRefuseModal(id) {
    document.getElementById('refuseForm').action = '/admin/versement/' + id + '/refuser';
    document.getElementById('refuseModal').classList.remove('hidden');
}
function closeRefuseModal() {
    document.getElementById('refuseModal').classList.add('hidden');
}
function showRemarques(text) {
    alert('Remarques:\n\n' + text);
}

function submitVersementsFilters(page = null) {
    const ecoleId  = '{{ $ecoleId }}';
    const classeId = document.getElementById('versements-classe-id').value;
    const statut   = document.getElementById('versements-statut').value;
    const type     = document.getElementById('versements-type').value;
    const recherche = document.getElementById('versements-recherche').value;

    let url = '{{ route("Versement") }}?ecole=' + ecoleId;
    if (classeId)   url += '&classe_id='       + classeId;
    if (statut)     url += '&statut='          + statut;
    if (type)       url += '&type_paiement='   + type;
    if (recherche)  url += '&search_versement=' + encodeURIComponent(recherche);
    if (page)       url += '&page='            + page;

    const filterBadge = document.getElementById('versements-filter-badge');
    if (statut || type || recherche) {
        filterBadge.classList.remove('hidden');
    } else {
        filterBadge.classList.add('hidden');
    }

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.text())
    .then(html => {
        const parser = new DOMParser();
        const doc    = parser.parseFromString(html, 'text/html');

        ['ajax-versements-table', 'ajax-versements-pagination', 'ajax-versements-counter'].forEach(id => {
            const newEl = doc.getElementById(id);
            const curEl = document.getElementById(id);
            if (newEl && curEl) curEl.innerHTML = newEl.innerHTML;
        });

        attachPaginationEvents();
    })
    .catch(err => console.error('Erreur AJAX versements:', err));
}

function resetVersementsFilters() {
    document.getElementById('versements-statut').value    = '';
    document.getElementById('versements-type').value      = '';
    document.getElementById('versements-recherche').value = '';
    submitVersementsFilters();
}

function attachPaginationEvents() {
    document.querySelectorAll('#ajax-versements-pagination .pagination a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url  = new URL(this.href);
            const page = url.searchParams.get('page');
            submitVersementsFilters(page);
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    attachPaginationEvents();
});

function versementsPage(config) {
    return {
        selectedClasseId: config.selectedClasseId || '',
        searchTerm:       config.searchTerm       || '',
        sortField:        config.sortField        || 'nom',
        sortDirection:    config.sortDirection    || 'asc',
        period:           config.period           || '',
        echeancierStatus: config.echeancierStatus || '',

        echeanciers: (function() {
            const el = document.getElementById('ajax-echeanciers-data');
            return el ? JSON.parse(el.textContent) : [];
        })(),

        sortIconHtml(field) {
            if (this.sortField !== field) return '<span class="opacity-30 ml-0.5">⇅</span>';
            return this.sortDirection === 'asc'
                ? '<span class="ml-0.5">↑</span>'
                : '<span class="ml-0.5">↓</span>';
        },

        sortBy(field) {
            if (this.sortField === field) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortField    = field;
                this.sortDirection = 'asc';
            }
            this.submitFilters();
        },

        submitFilters() {
            const url = new URL(window.location.href);
            url.searchParams.set('classe_id',        this.selectedClasseId);
            url.searchParams.set('search',           this.searchTerm);
            url.searchParams.set('sort_field',       this.sortField);
            url.searchParams.set('sort_direction',   this.sortDirection);
            url.searchParams.set('period',           this.period);
            url.searchParams.set('echeancier_status', this.echeancierStatus);
            window.history.pushState({}, '', url);

            document.getElementById('versements-classe-id').value = this.selectedClasseId;

            fetch(url.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc    = parser.parseFromString(html, 'text/html');

                    ['ajax-counter-container', 'ajax-table-container', 'ajax-pagination-container',
                     'ajax-versements-counter', 'ajax-versements-table', 'ajax-versements-pagination'].forEach(id => {
                        const newEl = doc.getElementById(id);
                        const curEl = document.getElementById(id);
                        if (newEl && curEl) curEl.innerHTML = newEl.innerHTML;
                    });

                    const dataEl = document.getElementById('ajax-echeanciers-data');
                    if (dataEl) this.echeanciers = JSON.parse(dataEl.textContent);

                    attachPaginationEvents();
                    submitVersementsFilters();
                })
                .catch(err => console.error('Erreur AJAX:', err));
        },

        filterRow(classes) {
            if (!this.selectedClasseId) return true;
            return classes.includes(Number(this.selectedClasseId));
        },

        getStatutAjoutLabel(s) { return s === 0 ? 'Inscription' : (s === 1 ? 'Import' : 'Nouveau'); },
        getEngagementLabel(e)  { return e == 1 ? 'Validé' : 'Non validé'; },
        getEtatLabel(e)        { return ['Inscrit','Abandon','Report','Suspension'][e] ?? 'Inscrit'; },

        exportExcel() {
            try {
                const heads = ['Matricule','Nom','Prénoms','Centre','Ajout','Téléphone','Email','Scolarité','Payé','Reste','Engagement','Statut','État'];
                const rows  = this.echeanciers.map(e => [
                    e.matricule, e.nom, e.prenoms, e.centre, this.getStatutAjoutLabel(e.statut),
                    e.contact_tel, e.mail, e.montant_total, e.total_paye_valide, e.montant_restant,
                    this.getEngagementLabel(e.Engagement), e.statut_paiement || 'À jour', this.getEtatLabel(e.Etat)
                ]);
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.aoa_to_sheet([heads, ...rows]);
                XLSX.utils.book_append_sheet(wb, ws, 'Versements');
                XLSX.writeFile(wb, `Versements_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.xlsx`);
            } catch(err) { alert('Erreur export Excel'); }
        },

        exportPDF() {
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('l', 'mm', 'a4');
                doc.setFontSize(12);
                doc.setTextColor(179, 28, 121);
                doc.text('Gestion des Versements', 105, 10, { align: 'center' });
                const columns = ['Matricule','Nom','Prénoms','Centre','Ajout','Tél','Email','Scolarité','Payé','Reste','Engagement','Statut','État'];
                const rows    = this.echeanciers.map(e => [
                    e.matricule, e.nom, e.prenoms, e.centre, this.getStatutAjoutLabel(e.statut),
                    e.contact_tel, e.mail, e.montant_total, e.total_paye_valide, e.montant_restant,
                    this.getEngagementLabel(e.Engagement), e.statut_paiement || 'À jour', this.getEtatLabel(e.Etat)
                ]);
                doc.autoTable({
                    head: [columns], body: rows, startY: 15,
                    styles: { fontSize: 6, cellPadding: 1 },
                    headStyles: { fillColor: [179,28,121], fontSize: 6.5 }
                });
                doc.save(`Versements_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.pdf`);
            } catch(err) { alert('Erreur export PDF'); }
        },

        showProfilModal: false, profilData: {},
        openProfilModal(data)  {},
        closeProfilModal()     {},
        showVersementsModal: false,
        versementsData: { matricule:'', nom:'', prenoms:'', auditeur_id:null, paiements:[] },
        openVersementsModal(data) {},
        closeVersementsModal()    {},
        formatMontant(m) { return new Intl.NumberFormat('fr-FR',{minimumFractionDigits:0}).format(m)+' FCFA'; },
        formatDate(d)    { return d ? new Date(d).toLocaleDateString('fr-FR',{day:'2-digit',month:'2-digit',year:'numeric'}) : 'N/A'; },
        getTotalPaiementsValides()  { return 0; },
        getNombrePaiementsValides() { return 0; }
    }
}

/* ── Modal Échéances ─────────────────────────────────────────────── */
let currentEcheacierId   = null;
let currentMontantTotal  = 0;
let echeancesLineCounter = 0;

function openEcheancesModal(echeacierId, auditeurNom, matricule) {
    currentEcheacierId = echeacierId;
    document.getElementById('echeancesModal').classList.remove('hidden');
    document.getElementById('echeances-subtitle').textContent = matricule + ' — ' + auditeurNom;
    document.getElementById('echeances-loading').classList.remove('hidden');
    document.getElementById('echeances-content').classList.add('hidden');

    fetch(`/admin/echeancier/${echeacierId}/echeances`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        currentMontantTotal = data.montant_total;
        renderEcheancesModal(data);
        document.getElementById('echeances-loading').classList.add('hidden');
        document.getElementById('echeances-content').classList.remove('hidden');
    })
    .catch(err => {
        console.error(err);
        document.getElementById('echeances-loading').innerHTML =
            '<p class="text-red-500 text-xs">Erreur lors du chargement.</p>';
    });
}

function closeEcheancesModal() {
    document.getElementById('echeancesModal').classList.add('hidden');
    currentEcheacierId = null;
}

function renderEcheancesModal(data) {
    const fmt = n => new Intl.NumberFormat('fr-FR').format(n) + ' F';

    document.getElementById('echeances-total').textContent = fmt(data.montant_total);
    document.getElementById('echeances-nb').textContent    = data.echeances.length;

    const somme = data.echeances.reduce((s, e) => s + parseFloat(e.montant_attendu), 0);
    document.getElementById('echeances-somme').textContent = fmt(somme);

    const list  = document.getElementById('echeances-list');
    const empty = document.getElementById('echeances-empty');
    list.innerHTML = '';

    if (data.echeances.length === 0) {
        empty.classList.remove('hidden');
    } else {
        empty.classList.add('hidden');
        data.echeances.forEach(e => {
            const statutColor = {
                'en_attente': 'bg-yellow-100 text-yellow-700',
                'paye':       'bg-green-100 text-green-700',
                'en_retard':  'bg-red-100 text-red-700',
            }[e.statut] ?? 'bg-gray-100 text-gray-600';

            const statutLabel = {
                'en_attente': 'En attente',
                'paye':       'Payé',
                'en_retard':  'En retard',
            }[e.statut] ?? e.statut;

            list.insertAdjacentHTML('beforeend', `
                <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-calendar text-[#b31c79] text-[10px]"></i>
                        <span class="text-[10px] font-semibold text-gray-700">
                            ${e.date_echeance ? new Date(e.date_echeance).toLocaleDateString('fr-FR') : '—'}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold text-[#b31c79]">${fmt(e.montant_attendu)}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[8px] font-bold ${statutColor}">${statutLabel}</span>
                    </div>
                </div>
            `);
        });
    }

    const formLines = document.getElementById('echeances-form-lines');
    formLines.innerHTML = '';
    echeancesLineCounter = 0;

    if (data.echeances.length > 0) {
        data.echeances.forEach(e => {
            const d = e.date_echeance ? e.date_echeance.substring(0, 10) : '';
            addEcheanceLine(e.montant_attendu, d, e.statut);
        });
    } else {
        addEcheanceLine();
        addEcheanceLine();
        addEcheanceLine();
    }

    checkDiff();
}

function addEcheanceLine(montant = '', date = '', statut = 'en_attente') {
    const id = ++echeancesLineCounter;
    const statutOptions = ['en_attente', 'paye', 'en_retard']
        .map(s => {
            const labels   = { en_attente: 'En attente', paye: 'Payé', en_retard: 'En retard' };
            const selected = s === statut ? 'selected' : '';
            return `<option value="${s}" ${selected}>${labels[s]}</option>`;
        }).join('');

    document.getElementById('echeances-form-lines').insertAdjacentHTML('beforeend', `
        <div class="echeance-line flex items-center gap-2 bg-white border border-gray-200 rounded-lg px-3 py-2" id="echeance-line-${id}">
            <div class="flex items-center gap-0.5 text-gray-400 cursor-grab">
                <i class="fas fa-grip-vertical text-[10px]"></i>
            </div>
            <div class="flex-1 grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-[8px] text-gray-500 font-semibold mb-0.5">Date échéance</label>
                    <input type="date"
                           class="echeance-date w-full border border-gray-200 rounded px-2 py-1 text-[10px] focus:outline-none focus:border-[#b31c79]"
                           value="${date}"
                           onchange="checkDiff()">
                </div>
                <div>
                    <label class="block text-[8px] text-gray-500 font-semibold mb-0.5">Montant (F CFA)</label>
                    <input type="number"
                           class="echeance-montant w-full border border-gray-200 rounded px-2 py-1 text-[10px] focus:outline-none focus:border-[#b31c79]"
                           value="${montant}"
                           min="0"
                           placeholder="Ex: 200000"
                           oninput="checkDiff()">
                </div>
                <div>
                    <label class="block text-[8px] text-gray-500 font-semibold mb-0.5">Statut</label>
                    <select class="echeance-statut w-full border border-gray-200 rounded px-2 py-1 text-[10px] focus:outline-none focus:border-[#b31c79]">
                        ${statutOptions}
                    </select>
                </div>
            </div>
            <button type="button"
                    onclick="removeEcheanceLine(${id})"
                    class="flex-shrink-0 w-6 h-6 flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-all">
                <i class="fas fa-times text-[10px]"></i>
            </button>
        </div>
    `);
}

function removeEcheanceLine(id) {
    const el = document.getElementById(`echeance-line-${id}`);
    if (el) el.remove();
    checkDiff();
}

function checkDiff() {
    const inputs = document.querySelectorAll('#echeances-form-lines .echeance-montant');
    let somme = 0;
    inputs.forEach(i => { somme += parseFloat(i.value) || 0; });

    const alertEl = document.getElementById('echeances-diff-alert');
    const msg     = document.getElementById('echeances-diff-msg');
    const fmt     = n => new Intl.NumberFormat('fr-FR').format(Math.abs(n)) + ' F';

    if (somme === 0 && inputs.length === 0) { alertEl.classList.add('hidden'); return; }

    const diff = somme - currentMontantTotal;
    if (Math.abs(diff) < 1) {
        alertEl.classList.add('hidden');
    } else {
        alertEl.classList.remove('hidden');
        alertEl.className = alertEl.className.replace(/bg-\w+-50|border-\w+-200|text-\w+-700/g, '');

        if (diff > 0) {
            alertEl.classList.add('bg-red-50', 'border', 'border-red-200', 'rounded-lg');
            msg.className   = 'text-[10px] text-red-700';
            msg.textContent = `Attention : la somme des échéances (${new Intl.NumberFormat('fr-FR').format(somme)} F) dépasse la scolarité de ${fmt(diff)}.`;
        } else {
            alertEl.classList.add('bg-orange-50', 'border', 'border-orange-200', 'rounded-lg');
            msg.className   = 'text-[10px] text-orange-700';
            msg.textContent = `La somme des échéances (${new Intl.NumberFormat('fr-FR').format(somme)} F) est inférieure à la scolarité de ${fmt(diff)}.`;
        }
    }
}

function saveEcheances() {
    const btn = document.getElementById('echeances-save-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin text-[9px]"></i> Enregistrement...';

    const lines     = document.querySelectorAll('#echeances-form-lines .echeance-line');
    const echeances = [];
    let valid       = true;

    lines.forEach(line => {
        const date    = line.querySelector('.echeance-date').value;
        const montant = parseFloat(line.querySelector('.echeance-montant').value);
        const statut  = line.querySelector('.echeance-statut').value;

        if (!date || isNaN(montant) || montant <= 0) { valid = false; return; }
        echeances.push({ date_echeance: date, montant_attendu: montant, statut: statut });
    });

    if (!valid) {
        showToastEcheances('❌ Veuillez remplir correctement toutes les lignes (date et montant > 0)', 'red');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save text-[9px]"></i> Enregistrer les modifications';
        return;
    }

    if (echeances.length === 0) {
        if (!confirm('Vous allez supprimer toutes les échéances. Continuer ?')) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save text-[9px]"></i> Enregistrer les modifications';
            return;
        }
    }

    fetch(`/admin/echeancier/${currentEcheacierId}/echeances`, {
        method:  'POST',
        headers: {
            'Content-Type':     'application/json',
            'X-CSRF-TOKEN':     document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Accept':           'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ echeances }),
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || `HTTP error ${response.status}`);
        return data;
    })
    .then(data => {
        if (data.success) {
            renderEcheancesModal(data);
            showToastEcheances('✅ Échéances mises à jour avec succès', 'green');
        } else {
            showToastEcheances('❌ ' + (data.message || 'Erreur inconnue'), 'red');
        }
    })
    .catch(err => {
        console.error('Save error:', err);
        showToastEcheances('❌ ' + (err.message || 'Erreur réseau'), 'red');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save text-[9px]"></i> Enregistrer les modifications';
    });
}

function showToastEcheances(msg, color) {
    document.querySelectorAll('.toast-echeances').forEach(t => t.remove());
    const t = document.createElement('div');
    t.className = `toast-echeances fixed top-4 right-4 bg-${color}-500 text-white px-4 py-2 rounded-lg shadow-lg text-xs z-[999] flex items-center gap-2`;
    t.innerHTML = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3000);
}





// ── Modal Versements Détail ─────────────────────────────────────
let currentAuditeurId = null;

function openVersementsDetailModal(auditeurId, auditeurNom, matricule) {
    currentAuditeurId = auditeurId;

    const modal = document.getElementById('versementsDetailModal');
    const subtitle = document.getElementById('versements-detail-subtitle');
    const loading = document.getElementById('versements-detail-loading');
    const content = document.getElementById('versements-detail-content');

    // Afficher le modal et les infos de base
    modal.classList.remove('hidden');
    subtitle.textContent = matricule + ' — ' + auditeurNom;
    loading.classList.remove('hidden');
    content.classList.add('hidden');

    // Charger les versements via AJAX
    fetch('/admin/auditeur/' + auditeurId + '/versements', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        renderVersementsDetail(data);
        loading.classList.add('hidden');
        content.classList.remove('hidden');
    })
    .catch(function(error) {
        console.error('Erreur:', error);
        loading.innerHTML = `
            <div class="text-center text-red-500">
                <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>Erreur lors du chargement des versements</p>
            </div>
        `;
    });
}

function closeVersementsDetailModal() {
    document.getElementById('versementsDetailModal').classList.add('hidden');
    currentAuditeurId = null;
}

function renderVersementsDetail(data) {
    const fmtMontant = function(n) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(n || 0) + ' FCFA';
    };

    const fmtDate = function(d) {
        if (!d) return 'N/A';
        return new Date(d).toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    };

    // Mettre à jour les résumés
    document.getElementById('detail-total-scolarite').textContent = fmtMontant(data.total_scolarite);
    document.getElementById('detail-total-paye').textContent = fmtMontant(data.total_paye);
    document.getElementById('detail-reste-payer').textContent = fmtMontant(data.reste_a_payer);

    // Remplir le tableau des versements
    const tbody = document.getElementById('versements-detail-list');
    const emptyDiv = document.getElementById('versements-detail-empty');

    tbody.innerHTML = '';

    if (!data.versements || data.versements.length === 0) {
        emptyDiv.classList.remove('hidden');
        return;
    }

    emptyDiv.classList.add('hidden');

    data.versements.forEach(function(versement) {
        // Déterminer la couleur du statut
        let statutClass = '';
        let statutIcon = '';
        let statutText = '';

        switch(versement.statut) {
            case 'valide':
                statutClass = 'bg-green-100 text-green-700 border-green-200';
                statutIcon = '✓';
                statutText = 'Validé';
                break;
            case 'refuse':
                statutClass = 'bg-red-100 text-red-700 border-red-200';
                statutIcon = '✗';
                statutText = 'Refusé';
                break;
            case 'en_attente':
                statutClass = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                statutIcon = '⏳';
                statutText = 'En attente';
                break;
            default:
                statutClass = 'bg-gray-100 text-gray-700 border-gray-200';
                statutText = versement.statut;
        }

        var typeLabel = '';
        if (versement.type_paiement === 'mobile_money') {
            typeLabel = '📱 Mobile Money';
        } else if (versement.type_paiement === 'virement') {
            typeLabel = '🏦 Virement';
        } else {
            typeLabel = versement.type_paiement;
        }

        var remarquesHtml = '<span class="text-gray-400">—</span>';
        if (versement.remarques) {
            remarquesHtml = '<div class="relative group">' +
                '<span class="cursor-help text-blue-500" title="' + versement.remarques.replace(/"/g, '&quot;') + '">' +
                '<svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>' +
                '</svg> Voir</span>' +
                '<div class="absolute z-10 hidden group-hover:block bg-gray-800 text-white text-[10px] rounded-lg p-2 max-w-xs -mt-1 left-0 top-full">' +
                versement.remarques + '</div></div>';
        }

        var row = '<tr class="hover:bg-gray-50 transition-colors">' +
            '<td class="px-3 py-2 text-gray-600">' + fmtDate(versement.created_at) + '</td>' +
            '<td class="px-3 py-2 font-semibold text-[#b31c79]">' + fmtMontant(versement.montant) + '</td>' +
            '<td class="px-3 py-2 text-gray-600">' + typeLabel + '</td>' +
            '<td class="px-3 py-2 text-gray-500 text-[10px] font-mono">' + (versement.reference || '—') + '</td>' +
            '<td class="px-3 py-2">' +
            '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-semibold border ' + statutClass + '">' +
            statutIcon + ' ' + statutText + '</span></td>' +
            '<td class="px-3 py-2">' + remarquesHtml + '</td></tr>';

        tbody.insertAdjacentHTML('beforeend', row);
    });
}

</script>

<style>
[x-cloak] { display: none !important; }
.rotate-180 { transform: rotate(180deg); }
.rotate-90  { transform: rotate(90deg); }
thead th    { user-select: none; }
tbody tr    { transition: all 0.1s ease; }
@keyframes blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.2; }
}
.animate-blink { animation: blink 2.5s infinite; }
</style>

@endsection
