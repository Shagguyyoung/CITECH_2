@extends('dashboard.layouts.dashboard')

@section('title', 'Tableau de bord')

@section('content')
<div class="p-3 space-y-3 bg-gray-50 min-h-screen text-sm">

 


@php
    use Illuminate\Support\Facades\DB;
    use App\Models\Auditeur;

    $doublesEmail = Auditeur::select('mail', DB::raw('COUNT(*) as total'))
        ->groupBy('mail')->having('total', '>', 1)->pluck('mail');

    $auditeursMemeEmail = Auditeur::whereIn('mail', $doublesEmail)
        ->orderBy('mail')->get()->groupBy('mail');

    $doublesTel = Auditeur::select('contact_tel', DB::raw('COUNT(*) as total'))
        ->whereNotNull('contact_tel')->where('contact_tel', '!=', '')
        ->groupBy('contact_tel')->having('total', '>', 1)->pluck('contact_tel');

    $auditeursMemetel = Auditeur::whereIn('contact_tel', $doublesTel)
        ->orderBy('contact_tel')->get()->groupBy('contact_tel');

    $suspectsDupliques = Auditeur::select('mail', 'contact_tel', 'nom', DB::raw('COUNT(*) as total'))
        ->groupBy('mail', 'contact_tel', 'nom')->having('total', '>', 1)->get();

    $auditeursDupliquesExacts = collect();
    foreach ($suspectsDupliques as $suspect) {
        $auditeursDupliquesExacts->push(
            Auditeur::where('mail', $suspect->mail)
                ->where('contact_tel', $suspect->contact_tel)
                ->where('nom', $suspect->nom)->get()
        );
    }

    $hasAny = $auditeursDupliquesExacts->isNotEmpty()
           || $auditeursMemeEmail->isNotEmpty()
           || $auditeursMemetel->isNotEmpty();
@endphp

@if(($vue === 'rac' || $vue === 'sdi') && $hasAny)
<div
    x-data="{
        open: false,
        tab: '{{ $auditeursDupliquesExacts->isNotEmpty() ? 'exact' : ($auditeursMemeEmail->isNotEmpty() ? 'email' : 'tel') }}',
        search: '',
        totalExact: {{ $auditeursDupliquesExacts->count() }},
        totalEmail: {{ $auditeursMemeEmail->count() }},
        totalTel:   {{ $auditeursMemetel->count() }},
    }"
    class="mb-4"
