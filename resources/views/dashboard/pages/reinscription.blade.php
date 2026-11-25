@extends('dashboard.layouts.dashboard')

@section('title', 'Réinscription')

@section('content')

@php
    $classes      = $classes      ?? collect();
    $ecoleChoisie = $ecoleChoisie ?? null;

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
            if (!$promotionsOuvertes->has($promotion->id)) {
                $promotionsOuvertes->put($promotion->id, ['promotion' => $promotion, 'classes' => collect()]);
            }
            $promotionsOuvertes->get($promotion->id)['classes']->push($classe);
        } else {
            if (!$anciennesPromotions->has($promotion->id)) {
                $anciennesPromotions->put($promotion->id, ['promotion' => $promotion, 'classes' => collect()]);
            }
            $anciennesPromotions->get($promotion->id)['classes']->push($classe);
        }
    }

    $promotionsOuvertes = $promotionsOuvertes->sortByDesc(fn($g) => (string) $g['promotion']->annee_debut);

    // Classes où l'on peut réinscrire : classe ouverte ET promotion ouverte
    $classesReinscription = $classesEcole->filter(fn($c) => $c->is_open && optional($c->promotion)->is_open);
@endphp

<div x-data="reinscriptionApp({
    selectedClasseId: '{{ request('classe_id') }}',
    searchTerm: '{{ request('search') }}'
})" class="p-2 space-y-2 bg-gray-50 min-h-screen">

    {{-- ═══════════════════════════════════════════════════════════
         HEADER
    ═══════════════════════════════════════════════════════════ --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-3">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-white">Gestion des Réinscriptions</h1>
                <p class="text-white/80 text-[10px]">Réinscription des auditeurs</p>
            </div>
            <div class="flex gap-1.5">
                <button @click="exportExcel()"
                        :disabled="filteredAuditeurs.length === 0"
                        class="bg-green-500 hover:bg-green-600 disabled:bg-gray-400 disabled:cursor-not-allowed
                               text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0
                                 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Excel</span>
                </button>
                <button @click="exportPDF()"
                        :disabled="filteredAuditeurs.length === 0"
                        class="bg-red-500 hover:bg-red-600 disabled:bg-gray-400 disabled:cursor-not-allowed
                               text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0
                                 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>PDF</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         FILTRE ÉCOLE
    ═══════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-lg p-2">
        <div class="flex items-center gap-2">
            <label class="text-[9px] font-semibold text-gray-700">École :</label>
            <select x-model="selectedEcole" @change="changeEcole()"
                    class="border border-gray-300 rounded-lg text-[9px] p-1.5
                           focus:border-[#b31c79] focus:ring focus:ring-[#b31c79] focus:ring-opacity-50 flex-1">
                <option value="">Toutes les écoles</option>
                @foreach($ecoles as $ecole)
                    <option value="{{ $ecole->id }}" {{ ($ecoleId ?? '') == $ecole->id ? 'selected' : '' }}>
                        {{ $ecole->abreviation }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         CARTE PRINCIPALE
    ═══════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-2 border-[#b31c79]">

        {{-- Barre de recherche --}}
        <div class="px-3 py-2 border-b bg-gray-50">
            <div class="flex items-center gap-1.5">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           x-model="searchTerm"
                           @keydown.enter.prevent="submitFilters()"
                           placeholder="Rechercher un auditeur..."
                           class="w-full pl-7 pr-2 py-1.5 text-xs border border-gray-200 rounded-lg
                                  focus:outline-none focus:border-[#b31c79]">
                </div>

                {{-- Bouton reset visible si filtre actif --}}
                <button @click="searchTerm = ''; selectedClasseId = ''; submitFilters()"
                        x-show="searchTerm || selectedClasseId"
                        x-transition
                        class="px-1.5 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg
                               transition-all text-xs flex items-center gap-1"
                        title="Réinitialiser les filtres">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0
                                 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </button>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             FILTRES CLASSE / PROMOTION
        ═══════════════════════════════════════════════════════════ --}}
        <div x-data="{ open: {{ request('classe_id') ? 'true' : 'false' }} }"
             class="border-b px-3 py-2 bg-gray-50/50">

            <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
                <h3 class="text-xs font-bold text-gray-800 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0
                                 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrer par Promotion / Classe
                    @if(request('classe_id'))
                        <span class="ml-2 px-1.5 py-0.5 bg-[#b31c79] text-white text-[7px] font-bold rounded-full">
                            Filtre actif
                        </span>
                    @endif
                </h3>
                <svg :class="open ? 'rotate-180' : ''"
                     class="w-3.5 h-3.5 text-gray-600 transition-transform"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            <div x-show="open" x-transition class="mt-2">

                {{-- Bouton Toutes les classes --}}
                <button @click="selectedClasseId = ''; submitFilters()"
                        :class="!selectedClasseId ? 'bg-[#b31c79] text-white shadow' : 'bg-gray-200 text-gray-700'"
                        class="mb-2 px-3 py-1.5 rounded-lg hover:bg-[#b31c79] hover:text-white
                               transition text-xs font-semibold">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Toutes les classes
                </button>

                {{-- ── Anciennes Promotions (accordéon) ── --}}
                @if($anciennesPromotions->isNotEmpty())
                    <div class="mb-3" x-data="{ anciennesOpen: false }">
                        <button @click="anciennesOpen = !anciennesOpen"
                                class="w-full text-left font-semibold text-[10px] px-2 py-1.5 border-l-2
                                       border-gray-400 rounded-r-lg flex items-center justify-between
                                       bg-gray-100 text-gray-700 hover:bg-gray-200">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1 transition-transform"
                                     :class="anciennesOpen ? 'rotate-90' : ''"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 5l7 7-7 7"/>
                                </svg>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Anciennes promotions
                            </span>
                            <span class="bg-gray-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full">
                                {{ $anciennesPromotions->count() }}
                            </span>
                        </button>

                        <div x-show="anciennesOpen" x-transition class="mt-1 pl-2 space-y-2">
                            @foreach($anciennesPromotions as $promotionId => $promoData)
                                <div x-data="{ promoOpen: false }">
                                    <button @click="promoOpen = !promoOpen"
                                            class="w-full text-left font-medium text-[10px] px-2 py-1 border-l-2
                                                   border-gray-300 rounded-r-lg flex items-center justify-between
                                                   bg-gray-50 text-gray-600 hover:bg-gray-100">
                                        <span class="flex items-center">
                                            <svg class="w-2.5 h-2.5 mr-1 transition-transform"
                                                 :class="promoOpen ? 'rotate-90' : ''"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                            {{ $promoData['promotion']->nom }}
                                            @if($promoData['promotion']->is_open)
                                                <span class="ml-1 text-[7px] font-semibold text-red-600">(classes fermées)</span>
                                            @endif
                                        </span>
                                        <span class="bg-gray-400 text-white text-[7px] font-semibold
                                                     px-1 py-0.5 rounded-full">
                                            {{ $promoData['classes']->count() }}
                                        </span>
                                    </button>

                                    <div x-show="promoOpen" x-transition class="mt-1 ml-2">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                            @foreach($promoData['classes'] as $classe)
                                                @php
                                                    // Nombre total d'auditeurs dans la classe (sans filtre écheancier)
                                                    // C'est ce qu'on verra quand on clique sur la classe
                                                    $auditeursCount = $classe->auditeurs()->count();
                                                @endphp
                                                <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                                        :class="selectedClasseId == '{{ $classe->id }}'
                                                            ? 'border-[#b31c79] bg-purple-50 shadow'
                                                            : 'border-gray-200 bg-white'"
                                                        class="flex items-center justify-between border rounded-md
                                                               py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                                    <div class="flex items-center">
                                                        <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none"
                                                             stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0
                                                                     00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-700 text-[8px] truncate max-w-[60px]">
                                                            {{ $classe->nom }}
                                                        </span>
                                                    </div>
                                                    <span class="bg-[#b31c79] text-white text-[7px] font-bold
                                                                 px-1 py-0.5 rounded-full ml-1 flex-shrink-0">
                                                        {{ $auditeursCount }}
                                                    </span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- ── Promotion Ouverte ── --}}
                @foreach($promotionsOuvertes as $promotionOuverte) 
                    <div class="mt-2 mb-2">
                        <div class="font-semibold text-[10px] px-2 py-1 border-l-2 border-[#b31c79]
                                    rounded-r-lg bg-purple-100 text-purple-900 flex items-center justify-between">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                {{ $promotionOuverte['promotion']->nom }}
                            </span>
                            <span class="bg-purple-600 text-white text-[7px] font-bold px-1.5 py-0.5 rounded-full">
                                Ouverte
                            </span>
                        </div>
                        <div class="mt-1">
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                @foreach($promotionOuverte['classes'] as $classe)
                                    @php
                                        $auditeursCount = $classe->auditeurs()->count();
                                    @endphp
                                    <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                            :class="selectedClasseId == '{{ $classe->id }}'
                                                ? 'border-[#b31c79] bg-purple-50 shadow'
                                                : 'border-gray-200 bg-white'"
                                            class="flex items-center justify-between border rounded-md
                                                   py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none"
                                                 stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0
                                                         00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                            </svg>
                                            <span class="font-semibold text-gray-700 text-[8px] truncate max-w-[60px]">
                                                {{ $classe->nom }}
                                            </span>
                                        </div>
                                        <span class="bg-[#b31c79] text-white text-[7px] font-bold
                                                     px-1 py-0.5 rounded-full ml-1 flex-shrink-0">
                                            {{ $auditeursCount }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- ── Classes sans promotion ── --}}
                @if($classesSansPromotion->isNotEmpty())
                    <div class="mt-3 mb-1">
                        <h4 class="text-[10px] font-semibold text-gray-700 px-2 py-1 border-l-2
                                   border-orange-400 bg-orange-50 rounded-r-lg">
                            Classes sans promotion
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                        @foreach($classesSansPromotion as $classe)
                            @php
                                $auditeursCount = $classe->auditeurs()->count();
                            @endphp
                            <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                    :class="selectedClasseId == '{{ $classe->id }}'
                                        ? 'border-[#b31c79] bg-purple-50 shadow'
                                        : 'border-gray-200 bg-white'"
                                    class="flex items-center justify-between border rounded-md
                                           py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0
                                                 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                    </svg>
                                    <span class="font-semibold text-gray-700 text-[8px] truncate max-w-[60px]">
                                        {{ $classe->nom }}
                                    </span>
                                </div>
                                <span class="bg-[#b31c79] text-white text-[7px] font-bold
                                             px-1 py-0.5 rounded-full ml-1 flex-shrink-0">
                                    {{ $auditeursCount }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             COMPTEUR RÉSULTATS  ← mis dans div#ajax-counter-container
             pour être mis à jour par le JS AJAX
        ═══════════════════════════════════════════════════════════ --}}
        <div id="ajax-counter-container"
             class="px-3 py-1.5 bg-purple-50 border-b flex justify-between items-center">
            <p class="text-[10px] font-semibold text-gray-700 flex items-center flex-wrap gap-1">
                <svg class="w-3.5 h-3.5 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9
                             5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <strong class="text-[#b31c79]">{{ $auditeurs->count() }}</strong>
                /
                <strong class="text-[#b31c79]">{{ $auditeurs->total() }}</strong>
                auditeur(s)

                @if(request('classe_id'))
                    @php
                        $classeFiltre = $classes->firstWhere('id', request('classe_id'));
                    @endphp
                    <span class="px-1.5 py-0.5 bg-[#b31c79] text-white text-[7px] font-bold rounded-full">
                        {{ $classeFiltre?->nom ?? 'Classe' }}
                    </span>
                @endif

                @if(request('search'))
                    <span class="px-1.5 py-0.5 bg-blue-500 text-white text-[7px] font-bold rounded-full">
                        "{{ request('search') }}"
                    </span>
                @endif
            </p>

            @if(request('search') || request('classe_id'))
                <a href="{{ url()->current() }}?ecole={{ $ecoleId ?? '' }}"
                   class="text-[9px] text-[#b31c79] hover:underline flex items-center font-bold">
                    <i class="fas fa-times-circle mr-0.5 text-[8px]"></i> Reset
                </a>
            @endif

            {{-- ─── DATA SYNC : tableau JSON consommé par le JS Alpine ─── --}}
            <script id="ajax-auditeurs-data" type="application/json">
                @json($auditeurs instanceof \Illuminate\Pagination\LengthAwarePaginator
                    ? $auditeurs->items()
                    : $auditeurs)
            </script>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             TABLEAU AUDITEURS  ← div#ajax-table-container
        ═══════════════════════════════════════════════════════════ --}}
        <div id="ajax-table-container" class="overflow-x-auto">
            <table class="min-w-full text-[9px]">
                <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863]">
                    <tr>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-white border-r border-white/20">
                            Matricule
                        </th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-white border-r border-white/20">
                            Nom
                        </th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-white border-r border-white/20">
                            Prénoms
                        </th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-white border-r border-white/20">
                            Classe actuelle
                        </th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-white border-r border-white/20">
                            Téléphone
                        </th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-white border-r border-white/20">
                            Email
                        </th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-white">
                            Réinscrire dans
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($auditeurs as $auditeur)
                        <tr class="hover:bg-purple-50 transition border-b border-gray-100">

                            {{-- MATRICULE --}}
                            <td class="px-2 py-1.5 border-r border-gray-100">
                                <button @click="openModal({{ json_encode($auditeur) }})"
                                        class="text-[#b31c79] hover:text-[#9c1863] font-bold text-[9px]
                                               font-mono hover:underline">
                                    {{ $auditeur->Matricule ?? 'N/A' }}
                                </button>
                            </td>

                            {{-- NOM --}}
                            <td class="px-2 py-1.5 font-medium text-gray-700 border-r border-gray-100 text-[9px]">
                                {{ $auditeur->nom ?? 'N/A' }}
                            </td>

                            {{-- PRÉNOMS --}}
                            <td class="px-2 py-1.5 text-gray-600 border-r border-gray-100 text-[9px]">
                                {{ $auditeur->prenoms ?? 'N/A' }}
                            </td>

                            {{-- CLASSE ACTUELLE --}}
                            <td class="px-2 py-1.5 border-r border-gray-100">
                                @foreach($auditeur->classes as $cls)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[7px]
                                                 font-medium bg-purple-100 text-purple-700">
                                        {{ $cls->nom }}
                                    </span>
                                @endforeach
                            </td>

                            {{-- TÉLÉPHONE --}}
                            <td class="px-2 py-1.5 text-gray-600 border-r border-gray-100 text-[9px]">
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 mr-1 text-gray-400" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0
                                                 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1
                                                 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716
                                                 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $auditeur->contact_tel ?? 'N/A' }}
                                </div>
                            </td>

                            {{-- EMAIL --}}
                            <td class="px-2 py-1.5 text-gray-600 border-r border-gray-100 text-[9px]">
                                <div class="flex items-center max-w-[120px]">
                                    <svg class="w-3 h-3 mr-1 text-gray-400 flex-shrink-0" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0
                                                 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="truncate">{{ $auditeur->mail ?? 'N/A' }}</span>
                                </div>
                            </td>

                            {{-- RÉINSCRIPTION --}}
                            @permission('reinscription.edit')

                            <td class="px-2 py-1.5">
                                <form action="{{ route('auditeur.Reinscrit', ['id' => $auditeur->id_auditeur]) }}"
                                      method="POST"
                                      @submit.prevent="submitReinscription($event, {{ json_encode($auditeur) }})">
                                    @csrf
                                    <div class="flex items-center gap-1.5">
                                        <select name="classe_id"
                                                required
                                                :disabled="isSubmitting"
                                                class="border border-gray-200 rounded px-1.5 py-1 text-[8px]
                                                    focus:outline-none focus:border-[#b31c79] w-24">
                                            <option value="">Choisir...</option>
                                            @foreach($classes as $cls)
                                                <option value="{{ $cls->id }}">{{ $cls->nom }}</option>
                                            @endforeach
                                        </select>

                                        <button type="submit"
                                                :disabled="isSubmitting"
                                                class="bg-green-600 hover:bg-green-700 disabled:bg-gray-400
                                                       text-white px-2 py-1 rounded text-[8px] font-medium
                                                       flex items-center gap-1 whitespace-nowrap">
                                            <template x-if="!isSubmitting">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8
                                                             0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                                </svg>
                                            </template>
                                            <template x-if="isSubmitting">
                                                <svg class="w-3 h-3 animate-spin" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582
                                                             9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0
                                                             01-15.357-2m15.357 2H15"/>
                                                </svg>
                                            </template>
                                            <span x-text="isSubmitting ? '...' : 'Valider'"></span>
                                        </button>
                                    </div>
                                </form>
                            </td>
                            @endpermission
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-10 text-center">
                                <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7
                                             20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0
                                             0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <p class="text-gray-400 text-[9px]">
                                    @if(request('classe_id'))
                                        Aucun auditeur dans cette classe
                                    @else
                                        Aucun auditeur à réinscrire
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             PAGINATION  ← div#ajax-pagination-container
             Masquée quand une classe est sélectionnée (tout est chargé)
        ═══════════════════════════════════════════════════════════ --}}
        <div id="ajax-pagination-container">
            @if(!request('classe_id') && $auditeurs->hasPages())
                <div class="px-0.5 py-0.5 bg-white border-t flex justify-center">
                    <div class="scale-[0.65] text-[8px] leading-none">
                        {{ $auditeurs->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>{{-- Fin carte principale --}}

    {{-- ═══════════════════════════════════════════════════════════
         MODAL DÉTAILS AUDITEUR
    ═══════════════════════════════════════════════════════════ --}}
    <div x-show="showModal"
         x-transition.opacity
         @click.self="closeModal"
         class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-2"
         style="display: none;">

        <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden">

            <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-4 py-3
                        flex justify-between items-center">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Détails Auditeur
                    </h2>
                    <p class="text-white/90 text-[9px] mt-0.5 font-mono"
                       x-text="selectedAuditeur.Matricule"></p>
                </div>
                <button @click="closeModal"
                        class="text-white hover:text-gray-200 text-xl font-bold transition">
                    &times;
                </button>
            </div>

            <div class="overflow-y-auto p-4 max-h-[70vh]">

                {{-- Infos personnelles --}}
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-800 mb-3 flex items-center border-b pb-1">
                        <svg class="w-4 h-4 mr-1 text-[#b31c79]" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0
                                     00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0
                                     100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001
                                     0 00-2.83 2M15 11h3m-3 4h2"/>
                        </svg>
                        Infos Personnelles
                    </h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-purple-50 p-2 rounded border border-purple-200">
                            <label class="text-[8px] font-semibold text-gray-600 uppercase">Nom</label>
                            <p class="text-sm font-bold text-gray-900"
                               x-text="selectedAuditeur.nom || 'N/A'"></p>
                        </div>
                        <div class="bg-purple-50 p-2 rounded border border-purple-200">
                            <label class="text-[8px] font-semibold text-gray-600 uppercase">Prénoms</label>
                            <p class="text-sm font-bold text-gray-900"
                               x-text="selectedAuditeur.prenoms || 'N/A'"></p>
                        </div>
                        <div class="bg-purple-50 p-2 rounded border border-purple-200">
                            <label class="text-[8px] font-semibold text-gray-600 uppercase">Centre</label>
                            <p class="text-sm font-semibold text-gray-900"
                               x-text="selectedAuditeur.centre || 'N/A'"></p>
                        </div>
                        <div class="bg-purple-50 p-2 rounded border border-purple-200">
                            <label class="text-[8px] font-semibold text-gray-600 uppercase">Pays</label>
                            <p class="text-sm font-semibold text-gray-900"
                               x-text="selectedAuditeur.pays_residence || 'N/A'"></p>
                        </div>
                    </div>
                </div>

                {{-- Coordonnées --}}
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-800 mb-3 flex items-center border-b pb-1">
                        <svg class="w-4 h-4 mr-1 text-[#b31c79]" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0
                                     002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Coordonnées
                    </h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-green-50 p-2 rounded border border-green-200">
                            <label class="text-[8px] font-semibold text-gray-600 uppercase">Téléphone</label>
                            <p class="text-sm font-semibold text-gray-900"
                               x-text="selectedAuditeur.contact_tel || 'Non renseigné'"></p>
                        </div>
                        <div class="bg-blue-50 p-2 rounded border border-blue-200">
                            <label class="text-[8px] font-semibold text-gray-600 uppercase">Email</label>
                            <p class="text-sm font-semibold text-gray-900 truncate"
                               x-text="selectedAuditeur.mail || 'Non renseigné'"></p>
                        </div>
                    </div>
                </div>

                {{-- Accès --}}
                <div class="mb-2">
                    <h3 class="text-sm font-semibold text-gray-800 mb-3 flex items-center border-b pb-1">
                        <svg class="w-4 h-4 mr-1 text-[#b31c79]" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0
                                     01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                        Accès
                    </h3>
                    <div class="bg-yellow-50 p-2 rounded border border-yellow-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-[8px] font-semibold text-gray-600 uppercase">
                                    Mot de passe
                                </label>
                                <p class="text-sm font-semibold text-gray-900 font-mono"
                                   x-text="selectedAuditeur.mot_de_passe || 'Non défini'"></p>
                            </div>
                            <button @click="copyToClipboard(selectedAuditeur.mot_de_passe)"
                                    class="bg-[#b31c79] hover:bg-[#9c1863] text-white px-3 py-1.5
                                           rounded text-[9px] flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6
                                             12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                Copier
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-3 bg-gray-50 border-t flex justify-end">
                <button @click="closeModal"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-1.5 rounded
                               text-[9px] font-medium flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Fermer
                </button>
            </div>
        </div>
    </div>

</div>{{-- Fin x-data --}}

{{-- ═══════════════════════════════════════════════════════════
     SCRIPTS
═══════════════════════════════════════════════════════════ --}}
<script>
function reinscriptionApp(config) {
    return {
        selectedClasseId: config?.selectedClasseId || '',
        searchTerm:       config?.searchTerm       || '',
        selectedEcole:    '{{ $ecoleId ?? '' }}',
        isSubmitting:     false,
        showModal:        false,
        selectedAuditeur: {},

        // ── Données auditeurs synchronisées depuis le script JSON ──────────────
        auditeurs: (function() {
            const el = document.getElementById('ajax-auditeurs-data');
            return el ? JSON.parse(el.textContent) : [];
        })(),

        get filteredAuditeurs() {
            return this.auditeurs;
        },

        // ── Changement d'école : reload complet (réinitialise les classes) ─────
        changeEcole() {
            const url = new URL(window.location.href);
            url.searchParams.set('ecole', this.selectedEcole);
            url.searchParams.delete('classe_id');
            url.searchParams.delete('search');
            window.location.href = url.toString();
        },

        // ── Soumission des filtres : fetch + DOMParser (même pattern Versement) ─
        submitFilters() {
            const url = new URL(window.location.href);
            url.searchParams.set('classe_id', this.selectedClasseId);
            url.searchParams.set('search',    this.searchTerm);
            if (!this.selectedClasseId) url.searchParams.delete('classe_id');
            if (!this.searchTerm)       url.searchParams.delete('search');

            window.history.pushState({}, '', url);

            fetch(url.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc    = parser.parseFromString(html, 'text/html');

                    ['ajax-counter-container',
                     'ajax-table-container',
                     'ajax-pagination-container'].forEach(id => {
                        const newEl = doc.getElementById(id);
                        const curEl = document.getElementById(id);
                        if (newEl && curEl) curEl.innerHTML = newEl.innerHTML;
                    });

                    // ── Resynchroniser les données Alpine ──────────────────────
                    const dataEl = document.getElementById('ajax-auditeurs-data');
                    if (dataEl) this.auditeurs = JSON.parse(dataEl.textContent);
                })
                .catch(err => console.error('Erreur AJAX reinscription:', err));
        },

        // ── Modal auditeur ─────────────────────────────────────────────────────
        openModal(auditeur) {
            this.selectedAuditeur = auditeur;
            this.showModal        = true;
        },

        closeModal() {
            this.showModal        = false;
            this.selectedAuditeur = {};
        },

        copyToClipboard(text) {
            if (!text) return;
            navigator.clipboard.writeText(text)
                .then(()  => this.showNotification('Mot de passe copié !', 'success'))
                .catch(()  => this.showNotification('Erreur de copie', 'error'));
        },

        // ── Soumettre une réinscription ────────────────────────────────────────
      async submitReinscription(event, auditeur) {
    if (this.isSubmitting) return;

    const form     = event.target;
    const formData = new FormData(form);

    if (!formData.get('classe_id')) {
        this.showNotification('Sélectionnez une classe de destination', 'error');
        return;
    }

    if (!confirm(`Réinscrire ${auditeur.nom} ${auditeur.prenoms} ?`)) return;

    this.isSubmitting = true;

    try {
        const response = await fetch(form.action, {
            method:  'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    ?.getAttribute('content') || '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData,
        });

        const result = await response.json();

        if (response.ok && result.success) {
            const nouveauMatricule = result.data?.nouveau_matricule || result.nouveau_matricule || 'N/A';
            this.showSuccessPopup(`✅ Réinscription réussie !\nNouveau matricule : ${nouveauMatricule}`);

            // ✅ Rechargement automatique après 3 secondes
            setTimeout(() => {
                window.location.reload();
            }, 3000);

        } else {
            this.showNotification(result.message || 'Erreur lors de la réinscription', 'error');
            this.isSubmitting = false;
        }
    } catch (error) {
        console.error('Erreur:', error);
        this.showNotification('Erreur de connexion', 'error');
        this.isSubmitting = false;
    }
},
        // ── Met à jour le compteur après suppression locale ────────────────────
        updateCounter() {
            const container = document.getElementById('ajax-counter-container');
            if (!container) return;
            const strongs = container.querySelectorAll('strong.text-\\[\\#b31c79\\]');
            if (strongs[0]) strongs[0].textContent = this.auditeurs.length;
            if (strongs[1]) strongs[1].textContent = this.auditeurs.length;
        },

        // ── Popup succès avec matricule ────────────────────────────────────────
        showSuccessPopup(message) {
            const lines          = message.split('\n');
            const mainMessage    = lines[0];
            const matriculeValue = (lines[1] || '').replace('Nouveau matricule : ', '');

            const overlay = document.createElement('div');
            overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';

            overlay.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden"
                     style="animation: scaleIn 0.3s ease-out">
                    <div class="bg-gradient-to-r from-green-500 to-green-600 px-4 py-3 flex items-center gap-2">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-lg font-bold text-white">Réinscription réussie</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 mb-3">${mainMessage}</p>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4
                                    flex items-center justify-between">
                            <div>
                                <span class="text-xs font-semibold text-gray-600 uppercase">
                                    Nouveau matricule
                                </span>
                                <p class="text-2xl font-bold text-[#b31c79] font-mono mt-1">
                                    ${matriculeValue}
                                </p>
                            </div>
                            <button onclick="navigator.clipboard.writeText('${matriculeValue}')"
                                    class="bg-[#b31c79] hover:bg-[#9c1863] text-white px-3 py-2
                                           rounded-lg text-sm flex items-center gap-1 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6
                                             12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                Copier
                            </button>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 border-t flex justify-end">
                        <button onclick="this.closest('.fixed').remove()"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2
                                       rounded-lg text-sm font-medium transition">
                            Fermer
                        </button>
                    </div>
                </div>
            `;

            document.body.appendChild(overlay);
            setTimeout(() => { if (document.body.contains(overlay)) overlay.remove(); }, 6000);
        },

        // ── Toast de notification ──────────────────────────────────────────────
        showNotification(message, type = 'info') {
            const colors = { success: 'bg-green-500', error: 'bg-red-500', info: 'bg-blue-500' };
            const n      = document.createElement('div');
            n.className  = `fixed top-4 right-4 ${colors[type] || colors.info} text-white
                            px-3 py-1.5 rounded-lg shadow-lg z-50 text-xs`;
            n.textContent = message;
            document.body.appendChild(n);
            setTimeout(() => n.remove(), 3000);
        },

        // ── Exports ───────────────────────────────────────────────────────────
        exportExcel() {
            const heads = ['Matricule', 'Nom', 'Prénoms', 'Téléphone', 'Email'];
            const rows  = this.filteredAuditeurs.map(a => [
                a.Matricule    ?? '',
                a.nom          ?? '',
                a.prenoms      ?? '',
                a.contact_tel  ?? '',
                a.mail         ?? '',
            ]);
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.aoa_to_sheet([heads, ...rows]);
            XLSX.utils.book_append_sheet(wb, ws, 'Réinscriptions');
            XLSX.writeFile(wb, `Reinscription_${new Date()
                .toLocaleDateString('fr-FR').replace(/\//g, '-')}.xlsx`);
        },

        exportPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('l', 'mm', 'a4');
            doc.setFontSize(12);
            doc.setTextColor(179, 28, 121);
            doc.text('Liste des Auditeurs à Réinscrire', 148, 10, { align: 'center' });

            const columns = ['Matricule', 'Nom', 'Prénoms', 'Téléphone', 'Email'];
            const rows    = this.filteredAuditeurs.map(a => [
                a.Matricule ?? 'N/A',
                a.nom       ?? 'N/A',
                a.prenoms   ?? 'N/A',
                a.contact_tel ?? 'N/A',
                a.mail      ?? 'N/A',
            ]);

            doc.autoTable({
                head:       [columns],
                body:       rows,
                startY:     15,
                styles:     { fontSize: 7, cellPadding: 1.5 },
                headStyles: { fillColor: [179, 28, 121], fontSize: 7.5 },
            });

            doc.save(`Reinscription_${new Date()
                .toLocaleDateString('fr-FR').replace(/\//g, '-')}.pdf`);
        },
    };
}
</script>

{{-- Scripts externes export --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<style>
    [x-cloak]    { display: none !important; }
    .rotate-180  { transform: rotate(180deg); }
    .rotate-90   { transform: rotate(90deg); }
    thead th     { user-select: none; }
    tbody tr     { transition: all 0.1s ease; }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to   { opacity: 1; transform: scale(1); }
    }
</style>

@endsection
