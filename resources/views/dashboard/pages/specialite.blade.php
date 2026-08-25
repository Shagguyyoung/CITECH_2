@extends('dashboard.layouts.dashboard')

@section('title', 'reinscription_ancien')

@section('content')

@php
    $classes = $classes ?? collect();
    $ecoleChoisie = $ecoleChoisie ?? null;

    $classesEcole = $ecoleChoisie
        ? $classes->filter(fn($classe) => optional($classe->filiere)->ecole_id === $ecoleChoisie->id)
        : $classes;

    $promotionOuverte     = null;
    $anciennesPromotions  = collect();
    $classesSansPromotion = collect();

    foreach ($classesEcole as $classe) {
        // Calculer le nombre d'auditeurs en réinscription ancien pour cette classe
        $classe->auditeurs_en_reinscription_ancien = $classe->auditeurs()
            ->whereHas('echeanciers', fn($q) => $q->where('Etat', 2))
            ->count();

        $promotion = $classe->promotion;

        if (!$promotion) {
            $classesSansPromotion->push($classe);
            continue;
        }

        if ($promotion->is_open) {
            if (!$promotionOuverte) {
                $promotionOuverte = ['promotion' => $promotion, 'classes' => collect()];
            }
            $promotionOuverte['classes']->push($classe);
        } else {
            if (!$anciennesPromotions->has($promotion->id)) {
                $anciennesPromotions->put($promotion->id, [
                    'promotion' => $promotion,
                    'classes'   => collect(),
                ]);
            }
            $anciennesPromotions->get($promotion->id)['classes']->push($classe);
        }
    }
@endphp