>
    {{-- ── Barre compacte ── --}}
    <button
        @click="open = !open"
        class="w-full flex items-center gap-2 px-4 py-2.5 rounded-xl border text-left transition-all duration-200"
        :class="open
            ? 'bg-white border-gray-300 shadow-sm rounded-b-none border-b-0'
            : 'bg-white border-gray-200 hover:border-gray-300 hover:shadow-sm'"
    >
        {{-- Icône statut --}}
        <span class="flex-shrink-0">
            @if($auditeursDupliquesExacts->isNotEmpty())
                <span class="inline-flex w-5 h-5 rounded-full bg-red-500 items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </span>
            @else
                <span class="inline-flex w-5 h-5 rounded-full bg-amber-400 items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </span>
            @endif
        </span>

        <span class="text-xs font-semibold text-gray-600 flex-1">Alertes doublons</span>

        {{-- Badges résumés --}}
        <span class="flex items-center gap-1.5 mr-2">
            @if($auditeursDupliquesExacts->isNotEmpty())
                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-bold px-2 py-0.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                    {{ $auditeursDupliquesExacts->count() }} exact{{ $auditeursDupliquesExacts->count() > 1 ? 's' : '' }}
                </span>
            @endif
            @if($auditeursMemeEmail->isNotEmpty())
                <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    {{ $auditeursMemeEmail->count() }} email{{ $auditeursMemeEmail->count() > 1 ? 's' : '' }}
                </span>
            @endif
            @if($auditeursMemetel->isNotEmpty())
                <span class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    {{ $auditeursMemetel->count() }} tél{{ $auditeursMemetel->count() > 1 ? 's' : '' }}
                </span>
            @endif
        </span>

        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 flex-shrink-0"
             :class="open ? 'rotate-180' : ''"
             fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- ── Panneau développé ── --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="bg-white border border-gray-300 border-t-0 rounded-b-xl shadow-sm overflow-hidden"
    >
        {{-- Onglets + Recherche --}}
        <div class="flex items-center gap-0 border-b border-gray-100 px-3 pt-2">
            {{-- Onglets --}}
            <div class="flex gap-0.5 flex-1">
                @if($auditeursDupliquesExacts->isNotEmpty())
                <button @click="tab = 'exact'; search = ''"
                        :class="tab === 'exact' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-500 hover:text-gray-700 border-transparent'"
                        class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-t-lg border-b-2 transition-all">
                    <span class="w-2 h-2 rounded-full bg-red-500 flex-shrink-0"></span>
                    Exacts
                    <span class="bg-red-500 text-white text-xs px-1.5 py-0 rounded-full leading-4">{{ $auditeursDupliquesExacts->count() }}</span>
                </button>
                @endif

                @if($auditeursMemeEmail->isNotEmpty())
                <button @click="tab = 'email'; search = ''"
                        :class="tab === 'email' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'text-gray-500 hover:text-gray-700 border-transparent'"
                        class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-t-lg border-b-2 transition-all">
                    <span class="w-2 h-2 rounded-full bg-amber-500 flex-shrink-0"></span>
                    Email
                    <span class="bg-amber-500 text-white text-xs px-1.5 py-0 rounded-full leading-4">{{ $auditeursMemeEmail->count() }}</span>
                </button>
                @endif

                @if($auditeursMemetel->isNotEmpty())
                <button @click="tab = 'tel'; search = ''"
                        :class="tab === 'tel' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'text-gray-500 hover:text-gray-700 border-transparent'"
                        class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-t-lg border-b-2 transition-all">
                    <span class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></span>
                    Tél.
                    <span class="bg-blue-500 text-white text-xs px-1.5 py-0 rounded-full leading-4">{{ $auditeursMemetel->count() }}</span>
                </button>
                @endif
            </div>

            {{-- Champ de recherche --}}
            <div class="relative ml-2 mb-1.5">
                <svg class="absolute left-2 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input
                    x-model="search"
                    type="text"
                    placeholder="Rechercher…"
                    class="pl-7 pr-3 py-1 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-gray-400 w-40 bg-gray-50"
                >
                <button x-show="search" @click="search = ''" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Contenu scrollable --}}
        <div class="overflow-y-auto max-h-72 divide-y divide-gray-50">

            {{-- ── Tab : Exacts ── --}}
            @if($auditeursDupliquesExacts->isNotEmpty())
            <div x-show="tab === 'exact'">
                @foreach($auditeursDupliquesExacts as $groupe)
                <div
                    x-show="
                        search === '' ||
                        '{{ strtolower($groupe->first()->nom ?? '') }}'.includes(search.toLowerCase()) ||
                        '{{ strtolower($groupe->first()->prenoms ?? '') }}'.includes(search.toLowerCase()) ||
                        '{{ strtolower($groupe->first()->mail ?? '') }}'.includes(search.toLowerCase()) ||
                        '{{ strtolower($groupe->first()->contact_tel ?? '') }}'.includes(search.toLowerCase())
                    "
                    class="px-4 py-3 hover:bg-gray-50 transition-colors"
                >
                    <div class="flex items-start gap-3 flex-wrap">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-400 mb-1.5 font-mono truncate">
                                {{ $groupe->first()->mail }} · {{ $groupe->first()->contact_tel }}
                            </p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($groupe as $a)
                                <span class="inline-flex items-center gap-1.5 bg-red-50 border border-red-100 rounded-lg px-2.5 py-1.5">
                                    <span class="w-6 h-6 rounded-md bg-red-400 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($a->prenoms ?? '', 0, 1) . substr($a->nom ?? '', 0, 1)) }}
                                    </span>
                                    <span>
                                        <span class="block text-xs font-semibold text-gray-800 leading-tight">{{ $a->prenoms }} {{ strtoupper($a->nom) }}</span>
                                        <span class="block text-xs text-gray-400 font-mono leading-tight">{{ $a->Matricule }}</span>
                                    </span>
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- ── Tab : Email ── --}}
            @if($auditeursMemeEmail->isNotEmpty())
            <div x-show="tab === 'email'">
                @foreach($auditeursMemeEmail as $email => $auditeurs)
                <div
                    x-show="
                        search === '' ||
                        '{{ strtolower($email) }}'.includes(search.toLowerCase()) ||
                        @foreach($auditeurs as $a)
                        '{{ strtolower($a->nom ?? '') }}'.includes(search.toLowerCase()) ||
                        '{{ strtolower($a->prenoms ?? '') }}'.includes(search.toLowerCase()) ||
                        '{{ strtolower($a->Matricule ?? '') }}'.includes(search.toLowerCase()) ||
                        @endforeach
                        false
                    "
                    class="px-4 py-3 hover:bg-gray-50 transition-colors"
                >
                    <p class="text-xs font-mono text-amber-600 font-semibold mb-1.5 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8"/>
                        </svg>
                        {{ $email }}
                        <span class="text-gray-400 font-normal non-mono">({{ $auditeurs->count() }})</span>
                    </p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($auditeurs as $a)
                        <span class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-100 rounded-lg px-2.5 py-1.5">
                            <span class="w-6 h-6 rounded-md bg-amber-400 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($a->prenoms ?? '', 0, 1) . substr($a->nom ?? '', 0, 1)) }}
                            </span>
                            <span>
                                <span class="block text-xs font-semibold text-gray-800 leading-tight">{{ $a->prenoms }} {{ strtoupper($a->nom) }}</span>
                                <span class="block text-xs text-gray-400 font-mono leading-tight">{{ $a->Matricule }}</span>
                            </span>
                        </span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- ── Tab : Téléphone ── --}}
            @if($auditeursMemetel->isNotEmpty())
            <div x-show="tab === 'tel'">
                @foreach($auditeursMemetel as $tel => $auditeurs)
                <div
                    x-show="
                        search === '' ||
                        '{{ $tel }}'.includes(search) ||
                        @foreach($auditeurs as $a)
                        '{{ strtolower($a->nom ?? '') }}'.includes(search.toLowerCase()) ||
                        '{{ strtolower($a->prenoms ?? '') }}'.includes(search.toLowerCase()) ||
                        '{{ strtolower($a->Matricule ?? '') }}'.includes(search.toLowerCase()) ||
                        @endforeach
                        false
                    "
                    class="px-4 py-3 hover:bg-gray-50 transition-colors"
                >
                    <p class="text-xs font-mono text-blue-600 font-semibold mb-1.5 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        {{ $tel }}
                        <span class="text-gray-400 font-normal">({{ $auditeurs->count() }})</span>
                    </p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($auditeurs as $a)
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 border border-blue-100 rounded-lg px-2.5 py-1.5">
                            <span class="w-6 h-6 rounded-md bg-blue-400 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($a->prenoms ?? '', 0, 1) . substr($a->nom ?? '', 0, 1)) }}
                            </span>
                            <span>
                                <span class="block text-xs font-semibold text-gray-800 leading-tight">{{ $a->prenoms }} {{ strtoupper($a->nom) }}</span>
                                <span class="block text-xs text-gray-400 font-mono leading-tight">{{ $a->Matricule }}</span>
                            </span>
                        </span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Message aucun résultat --}}
         {{-- Message aucun résultat --}}
