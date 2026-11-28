@extends('dashboard.layouts.dashboard')

@section('title', 'Abandon / Report')

@section('content')

@php
    // Sécurisation des variables
    $classes = $classes ?? collect();
    $ecoleChoisie = $ecoleChoisie ?? null;

    $classesFiltre = $classesFiltre ?? $classes;

    // Filtrage selon l'école
    $parEcole = fn($liste) => $ecoleChoisie
        ? $liste->filter(fn($classe) => optional($classe->filiere)->ecole_id === $ecoleChoisie->id)
        : $liste;

    // Classes ouvertes uniquement (liste « Choisir » du report)
    // → désormais toutes les classes : ouvertes d'abord, puis fermées
    $classesEcole = $parEcole($classesFiltre)
        ->sortBy(fn($c) => [($c->is_open && optional($c->promotion)->is_open) ? 0 : 1, $c->nom])
        ->values();

    // Séparer promotions ouvertes et anciennes promotions (toutes les classes)
    $promotionsOuvertes = collect();
    $anciennesPromotions = collect();
    $classesSansPromotion = collect();

    foreach ($parEcole($classesFiltre) as $classe) {
        $promotion = $classe->promotion;

        if (!$promotion) {
            $classesSansPromotion->push($classe);
            continue;
        }

        if ($promotion->is_open && $classe->is_open) {
            if (!$promotionsOuvertes->has($promotion->id)) {
                $promotionsOuvertes->put($promotion->id, [
                    'promotion' => $promotion,
                    'classes' => collect()
                ]);
            }
            $promotionsOuvertes->get($promotion->id)['classes']->push($classe);
        } else {
            // Promotion fermée OU classe fermée → anciennes promotions
            if (!$anciennesPromotions->has($promotion->id)) {
                $anciennesPromotions->put($promotion->id, [
                    'promotion' => $promotion,
                    'classes' => collect()
                ]);
            }
            $anciennesPromotions->get($promotion->id)['classes']->push($classe);
        }
    }

    // Promotions les plus récentes en premier
    $promotionsOuvertes  = $promotionsOuvertes->sortByDesc(fn($g) => $g['promotion']->id);
    // Anciennes promotions : par date de fermeture (comme Recrutement / Versement / Test d'admission),
    // celles sans date en premier, puis par ordre de création
    $anciennesPromotions = $anciennesPromotions->sortBy(fn($g) => [
        optional($g['promotion']->closed_at)->getTimestamp() ?? 0,
        $g['promotion']->id,
    ]);
@endphp

