@extends('auditeur.layouts.app')

@section('title', 'Mon Échéancier')

@section('content')

<div class="min-h-screen bg-gray-50">

    {{-- EN-TÊTE --}}
    <div class="bg-[#f24c21] shadow-lg">
        <div class="px-6 py-8">
            <div class="flex items-center justify-center gap-6">
                <img src="{{ asset('assets/upload/img/logo-1.jpeg') }}"
                     class="w-14 h-14 md:w-16 md:h-16 rounded-lg shadow-md bg-white p-2">
                <h1 class="text-2xl md:text-4xl font-bold text-white text-center">
                    Mon Échéancier de Paiement
                </h1>
                <img src="{{ asset('assets/upload/img/logo-1.jpeg') }}"
                     class="w-14 h-14 md:w-16 md:h-16 rounded-lg shadow-md bg-white p-2">
            </div>
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8 space-y-6">

        @if(!$echeancier)
            {{-- PAS D'ÉCHÉANCIER --}}
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-calendar-times text-4xl text-[#f24c21]"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Aucun échéancier disponible</h2>
                    <p class="text-gray-600 mb-6">Votre échéancier de paiement n'a pas encore été créé par l'administration.</p>
                    <a href="{{ route('auditeur.dashboard') }}" class="px-6 py-3 bg-[#f24c21] text-white rounded-lg hover:bg-black transition-all">
                        <i class="fas fa-arrow-left mr-2"></i>Retour au Dashboard
                    </a>
                </div>
            </div>
        @else
            {{-- STATISTIQUES GLOBALES --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border-2 border-gray-200 rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-xs uppercase font-bold mb-1">Montant Total</p>
                            <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['montant_total'], 0, ',', ' ') }} FCFA</h3>
                        </div>
                        <div class="bg-gray-100 rounded-full p-3">
                            <i class="fas fa-coins text-2xl text-gray-600"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-black rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-300 text-xs uppercase font-bold mb-1">Total Payé</p>
                            <h3 class="text-2xl font-bold">{{ number_format($stats['total_paye'], 0, ',', ' ') }} FCFA</h3>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <i class="fas fa-check-circle text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-[#f24c21] rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-xs uppercase font-bold mb-1">Reste à Payer</p>
                            <h3 class="text-2xl font-bold">{{ number_format($stats['reste_a_payer'], 0, ',', ' ') }} FCFA</h3>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <i class="fas fa-exclamation-triangle text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white border-2 border-[#f24c21] rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[#f24c21] text-xs uppercase font-bold mb-1">Statut</p>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $statutPaiement }}</h3>
                        </div>
                        <div class="bg-[#f24c21]/10 rounded-full p-3">
                            <i class="fas {{ $statutPaiement == 'À jour' ? 'fa-thumbs-up' : 'fa-clock' }} text-2xl text-[#f24c21]"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- INFORMATIONS ÉCHÉANCIER --}}
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-[#f24c21] mr-3"></i>
                    Informations de l'échéancier
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-[#f24c21] font-semibold uppercase mb-1">Date de début</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $echeancier->date_debut ? \Carbon\Carbon::parse($echeancier->date_debut)->format('d/m/Y') : 'Non définie' }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-[#f24c21] font-semibold uppercase mb-1">Date de fin</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $echeancier->date_fin ? \Carbon\Carbon::parse($echeancier->date_fin)->format('d/m/Y') : 'Non définie' }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-[#f24c21] font-semibold uppercase mb-1">Nombre d'échéances</p>
                        <p class="text-lg font-bold text-gray-800">{{ $stats['nombre_echeances'] }}</p>
                    </div>
                </div>
            </div>

            {{-- PROGRESSION --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-line text-blue-600 mr-3"></i>
                    Progression du paiement
                </h2>
                @php
                    $pourcentagePaye = $stats['montant_total'] > 0 ? ($stats['total_paye'] / $stats['montant_total']) * 100 : 0;
                @endphp
                <div class="mb-4">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>{{ number_format($pourcentagePaye, 1) }}% payé</span>
                        <span>{{ number_format($stats['total_paye'], 0, ',', ' ') }} / {{ number_format($stats['montant_total'], 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                        <div class="bg-[#f24c21] h-4 rounded-full transition-all duration-500"
                             style="width: {{ $pourcentagePaye }}%"></div>
                    </div>
                </div>
            </div>

            {{-- LISTE DES ÉCHÉANCES --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="bg-[#f24c21] px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-calendar-alt"></i>
                        Détail des échéances
                    </h2>
                </div>

                <div class="p-6">
                    @if($echeances->count() > 0)
                        <div class="space-y-4">
                            @foreach($echeances as $index => $echeance)
                                @php
                                    $isPast = \Carbon\Carbon::parse($echeance->date_echeance)->isPast();
                                    $isToday = \Carbon\Carbon::parse($echeance->date_echeance)->isToday();

                                    // Statut: 1 = en attente, 2 = payée, 3 = en retard, 4 = partiel
                                    $statutClass = 'bg-gray-100 text-gray-800 border-gray-300';
                                    $statutIcon = 'fa-clock';
                                    $statutText = 'En attente';

                                    if ($echeance->statut == 2) {
                                        $statutClass = 'bg-green-100 text-green-800 border-green-300';
                                        $statutIcon = 'fa-check-circle';
                                        $statutText = 'Payée';
                                    } elseif ($echeance->statut == 3) {
                                        $statutClass = 'bg-red-100 text-red-800 border-red-300';
                                        $statutIcon = 'fa-exclamation-triangle';
                                        $statutText = 'En retard';
                                    } elseif ($echeance->statut == 4) {
                                        $statutClass = 'bg-orange-100 text-orange-800 border-orange-300';
                                        $statutIcon = 'fa-hourglass-half';
                                        $statutText = 'Partiel';
                                    }
                                @endphp

                                <div class="border-2 {{ $echeance->statut == 2 ? 'border-green-200' : ($echeance->statut == 3 ? 'border-red-200' : 'border-gray-200') }} rounded-xl p-5 hover:shadow-md transition-all">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-black flex items-center justify-center text-white font-bold text-lg shrink-0">
                                                {{ $index + 1 }}
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-gray-800 text-lg">Échéance #{{ $index + 1 }}</h3>
                                                <p class="text-sm text-gray-600 flex items-center gap-2 mt-1">
                                                    <i class="fas fa-calendar text-blue-600"></i>
                                                    <span class="font-semibold">
                                                        {{ \Carbon\Carbon::parse($echeance->date_echeance)->format('d/m/Y') }}
                                                    </span>
                                                    @if($isToday)
                                                        <span class="ml-2 px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full font-bold">AUJOURD'HUI</span>
                                                    @elseif($isPast && $echeance->statut != 2)
                                                        <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full font-bold">ÉCHUE</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <div class="text-right">
                                                <p class="text-2xl font-bold text-gray-900">
                                                    {{ number_format($echeance->montant_attendu, 0, ',', ' ') }} <span class="text-base text-gray-600">FCFA</span>
                                                </p>
                                            </div>

                                            <span class="px-4 py-2 rounded-lg text-sm font-bold border-2 {{ $statutClass }} flex items-center gap-2 whitespace-nowrap">
                                                <i class="fas {{ $statutIcon }}"></i>
                                                {{ $statutText }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-600 text-lg">Aucune échéance définie pour le moment</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- BOUTONS D'ACTION --}}
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('auditeur.versement') }}"
                   class="inline-flex items-center justify-center gap-3 bg-black hover:bg-gray-800 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200">
                    <i class="fas fa-money-bill-wave text-xl"></i>
                    <span>Effectuer un Versement</span>
                </a>

                <a href="{{ route('auditeur.situation') }}"
                   class="inline-flex items-center justify-center gap-3 bg-[#f24c21] hover:bg-black text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200">
                    <i class="fas fa-chart-bar text-xl"></i>
                    <span>Voir Ma Situation</span>
                </a>
            </div>
        @endif

    </div>
</div>

@endsection
