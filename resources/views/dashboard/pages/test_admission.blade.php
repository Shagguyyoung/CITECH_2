@extends('dashboard.layouts.dashboard')

@section('title', 'Test Admission')

@section('content')
<div x-data="testAdmissionApp({
    selectedClasseId: '{{ request('classe_id') }}',
    searchTerm: '{{ request('search') }}',
    sortField: '{{ $sortField }}',
    sortDirection: '{{ $sortDirection }}',
    period: '{{ $period }}',
    etatTest: '{{ $etatTest }}'
})" class="p-3 space-y-3 bg-gray-50 min-h-screen">

    <form id="filterForm" action="{{ url()->current() }}" method="GET" class="hidden">
        <input type="hidden" name="ecole"          value="{{ $ecoleId }}">
        <input type="hidden" name="classe_id"      :value="selectedClasseId">
        <input type="hidden" name="search"         :value="searchTerm">
        <input type="hidden" name="sort_field"     :value="sortField">
        <input type="hidden" name="sort_direction" :value="sortDirection">
        <input type="hidden" name="period"         :value="period">
        <input type="hidden" name="etat_test"      :value="etatTest">
    </form>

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
        <span class="text-sm font-semibold text-white">Test d'admission</span>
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
                <button @click="searchTerm = ''; selectedClasseId = ''; period = ''; etatTest = ''; submitFilters()"
                        x-show="searchTerm || selectedClasseId || period || etatTest"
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

        {{-- ══════════════════════════════════════════════════════════
             SOUS-FILTRES : PÉRIODE + ÉTAT TEST
        ══════════════════════════════════════════════════════════ --}}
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

                {{-- Filtre État Test --}}
                {{-- Filtre État Test --}}
<div class="flex items-center gap-1.5 flex-wrap">
    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wide flex items-center gap-1">
        <svg class="w-3 h-3 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        Test
    </span>
    <div class="flex flex-wrap gap-0.5">
        <button @click="etatTest = ''; submitFilters()"
                :class="etatTest === '' ? 'bg-gray-700 text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-gray-600'"
                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
            Tous
        </button>
        <button @click="etatTest = 'non_invite'; submitFilters()"
                :class="etatTest === 'non_invite' ? 'bg-gray-500 text-white shadow' : 'bg-white text-gray-500 border border-gray-300 hover:border-gray-500'"
                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
            <i class="fas fa-minus-circle text-[8px]"></i> Non invité
        </button>
        <button @click="etatTest = 'invite'; submitFilters()"
                :class="etatTest === 'invite' ? 'bg-orange-500 text-white shadow' : 'bg-white text-orange-600 border border-orange-300 hover:bg-orange-50'"
                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
            <i class="fas fa-envelope text-[8px]"></i> Invité
        </button>
        <button @click="etatTest = '1'; submitFilters()"
                :class="etatTest === '1' ? 'bg-green-500 text-white shadow' : 'bg-white text-green-600 border border-green-300 hover:bg-green-50'"
                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
            <i class="fas fa-check-circle text-[8px]"></i> Effectué
        </button>
    </div>