<div x-data="reinscription_ancienApp({
    selectedClasseId: '{{ request('classe_id') }}',
    searchTerm: '{{ request('search') }}',
    ecoleId: '{{ $ecoleId ?? '' }}'
})" x-init="init()" class="space-y-2 p-2">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-1.5 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Gestion de Réinscription Ancien</h1>
                    <p class="text-white/80 text-[10px]">Suivi des auditeurs en réinscription ancien</p>
                </div>
            </div>
        </div>
    </div>

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-2 border-[#b31c79]">

        {{-- BARRE RECHERCHE --}}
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
                       class="w-full pl-7 pr-2 py-1.5 text-xs border border-gray-200 rounded-lg
                              focus:outline-none focus:border-[#b31c79]">
            </div>

            <div class="flex gap-1.5">
                <button @click="exportExcel()"
                        :disabled="auditeurs.length === 0"
                        class="bg-green-500 hover:bg-green-600 disabled:bg-gray-400 text-white
                               px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0
                                 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Excel</span>
                </button>
                <button @click="exportPDF()"
                        :disabled="auditeurs.length === 0"
                        class="bg-red-500 hover:bg-red-600 disabled:bg-gray-400 text-white
                               px-3 py-1.5 rounded-lg text-xs font-semibold shadow flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0
                                 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>PDF</span>
                </button>
            </div>
        </div>

        {{-- FILTRES CLASSE / PROMOTION --}}
        <div x-data="{ open: {{ request('classe_id') ? 'true' : 'false' }} }"
             class="border-b px-3 py-2 bg-gray-50/50">

            <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
                <h3 class="text-xs font-bold text-gray-800 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1
                                 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrer par Promotion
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

                {{-- Anciennes Promotions --}}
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
                                        </span>
                                        <span class="bg-gray-400 text-white text-[7px] font-semibold
                                                     px-1 py-0.5 rounded-full">
                                            {{ $promoData['classes']->count() }}
                                        </span>
                                    </button>

                                    <div x-show="promoOpen" x-transition class="mt-1 ml-2">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                            @foreach($promoData['classes'] as $classe)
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
                                                        {{ $classe->auditeurs_en_reinscription_ancien }}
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

                {{-- Promotion Ouverte --}}
                @if($promotionOuverte)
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
                                            {{ $classe->auditeurs_en_reinscription_ancien }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Classes sans promotion --}}
                @if($classesSansPromotion->isNotEmpty())
                    <div class="mt-3 mb-1">
                        <h4 class="text-[10px] font-semibold text-gray-700 px-2 py-1 border-l-2
                                   border-orange-400 bg-orange-50 rounded-r-lg">
                            Classes sans promotion
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                        @foreach($classesSansPromotion as $classe)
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
                                    {{ $classe->auditeurs_en_reinscription_ancien }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- COMPTEUR RÉSULTATS --}}
        <div class="px-3 py-1.5 bg-purple-50 border-b flex justify-between items-center">
            <p class="text-[10px] font-semibold text-gray-700 flex items-center flex-wrap gap-1">
                <svg class="w-3.5 h-3.5 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9
                             5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <strong class="text-[#b31c79]">{{ $auditeurs->count() }}</strong>
                &nbsp;/&nbsp;
                <strong class="text-[#b31c79]">{{ $auditeurs->total() }}</strong>
                &nbsp;auditeur(s) en réinscription ancien

                @if(request('classe_id'))
                    @php $classeFiltre = $classes->firstWhere('id', request('classe_id')); @endphp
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

            @if(request('classe_id') || request('search'))
                <a href="{{ route('specialite') }}"
                   class="text-[9px] text-[#b31c79] hover:underline flex items-center font-bold">
                    <i class="fas fa-times-circle mr-0.5 text-[8px]"></i> Reset
                </a>
            @endif
        </div>

        {{-- TABLEAU AUDITEURS --}}
        <div class="overflow-x-auto">
    <table class="w-full text-[9px] text-gray-700">
        <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] sticky top-0 z-10">
            <tr>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Matricule</th>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Centre</th>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Pays</th>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Nom</th>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Prénoms</th>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Téléphone</th>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Email</th>
                <th class="px-1.5 py-1.5 text-left text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap border-r border-white/20">Classe actuelle</th>
                <th class="px-1.5 py-1.5 text-center text-[8px] font-bold text-white uppercase tracking-wider whitespace-nowrap">Décision</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
            @forelse($auditeurs as $auditeur)
                <tr class="hover:bg-purple-50 transition border-b border-gray-100">
                    <td class="px-1.5 py-1 border-r border-gray-100 whitespace-nowrap">
                        <button @click="openModal({{ json_encode($auditeur) }})"
                                class="text-[#b31c79] hover:text-[#9c1863] font-bold hover:underline transition text-[9px]">
                            {{ $auditeur->Matricule ?? 'N/A' }}
                        </button>
                    </td>
                    <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 whitespace-nowrap text-[9px]">
                        {{ $auditeur->centre ?? 'N/A' }}
                    </td>
                    <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 whitespace-nowrap text-[9px]">
                        {{ $auditeur->pays_residence ?? 'N/A' }}
                    </td>
                    <td class="px-1.5 py-1 border-r border-gray-100 font-semibold text-gray-800 whitespace-nowrap text-[9px]">
                        {{ $auditeur->nom ?? 'N/A' }}
                    </td>
                    <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 whitespace-nowrap text-[9px]">
                        {{ $auditeur->prenoms ?? 'N/A' }}
                    </td>
                    <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 whitespace-nowrap text-[9px]">
                        {{ $auditeur->contact_tel ?? 'N/A' }}
                    </td>
                    <td class="px-1.5 py-1 border-r border-gray-100 text-gray-700 text-[8px] truncate max-w-[80px]"
                        title="{{ $auditeur->mail ?? '' }}">
                        {{ $auditeur->mail ?? 'N/A' }}
                    </td>
                    <td class="px-1.5 py-1 border-r border-gray-100">
                        @foreach($auditeur->classes as $cls)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[7px] font-medium bg-purple-100 text-purple-700">
                                {{ $cls->nom }}
                            </span>
                        @endforeach
                    </td>

                    @permission('reinscription_ancien.edit')
                    <td class="px-1.5 py-1 text-center whitespace-nowrap">
                        <form action="{{ route('auditeur.Reinscription_ancien', ['id' => $auditeur->id_auditeur]) }}"
                              method="POST"
                              @submit.prevent="submitReinscription_ancien($event, {{ json_encode($auditeur) }})">
                            @csrf
                            <div class="flex flex-col items-center gap-1">
                                <!-- Liste déroulante conditionnelle -->
                                <select name="classe_id" required
                                        class="border border-gray-300 rounded px-1 py-0.5
                                               text-[8px] w-24 focus:ring focus:ring-blue-200">
                                    
                                    <!-- OPTION 1: Classes Master avec spécialisations -->
                                    @php
                                        $classesDisponibles = $auditeur->classes->filter(function($classe) {
                                            return $classe->filiere && 
                                                   $classe->filiere->niveau === 'Master' && 
                                                   $classe->filiere->specialisations->count() > 0;
                                        });
                                    @endphp

                                    @if($classesDisponibles->count() > 0)
                                        <option value="" disabled selected>-- Choisir une classe --</option>
                                        @foreach($classesDisponibles as $classe)
                                            <option value="{{ $classe->id }}">
                                                {{ $classe->nom }} 
                                                ({{ $classe->filiere->abreviation ?? '' }})
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled selected>
                                            ⚠️ Aucune classe Master disponible
                                        </option>
                                    @endif
                                </select>

                                <button type="submit"
                                        :disabled="isSubmitting || !document.querySelector('select[name=classe_id]').value"
                                        :class="(isSubmitting || !document.querySelector('select[name=classe_id]')?.value) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-green-700'"
                                        class="bg-green-600 text-white px-2 py-0.5 rounded text-[8px]
                                               font-semibold transition flex items-center justify-center gap-1 w-full">
                                    <i class="fas" :class="isSubmitting ? 'fa-spinner fa-spin' : 'fa-calendar-alt'"></i>
                                    <span x-text="isSubmitting ? '...' : 'Valider'"></span>
                                </button>
                            </div>
                        </form>
                    </td>
                    @endpermission
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-3 py-6 text-center">
                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0
                                     00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-400 text-[9px]">Aucun auditeur en réinscription ancien trouvé</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

        {{-- PAGINATION --}}
        @if($auditeurs->hasPages())
            <div class="px-0.5 py-0.5 bg-white border-t flex justify-center">
                <div class="scale-[0.65] text-[8px] leading-none">
                    {{ $auditeurs->links() }}
                </div>
            </div>
        @endif

    </div>

    {{-- MODAL DÉTAILS AUDITEUR --}}
    <div x-show="showModal"
         x-transition.opacity
         @click.self="closeModal"
         class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-2"
         style="display: none;">
        <div @click.stop
             class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
            <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-4 py-2 flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-bold text-white flex items-center">
                        <i class="fas fa-user-graduate mr-1"></i>Informations Auditeur
                    </h2>
                    <p class="text-white/80 text-[8px] mt-0.5">
                        Matricule: <span x-text="selectedAuditeur.Matricule" class="font-semibold"></span>
                    </p>
                </div>
                <button @click="closeModal" class="text-white hover:text-gray-200 text-lg font-bold transition">&times;</button>
            </div>

            <div class="flex-1 overflow-y-auto p-3 text-[9px]">
                {{-- Informations Personnelles --}}
                <div class="mb-3">
                    <h3 class="text-[10px] font-bold text-gray-800 mb-2 flex items-center border-b pb-1">
                        <i class="fas fa-id-card mr-1 text-[#b31c79]"></i>Informations Personnelles
                    </h3>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[7px] font-semibold text-gray-600 uppercase">Nom</label>
                            <p class="text-[9px] font-bold text-gray-900" x-text="selectedAuditeur.nom || 'N/A'"></p>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[7px] font-semibold text-gray-600 uppercase">Prénoms</label>
                            <p class="text-[9px] font-bold text-gray-900" x-text="selectedAuditeur.prenoms || 'N/A'"></p>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[7px] font-semibold text-gray-600 uppercase">Matricule</label>
                            <p class="text-[9px] font-bold text-[#b31c79]" x-text="selectedAuditeur.Matricule"></p>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[7px] font-semibold text-gray-600 uppercase">Centre</label>
                            <p class="text-[9px] font-semibold text-gray-900" x-text="selectedAuditeur.centre || 'N/A'"></p>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[7px] font-semibold text-gray-600 uppercase">Pays</label>
                            <p class="text-[9px] font-semibold text-gray-900" x-text="selectedAuditeur.pays_residence || 'N/A'"></p>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <label class="text-[7px] font-semibold text-gray-600 uppercase">Statut</label>
                            <p class="text-[9px] font-semibold">
                                <span class="px-2 py-0.5 text-[7px] rounded-full bg-yellow-100 text-yellow-700 font-semibold"
                                      x-text="selectedAuditeur.statut || 'Nouveau'"></span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Coordonnées --}}
                <div class="mb-3">
                    <h3 class="text-[10px] font-bold text-gray-800 mb-2 flex items-center border-b pb-1">
                        <i class="fas fa-address-book mr-1 text-[#b31c79]"></i>Coordonnées
                    </h3>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-gray-50 p-2 rounded flex items-center">
                            <i class="fas fa-phone text-green-600 text-xs mr-2"></i>
                            <div>
                                <label class="text-[6px] font-semibold text-gray-600 uppercase block">Téléphone</label>
                                <p class="text-[8px] font-semibold text-gray-900 truncate" x-text="selectedAuditeur.contact_tel || 'N/A'"></p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-2 rounded flex items-center">
                            <i class="fas fa-envelope text-blue-600 text-xs mr-2"></i>
                            <div>
                                <label class="text-[6px] font-semibold text-gray-600 uppercase block">Email</label>
                                <p class="text-[8px] font-semibold text-gray-900 truncate" x-text="selectedAuditeur.mail || 'N/A'"></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Accès --}}
                <div class="mb-2">
                    <h3 class="text-[10px] font-bold text-gray-800 mb-2 flex items-center border-b pb-1">
                        <i class="fas fa-key mr-1 text-[#b31c79]"></i>Accès
                    </h3>
                    <div class="bg-gray-50 p-2 rounded">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-[6px] font-semibold text-gray-600 uppercase block">Mot de passe</label>
                                <p class="text-[9px] font-semibold text-gray-900 font-mono" x-text="selectedAuditeur.mot_de_passe || 'Non défini'"></p>
                            </div>
                            <button @click="copyToClipboard(selectedAuditeur.mot_de_passe)"
                                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-2 py-0.5 rounded text-[7px] flex items-center gap-0.5">
                                <i class="fas fa-copy text-[6px]"></i> Copier
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-3 py-2 bg-gray-50 border-t flex justify-end">
                <button @click="closeModal"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-[9px] font-semibold transition">
                    <i class="fas fa-times mr-1 text-[8px]"></i>Fermer
                </button>
            </div>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