<div x-data="abandonApp({
    selectedClasseId: '{{ request('classe_id') }}',
    searchTerm: '{{ request('search') }}'
})" class="p-2 space-y-2 bg-gray-50 min-h-screen">

    <form id="filterForm" action="{{ url()->current() }}" method="GET" class="hidden">
        <input type="hidden" name="ecole" value="{{ $ecoleId }}">
        <input type="hidden" name="classe_id" :value="selectedClasseId">
        <input type="hidden" name="search" :value="searchTerm">
    </form>

    {{-- HEADER RÉDUIT --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-1.5 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Gestion des Abandons / Reports</h1>
                    <p class="text-white/80 text-[10px]">Reporter les auditeurs ayant abandonné</p>
                </div>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <input type="text"
                       x-model="searchTerm"
                       @keydown.enter.prevent="submitFilters()"
                       placeholder="Rechercher un auditeur par nom, matricule, email..."
                       class="w-full pl-7 pr-2 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-[#b31c79]">
            </div>

            <div class="flex gap-1.5">
                <button @click="exportExcel()"
                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Excel</span>
                </button>

                <button @click="exportPDF()"
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>PDF</span>
                </button>
            </div>
        </div>

        {{-- FILTRES CLASSE / PROMOTION - MÊME DISPOSITION QUE VERSEMENT --}}
        <div x-data="{ open: true }" class="border-b px-3 py-2 bg-gray-50/50">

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
                    @php $ancienneActive = $anciennesPromotions->contains(fn($g) => $g['classes']->contains('id', (int) request('classe_id'))); @endphp
                    <div class="mb-3" x-data="{ anciennesOpen: {{ $ancienneActive ? 'true' : 'false' }} }">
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

                        <div x-show="anciennesOpen"
                             x-transition
                             class="mt-1 pl-2 space-y-2">

                            @foreach ($anciennesPromotions as $promotionId => $promoData)
                                @php $contientActive = $promoData['classes']->contains('id', (int) request('classe_id')); @endphp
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
                                                @php $auditeursCount = $classe->abandons_count ?? $classe->auditeurs()->count(); @endphp
                                                <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                                        :class="selectedClasseId == '{{ $classe->id }}'
                                                            ? 'border-[#b31c79] bg-purple-50 shadow'
                                                            : 'border-gray-200 bg-white'"
                                                        class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                                    <div class="flex items-center">
                                                        <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-700 text-[8px]">{{ $classe->nom }}</span>
                                                    </div>
                                                    <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full ml-1">{{ $auditeursCount }}</span>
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
                                    @php $auditeursCount = $classe->abandons_count ?? $classe->auditeurs()->count(); @endphp
                                    <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                            :class="selectedClasseId == '{{ $classe->id }}'
                                                ? 'border-[#b31c79] bg-purple-50 shadow'
                                                : 'border-gray-200 bg-white'"
                                            class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                            </svg>
                                            <span class="font-semibold text-gray-700 text-[8px]">{{ $classe->nom }}</span>
                                        </div>
                                        <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full ml-1">{{ $auditeursCount }}</span>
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
                            @php $auditeursCount = $classe->abandons_count ?? $classe->auditeurs()->count(); @endphp
                            <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                    :class="selectedClasseId == '{{ $classe->id }}'
                                        ? 'border-[#b31c79] bg-purple-50 shadow'
                                        : 'border-gray-200 bg-white'"
                                    class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                    </svg>
                                    <span class="font-semibold text-gray-700 text-[8px]">{{ $classe->nom }}</span>
                                </div>
                                <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full ml-1">{{ $auditeursCount }}</span>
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
                <strong class="text-[#b31c79] mx-0.5">{{ $auditeurs->count() }}</strong>/<strong class="text-[#b31c79] mx-0.5">{{ $auditeurs->total() }}</strong> auditeur(s) en abandon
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
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Matricule</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Centre</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Pays</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Nom</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Prénoms</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Téléphone</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Email</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Statut</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white border-r border-white/20">Reçus</th>
                        <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($auditeurs as $auditeur)
                        <tr x-show="filterRow([{{ $auditeur->classes->pluck('id')->implode(',') }}])"
                            class="hover:bg-purple-50 transition border-b border-gray-100">

                            {{-- MATRICULE CLIQUABLE --}}
                            <td class="px-1.5 py-1 border-r border-gray-100">
                                <button @click="openModal({{ json_encode($auditeur) }})"
                                        class="text-[#b31c79] hover:text-[#9c1863] font-bold text-[9px]">
                                    {{ $auditeur->Matricule ?? 'N/A' }}
                                </button>
                            </td>

                            <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 text-[8px]">{{ $auditeur->centre ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 text-[8px]">{{ $auditeur->pays_residence ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 border-r border-gray-100 font-medium text-gray-800 text-[8px]">{{ $auditeur->nom ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 text-[8px]">{{ $auditeur->prenoms ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 text-[8px]">{{ $auditeur->contact_tel ?? 'N/A' }}</td>
                            <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 text-[7px] truncate max-w-[80px]" title="{{ $auditeur->mail ?? '' }}">{{ $auditeur->mail ?? 'N/A' }}</td>

                            {{-- STATUT --}}
                            <td class="px-1.5 py-1 border-r border-gray-100">
                                <span class="px-1.5 py-0.5 text-[7px] rounded-full bg-red-100 text-red-700 font-medium">
                                    Abandon
                                </span>
                            </td>

                            {{-- REÇUS --}}
                            <td class="px-1.5 py-1 border-r border-gray-100 text-center">
                                <span class="text-gray-400 text-[7px]">---</span>
                            </td>

                            {{-- ACTION / REPORT RÉDUIT --}}
                            <td class="px-1.5 py-1">
                                <form action="{{ route('auditeur.Report', ['id' => $auditeur->id_auditeur]) }}"
                                      method="POST"
                                      @submit.prevent="submitReport($event, {{ json_encode($auditeur) }})">
                                    @csrf
                                    @permission('abandon.edit')
                                    <div class="flex flex-col gap-1 min-w-[110px]">
                                        <select name="classe_id"
                                                required
                                                class="border border-gray-200 rounded px-1 py-0.5 text-[7px] focus:ring focus:ring-blue-200 w-full">
                                            <option value="">Choisir</option>
                                            @foreach ($classesEcole as $classe)
                                                <option value="{{ $classe->id }}">
                                                    {{ $classe->nom }}{{ ($classe->is_open && optional($classe->promotion)->is_open) ? '' : ' (fermée)' }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit"
                                                :disabled="isSubmitting"
                                                :class="isSubmitting ? 'opacity-70 cursor-not-allowed' : 'hover:bg-blue-700'"
                                                class="bg-blue-600 text-white px-1.5 py-0.5 rounded text-[7px] font-medium flex items-center justify-center gap-1">
                                            <i class="fas" :class="isSubmitting ? 'fa-spinner fa-spin' : 'fa-calendar-alt'"></i>
                                            <span x-text="isSubmitting ? '...' : 'Reporter'"></span>
                                        </button>
                                    </div>
                                    @endpermission
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-3 py-6 text-center">
                                <p class="text-gray-400 text-[9px]">Aucun auditeur en abandon trouvé</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION RÉDUITE --}}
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

    {{-- MODAL DÉTAILS AUDITEUR RÉDUIT --}}
    <div x-show="showModal"
         x-transition.opacity
         @click.self="closeModal"
         class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-2"
         style="display: none;">

        <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">

            {{-- HEADER MODAL RÉDUIT --}}
            <div class="bg-gradient-to-r from-red-600 to-red-700 px-3 py-2 flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <i class="fas fa-user-slash mr-1 text-xs"></i>Informations Auditeur (Abandon)
                    </h2>
                    <p class="text-red-100 text-[8px] mt-0.5">
                        Matricule: <span x-text="selectedAuditeur.Matricule" class="font-semibold"></span>
                    </p>
                </div>
                <button @click="closeModal" class="text-white hover:text-gray-200 text-lg font-bold transition">
                    &times;
                </button>
            </div>

            {{-- CORPS MODAL RÉDUIT --}}
            <div class="flex-1 overflow-y-auto p-3 text-[9px]">

                {{-- ALERTE ABANDON RÉDUITE --}}
                <div class="mb-3 p-2 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-start gap-2">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xs mt-0.5"></i>
                        <div>
                            <p class="text-red-800 text-[8px] font-semibold">Statut : Abandon</p>
                            <p class="text-red-600 text-[7px]">Cet auditeur peut être reporté.</p>
                        </div>
                    </div>
                </div>

                {{-- INFORMATIONS PERSONNELLES RÉDUITES --}}
                <div class="mb-3">
                    <h3 class="text-[10px] font-bold text-gray-800 mb-2 flex items-center border-b pb-1">
                        <i class="fas fa-id-card mr-1 text-red-600 text-[9px]"></i>
                        Informations Personnelles
                    </h3>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[6px] font-semibold text-gray-600 uppercase">Nom</label>
                            <p class="text-[9px] font-bold text-gray-900 mt-0.5" x-text="selectedAuditeur.nom || 'N/A'"></p>
                        </div>

                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[6px] font-semibold text-gray-600 uppercase">Prénoms</label>
                            <p class="text-[9px] font-bold text-gray-900 mt-0.5" x-text="selectedAuditeur.prenoms || 'N/A'"></p>
                        </div>

                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[6px] font-semibold text-gray-600 uppercase">Matricule</label>
                            <p class="text-[9px] font-bold text-red-700 mt-0.5" x-text="selectedAuditeur.Matricule"></p>
                        </div>

                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[6px] font-semibold text-gray-600 uppercase">Centre</label>
                            <p class="text-[9px] font-semibold text-gray-900 mt-0.5" x-text="selectedAuditeur.centre || 'N/A'"></p>
                        </div>

                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[6px] font-semibold text-gray-600 uppercase">Pays</label>
                            <p class="text-[9px] font-semibold text-gray-900 mt-0.5" x-text="selectedAuditeur.pays_residence || 'N/A'"></p>
                        </div>

                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[6px] font-semibold text-gray-600 uppercase">Statut</label>
                            <p class="text-[9px] font-semibold mt-0.5">
                                <span class="px-1.5 py-0.5 text-[7px] rounded-full bg-red-100 text-red-700 font-semibold">Abandon</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- COORDONNÉES RÉDUITES --}}
                <div class="mb-3">
                    <h3 class="text-[10px] font-bold text-gray-800 mb-2 flex items-center border-b pb-1">
                        <i class="fas fa-address-book mr-1 text-red-600 text-[9px]"></i>
                        Coordonnées
                    </h3>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-gray-50 p-2 rounded flex items-center gap-2">
                            <i class="fas fa-phone text-green-600 text-xs"></i>
                            <div class="overflow-hidden">
                                <label class="text-[5px] font-semibold text-gray-600 uppercase block">Téléphone</label>
                                <p class="text-[8px] font-semibold text-gray-900 truncate" x-text="selectedAuditeur.contact_tel || 'N/A'"></p>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-2 rounded flex items-center gap-2">
                            <i class="fas fa-envelope text-blue-600 text-xs"></i>
                            <div class="overflow-hidden">
                                <label class="text-[5px] font-semibold text-gray-600 uppercase block">Email</label>
                                <p class="text-[7px] font-semibold text-gray-900 truncate" x-text="selectedAuditeur.mail || 'N/A'"></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- MOT DE PASSE RÉDUIT --}}
                <div class="mb-2">
                    <h3 class="text-[10px] font-bold text-gray-800 mb-2 flex items-center border-b pb-1">
                        <i class="fas fa-key mr-1 text-red-600 text-[9px]"></i>
                        Accès
                    </h3>

                    <div class="bg-gray-50 p-2 rounded">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-[5px] font-semibold text-gray-600 uppercase block">Mot de passe</label>
                                <p class="text-[8px] font-semibold text-gray-900 font-mono" x-text="selectedAuditeur.mot_de_passe || 'Non défini'"></p>
                            </div>
                            <button @click="copyToClipboard(selectedAuditeur.mot_de_passe)"
                                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-2 py-0.5 rounded text-[6px] flex items-center gap-0.5">
                                <i class="fas fa-copy text-[5px]"></i> Copier
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FOOTER MODAL RÉDUIT --}}
            <div class="px-3 py-2 bg-gray-50 border-t flex justify-end">
                <button @click="closeModal"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-[8px] font-medium flex items-center gap-1">
                    <i class="fas fa-times text-[8px]"></i>Fermer
                </button>
            </div>

        </div>
    </div>

