@extends('dashboard.layouts.dashboard')

@section('title', 'Résultats des tests par classe')

@section('content')
<div class="p-2 space-y-2 bg-gray-50 min-h-screen"
     x-data="{
        selectedAuditeur: null,
        showModal: false,
        showImage: false,
        imageSrc: '',
        imageTitle: '',
        selectedClasseId: '{{ request('classe_id') }}',
        period: '{{ $period }}',
        decCo: '{{ $decCo }}',

        submitFilters() {
            const url = new URL('{{ route('see_test') }}');
            if (this.selectedClasseId) url.searchParams.set('classe_id', this.selectedClasseId);
            if (this.period)           url.searchParams.set('period',    this.period);
            if (this.decCo !== '')     url.searchParams.set('dec_co',    this.decCo);
            window.location.href = url.toString();
        },

        showAuditeurModal(auditeur) {
            this.selectedAuditeur = auditeur;
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
            this.selectedAuditeur = null;
        },

        showImageModal(src, title) {
            this.imageSrc   = src;
            this.imageTitle = title;
            this.showImage  = true;
        },

        showNotification(type, message) {
            document.querySelectorAll('.notification-toast').forEach(n => n.remove());
            const notification = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            const icon    = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            notification.className = 'notification-toast fixed top-4 right-4 ' + bgColor + ' text-white px-3 py-1.5 rounded-lg shadow-lg z-50 text-xs';
            notification.innerHTML = '<i class=\'fas ' + icon + ' mr-1\'></i>' + message;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        },

        updateDecision(testPassageId, decision, buttonElement) {
            if (buttonElement) {
                buttonElement.disabled  = true;
                buttonElement.innerHTML = '<i class=\'fas fa-spinner fa-spin\'></i>';
            }
            fetch('/admin/update-decision/' + testPassageId, {
                method:  'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body:    JSON.stringify({ decision: decision })
            })
            .then(r => { if (!r.ok) return r.json().then(e => { throw e; }); return r.json(); })
            .then(data => {
                if (data.success) {
                    const sel = document.querySelector('#decision-' + testPassageId);
                    if (sel) {
                        sel.value = decision;
                        sel.setAttribute('data-previous-value', decision);
                        sel.classList.remove('bg-red-50','text-red-700','border-red-300','bg-green-50','text-green-700','border-green-300','bg-gray-50','text-gray-700','border-gray-200');
                        if (decision == '1')      sel.classList.add('bg-green-50','text-green-700','border-green-300');
                        else if (decision == '2') sel.classList.add('bg-red-50','text-red-700','border-red-300');
                        else                      sel.classList.add('bg-gray-50','text-gray-700','border-gray-200');
                    }
                    this.showNotification('success', data.message || '✅ Décision mise à jour');
                } else { throw new Error(data.message || 'Erreur'); }
            })
            .catch(err => { console.error(err); this.showNotification('error', err.message || '❌ Erreur'); })
            .finally(() => {
                if (buttonElement) { buttonElement.disabled = false; buttonElement.innerHTML = '<i class=\'fas fa-check\'></i>'; }
            });
        }
     }">

    {{-- ═══════════════════════════════════════════════════
         HEADER
    ═══════════════════════════════════════════════════ --}}
   <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-lg shadow-sm px-3 py-1.5 inline-flex items-center gap-1.5">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <span class="text-sm font-semibold text-white">Correction Tests effectués</span>
    </div>
    {{-- ═══════════════════════════════════════════════════
         CARTE PRINCIPALE
    ═══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-2 border-[#b31c79]">

        {{-- ── SOUS-FILTRES : PÉRIODE + DEC_CO ─────────────────── --}}
        @if($classeId)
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

                {{-- Séparateur --}}
                <div class="h-6 w-px bg-gray-300"></div>

                {{-- Filtre Dec_co --}}
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wide flex items-center gap-1">
                        <svg class="w-3 h-3 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7l2 2 4-4"/>
                        </svg>
                        Décision
                    </span>
                    <div class="flex flex-wrap gap-0.5">
                        {{-- Tous --}}
                        <button @click="decCo = ''; submitFilters()"
                                :class="decCo === '' ? 'bg-gray-700 text-white shadow' : 'bg-white text-gray-600 border border-gray-300 hover:border-gray-600'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all">
                            Tous
                        </button>
                        {{-- Aucune (0) --}}
                        <button @click="decCo = '0'; submitFilters()"
                                :class="decCo === '0' ? 'bg-gray-400 text-white shadow' : 'bg-white text-gray-500 border border-gray-300 hover:border-gray-400'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-minus-circle text-[8px]"></i> Aucune
                        </button>
                        {{-- Favorable (1) --}}
                        <button @click="decCo = '1'; submitFilters()"
                                :class="decCo === '1' ? 'bg-green-500 text-white shadow' : 'bg-white text-green-600 border border-green-300 hover:bg-green-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-check-circle text-[8px]"></i> Favorable
                        </button>
                        {{-- Défavorable (2) --}}
                        <button @click="decCo = '2'; submitFilters()"
                                :class="decCo === '2' ? 'bg-red-500 text-white shadow' : 'bg-white text-red-600 border border-red-300 hover:bg-red-50'"
                                class="px-2 py-1 rounded text-[10px] font-semibold transition-all flex items-center gap-0.5">
                            <i class="fas fa-times-circle text-[8px]"></i> Défavorable
                        </button>
                    </div>
                </div>

                {{-- Indicateur filtres actifs --}}
                <template x-if="period || decCo !== ''">
                    <div class="ml-auto flex items-center gap-1">
                        <span class="text-[10px] text-[#b31c79] font-semibold flex items-center gap-1 bg-pink-50 border border-pink-200 px-2 py-0.5 rounded-full">
                            <i class="fas fa-filter text-[8px]"></i>
                            Filtres actifs
                        </span>
                        <button @click="period = ''; decCo = ''; submitFilters()"
                                class="text-[10px] text-gray-500 hover:text-red-500 transition underline">
                            Effacer
                        </button>
                    </div>
                </template>
            </div>
        </div>
        @endif

        {{-- ── FILTRE PAR CLASSE / PROMOTION ────────────────────── --}}
        <div x-data="{ filterOpen: true }" class="border-b px-3 py-2 bg-gray-50">
            <div class="flex justify-between items-center cursor-pointer" @click="filterOpen = !filterOpen">
                <h3 class="text-xs font-bold text-gray-800 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrer par Promotion
                </h3>
                <svg :class="filterOpen ? 'rotate-180' : ''" class="w-3.5 h-3.5 text-gray-600 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            @php
                $promotionOuverte     = null;
                $anciennesPromotions  = collect();
                $classesSansPromotion = collect();

                foreach ($classes as $classe) {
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
                            $anciennesPromotions->put($promotion->id, ['promotion' => $promotion, 'classes' => collect()]);
                        }
                        $anciennesPromotions->get($promotion->id)['classes']->push($classe);
                    }
                }
            @endphp

            <div x-show="filterOpen" x-transition class="mt-2">

                <button @click="selectedClasseId = ''; period = ''; decCo = ''; submitFilters()"
                        :class="!selectedClasseId ? 'bg-[#b31c79] text-white shadow' : 'bg-gray-200 text-gray-700'"
                        class="mb-2 px-3 py-1.5 rounded-lg hover:bg-[#b31c79] hover:text-white transition text-xs font-semibold">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Toutes les Promotions
                </button>

                {{-- Anciennes Promotions --}}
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
                            <span class="bg-gray-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full">{{ $anciennesPromotions->count() }}</span>
                        </button>

                        <div x-show="anciennesOpen" x-transition class="mt-1 pl-2 space-y-2">
                            @foreach ($anciennesPromotions as $promotionId => $promoData)
                                <div x-data="{ promoOpen: false }">
                                    <button @click="promoOpen = !promoOpen"
                                            class="w-full text-left font-medium text-[10px] px-2 py-1 border-l-2 border-gray-300 rounded-r-lg flex items-center justify-between bg-gray-50 text-gray-600 hover:bg-gray-100">
                                        <span class="flex items-center">
                                            <svg class="w-2.5 h-2.5 mr-1 transition-transform" :class="promoOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                            {{ $promoData['promotion']->nom }}
                                        </span>
                                        <span class="bg-gray-400 text-white text-[7px] font-semibold px-1 py-0.5 rounded-full">{{ $promoData['classes']->count() }}</span>
                                    </button>

                                    <div x-show="promoOpen" x-transition class="mt-1 ml-2">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                            @foreach ($promoData['classes'] as $classe)
                                                                          @php
    $auditeursCount = $classe->auditeurs()
        ->whereHas('testPassages', fn($q) => $q->where('statut', 'termine'))
        ->where('etape', '!=', 1)
        ->orWhereNull('etape')
        ->count();
@endphp
                                                <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                                        :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow' : 'border-gray-200 bg-white'"
                                                        class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                                    <div class="flex items-center">
                                                        <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-700">{{ $classe->nom }}</span>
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

                {{-- Promotion Ouverte --}}
                @if($promotionOuverte)
                    <div class="mt-2 mb-2">
                        <div class="font-semibold text-[10px] px-2 py-1 border-l-2 border-[#b31c79] rounded-r-lg bg-purple-100 text-purple-900 flex items-center justify-between">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Promotion en Cours
                            </span>
                            <span class="bg-purple-600 text-white text-[7px] font-bold px-1.5 py-0.5 rounded-full">Ouverte</span>
                        </div>
                        <div class="mt-1">
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-1">
                                @foreach ($promotionOuverte['classes'] as $classe)
                                                              @php
    $auditeursCount = $classe->auditeurs()
        ->whereHas('testPassages', fn($q) => $q->where('statut', 'termine'))
        ->where('etape', '!=', 1)
        ->orWhereNull('etape')
        ->count();
@endphp
                                    <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                            :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow' : 'border-gray-200 bg-white'"
                                            class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                            </svg>
                                            <span class="font-semibold text-gray-700">{{ $classe->nom }}</span>
                                        </div>
                                        <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full ml-1">{{ $auditeursCount }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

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
                                $auditeursCount = $classe->auditeurs()
                                    ->whereHas('testPassages', fn($q) => $q->where('statut', 'termine'))
                                    ->count();
                            @endphp
                            <button @click="selectedClasseId = '{{ $classe->id }}'; submitFilters()"
                                    :class="selectedClasseId == '{{ $classe->id }}' ? 'border-[#b31c79] bg-purple-50 shadow' : 'border-gray-200 bg-white'"
                                    class="flex items-center justify-between border rounded-md py-1 px-1.5 hover:bg-purple-50 text-[8px] w-full">
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 text-[#b31c79] mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                    </svg>
                                    <span class="font-semibold text-gray-700">{{ $classe->nom }}</span>
                                </div>
                                <span class="bg-[#b31c79] text-white text-[7px] font-bold px-1 py-0.5 rounded-full ml-1">{{ $auditeursCount }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if($passages && $passages->count() > 0)

        {{-- ── COMPTEUR ──────────────────────────────────────────── --}}
        <div class="px-3 py-1.5 bg-purple-50 border-b border-purple-100 flex justify-between items-center flex-wrap gap-2">
            <h5 class="text-xs font-bold text-gray-800 flex items-center">
                <i class="fas fa-list-alt mr-1.5 text-[#b31c79] text-[10px]"></i>
                Résultats des tests
                <span class="ml-2 px-1.5 py-0.5 bg-[#b31c79] text-white text-[8px] font-bold rounded-full">
                    {{ $passages->count() }} passage{{ $passages->count() > 1 ? 's' : '' }}
                </span>
            </h5>

            {{-- Badges filtres actifs --}}
            <div class="flex flex-wrap gap-1">
                @if($period)
                    <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-purple-200">
                        <i class="fas fa-calendar text-[8px]"></i>
                        {{ ['week' => 'Semaine', 'month' => 'Mois', 'trimestre' => 'Trimestre'][$period] ?? $period }}
                    </span>
                @endif
                @if($decCo !== null && $decCo !== '')
                    @php
                        $decLabels = ['0' => ['Aucune', 'bg-gray-100 text-gray-600'], '1' => ['Favorable', 'bg-green-100 text-green-600'], '2' => ['Défavorable', 'bg-red-100 text-red-600']];
                        $lbl = $decLabels[(string) $decCo] ?? ['Inconnu', 'bg-gray-100 text-gray-600'];
                    @endphp
                    <span class="inline-flex items-center gap-1 {{ $lbl[1] }} text-[10px] font-semibold px-2 py-0.5 rounded-full border">
                        <i class="fas fa-gavel text-[8px]"></i> {{ $lbl[0] }}
                    </span>
                @endif
            </div>
        </div>

        {{-- ── TABLEAU DES RÉSULTATS ─────────────────────────────── --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-[9px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-hashtag mr-1 text-[7px]"></i>Identifiants</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-user mr-1 text-[7px]"></i>Nom</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-user mr-1 text-[7px]"></i>Prénoms</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-envelope mr-1 text-[7px]"></i>Email</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-clipboard-list mr-1 text-[7px]"></i>Test</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-calendar mr-1 text-[7px]"></i>Date</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-chart-bar mr-1 text-[7px]"></i>Score</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-info-circle mr-1 text-[7px]"></i>Statut</th>
                        <th class="px-2 py-2 text-left text-[8px] font-bold text-gray-700 uppercase"><i class="fas fa-balance-scale mr-1 text-[7px]"></i>Décision</th>
                        <th class="px-2 py-2 text-right text-[8px] font-bold text-gray-700 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($passages as $passage)
                    <tr class="hover:bg-gray-50 transition-colors">

                        {{-- Matricule --}}
                        <td class="px-2 py-1.5 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-[#b31c79] to-purple-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-id-card text-white text-[6px]"></i>
                                </div>
                                <div class="ml-1.5 text-[9px] font-bold text-gray-900">
                                    {{ $passage->auditeur->Matricule ?? 'N/A' }}
                                </div>
                            </div>
                        </td>

                        {{-- Nom & Prénoms --}}
                        <td class="px-2 py-1.5 whitespace-nowrap text-[9px] font-bold text-gray-900">{{ $passage->auditeur->nom ?? 'N/A' }}</td>
                        <td class="px-2 py-1.5 whitespace-nowrap text-[9px] text-gray-700">{{ $passage->auditeur->prenoms ?? '' }}</td>
                        <td class="px-2 py-1.5 whitespace-nowrap text-[9px] text-gray-700 truncate max-w-[100px]" title="{{ $passage->auditeur->mail ?? '' }}">{{ $passage->auditeur->mail ?? 'N/A' }}</td>

                        {{-- Test --}}
                        <td class="px-2 py-1.5">
                            <span class="font-semibold text-gray-900 text-[9px]">{{ $passage->test->titre ?? 'N/A' }}</span>
                            @if($passage->test && $passage->test->filiere)
                                <div class="text-[7px] text-gray-500 mt-0.5">{{ $passage->test->filiere->nom }}</div>
                            @endif
                        </td>

                        {{-- Date --}}
                        <td class="px-2 py-1.5 whitespace-nowrap">
                            <div class="text-[9px] text-gray-900">{{ $passage->debut ? $passage->debut->format('d/m/Y') : 'N/A' }}</div>
                            <div class="text-[7px] text-gray-500">{{ $passage->debut ? $passage->debut->format('H:i') : '' }}</div>
                        </td>

                        {{-- Score --}}
                        <td class="px-2 py-1.5 whitespace-nowrap"
                            x-data="{
                                scoreFinal: {{ $passage->score_final }},
                                scoreMax:   {{ $passage->score_max }},
                                showScore:  {{ $passage->valide ? 'true' : 'false' }},
                                bonus:      {{ $passage->bonus ?? 0 }},
                                percentage() {
                                    return this.showScore && this.scoreMax > 0
                                        ? Math.round((this.scoreFinal / this.scoreMax) * 100) : 0;
                                }
                            }">
                            <div class="flex flex-col gap-0.5">
                                <div class="flex items-center gap-1">
                                    <span class="text-[9px] font-bold text-gray-900"
                                          x-text="showScore ? scoreFinal.toFixed(1) : 'Non définie'"></span>
                                    <span class="text-[7px] text-gray-500" x-show="showScore">/ <span x-text="scoreMax.toFixed(1)"></span></span>
                                </div>
                                <div class="flex items-center gap-1" x-show="percentage() > 0">
                                    <span class="px-1 py-0.5 text-[6px] font-bold rounded-full"
                                          :class="percentage() >= 70 ? 'bg-green-100 text-green-700' : (percentage() >= 40 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')"
                                          x-text="percentage() + '%'">
                                    </span>
                                    <span class="px-1 py-0.5 bg-blue-100 text-blue-700 text-[6px] font-bold rounded-full"
                                          x-show="bonus > 0" x-text="'+' + bonus.toFixed(1)">
                                    </span>
                                </div>
                            </div>
                        </td>

                        {{-- Statut --}}
                        <td class="px-2 py-1.5 whitespace-nowrap">
                            @if($passage->statut === 'termine')
                                <span class="px-1.5 py-0.5 text-[7px] font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                    <i class="fas fa-check-circle mr-0.5 text-[5px]"></i>Terminé
                                </span>
                            @else
                                <span class="px-1.5 py-0.5 text-[7px] font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                    <i class="fas fa-clock mr-0.5 text-[5px]"></i>{{ ucfirst($passage->statut) }}
                                </span>
                            @endif
                        </td>

                        {{-- Décision (Dec_co) --}}
                        <td class="px-2 py-1.5 whitespace-nowrap"
                            x-data="{
                                decision: '{{ optional($passage->auditeur->admission)->Dec_co ?? 0 }}',
                                loading: false
                            }">
                            <div class="flex items-center gap-1">
                                <select x-model="decision"
                                        id="decision-{{ $passage->id }}"
                                        :disabled="loading"
                                        class="border rounded px-1.5 py-1 text-[7px] font-semibold focus:outline-none focus:border-[#b31c79] min-w-[90px]
                                            @php
                                                $dc = optional($passage->auditeur->admission)->Dec_co ?? 0;
                                                echo $dc == 1 ? 'bg-green-50 text-green-700 border-green-200'
                                                    : ($dc == 2 ? 'bg-red-50 text-red-700 border-red-200'
                                                    : 'bg-gray-50 text-gray-700 border-gray-200');
                                            @endphp">
                                    <option value="0">Aucun</option>
                                    <option value="1">✓ Favorable</option>
                                    <option value="2">✗ Défavorable</option>
                                </select>

                                <button @click="loading = true; updateDecision({{ $passage->id }}, decision, $el)"
                                        :disabled="loading"
                                        class="px-2 py-1 bg-[#b31c79] hover:bg-[#9c1863] text-white text-[7px] font-semibold rounded transition-all shadow-sm disabled:opacity-50 flex items-center gap-0.5">
                                    <i class="fas" :class="loading ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                                    <span x-text="loading ? '' : 'Valider'"></span>
                                </button>
                            </div>
                        </td>

                        {{-- Actions --}}
                        <td class="px-2 py-1.5 text-right whitespace-nowrap">
                            <button @click="$dispatch('open-test-modal', { id: {{ $passage->id }} })"
                                    class="px-2 py-1 bg-[#b31c79] hover:bg-[#9c1863] text-white text-[7px] font-semibold rounded transition-all shadow-sm">
                                <i class="fas fa-eye mr-0.5 text-[6px]"></i>Détails
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ── MODAL DOSSIER AUDITEUR ───────────────────────────── --}}
        <div x-show="showModal"
             x-transition.opacity
             @keydown.escape.window="closeModal()"
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;">
            <div class="fixed inset-0 bg-black bg-opacity-75" @click="closeModal()"></div>
            <div class="flex min-h-full items-center justify-center p-2">
                <div x-show="showModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="relative bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-y-auto">

                    <div class="max-w-5xl mx-auto p-3 space-y-3">
                        <div class="flex justify-between items-center border-b pb-2">
                            <h2 class="text-base font-bold text-gray-800 flex items-center">
                                <i class="fas fa-user-circle mr-1 text-[#b31c79] text-sm"></i>
                                Dossier de
                                <span x-text="selectedAuditeur?.nom + ' ' + (selectedAuditeur?.prenoms || '')" class="ml-1 text-[#b31c79]"></span>
                                <span class="ml-2 px-1.5 py-0.5 bg-gray-200 text-gray-700 text-[8px] font-bold rounded-full" x-text="selectedAuditeur?.Matricule"></span>
                            </h2>
                            <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                        </div>

                        {{-- État Civil --}}
                        <div class="bg-white rounded-lg shadow-sm border-l-2 border-blue-500">
                            <div class="px-3 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                                <h3 class="text-sm font-bold text-gray-800 flex items-center">
                                    <i class="fas fa-id-card mr-1 text-blue-600 text-xs"></i>État Civil
                                </h3>
                            </div>
                            <div class="p-3">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                    <div class="col-span-1 flex justify-center">
                                        <div class="text-center">
                                            <img :src="selectedAuditeur?.photo ? `/storage/${selectedAuditeur.photo}` : '/assets/upload/img/defaut.jpg'"
                                                 alt="Photo"
                                                 class="w-24 h-28 object-cover rounded shadow border-2 border-blue-200 cursor-pointer"
                                                 @click="showImageModal(selectedAuditeur?.photo ? `/storage/${selectedAuditeur.photo}` : '/assets/upload/img/defaut.jpg', 'Photo - ' + selectedAuditeur?.Matricule)">
                                            <p class="text-[8px] text-gray-500 mt-1">Cliquer pour agrandir</p>
                                        </div>
                                    </div>
                                    <div class="col-span-3 grid grid-cols-2 md:grid-cols-3 gap-2">
                                        <div class="bg-gray-50 p-2 rounded"><label class="text-[7px] font-semibold text-gray-600 uppercase">Nom</label><p class="text-[9px] font-bold" x-text="selectedAuditeur?.nom || 'N/A'"></p></div>
                                        <div class="bg-gray-50 p-2 rounded"><label class="text-[7px] font-semibold text-gray-600 uppercase">Prénoms</label><p class="text-[9px] font-bold" x-text="selectedAuditeur?.prenoms || 'N/A'"></p></div>
                                        <div class="bg-gray-50 p-2 rounded"><label class="text-[7px] font-semibold text-gray-600 uppercase">Nationalité</label><p class="text-[8px] font-bold" x-text="selectedAuditeur?.nationalite || 'N/A'"></p></div>
                                        <div class="bg-gray-50 p-2 rounded"><label class="text-[7px] font-semibold text-gray-600 uppercase">Email</label><p class="text-[7px] font-bold truncate" x-text="selectedAuditeur?.mail || 'N/A'"></p></div>
                                        <div class="bg-gray-50 p-2 rounded"><label class="text-[7px] font-semibold text-gray-600 uppercase">Téléphone</label><p class="text-[7px] font-bold" x-text="(selectedAuditeur?.indicatif_pays || '') + ' ' + (selectedAuditeur?.contact_tel || 'N/A')"></p></div>
                                        <div class="bg-gray-50 p-2 rounded"><label class="text-[7px] font-semibold text-gray-600 uppercase">Centre</label><p class="text-[8px] font-bold" x-text="selectedAuditeur?.centre || 'N/A'"></p></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t flex justify-end">
                            <button @click="closeModal()" class="px-4 py-1.5 bg-gray-700 hover:bg-gray-800 text-white rounded text-xs font-semibold">
                                <i class="fas fa-times mr-1"></i>Fermer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── MODAL IMAGE ───────────────────────────────────────── --}}
        <div x-show="showImage"
             x-transition.opacity
             @click.self="showImage = false"
             class="fixed inset-0 bg-black bg-opacity-80 z-[60] flex items-center justify-center p-2"
             style="display: none;">
            <div class="bg-white p-3 rounded-lg shadow-lg max-w-3xl w-full relative">
                <button @click="showImage = false" class="absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center font-bold text-sm">&times;</button>
                <h2 class="text-sm font-bold mb-2 text-center text-gray-800" x-text="imageTitle"></h2>
                <img :src="imageSrc" alt="Document" class="w-full h-auto rounded border max-h-[60vh] object-contain">
            </div>
        </div>

        {{-- ── MODALS DÉTAILS TEST (un par passage) ─────────────── --}}
        @foreach($passages as $passage)
        <div x-data="{ testModalOpen: false }"
             @open-test-modal.window="testModalOpen = ($event.detail.id === {{ $passage->id }})"
             @keydown.escape.window="testModalOpen = false"
             x-show="testModalOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto">

            <div x-show="testModalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900 bg-opacity-75"
                 @click="testModalOpen = false"></div>

            <div class="flex min-h-full items-center justify-center p-2">
                <div x-show="testModalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="relative bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-y-auto">

                    {{-- Header --}}
                    <div class="sticky top-0 z-10 bg-gradient-to-r from-gray-50 to-white px-4 py-2 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-gray-900 flex items-center">
                                <i class="fas fa-chart-bar mr-2 text-[#b31c79] text-sm"></i>
                                Analyse • {{ $passage->auditeur->nom ?? 'N/A' }} {{ $passage->auditeur->prenoms ?? '' }}
                                <span class="ml-2 px-2 py-0.5 bg-[#b31c79] text-white text-[8px] font-bold rounded-full">
                                    {{ $passage->test->titre ?? 'N/A' }}
                                </span>
                            </h3>
                            <button @click="testModalOpen = false" class="text-gray-400 hover:text-gray-600 p-1 hover:bg-gray-100 rounded">
                                <i class="fas fa-times text-sm"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="px-4 py-4">
                        {{-- Performance Summary --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                                <h6 class="text-blue-700 font-semibold mb-2 text-xs uppercase">Performance globale</h6>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900" id="score-display-{{ $passage->id }}">
                                            {{ number_format($passage->score_total, 1) }}
                                        </h2>
                                        <small class="text-gray-600 text-[8px]">
                                            Score total
                                            @if(($passage->bonus ?? 0) > 0)
                                                <span class="text-blue-600 font-semibold">(+{{ number_format($passage->bonus, 1) }} bonus)</span>
                                            @endif
                                        </small>
                                    </div>
                                    <div class="text-3xl text-blue-500 opacity-30"><i class="fas fa-trophy"></i></div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border border-purple-200">
                                <h6 class="text-purple-700 font-semibold mb-2 text-xs uppercase">Informations</h6>
                                <div class="space-y-1">
                                    <div class="flex justify-between text-[8px]">
                                        <span class="text-purple-600">Test:</span>
                                        <span class="font-bold text-gray-900">{{ $passage->test->titre ?? 'N/A' }}</span>
                                    </div>
                                    <div class="flex justify-between text-[8px]">
                                        <span class="text-purple-600">Date:</span>
                                        <span class="font-bold text-gray-900">{{ $passage->debut ? $passage->debut->format('d/m/Y H:i') : 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Scores par catégorie --}}
                        <h6 class="mb-3 text-xs font-bold text-gray-800 flex items-center">
                            <i class="fas fa-layer-group mr-1 text-[#b31c79] text-[10px]"></i>Scores par catégorie
                        </h6>
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3 mb-4">
                            @forelse($passage->scoresCategories as $scoreCategorie)
                            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3">
                                <div class="flex justify-between items-start mb-2">
                                    <h6 class="font-semibold text-gray-900 text-[9px]">{{ $scoreCategorie->categorie->nom ?? 'N/A' }}</h6>
                                    <span class="px-2 py-0.5 bg-[#b31c79] text-white text-[7px] font-bold rounded-full">
                                        {{ number_format($scoreCategorie->score_obtenu, 1) }}
                                    </span>
                                </div>
                                @php
                                    $pct = $scoreCategorie->score_max > 0
                                        ? ($scoreCategorie->score_obtenu / $scoreCategorie->score_max) * 100 : 0;
                                @endphp
                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-2">
                                    <div class="h-1.5 rounded-full {{ $pct > 70 ? 'bg-green-500' : ($pct > 40 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                                <div class="flex justify-between text-[7px]">
                                    <span class="text-gray-500">Score</span>
                                    <span class="font-semibold text-gray-900">
                                        {{ number_format($scoreCategorie->score_obtenu, 1) }} / {{ number_format($scoreCategorie->score_max, 1) }}
                                    </span>
                                </div>
                            </div>
                            @empty
                            <div class="col-span-full text-center py-4 text-gray-500 text-[8px]">
                                <i class="fas fa-chart-pie text-2xl mb-2 opacity-50"></i>
                                <p>Aucune catégorie disponible</p>
                            </div>
                            @endforelse
                        </div>

                        {{-- Réponses détaillées --}}
                        <h6 class="mb-3 text-xs font-bold text-gray-800 flex items-center">
                            <i class="fas fa-list-check mr-1 text-[#b31c79] text-[10px]"></i>Réponses détaillées
                        </h6>
                        <div class="space-y-2">
                            @forelse($passage->reponses->groupBy('question.categorie_id') as $categorieId => $reponses)
                            <div x-data="{ expanded: false }" class="border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                <button @click="expanded = !expanded" type="button"
                                        class="w-full px-3 py-2 flex items-center justify-between bg-white hover:bg-gray-50 transition-colors">
                                    <span class="flex items-center space-x-2 flex-grow text-left">
                                        <i class="fas fa-folder-open text-[#b31c79] text-[10px]"></i>
                                        <span class="font-semibold text-gray-900 text-[8px]">{{ $reponses->first()->question->categorie->nom ?? 'Catégorie' }}</span>
                                        <span class="px-1.5 py-0.5 bg-[#b31c79] text-white text-[6px] font-bold rounded-full">{{ $reponses->count() }}</span>
                                    </span>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-200 text-[8px]" :class="{ 'rotate-180': expanded }"></i>
                                </button>
                                <div x-show="expanded" x-collapse class="bg-gray-50 p-3">
                                    <div class="space-y-2">
                                        @foreach($reponses as $reponse)
                                        <div class="border {{ $reponse->score_obtenu > 0 ? 'border-green-400' : 'border-red-400' }} rounded-lg overflow-hidden bg-white">
                                            <div class="{{ $reponse->score_obtenu > 0 ? 'bg-green-50' : 'bg-red-50' }} px-3 py-2">
                                                <div class="flex justify-between items-start">
                                                    <div class="flex-grow">
                                                        <div class="flex items-start gap-2">
                                                            <span class="flex-shrink-0 w-5 h-5 rounded-full flex items-center justify-center font-bold text-[6px] {{ $reponse->score_obtenu > 0 ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                                                {{ $loop->iteration }}
                                                            </span>
                                                            <h6 class="font-semibold text-gray-900 text-[7px] flex-grow">{{ $reponse->question->libelle ?? 'N/A' }}</h6>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="px-3 py-2">
                                                @if($reponse->reponse)
                                                    <div class="p-2 rounded {{ $reponse->reponse->est_correcte ? 'bg-green-100 border border-green-200' : 'bg-red-100 border border-red-200' }}">
                                                        <i class="fas fa-{{ $reponse->reponse->est_correcte ? 'check' : 'times' }}-circle text-[8px] {{ $reponse->reponse->est_correcte ? 'text-green-600' : 'text-red-600' }}"></i>
                                                        <span class="font-semibold text-[6px] {{ $reponse->reponse->est_correcte ? 'text-green-900' : 'text-red-900' }}">{{ $reponse->reponse->libelle }}</span>
                                                    </div>
                                                @else
                                                    <div class="p-2 rounded bg-yellow-100 border border-yellow-200">
                                                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-1 text-[6px]"></i>
                                                        <span class="italic text-yellow-900 text-[6px]">{{ $reponse->reponse_texte ?? 'Aucune réponse' }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-3 text-gray-500 text-[8px]">
                                <i class="fas fa-question-circle text-xl mb-1 opacity-50"></i>
                                <p>Aucune réponse disponible</p>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="sticky bottom-0 bg-white border-t border-gray-200 px-4 py-2 flex justify-between items-center gap-2">
                        <div x-data="{
                            editMode: false,
                            scoreBase: {{ $passage->score_total - ($passage->bonus ?? 0) }},
                            bonus: parseFloat({{ $passage->bonus ?? 0 }}),
                            scoreMax: {{ $passage->score_max }},
                            saving: false,
                            valide: {{ $passage->valide ? 'true' : 'false' }},
                            validating: false,
                            get maxBonus() { return Math.max(0, this.scoreMax - this.scoreBase); },
                            get scoreTotal() { return this.scoreBase + this.bonus; },
                            async basculerValidation() {
                                this.validating = true;
                                const newVal = !this.valide;
                                try {
                                    const r = await fetch('{{ route('passages.valider', $passage->id) }}', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                        body: JSON.stringify({ valide: newVal })
                                    });
                                    const data = await r.json();
                                    if (r.ok && data.success) { this.valide = newVal; this.editMode = false; }
                                    else alert('✗ ' + (data.message || 'Erreur'));
                                } catch { alert('✗ Erreur de connexion'); }
                                finally { this.validating = false; }
                            },
                            async updateBonus() {
                                if (this.bonus < 0 || this.bonus > this.maxBonus) { alert('Le bonus doit être entre 0 et ' + this.maxBonus.toFixed(1)); return; }
                                this.saving = true;
                                try {
                                    const r = await fetch('{{ route('passages.update-score', $passage->id) }}', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                        body: JSON.stringify({ bonus: this.bonus })
                                    });
                                    const data = await r.json();
                                    if (r.ok && data.success) {
                                        const el = document.querySelector('#score-display-{{ $passage->id }}');
                                        if (el) el.textContent = this.scoreTotal.toFixed(1);
                                        this.editMode = false;
                                    } else alert('✗ ' + (data.message || 'Erreur'));
                                } catch { alert('✗ Erreur de connexion'); }
                                finally { this.saving = false; }
                            }
                        }" class="flex items-center gap-2">
                            <template x-if="!editMode">
                                <button @click="editMode = true" type="button"
                                        :class="valide ? 'bg-gray-400 hover:bg-gray-500' : 'bg-blue-600 hover:bg-blue-700'"
                                        class="px-3 py-1.5 rounded text-[8px] font-semibold flex items-center gap-1 text-white">
                                    <i class="fas fa-plus text-[7px]"></i>Bonus
                                </button>
                            </template>
                            <template x-if="editMode">
                                <div class="flex items-center gap-2">
                                    <input type="number" x-model.number="bonus" step="0.1" :max="maxBonus" min="0"
                                           class="w-16 px-1.5 py-1 border border-gray-300 rounded text-[8px]"
                                           @keydown.enter="updateBonus()"/>
                                    <button @click="updateBonus()" :disabled="saving" class="px-2 py-1 bg-green-600 text-white rounded text-[7px]">
                                        <i class="fas" :class="saving ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                                    </button>
                                    <button @click="editMode = false; bonus = parseFloat({{ $passage->bonus ?? 0 }})"
                                            class="px-2 py-1 bg-gray-300 text-gray-700 rounded text-[7px]">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </template>
                            <button @click="basculerValidation()" :disabled="validating"
                                    :class="valide ? 'bg-orange-500 hover:bg-orange-600' : 'bg-indigo-600 hover:bg-indigo-700'"
                                    class="px-3 py-1.5 rounded text-[8px] font-semibold text-white">
                                <i class="fas" :class="validating ? 'fa-spinner fa-spin' : (valide ? 'fa-times-circle' : 'fa-check-double')"></i>
                                <span x-text="valide ? 'Invalider' : 'Valider'"></span>
                            </button>
                        </div>
                        <div class="flex gap-2">
                            <button @click="testModalOpen = false" class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded text-[8px] font-semibold">
                                <i class="fas fa-times mr-1 text-[6px]"></i>Fermer
                            </button>
                            <button onclick="window.print()" class="px-3 py-1.5 bg-[#b31c79] hover:bg-[#9c1863] text-white rounded text-[8px] font-semibold">
                                <i class="fas fa-print mr-1 text-[6px]"></i>Imprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        @elseif(request('classe_id'))
        <div class="px-4 py-6 text-center bg-white">
            <div class="max-w-md mx-auto">
                <i class="fas fa-chart-line text-gray-300 text-5xl mb-3"></i>
                <h4 class="text-base font-bold text-gray-700 mb-2">Aucun résultat trouvé</h4>
                <p class="text-[9px] text-gray-500 mb-3">Aucun test n'a été passé selon les critères sélectionnés.</p>
                <a href="{{ route('see_test') }}?classe_id={{ $classeId }}"
                   class="inline-flex items-center px-4 py-2 bg-[#b31c79] hover:bg-[#9c1863] text-white text-[9px] font-bold rounded-lg">
                    <i class="fas fa-redo mr-1 text-[8px]"></i>Réinitialiser les filtres
                </a>
            </div>
        </div>

        @else
        <div class="px-4 py-6 text-center bg-gradient-to-br from-purple-50 to-pink-50">
            <div class="max-w-md mx-auto">
                <i class="fas fa-graduation-cap text-[#b31c79] opacity-30 text-5xl mb-3"></i>
                <h4 class="text-base font-bold text-gray-800 mb-2">Sélectionnez une Promotion</h4>
                <p class="text-[9px] text-gray-600">Choisissez une classe dans le filtre ci-dessus pour visualiser les tests passés.</p>
            </div>
        </div>
        @endif

    </div>{{-- fin carte principale --}}
</div>

@push('styles')
<style>
[x-cloak] { display: none !important; }
.overflow-y-auto { scrollbar-width: thin; scrollbar-color: #b31c79 #f3f4f6; }
.overflow-y-auto::-webkit-scrollbar { width: 6px; }
.overflow-y-auto::-webkit-scrollbar-track { background: #f3f4f6; border-radius: 3px; }
.overflow-y-auto::-webkit-scrollbar-thumb { background: #b31c79; border-radius: 3px; }
.rotate-180 { transform: rotate(180deg); }
.rotate-90  { transform: rotate(90deg);  }
.notification-toast { box-shadow: 0 2px 4px rgba(0,0,0,.1); z-index: 9999; }
tbody tr { transition: all .1s ease; }
</style>
@endpush

@endsection