function reinscription_ancienApp(config) {
    return {
        selectedClasseId: config?.selectedClasseId || '',
        searchTerm:       config?.searchTerm       || '',
        ecoleId:          config?.ecoleId          || '',
        isSubmitting:     false,
        showModal:        false,
        selectedAuditeur: {},
        auditeurs: @json($auditeurs->items()),

        init() {
            // Pas besoin de parsing supplémentaire
        },

        submitFilters() {
            // Redirection simple vers la nouvelle URL (rechargement complet de la page)
            let url = new URL(window.location.href);

            if (this.selectedClasseId) {
                url.searchParams.set('classe_id', this.selectedClasseId);
            } else {
                url.searchParams.delete('classe_id');
            }

            if (this.searchTerm) {
                url.searchParams.set('search', this.searchTerm);
            } else {
                url.searchParams.delete('search');
            }

            if (this.ecoleId) {
                url.searchParams.set('ecole', this.ecoleId);
            }

            window.location.href = url.toString();
        },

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
            navigator.clipboard.writeText(text)
                .then(() => this.showNotification('Mot de passe copié !', 'success'))
                .catch(() => this.showNotification('Erreur de copie', 'error'));
        },

        async submitReinscription_ancien(event, auditeur) {
            if (this.isSubmitting) return;

            const form = event.target;
            const formData = new FormData(form);

            if (!formData.get('classe_id')) {
                this.showNotification('Veuillez sélectionner une classe', 'error');
                return;
            }

            if (!confirm(`Réeinscrire l'auditeur ${auditeur.Matricule} ?`)) return;

            this.isSubmitting = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    this.showNotification('Réinscription effectué avec succès !', 'success');
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    this.showNotification(result.message || 'Une erreur est survenue', 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                this.isSubmitting = false;
            }
        },

        showNotification(message, type = 'info') {
            const colors = { success: 'bg-green-500', error: 'bg-red-500', info: 'bg-blue-500' };
            const n = document.createElement('div');
            n.className = `fixed top-4 right-4 ${colors[type] || colors.info} text-white px-4 py-2 rounded-lg shadow-lg z-50 text-sm`;
            n.textContent = message;
            document.body.appendChild(n);
            setTimeout(() => n.remove(), 3000);
        },

        exportExcel() {
            if (this.auditeurs.length === 0) {
                this.showNotification('Aucune donnée à exporter', 'error');
                return;
            }

            const wb = XLSX.utils.book_new();
            const ws_data = [["Matricule","Centre","Pays","Nom","Prénoms","Téléphone","Email","Classe(s)","Statut"]];

            this.auditeurs.forEach(a => {
                const classes = a.classes?.map(c => c.nom).join(', ') || 'N/A';
                ws_data.push([
                    a.Matricule      ?? '', a.centre        ?? '', a.pays_residence ?? '',
                    a.nom            ?? '', a.prenoms       ?? '', a.contact_tel    ?? '',
                    a.mail           ?? '', classes,               a.statut         ?? 'Nouveau',
                ]);
            });

            const ws = XLSX.utils.aoa_to_sheet(ws_data);
            XLSX.utils.book_append_sheet(wb, ws, 'Auditeurs Reinscription_ancien');
            XLSX.writeFile(wb, `Reinscription_ancie_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.xlsx`);
        },

        exportPDF() {
            if (this.auditeurs.length === 0) {
                this.showNotification('Aucune donnée à exporter', 'error');
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('l', 'mm', 'a4');

            doc.setFontSize(12);
            doc.setTextColor(179, 28, 121);
            doc.text('Liste des Auditeurs en Reinscription ancien', 148, 10, { align: 'center' });

            const columns = ["Matricule","Centre","Pays","Nom","Prénoms","Téléphone","Email","Classe(s)","Statut"];
            const rows = this.auditeurs.map(a => {
                const classes = a.classes?.map(c => c.nom).join(', ') || 'N/A';
                return [
                    a.Matricule      ?? 'N/A', a.centre        ?? 'N/A', a.pays_residence ?? 'N/A',
                    a.nom            ?? 'N/A', a.prenoms       ?? 'N/A', a.contact_tel    ?? 'N/A',
                    a.mail           ?? 'N/A', classes,                   a.statut         ?? 'Nouveau',
                ];
            });

            doc.autoTable({
                head: [columns],
                body: rows,
                startY: 15,
                styles: { fontSize: 6, cellPadding: 1 },
                headStyles: { fillColor: [179, 28, 121], fontSize: 6.5 },
            });

            doc.save(`Reinscription_ancien_${new Date().toLocaleDateString('fr-FR').replace(/\//g,'-')}.pdf`);
        },
    };
}
</script>

<style>
    [x-cloak]   { display: none !important; }
    .rotate-180 { transform: rotate(180deg); }
    .rotate-90  { transform: rotate(90deg); }
    thead th    { user-select: none; }
    tbody tr    { transition: all 0.1s ease; }
</style>

@endsection