</div>

<script>
function abandonApp(config) {
    return {
        /* -------------------- DONNÉES -------------------- */
        selectedClasseId: config.selectedClasseId || '',
        searchTerm: config.searchTerm || '',
        auditeurs: @json($auditeurs instanceof \Illuminate\Pagination\LengthAwarePaginator ? $auditeurs->items() : $auditeurs),
        isSubmitting: false,

        /* -------------------- MODAL AUDITEUR -------------------- */
        showModal: false,
        selectedAuditeur: {},

        /* -------------------- FILTRAGE -------------------- */
        submitFilters() {
            const url = new URL(window.location.href);
            url.searchParams.set('classe_id', this.selectedClasseId);
            url.searchParams.set('search', this.searchTerm);

            window.history.pushState({}, '', url);

            fetch(url.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newCounter = doc.getElementById('ajax-counter-container');
                if (newCounter) {
                    document.getElementById('ajax-counter-container').innerHTML = newCounter.innerHTML;
                    const newData = newCounter.querySelector('#ajax-auditeurs-data');
                    if (newData) {
                        this.auditeurs = JSON.parse(newData.textContent);
                    }
                }

                const newTable = doc.getElementById('ajax-table-container');
                if (newTable) document.getElementById('ajax-table-container').innerHTML = newTable.innerHTML;

                const newPagination = doc.getElementById('ajax-pagination-container');
                if (newPagination) document.getElementById('ajax-pagination-container').innerHTML = newPagination.innerHTML;
            });
        },

        filterRow(classes) {
            if (!this.selectedClasseId) return true;
            return classes.includes(Number(this.selectedClasseId));
        },

        get filteredAuditeurs() {
            return this.auditeurs;
        },

        /* -------------------- MODALS -------------------- */
        openModal(auditeur) {
            this.selectedAuditeur = auditeur;
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
            this.selectedAuditeur = {};
        },

        copyToClipboard(text) {
            if (!text) return;
            navigator.clipboard.writeText(text).then(() => {
                alert('Mot de passe copié');
            }).catch(err => {
                console.error('Erreur de copie:', err);
            });
        },

        /* -------------------- REPORT -------------------- */
        async submitReport(event, auditeur) {
            if (this.isSubmitting) return;

            const form = event.target;
            const formData = new FormData(form);

            if (!formData.get('classe_id')) {
                alert('Veuillez sélectionner une classe');
                return;
            }

            if (!confirm(`Reporter ${auditeur.Matricule} ?`)) {
                return;
            }

            this.isSubmitting = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (response.ok) {
                    const result = await response.json();
                    alert('Report effectué avec succès !');
                    window.location.reload();
                } else {
                    alert('Une erreur est survenue');
                }
            } catch (error) {
                alert('Erreur de connexion');
            } finally {
                this.isSubmitting = false;
            }
        },

        /* -------------------- EXPORT EXCEL -------------------- */
        exportExcel() {
            const wb = XLSX.utils.book_new();
            const ws_data = [
                ["Matricule", "Centre", "Pays", "Nom", "Prénoms", "Téléphone", "Email", "Statut"]
            ];

            this.filteredAuditeurs.forEach(a => {
                ws_data.push([
                    a.Matricule ?? '', a.centre ?? '', a.pays_residence ?? '',
                    a.nom ?? '', a.prenoms ?? '', a.contact_tel ?? '', a.mail ?? '',
                    'Abandon'
                ]);
            });

            const ws = XLSX.utils.aoa_to_sheet(ws_data);
            XLSX.utils.book_append_sheet(wb, ws, "Auditeurs Abandon");
            XLSX.writeFile(wb, `Abandon_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.xlsx`);
        },

        /* -------------------- EXPORT PDF -------------------- */
        exportPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('l', 'mm', 'a4');

            doc.setFontSize(12);
            doc.setTextColor(220, 53, 69);
            doc.text("Auditeurs en Abandon", 105, 10, { align: "center" });

            const columns = ["Matricule", "Centre", "Pays", "Nom", "Prénoms", "Téléphone", "Email"];
            const rows = this.filteredAuditeurs.map(a => [
                a.Matricule ?? 'N/A', a.centre ?? 'N/A', a.pays_residence ?? 'N/A',
                a.nom ?? 'N/A', a.prenoms ?? 'N/A', a.contact_tel ?? 'N/A', a.mail ?? 'N/A'
            ]);

            doc.autoTable({
                head: [columns],
                body: rows,
                startY: 15,
                styles: { fontSize: 6, cellPadding: 1 },
                headStyles: { fillColor: [220, 53, 69], fontSize: 6.5 }
            });

            doc.save(`Abandon_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.pdf`);
        }
    }
}
</script>

{{-- SCRIPTS EXTERNES POUR EXPORT --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<style>
[x-cloak] { display: none !important; }
.rotate-180 { transform: rotate(180deg); }
.rotate-90 { transform: rotate(90deg); }
thead th { user-select: none; }
tbody tr { transition: all 0.1s ease; }
@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.2; }
}
.animate-blink {
    animation: blink 2.5s infinite;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>

@endsection