</div>

                {{-- Indicateur filtres actifs --}}
                <template x-if="period || etatTest !== ''">
                    <div class="ml-auto flex items-center gap-1">
                        <span class="text-[10px] text-[#b31c79] font-semibold flex items-center gap-1 bg-pink-50 border border-pink-200 px-2 py-0.5 rounded-full">
                            <i class="fas fa-filter text-[8px]"></i>
                            Filtres actifs
                        </span>
                        <button @click="period = ''; etatTest = ''; submitFilters()"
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

                $promotionsOuvertes  = collect();
                $anciennesPromotions = collect();
                $classesSansPromo    = collect();

                foreach ($classesEcole as $classe) {
                    $promo = $classe->promotion;

                    if (!$promo) {
                        $classesSansPromo->push($classe);
                        continue;
                    }

                    if ($promo->is_open && $classe->is_open) {
                        // promotion ouverte ET classe ouverte
                        if (!$promotionsOuvertes->has($promo->id)) {
                            $promotionsOuvertes->put($promo->id, ['promotion' => $promo, 'classes' => collect()]);
                        }
                        $promotionsOuvertes->get($promo->id)['classes']->push($classe);
                    } else {
                        // promotion fermée OU classe fermée → anciennes promotions
                        if (!$anciennesPromotions->has($promo->id)) {
                            $anciennesPromotions->put($promo->id, ['promotion' => $promo, 'classes' => collect()]);
                        }
                        $anciennesPromotions->get($promo->id)['classes']->push($classe);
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
                            @foreach ($anciennesPromotions->sortBy(fn ($p) => $p['promotion']->closed_at ?? \Carbon\Carbon::createFromTimestamp(0)) as $promotionId => $promoData)
                                <div x-data="{ promoOpen: false }">
                                    <button @click="promoOpen = !promoOpen"
                                            class="w-full text-left font-semibold text-xs px-2 py-1 border-l-4 border-gray-300 rounded-r-lg flex items-center justify-between bg-gray-50 text-gray-600 hover:bg-gray-100 transition-all">
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1 transition-transform duration-200" :class="promoOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                            {{ $promoData['promotion']->nom }}
                                            @if($promoData['promotion']->is_open)
                                                <span class="ml-1 text-[9px] font-semibold text-red-600">(classes fermées)</span>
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
                                                        ->whereHas('recrutement', fn($q) =>
                                                            $q->where('refus', 0)->whereIn('dossier', [3, 4])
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
        ->whereHas('recrutement', function($q) {
            $q->where('refus', 0)
              ->whereIn('dossier', [3, 4])
              ->whereHas('auditeur', function($q2) {
                  $q2->where('etape', '!=', 1)
                     ->orWhereNull('etape');
              });
        })->count();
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
                @if($classesSansPromo->isNotEmpty())
                    <div class="mt-3 mb-1">
                        <h4 class="text-gray-700 font-bold text-xs px-2 py-1 border-l-4 border-orange-400 bg-orange-50 rounded-r-lg">
                            Classes sans promotion
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1.5">
                        @foreach ($classesSansPromo as $classe)
                                                             @php
    $auditeursCount = $classe->auditeurs()
        ->whereHas('recrutement', function($q) {
            $q->where('refus', 0)
              ->whereIn('dossier', [3, 4])
              ->whereHas('auditeur', function($q2) {
                  $q2->where('etape', '!=', 1)
                     ->orWhereNull('etape');
              });
        })->count();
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
        <div id="ajax-counter-container" class="px-3 py-1.5 bg-purple-50 border-b border-purple-100 flex justify-between items-center flex-wrap gap-2">
            <p class="text-xs font-semibold text-gray-700 flex items-center">
                <svg class="w-3 h-3 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Affichage de <strong class="text-[#b31c79] mx-1">{{ $recrutements->count() }}</strong>
                sur <strong class="text-[#b31c79] mx-1">{{ $recrutements->total() }}</strong> auditeur(s)
            </p>

            {{-- Badges filtres actifs --}}
            <div class="flex flex-wrap gap-1">
                @if($period)
                    <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-purple-200">
                        <i class="fas fa-calendar text-[8px]"></i>
                        {{ ['week' => 'Semaine', 'month' => 'Mois', 'trimestre' => 'Trimestre'][$period] ?? $period }}
                    </span>
                @endif
                @if($etatTest !== null && $etatTest !== '')
                    @php
                        $etatLabels = [
    'non_invite' => ['Non invité', 'bg-gray-100 text-gray-600'],
    'invite'     => ['Invité',     'bg-orange-100 text-orange-600'],
    '1'          => ['Effectué',   'bg-green-100 text-green-600'],
];
                        $lbl = $etatLabels[$etatTest] ?? ['Inconnu', 'bg-gray-100 text-gray-600'];
                    @endphp
                    <span class="inline-flex items-center gap-1 {{ $lbl[1] }} text-[10px] font-semibold px-2 py-0.5 rounded-full border">
                        <i class="fas fa-clipboard-check text-[8px]"></i>
                        {{ $lbl[0] }}
                    </span>
                @endif
            </div>

            @if(request('search') || request('classe_id') || request('period') || request('etat_test') !== null)
                <a href="{{ url()->current() }}?ecole={{ $ecoleId }}"
                   class="text-[10px] text-[#b31c79] hover:underline flex items-center font-bold">
                    <i class="fas fa-times-circle mr-1"></i> Réinitialiser
                </a>
            @endif

            <script id="ajax-recrutements-data" type="application/json">
                @json($recrutements instanceof \Illuminate\Pagination\LengthAwarePaginator ? $recrutements->items() : $recrutements)
            </script>
        </div>

        {{-- ── TABLEAU ───────────────────────────────────────────── --}}
        <div id="ajax-table-container" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-xs">
                <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863]">
                    <tr>
                        <th class="px-2 py-1.5 text-left text-[10px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors"
                            @click="sort('matricule')">
                            Identifiants
                            <span x-show="sortField === 'matricule'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[10px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors"
                            @click="sort('nom')">
                            Nom
                            <span x-show="sortField === 'nom'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[10px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors"
                            @click="sort('prenom')">
                            Prénom
                            <span x-show="sortField === 'prenom'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[10px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap cursor-pointer hover:bg-[#9c1863] transition-colors"
                            @click="sort('telephone')">
                            Téléphone
                            <span x-show="sortField === 'telephone'" class="ml-0.5">
                                <span x-show="sortDirection === 'asc'">↑</span>
                                <span x-show="sortDirection === 'desc'">↓</span>
                            </span>
                        </th>
                        <th class="px-2 py-1.5 text-left text-[10px] font-bold text-white uppercase border-r border-white/20 whitespace-nowrap">
                            Invitation
                        </th>
                        <th class="px-2 py-1.5 text-left text-[10px] font-bold text-white uppercase whitespace-nowrap">
                            État
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recrutements as $recrutement)
                        @php $auditeur = $recrutement->auditeur; @endphp
                        <tr x-show="filterRow([{{ $auditeur->classes->pluck('id')->implode(',') }}])"
                            class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 transition-all duration-200">

                            <td class="px-2 py-1 border-r border-gray-100">
                                <span class="inline-flex items-center px-1 py-0.5 bg-gray-100 rounded text-[10px] font-medium">
                                    {{ $auditeur->Matricule }}
                                </span>
                            </td>

                            <td class="px-2 py-1 font-semibold text-gray-800 border-r border-gray-100 text-[10px] whitespace-nowrap">
    {{ strtoupper(explode(' ', $auditeur->nom ?? '')[0] ?? 'N/A') }}
</td>

                            <td class="px-2 py-1 text-gray-700 border-r border-gray-100 text-[10px] whitespace-nowrap">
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

                            <td class="px-2 py-1 border-r border-gray-100">
                                <button
                                    class="px-2 py-0.5 text-[9px] rounded w-full transition-all font-semibold shadow-sm whitespace-nowrap"
                                    :class="getInvitationStatut({{ json_encode($auditeur) }}) === 'termine'
                                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                        : 'bg-[#b31c79] text-white hover:bg-[#9c1863]'"
                                    :disabled="getInvitationStatut({{ json_encode($auditeur) }}) === 'termine'"
                                    @click="openMailModal({{ json_encode($auditeur) }})">
                                    <span x-text="getInvitationStatut({{ json_encode($auditeur) }}) === 'termine'
                                        ? 'Test terminé'
                                        : 'Envoyer Invitation'">
                                    </span>
                                </button>
                            </td>

                            <td class="px-2 py-1">
                                <div class="flex flex-col gap-0.5">
                                    <span class="px-1.5 py-0.5 text-[9px] font-semibold rounded-full inline-flex items-center gap-0.5 whitespace-nowrap"
                                          :class="getStatutClass({{ json_encode($auditeur) }})">
                                        <span x-html="getStatutIcon({{ json_encode($auditeur) }})"></span>
                                        <span x-text="getStatutText({{ json_encode($auditeur) }})"></span>
                                    </span>

                                    @permission('users.view')
                                        <template x-if="getInvitationStatut({{ json_encode($auditeur) }}) === 'termine' || getInvitationStatut({{ json_encode($auditeur) }}) === 'en_cours'">
                                            <button
                                                @click="resetPassage({{ json_encode($recrutement) }})"
                                                class="px-1.5 py-0.5 text-[8px] rounded bg-red-100 text-red-700 hover:bg-red-600 hover:text-white transition-all font-semibold border border-red-300 flex items-center gap-0.5">
                                                <i class="fas fa-redo-alt text-[8px]"></i>
                                                Réinitialiser
                                            </button>
                                        </template>
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center">
                                <div class="max-w-md mx-auto">
                                    <svg class="w-14 h-14 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.293.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <h4 class="text-base font-bold text-gray-700 mb-1">Aucun auditeur trouvé</h4>
                                    <p class="text-gray-500 text-xs mb-3">Aucun résultat ne correspond à vos critères.</p>
                                    <button @click="searchTerm = ''; selectedClasseId = ''; period = ''; etatTest = ''; submitFilters()"
                                            class="inline-flex items-center px-3 py-1.5 bg-[#b31c79] hover:bg-[#9c1863] text-white font-bold rounded-lg transition-all shadow text-xs">
                                        <i class="fas fa-redo mr-1"></i> Réinitialiser les filtres
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── PAGINATION ────────────────────────────────────────── --}}
        <div id="ajax-pagination-container">
            @if(!request('classe_id'))
                <div class="px-3 py-2 bg-white border-t border-gray-200 text-xs">
                    {{ $recrutements->links() }}
                </div>
            @endif
        </div>

    </div>{{-- fin carte principale --}}

    {{-- ═══════════════════════════════════════════════════════
         MODAL ENVOI MESSAGE
    ═══════════════════════════════════════════════════════ --}}
    <div x-show="showMailModal"
         x-cloak
         x-transition.opacity
         @click.self="closeModal()"
         class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-2">

        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">

            <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-4 py-2 flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <i class="fas fa-envelope mr-1"></i>Envoyer un message
                    </h2>
                    <p class="text-indigo-100 text-[10px] mt-0.5">
                        À : <span x-text="auditeur.nom + ' ' + auditeur.prenoms" class="font-semibold"></span>
                    </p>
                </div>
                <button @click="closeModal()" class="text-white hover:text-gray-200 text-xl font-bold">&times;</button>
            </div>

            <div class="flex-1 overflow-y-auto p-3">
                <form @submit.prevent="sendMail" class="space-y-2.5">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                        <div>
                            <label class="block text-[10px] font-medium text-gray-700 mb-0.5">Correcteur 1</label>
                            <select x-model="correcteur1" class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:ring focus:ring-blue-200">
                                <option value="">Sélectionner</option>
                                <template x-for="c in correcteurs" :key="c.id">
                                    <option :value="c.email" x-text="c.nom"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-medium text-gray-700 mb-0.5">Correcteur 2</label>
                            <select x-model="correcteur2" class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:ring focus:ring-blue-200">
                                <option value="">Sélectionner</option>
                                <template x-for="c in correcteurs" :key="c.id">
                                    <option :value="c.email" x-text="c.nom"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-medium text-gray-700 mb-0.5">Jury</label>
                            <select x-model="jury" class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:ring focus:ring-blue-200">
                                <option value="">Sélectionner</option>
                                <template x-for="c in jurys" :key="c.id">
                                    <option :value="c.email" x-text="c.nom"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div class="p-2.5 bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded">
                        <label class="block text-[10px] font-medium text-purple-800 mb-1">
                            <i class="fas fa-clipboard-check mr-1"></i>Sélectionner un test d'admission
                        </label>
                        <select x-model="selectedTestId" class="w-full border border-purple-300 rounded px-2 py-1 text-xs focus:ring focus:ring-purple-200">
                            <option value="">Aucun test (message simple)</option>
                            <template x-for="test in testsActifs" :key="test.id">
                                <option :value="test.id" x-text="test.titre + ' (' + test.duree_minutes + ' min)'"></option>
                            </template>
                        </select>
                        <p class="text-[9px] text-purple-600 mt-1">
                            <i class="fas fa-info-circle"></i>
                            Si vous sélectionnez un test, l'auditeur recevra une invitation pour ce test.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-[10px] font-medium text-gray-700 w-8">À :</label>
                        <input type="email" x-model="fieldA" readonly
                               class="border border-gray-300 bg-gray-50 rounded px-2 py-1 text-xs flex-1">
                    </div>

                    <div>
                        <label class="block text-[10px] font-medium text-gray-700 mb-1">Message</label>
                        <div class="flex flex-wrap gap-1 mb-1 p-1.5 bg-gray-50 border border-gray-200 rounded">
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs font-bold" @click="format('bold')">B</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 italic text-xs" @click="format('italic')">I</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 underline text-xs" @click="format('underline')">U</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 line-through text-xs" @click="format('strikeThrough')">S</button>
                            <div class="border-l border-gray-300 mx-0.5"></div>
                            <input type="color" x-model="color" class="w-7 h-6 p-0 border border-gray-300 rounded cursor-pointer" @change="format('foreColor', color)">
                            <select x-model="fontSize" class="border border-gray-300 px-1 py-0.5 rounded text-xs" @change="format('fontSize', fontSize)">
                                <option value="1">TP</option><option value="2">P</option>
                                <option value="3" selected>M</option><option value="4">G</option><option value="5">TG</option>
                            </select>
                            <div class="border-l border-gray-300 mx-0.5"></div>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="format('justifyLeft')">⬅️</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="format('justifyCenter')">↔️</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="format('justifyRight')">➡️</button>
                            <div class="border-l border-gray-300 mx-0.5"></div>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="format('insertUnorderedList')">•</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="format('insertOrderedList')">1.</button>
                            <div class="border-l border-gray-300 mx-0.5"></div>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="addLink()">🔗</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="addImage()">🖼️</button>
                            <button type="button" class="px-1.5 py-0.5 border border-gray-300 rounded hover:bg-gray-100 text-xs" @click="format('removeFormat')">🧹</button>
                        </div>
                        <div contenteditable="true"
                             x-ref="editor"
                             class="border border-gray-300 rounded px-3 py-2 min-h-[180px] focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white overflow-y-auto text-xs"
                             x-html="message"
                             @input="updateMessage()">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t">
                        <button type="button" @click="closeModal()"
                                class="px-3 py-1 rounded border border-gray-300 hover:bg-gray-50 text-xs">
                            Annuler
                        </button>
                        <button type="submit"
                                class="px-3 py-1 rounded bg-blue-600 text-white hover:bg-blue-700 flex items-center gap-1 text-xs">
                            <i class="fas fa-paper-plane text-[9px]"></i>
                            <span x-text="isSubmitting ? 'Envoi...' : 'Envoyer'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function testAdmissionApp(config) {
    return {
        /* ── DONNÉES ── */
        selectedClasseId: config.selectedClasseId || '',
        searchTerm:       config.searchTerm       || '',
        sortField:        config.sortField        || 'nom',
        sortDirection:    config.sortDirection    || 'asc',
        period:           config.period           || '',
        etatTest:         config.etatTest         || '',
        recrutements:     @json($recrutements->items()),
        showToast:        false,
        toastMessage:     '',

        /* ── MODAL ── */
        showMailModal:  false,
        isSubmitting:   false,
        auditeur:       {},
        auditeurId:     null,
        correcteur1:    '',
        correcteur2:    '',
        jury:           '',
        fieldA:         '',
        message:        '',
        color:          '#000000',
        fontSize:       '3',
        correcteurs:    @json($correcteurs ?? []),
        jurys:          @json($jurys ?? []),
        testsActifs:    @json($testsActifs ?? []),
        selectedTestId: '',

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
            const toast = document.querySelector('[x-show="showToast"]');
            if (toast) {
                toast.classList.remove('border-green-500', 'border-red-500');
                toast.classList.add(type === 'success' ? 'border-green-500' : 'border-red-500');
            }
            setTimeout(() => { this.showToast = false; }, 3000);
        },

        /* ── FILTRAGE AJAX ── */
        submitFilters() {
            const url = new URL(window.location.href);
            url.searchParams.set('classe_id',      this.selectedClasseId);
            url.searchParams.set('search',         this.searchTerm);
            url.searchParams.set('sort_field',     this.sortField);
            url.searchParams.set('sort_direction', this.sortDirection);
            url.searchParams.set('period',         this.period);
            url.searchParams.set('etat_test',      this.etatTest);
            window.history.pushState({}, '', url);

            fetch(url.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    const newCounter = doc.getElementById('ajax-counter-container');
                    if (newCounter) {
                        document.getElementById('ajax-counter-container').innerHTML = newCounter.innerHTML;
                        const newData = newCounter.querySelector('#ajax-recrutements-data');
                        if (newData) this.recrutements = JSON.parse(newData.textContent);
                    }

                    const newTable = doc.getElementById('ajax-table-container');
                    if (newTable) document.getElementById('ajax-table-container').innerHTML = newTable.innerHTML;

                    const newPagination = doc.getElementById('ajax-pagination-container');
                    if (newPagination) document.getElementById('ajax-pagination-container').innerHTML = newPagination.innerHTML;

                    this.showNotification('Filtres appliqués avec succès');
                })
                .catch(() => this.showNotification('Erreur lors du filtrage', 'error'));
        },

        filterRow(classes) {
            if (!this.selectedClasseId) return true;
            return classes.includes(Number(this.selectedClasseId));
        },

        /* ── STATUT INVITATION ── */
        getInvitationStatut(auditeur) {
            if (!auditeur?.test_invitations?.length) return null;
            return auditeur.test_invitations[0]?.statut || null;
        },

        getStatutClass(auditeur) {
            switch (this.getInvitationStatut(auditeur)) {
                case 'termine':  return 'bg-green-100 text-green-800';
                case 'en_cours': return 'bg-blue-100 text-blue-800';
                case 'invite':   return 'bg-orange-100 text-orange-800';
                case 'expire':   return 'bg-red-100 text-red-800';
                default:         return 'bg-gray-100 text-gray-600';
            }
        },

        getStatutIcon(auditeur) {
            switch (this.getInvitationStatut(auditeur)) {
                case 'termine':  return '✓';
                case 'en_cours': return '⏳';
                case 'invite':   return '📧';
                case 'expire':   return '⚠';
                default:         return '⏸';
            }
        },

        getStatutText(auditeur) {
            switch (this.getInvitationStatut(auditeur)) {
                case 'termine':  return 'Complété';
                case 'en_cours': return 'En cours';
                case 'invite':   return 'Invité';
                case 'expire':   return 'Expiré';
                default:         return 'Non invité';
            }
        },

        /* ── MODAL MAIL ── */
        openMailModal(auditeur) {
            this.auditeur   = { ...auditeur };
            this.auditeurId = auditeur.id || auditeur.id_auditeur;
            this.fieldA     = auditeur.mail || '';
            this.correcteur1 = '';
            this.correcteur2 = '';
            this.jury        = '';

            let niveau = '', nomFiliere = '';
            if (auditeur.classes?.length) {
                const filiere = auditeur.classes[0]?.filiere;
                if (filiere) {
                    nomFiliere = filiere.nom || '';
                    switch (filiere.niveau) {
                        case 'Bachelor': niveau = 'Executive Bachelor of Engineering'; break;
                        case 'Master':   niveau = 'Executive Masterium of Engineering'; break;
                        case 'Doctorat': niveau = 'Executive Doctorat of Engineering';  break;
                        default:         niveau = filiere.niveau || '';
                    }
                }
            }

            this.message = `<p>Bonjour ${auditeur.nom},</p>
<p>Nous avons le plaisir de vous informer que le jury de présélection des candidats à l'${niveau} ${nomFiliere} a étudié votre dossier et vous autorise à passer le test d'admission. Vous disposez de 48 heures à partir de l'émission de cet email pour le passer.</p>
<p>Nous vous invitons à vous connecter dès que possible à votre espace candidat (<a href="https://ismparis.blearn.ac">https://ismparis.blearn.ac</a>) pour commencer votre test en ligne.</p>
<p>Prévoyez environ une heure pour faire la totalité du test.</p>
<p>Le test d'admission sur 40 mn comprend 4 catégories de questions :</p>
<ul>
<li>Organisation personnelle</li><li>Culture générale</li>
<li>Notions en comptabilité et en gestion</li><li>Notions de base en logistique</li>
</ul>
<p>Si vous rencontrez le moindre problème merci de nous contacter sur <a href="mailto:ismparis@blearn.ac">ismparis@blearn.ac</a> ou au +225 0714209291</p>
<p>L'équipe de l'EME ${nomFiliere}<br>ISM Paris Executive Education<br><a href="https://ismparis.blearn.ac/">https://ismparis.blearn.ac/</a></p>
<hr>
<p style="color:#ff6b35;font-size:18px;font-weight:bold;text-align:center;margin:20px 0 10px 0;">🎯 Accédez à votre test d'admission</p>
<div style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);padding:20px;border-radius:12px;text-align:center;margin:10px 0 30px 0;">
    <a href="{{ url('/auditeur/test') }}" style="display:inline-block;background:white;color:#667eea;padding:15px 40px;border-radius:8px;text-decoration:none;font-weight:bold;font-size:16px;">🚀 Commencer le test maintenant</a>
</div>
<hr>
<p style="font-size:0.85em;color:#666;">Ce message a été généré automatiquement par CAF. Merci de ne pas y répondre.</p>`;

            this.showMailModal = true;
            this.$nextTick(() => this.$refs.editor?.focus());
        },

        closeModal()    { this.showMailModal = false; this.isSubmitting = false; },
        updateMessage() { if (this.$refs.editor) this.message = this.$refs.editor.innerHTML; },
        format(cmd, v = null) { this.$refs.editor?.focus(); document.execCommand(cmd, false, v); },
        addLink()  { const u = prompt("URL du lien :");    if (u) this.format('createLink',  u); },
        addImage() { const u = prompt("URL de l'image :"); if (u) this.format('insertImage', u); },

        async sendMail() {
            if (!this.fieldA)     { alert("L'email du destinataire est requis !"); return; }
            if (!this.auditeurId) { alert("Erreur : Auditeur non identifié");      return; }
            this.isSubmitting = true;

            const form    = document.createElement('form');
            form.method   = 'POST';
            form.action   = this.selectedTestId
                ? '{{ route("test.invitation.envoyer") }}'
                : '{{ route("envoyer.message.test") }}';

            const fields = {
                '_token': '{{ csrf_token() }}',
                [this.selectedTestId ? 'auditeur_id' : 'id_auditeur']: this.auditeurId,
                'message': this.$refs.editor.innerHTML,
                ...(this.selectedTestId && { 'test_id': this.selectedTestId }),
                ...(!this.selectedTestId && this.correcteur1 && { 'correcteur1': this.correcteur1 }),
                ...(!this.selectedTestId && this.correcteur2 && { 'correcteur2': this.correcteur2 }),
                ...(!this.selectedTestId && this.jury        && { 'jury':        this.jury }),
            };
            Object.entries(fields).forEach(([name, value]) => {
                const i = document.createElement('input');
                i.type = 'hidden'; i.name = name; i.value = value;
                form.appendChild(i);
            });
            document.body.appendChild(form);
            form.submit();
        },

        /* ── RÉINITIALISER PASSAGE ── */
        async resetPassage(recrutement) {
            const nom = recrutement.auditeur.nom + ' ' + recrutement.auditeur.prenoms;
            if (!confirm(`⚠️ Réinitialiser le passage de ${nom} ?\nSes réponses et scores seront supprimés définitivement.`)) return;

            const auditeurId = recrutement.auditeur.id_auditeur || recrutement.auditeur.id;
            try {
                const response = await fetch(`/admin/test/invitation/reset/${auditeurId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' }
                });
                if (!response.ok) { alert(`❌ Erreur ${response.status}`); return; }
                const data = await response.json();
                if (data.success) {
                    const idx = this.recrutements.findIndex(r => r.id_recrutement === recrutement.id_recrutement);
                    if (idx !== -1) {
                        const invs = this.recrutements[idx].auditeur.test_invitations;
                        if (invs?.length) {
                            this.recrutements[idx].auditeur.test_invitations = invs.map(i => ({ ...i, statut: 'invite' }));
                        }
                    }
                    this.showNotification('Réinitialisation réussie');
                } else { alert(`❌ ${data.message}`); }
            } catch (e) { alert('❌ Erreur réseau : ' + e.message); }
        },

        /* ── EXPORT EXCEL ── */
        exportExcel() {
            try {
                const wb   = XLSX.utils.book_new();
                const rows = [["Matricule","Nom","Prénom","Email","Téléphone","Statut","Test effectué"]];
                this.recrutements.forEach(r => {
                    const a = r.auditeur;
                    rows.push([
                        a.Matricule||'', a.nom||'', a.prenoms||'', a.mail||'', a.contact_tel||'',
                        this.getStatutText(a),
                        r.test_admi?.etat_test == 1 ? "Oui" : "Non"
                    ]);
                });
                const ws = XLSX.utils.aoa_to_sheet(rows);
                ws['!cols'] = [15,15,15,30,15,20,12].map(w => ({ wch: w }));
                XLSX.utils.book_append_sheet(wb, ws, "Auditeurs");
                XLSX.writeFile(wb, `Test_Admission_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.xlsx`);
                this.showNotification('Export Excel réussi');
            } catch (e) { this.showNotification('Erreur export Excel', 'error'); }
        },

        /* ── EXPORT PDF ── */
        exportPDF() {
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('l','mm','a4');
                const W   = doc.internal.pageSize.getWidth();
                doc.setFontSize(16); doc.setTextColor(179,28,121);
                doc.text("Test d'Admission – Liste des Auditeurs", W/2, 14, { align:"center" });
                doc.setFontSize(9); doc.setTextColor(100);
                doc.text(`Exporté le : ${new Date().toLocaleDateString('fr-FR')}`, 14, 22);
                doc.text(`Nombre : ${this.recrutements.length}`, 14, 27);
                const rows = this.recrutements.map(r => {
                    const a = r.auditeur;
                    return [a.Matricule||'N/A', a.nom||'N/A', a.prenoms||'N/A', a.mail||'N/A', a.contact_tel||'N/A', this.getStatutText(a), r.test_admi?.etat_test==1?"Oui":"Non"];
                });
                doc.autoTable({
                    head: [["Matricule","Nom","Prénom","Email","Téléphone","Invitation","Test"]],
                    body: rows, startY: 32,
                    styles: { fontSize:8, cellPadding:2 },
                    headStyles: { fillColor:[179,28,121], textColor:255, fontStyle:'bold' },
                    alternateRowStyles: { fillColor:[240,248,255] },
                    columnStyles: { 0:{cellWidth:22},1:{cellWidth:22},2:{cellWidth:22},3:{cellWidth:40},4:{cellWidth:22},5:{cellWidth:22},6:{cellWidth:15} },
                    margin: { top:32, left:14, right:14 }
                });
                const pages = doc.internal.getNumberOfPages();
                for (let i=1;i<=pages;i++) {
                    doc.setPage(i); doc.setFontSize(8); doc.setTextColor(150);
                    doc.text(`Page ${i} / ${pages}`, W-14, doc.internal.pageSize.getHeight()-8, { align:"right" });
                }
                doc.save(`Test_Admission_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.pdf`);
                this.showNotification('Export PDF réussi');
            } catch (e) { this.showNotification('Erreur export PDF', 'error'); }
        },

        /* ── INIT ── */
        init() {
            this.$watch('showToast', v => { if (v) setTimeout(() => { this.showToast = false; }, 3000); });
        }
    };
}
</script>
@endpush

@push('styles')
<style>
[x-cloak] { display: none !important; }
.rotate-180 { transform: rotate(180deg); }
.rotate-90  { transform: rotate(90deg);  }
th { cursor: pointer; user-select: none; transition: all .2s ease; }
th:hover { background-color: #9c1863 !important; }
tbody tr { transition: all .15s ease; }
tbody tr:hover { background: linear-gradient(to right, #faf5ff, #fdf2f8); transform: translateX(3px); }
</style>
@endpush