<div
    x-show="search.length > 2 && $el.previousElementSibling.querySelectorAll('[x-show]').length === 0"
    class="px-4 py-6 text-center text-xs text-gray-400"
>
    Aucun résultat pour « <span x-text="search"></span> »
</div>
        </div>

        {{-- Footer --}}
        <div class="px-4 py-2 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
            <span class="text-xs text-gray-400">
                Vérification recommandée avant toute action
            </span>
            <button @click="open = false" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">
                Réduire ↑
            </button>
        </div>
    </div>
</div>
@endif
    <!-- Filtres supérieurs - Uniquement pour les utilisateurs avec les rôles RAC, SAFI, SDI -->
    @if($userRole && in_array($userRole->name, ['RAC', 'SAFI', 'SDI']))
    <div class="bg-white rounded-xl shadow-lg p-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center space-x-3">
                <!-- Sélecteur d'école -->
                @if($ecoles->count() > 1)
                <form method="GET" action="{{ route('Accueil') }}" class="flex items-center">
                    <select name="ecole" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-xs focus:ring-[#b31c79] focus:border-[#b31c79] py-1 px-2">
                        <option value="">Toutes les écoles</option>
                        @foreach($ecoles as $ecole)
                            <option value="{{ $ecole->id }}" {{ $ecoleId == $ecole->id ? 'selected' : '' }}>
                                {{ $ecole->abreviation }} - {{ $ecole->nom }}
                            </option>
                        @endforeach
                    </select>
                </form>
                @endif
            </div>

            <!-- Filtre d'intervalle de temps -->
            <div class="flex gap-1 text-xs">
                <a href="{{ request()->fullUrlWithQuery(['interval' => 'semaine']) }}"
                   class="px-2 py-1 rounded-lg transition font-medium {{ $interval == 'semaine' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Semaine
                </a>
                <a href="{{ request()->fullUrlWithQuery(['interval' => 'mois']) }}"
                   class="px-2 py-1 rounded-lg transition font-medium {{ $interval == 'mois' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Mois
                </a>
                <a href="{{ request()->fullUrlWithQuery(['interval' => 'trimestre']) }}"
                   class="px-2 py-1 rounded-lg transition font-medium {{ $interval == 'trimestre' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Trimestre
                </a>
                <a href="{{ request()->fullUrlWithQuery(['interval' => 'annee']) }}"
                   class="px-2 py-1 rounded-lg transition font-medium {{ $interval == 'annee' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Année
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Cartes statistiques selon le rôle -->
    @if($vue === 'rac')
        @include('dashboard.partials.stats-rac', ['stats' => $stats])
    @elseif($vue === 'safi')
        @include('dashboard.partials.stats-safi', ['stats' => $stats])
    @elseif($vue === 'sdi')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div>
                @include('dashboard.partials.stats-rac', ['stats' => $stats['preinscrits'] ?? []])
            </div>
            <div>
                @include('dashboard.partials.stats-safi', ['stats' => $stats['versements'] ?? []])
            </div>
        </div>

    @endif

    <!-- Graphique selon le rôle - Uniquement pour les utilisateurs avec rôles -->
    @if($vue === 'rac')
        <!-- Graphique RAC : Préinscrits par classe -->
        <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#b31c79]">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold text-gray-800">
                    Préinscriptions par classe
                    @if($ecoleChoisie)
                        <span class="text-xs font-normal text-gray-500 ml-2">({{ $ecoleChoisie->abreviation }})</span>
                    @else
                        <span class="text-xs font-normal text-gray-500 ml-2">(Toutes les écoles)</span>
                    @endif
                </h2>
                <div class="text-xs text-gray-500">
                    Période : {{ ucfirst($interval) }}
                </div>
            </div>
            <div class="relative" style="height: 250px;">
                <canvas id="statsChart"></canvas>
            </div>
        </div>
    @elseif($vue === 'safi')
        <!-- Graphique SAFI : Retards par classe -->
        <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-yellow-500">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold text-gray-800">
                    Retards de paiement par classe
                    @if($ecoleChoisie)
                        <span class="text-xs font-normal text-gray-500 ml-2">({{ $ecoleChoisie->abreviation }})</span>
                    @else
                        <span class="text-xs font-normal text-gray-500 ml-2">(Toutes les écoles)</span>
                    @endif
                </h2>
                <div class="text-xs text-gray-500">
                    Période : {{ ucfirst($interval) }}
                </div>
            </div>
            <div class="relative" style="height: 250px;">
                <canvas id="statsChart"></canvas>
            </div>
        </div>
    @elseif($vue === 'sdi')
        <!-- Graphiques SDI : Les deux graphiques côte à côte -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            <div class="bg-white rounded-xl shadow-lg p-3 border-t-4 border-[#b31c79]">
                <h3 class="text-xs font-bold text-gray-800 mb-2">
                    Préinscriptions par classe
                    @if($ecoleChoisie)
                        <span class="text-xs font-normal text-gray-500 ml-1">({{ $ecoleChoisie->abreviation }})</span>
                    @else
                        <span class="text-xs font-normal text-gray-500 ml-1">(Toutes les écoles)</span>
                    @endif
                </h3>
                <div class="relative" style="height: 200px;">
                    <canvas id="chartRac"></canvas>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-3 border-t-4 border-yellow-500">
                <h3 class="text-xs font-bold text-gray-800 mb-2">
                    Retards de paiement par classe
                    @if($ecoleChoisie)
                        <span class="text-xs font-normal text-gray-500 ml-1">({{ $ecoleChoisie->abreviation }})</span>
                    @else
                        <span class="text-xs font-normal text-gray-500 ml-1">(Toutes les écoles)</span>
                    @endif
                </h3>
                <div class="relative" style="height: 200px;">
                    <canvas id="chartSafi"></canvas>
                </div>
            </div>
        </div>
    @endif

    <!-- Tableau selon le rôle - Uniquement pour les utilisateurs avec rôles -->
    @if($vue === 'rac')
        <!-- Tableau RAC : Préinscrits récents -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-4 py-2 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-800">
                        Préinscriptions récentes
                        @if($ecoleChoisie)
                            <span class="text-xs font-normal text-gray-500 ml-2">({{ $ecoleChoisie->abreviation }})</span>
                        @else
                            <span class="text-xs font-normal text-gray-500 ml-2">(Toutes les écoles)</span>
                        @endif
                    </h2>
                    <a href="#" class="px-2 py-1 bg-[#b31c79] text-white rounded-lg hover:bg-[#9c1863] transition text-xs font-medium">
                        Voir tout
                    </a>
                </div>

                <!-- Barre de recherche et filtre classe -->
                <form method="GET" class="mt-2 flex flex-wrap gap-2">
                    <input type="hidden" name="interval" value="{{ $interval }}">
                    <input type="hidden" name="ecole" value="{{ $ecoleId }}">

                    <select name="classe_id" class="rounded-lg border-gray-300 text-xs focus:ring-[#b31c79] focus:border-[#b31c79] py-1 px-2 w-40">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Rechercher un auditeur..."
                           class="flex-1 rounded-lg border-gray-300 text-xs focus:ring-[#b31c79] focus:border-[#b31c79] py-1 px-2 min-w-[200px]">

                    <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                        Filtrer
                    </button>

                    @if(request('search') || request('classe_id'))
                        <a href="{{ route('Accueil', ['ecole' => $ecoleId, 'interval' => $interval]) }}"
                           class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                            Réinitialiser
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Matricule</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Nom & Prénoms</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Classe</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Contact</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Email</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tableData as $auditeur)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ $auditeur->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                    {{ $auditeur->Matricule ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap font-medium">
                                {{ $auditeur->nom }} {{ $auditeur->prenoms }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ $auditeur->classes->first()?->nom ?? 'N/A' }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ $auditeur->contact_tel }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ $auditeur->mail }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                <a href="#"
                                   class="bg-[#b31c79] text-white p-1 rounded-lg hover:bg-[#9c1863] transition-colors shadow-md inline-block">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-3 py-4 text-center text-gray-500 text-xs">
                                Aucune préinscription trouvée
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($tableData, 'links'))
            <div class="px-3 py-2 bg-gray-50 border-t border-gray-200 text-xs">
                {{ $tableData->appends(['ecole' => $ecoleId, 'interval' => $interval])->links() }}
            </div>
            @endif
        </div>

    @elseif($vue === 'safi')
        <!-- Tableau SAFI : Versements en attente -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-4 py-2 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-800">
                        Versements en attente
                        @if($ecoleChoisie)
                            <span class="text-xs font-normal text-gray-500 ml-2">({{ $ecoleChoisie->abreviation }})</span>
                        @else
                            <span class="text-xs font-normal text-gray-500 ml-2">(Toutes les écoles)</span>
                        @endif
                    </h2>
                    <a href="#" class="px-2 py-1 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition text-xs font-medium">
                        Gérer
                    </a>
                </div>

                <!-- Barre de recherche et filtre classe -->
                <form method="GET" class="mt-2 flex flex-wrap gap-2">
                    <input type="hidden" name="interval" value="{{ $interval }}">
                    <input type="hidden" name="ecole" value="{{ $ecoleId }}">

                    <select name="classe_id" class="rounded-lg border-gray-300 text-xs focus:ring-yellow-500 focus:border-yellow-500 py-1 px-2 w-40">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Rechercher un versement..."
                           class="flex-1 rounded-lg border-gray-300 text-xs focus:ring-yellow-500 focus:border-yellow-500 py-1 px-2 min-w-[200px]">

                    <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                        Filtrer
                    </button>

                    @if(request('search') || request('classe_id'))
                        <a href="{{ route('Accueil', ['ecole' => $ecoleId, 'interval' => $interval]) }}"
                           class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                            Réinitialiser
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Auditeur</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Classe</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Montant</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Mode</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Référence</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tableData as $versement)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ $versement->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                <div>
                                    <span class="font-medium">{{ $versement->auditeur->nom }} {{ $versement->auditeur->prenoms }}</span>
                                    <p class="text-[9px] text-gray-500">{{ $versement->auditeur->Matricule }}</p>
                                </div>
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ $versement->auditeur->classes->first()?->nom ?? 'N/A' }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap font-bold">
                                {{ number_format($versement->montant, 0, ',', ' ') }} F
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                <span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded-full text-xs">
                                    {{ $versement->type_paiement }}
                                </span>
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ $versement->reference ?? 'N/A' }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                <a href="#"
                                   class="bg-yellow-500 text-white p-1 rounded-lg hover:bg-yellow-600 transition-colors shadow-md inline-block">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-3 py-4 text-center text-gray-500 text-xs">
                                Aucun versement en attente
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($tableData, 'links'))
            <div class="px-3 py-2 bg-gray-50 border-t border-gray-200 text-xs">
                {{ $tableData->appends(['ecole' => $ecoleId, 'interval' => $interval])->links() }}
            </div>
            @endif
        </div>

    @elseif($vue === 'sdi')
        <!-- Tableaux SDI : RAC en haut, SAFI en bas -->
        <div class="space-y-3">
            <!-- Bloc RAC -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">
                <div class="px-4 py-2 bg-gradient-to-r from-gray-50 to-white border-b">
                    <h3 class="text-sm font-bold text-gray-800 flex items-center">
                        <span class="w-2 h-2 bg-[#b31c79] rounded-full mr-2"></span>
                        RAC - Préinscriptions récentes
                        @if($ecoleChoisie)
                            <span class="text-xs font-normal text-gray-500 ml-2">({{ $ecoleChoisie->abreviation }})</span>
                        @else
                            <span class="text-xs font-normal text-gray-500 ml-2">(Toutes les écoles)</span>
                        @endif
                    </h3>
                </div>

                <!-- Filtre pour le tableau RAC -->
                <div class="px-4 py-2 border-b border-gray-200">
                    <form method="GET" class="flex flex-wrap items-center gap-2">
                        <input type="hidden" name="interval" value="{{ $interval }}">
                        <input type="hidden" name="ecole" value="{{ $ecoleId }}">

                        <label class="text-xs font-medium text-gray-700">Classe :</label>
                        <select name="classe_id_rac" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-xs focus:ring-[#b31c79] focus:border-[#b31c79] py-1 px-2 w-32">
                            <option value="">Toutes</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ request('classe_id_rac') == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>

                        <input type="text" name="search_rac" value="{{ request('search_rac') }}"
                               placeholder="Rechercher un auditeur..."
                               class="flex-1 rounded-lg border-gray-300 text-xs focus:ring-[#b31c79] focus:border-[#b31c79] py-1 px-2 min-w-[200px]">

                        <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                            OK
                        </button>

                        @if(request('search_rac') || request('classe_id_rac'))
                            <a href="{{ route('Accueil', ['ecole' => $ecoleId, 'interval' => $interval]) }}"
                               class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Matricule</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Auditeur</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Classe</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Contact</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($tableData['preinscrits'] ?? [] as $auditeur)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 whitespace-nowrap">{{ $auditeur->created_at->format('d/m/Y') }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full text-xs">
                                        {{ $auditeur->Matricule ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap font-medium">{{ $auditeur->nom }} {{ $auditeur->prenoms }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $auditeur->classes->first()?->nom ?? 'N/A' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $auditeur->contact_tel }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <a href="#"
                                       class="bg-[#b31c79] text-white p-1 rounded-lg hover:bg-[#9c1863] inline-block">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-3 py-4 text-center text-gray-500">Aucune préinscription</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($tableData['preinscrits'], 'links'))
                <div class="px-3 py-2 bg-gray-50 border-t border-gray-200 text-xs">
                    {{ $tableData['preinscrits']->appends(['ecole' => $ecoleId, 'interval' => $interval, 'search_rac' => request('search_rac'), 'classe_id_rac' => request('classe_id_rac')])->links() }}
                </div>
                @endif
            </div>

            <!-- Bloc SAFI -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-yellow-500">
                <div class="px-4 py-2 bg-gradient-to-r from-gray-50 to-white border-b">
                    <h3 class="text-sm font-bold text-gray-800 flex items-center">
                        <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                        SAFI - Versements en attente
                        @if($ecoleChoisie)
                            <span class="text-xs font-normal text-gray-500 ml-2">({{ $ecoleChoisie->abreviation }})</span>
                        @else
                            <span class="text-xs font-normal text-gray-500 ml-2">(Toutes les écoles)</span>
                        @endif
                    </h3>
                </div>

                <!-- Filtre pour le tableau SAFI -->
                <div class="px-4 py-2 border-b border-gray-200">
                    <form method="GET" class="flex flex-wrap items-center gap-2">
                        <input type="hidden" name="interval" value="{{ $interval }}">
                        <input type="hidden" name="ecole" value="{{ $ecoleId }}">

                        <label class="text-xs font-medium text-gray-700">Classe :</label>
                        <select name="classe_id_safi" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-xs focus:ring-yellow-500 focus:border-yellow-500 py-1 px-2 w-32">
                            <option value="">Toutes</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ request('classe_id_safi') == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>

                        <input type="text" name="search_safi" value="{{ request('search_safi') }}"
                               placeholder="Rechercher un versement..."
                               class="flex-1 rounded-lg border-gray-300 text-xs focus:ring-yellow-500 focus:border-yellow-500 py-1 px-2 min-w-[200px]">

                        <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                            OK
                        </button>

                        @if(request('search_safi') || request('classe_id_safi'))
                            <a href="{{ route('Accueil', ['ecole' => $ecoleId, 'interval' => $interval]) }}"
                               class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Auditeur</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Classe</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Montant</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Mode</th>
                                <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($tableData['versements'] ?? [] as $versement)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 whitespace-nowrap">{{ $versement->created_at->format('d/m/Y') }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <span class="font-medium">{{ $versement->auditeur->nom }} {{ $versement->auditeur->prenoms }}</span>
                                    <p class="text-[9px] text-gray-500">{{ $versement->auditeur->Matricule }}</p>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $versement->auditeur->classes->first()?->nom ?? 'N/A' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap font-bold">{{ number_format($versement->montant, 0, ',', ' ') }} F</td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded-full text-xs">
                                        {{ $versement->type_paiement }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <a href="#" class="bg-yellow-500 text-white p-1 rounded-lg hover:bg-yellow-600 inline-block">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-3 py-4 text-center text-gray-500">Aucun versement</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($tableData['versements'], 'links'))
                <div class="px-3 py-2 bg-gray-50 border-t border-gray-200 text-xs">
                    {{ $tableData['versements']->appends(['ecole' => $ecoleId, 'interval' => $interval, 'search_safi' => request('search_safi'), 'classe_id_safi' => request('classe_id_safi')])->links() }}
                </div>
                @endif
            </div>
        </div>
    @endif

</div>




<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($vue === 'rac' || $vue === 'safi')
        @if(!empty($chartData['labels']) && !empty($chartData['data']))
            const ctx = document.getElementById('statsChart');
            if (ctx) {
                new Chart(ctx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartData['labels']) !!},
                        datasets: [{
                            label: '{{ $vue === "rac" ? "Préinscrits" : "Retardataires" }}',
                            data: {!! json_encode($chartData['data']) !!},
                            backgroundColor: {!! json_encode($chartData['backgroundColor'] ?? 'rgba(179, 28, 121, 0.8)') !!},
                            borderWidth: 1,
                            borderRadius: 4,
                            barPercentage: 0.7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 9 } }, grid: { display: false } },
                            x: { ticks: { font: { size: 8 }, maxRotation: 45, minRotation: 45 }, grid: { display: false } }
                        }
                    }
                });
            }
        @else
            const ctx = document.getElementById('statsChart');
            if (ctx) {
                const parent = ctx.parentNode;
                ctx.style.display = 'none';
                const message = document.createElement('div');
                message.className = 'flex items-center justify-center h-48 bg-gray-50 rounded-lg';
                message.innerHTML = '<p class="text-gray-500 text-xs">Aucune donnée disponible</p>';
                parent.appendChild(message);
            }
        @endif
    @elseif($vue === 'sdi')
        @if(!empty($chartData['labels']) && !empty($chartData['data']))
            const ctxRac = document.getElementById('chartRac');
            if (ctxRac) {
                new Chart(ctxRac.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartData['labels']) !!},
                        datasets: [{
                            data: {!! json_encode($chartData['data']) !!},
                            backgroundColor: 'rgba(179, 28, 121, 0.8)',
                            borderWidth: 0,
                            borderRadius: 4,
                            barPercentage: 0.7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 8 } }, grid: { display: false } },
                            x: { ticks: { font: { size: 7 }, maxRotation: 45, minRotation: 45 }, grid: { display: false } }
                        }
                    }
                });
            }

            const ctxSafi = document.getElementById('chartSafi');
            if (ctxSafi) {
                new Chart(ctxSafi.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartData['labels']) !!},
                        datasets: [{
                            data: {!! json_encode($chartData['data']) !!},
                            backgroundColor: 'rgba(241, 196, 15, 0.8)',
                            borderWidth: 0,
                            borderRadius: 4,
                            barPercentage: 0.7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 8 } }, grid: { display: false } },
                            x: { ticks: { font: { size: 7 }, maxRotation: 45, minRotation: 45 }, grid: { display: false } }
                        }
                    }
                });
            }
        @endif
    @endif
});
</script>
@endsection
