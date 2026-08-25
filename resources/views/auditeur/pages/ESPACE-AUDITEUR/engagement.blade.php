@extends('auditeur.layouts.app')

@section('title', 'Engagement')

@section('content')

<div class="min-h-screen bg-gray-50">

    {{-- EN-TÊTE AVEC GRADIENT --}}
      <div class="bg-[#f24c21] shadow-md p-4">
    @php
    $user = session('auditeur');
    
    if (!$user) {
        $ecoleNom = 'CITECH';
        $ecoleLogo = asset('assets/upload/img/logo-1.jpeg');
    } else {
        $auditeur = \App\Models\Auditeur::with([
            'classes.filiere.ecole'
        ])->find($user->id_auditeur ?? $user->id);
        
        $ecoleNom = 'CITECH';
        $ecoleLogo = asset('assets/upload/img/logo-1.jpeg');
        
        if ($auditeur && $auditeur->classes && $auditeur->classes->isNotEmpty()) {
            $classe = $auditeur->classes->first();
            
            if ($classe->filiere && $classe->filiere->ecole) {
                $ecole = $classe->filiere->ecole;
                $ecoleNom = $ecole->nom ?? 'CITECH';
                
                $image = \App\Models\Image::whereRaw('UPPER(related_type) = ?', ['ECOLE'])
                    ->where('related_id', $ecole->id)
                    ->first();
                
                if ($image && $image->path) {
                    $ecoleLogo = asset($image->path);
                }
            }
        }
    }
@endphp

<div class="  p-4">
    <div class="flex items-center justify-center space-x-4 md:space-x-6">
        <!-- Logo gauche -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
        
        <!-- Titre -->
        <h1 class="text-lg md:text-2xl font-bold text-white text-center">
            Engagement de Paiement
        </h1>
        
        <!-- Logo droit -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
    </div>
</div>
</div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- MESSAGES DE SUCCÈS ET D'ERREUR --}}
        @if(session('success'))
        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-xl"></i>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md">
            <div class="flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-xl"></i>
                <p class="font-semibold">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        {{-- STATUT GLOBAL --}}
        @if(isset($statutGlobal))
        <div class="mb-6">
            @if($statutGlobal === 'complet')
            <div class="bg-white border-l-4 border-green-600 rounded-lg p-5 shadow-md">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    <div>
                        <h3 class="text-xl font-bold text-green-800">Statut : Complet</h3>
                        <p class="text-green-700">Félicitations ! Vous avez entièrement soldé votre échéancier.</p>
                    </div>
                </div>
            </div>
            @elseif($statutGlobal === 'à_jour')
            <div class="bg-white border-l-4 border-[#f24c21] rounded-lg p-5 shadow-md">
                <div class="flex items-center gap-3">
                    <i class="fas fa-clock text-[#f24c21] text-2xl"></i>
                    <div>
                        <h3 class="text-xl font-bold text-[#f24c21]">Statut : À jour</h3>
                        <p class="text-gray-700">Vous êtes à jour dans vos paiements. Montant payé : <strong>{{ number_format($totalMontantPaye, 0, ',', ' ') }} FCFA</strong></p>
                    </div>
                </div>
            </div>
            @elseif($statutGlobal === 'en_retard')
            <div class="bg-white border-l-4 border-red-600 rounded-lg p-5 shadow-md">
                <div class="flex items-center gap-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                    <div>
                        <h3 class="text-xl font-bold text-red-800">Statut : En retard</h3>
                        <p class="text-red-700">Vous avez <strong>{{ number_format($totalMontantEnRetard, 0, ',', ' ') }} FCFA</strong> en retard sur vos échéances échues.</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- SECTION PRINCIPALE --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- MODALITÉ --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-[#f24c21] border border-r border-t border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-info-circle text-[#f24c21] text-2xl"></i>
                        <div>
                            <p class="text-gray-700">Modalités: <strong class="text-[#f24c21]">Règlement en une fois</strong></p>
                        </div>
                    </div>
                </div>

                {{-- RÉSUMÉ FINANCIER --}}
                @if(isset($echeancier))
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-[#f24c21] border border-r border-t border-b border-gray-200">
                    <div class="flex items-center gap-3 mb-3">
                        <i class="fas fa-chart-line text-[#f24c21] text-2xl"></i>
                        <h3 class="text-xl font-bold text-[#f24c21]">Résumé Financier</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <p class="text-[#f24c21] text-sm font-medium mb-1">
                                <i class="fas fa-money-bill-wave mr-1"></i> Montant Total
                            </p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ number_format($totalMontantTotal, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4 border border-green-200">
                            <p class="text-green-600 text-sm font-medium mb-1">
                                <i class="fas fa-check-circle mr-1"></i> Montant Payé
                            </p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ number_format($totalMontantPaye, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4 border border-red-200">
                            <p class="text-red-600 text-sm font-medium mb-1">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Montant en Retard
                            </p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ number_format($totalMontantEnRetard, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-gray-700 text-sm">
                            <i class="fas fa-info-circle mr-1 text-[#f24c21]"></i>
                            Le montant en retard correspond uniquement aux échéances dont la date est dépassée et non encore payées.
                        </p>
                    </div>
                </div>
                @endif

                {{-- LISTE DES ÉCHÉANCES --}}
                @if(isset($echeancier) && $echeances && $echeances->count() > 0)
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-list-alt text-[#f24c21] text-2xl"></i>
                            <h3 class="text-2xl font-bold text-[#f24c21]">Détail des Échéances</h3>
                        </div>
                        <div class="px-4 py-2 bg-gray-100 text-[#f24c21] rounded-lg font-semibold border border-gray-200">
                            <i class="fas fa-calendar-check mr-2"></i>
                            {{ $echeances->count() }} échéance(s)
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full w-full bg-white rounded-lg overflow-hidden">
                            <thead>
                                <tr class="bg-gray-50 border-b-2 border-[#f24c21]">
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">#</th>
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">
                                        <i class="fas fa-calendar mr-2"></i>Date d'échéance
                                    </th>
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">
                                        <i class="fas fa-money-bill-wave mr-2"></i>Montant attendu
                                    </th>
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">
                                        <i class="fas fa-flag mr-2"></i>Statut Calculé
                                    </th>
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">
                                        <i class="fas fa-info-circle mr-2"></i>Informations
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $now = \Carbon\Carbon::now();
                                @endphp
                                @foreach($echeances as $index => $echeance)
                                @php
                                    $dateEcheance = \Carbon\Carbon::parse($echeance->date_echeance);
                                    $isEchue = $dateEcheance->lte($now);
                                    $joursRetard = $isEchue ? $now->diffInDays($dateEcheance) : 0;
                                @endphp
                                <tr class="border-b hover:bg-orange-50 transition">
                                    <td class="py-4 px-4 font-medium text-gray-700">{{ $index + 1 }}</td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center text-gray-700">
                                            <i class="fas fa-calendar-day text-[#db6344] mr-2"></i>
                                            <div>
                                                {{ $dateEcheance->format('d/m/Y') }}
                                                @if($isEchue)
                                                <div class="text-xs text-red-600 font-medium">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> Échue
                                                </div>
                                                @else
                                                <div class="text-xs text-green-600 font-medium">
                                                    <i class="fas fa-clock mr-1"></i> Dans {{ $now->diffInDays($dateEcheance, false) }} jours
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-gray-800">
                                        {{ number_format($echeance->montant_attendu, 0, ',', ' ') }} FCFA
                                    </td>
                                    <td class="py-4 px-4">
                                        @if(isset($echeance->statut_calcul))
                                            @if($echeance->statut_calcul == 'payée')
                                                <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                                                    <i class="fas fa-check-circle"></i> Payée
                                                </span>
                                            @elseif($echeance->statut_calcul == 'partiel')
                                                <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-orange-100 text-[#db6344] rounded-full text-sm font-medium">
                                                    <i class="fas fa-exclamation-circle"></i> Partiel
                                                </span>
                                            @elseif($echeance->statut_calcul == 'en_retard')
                                                <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-100 text-red-700 rounded-full text-sm font-medium">
                                                    <i class="fas fa-exclamation-triangle"></i> En retard
                                                </span>
                                            @elseif($echeance->statut_calcul == 'future')
                                                <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">
                                                    <i class="fas fa-clock"></i> Future
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">
                                                <i class="fas fa-question-circle"></i> Non calculé
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-sm text-gray-600">
                                        @if($isEchue && isset($echeance->statut_calcul) && $echeance->statut_calcul == 'en_retard')
                                            @if(isset($echeance->montant_retard) && $echeance->montant_retard > 0)
                                                <div class="text-red-600">
                                                    <i class="fas fa-times-circle mr-1"></i>
                                                    Retard de {{ $joursRetard }} jour(s)
                                                </div>
                                                <div class="text-red-700 font-medium mt-1">
                                                    Manque : {{ number_format($echeance->montant_retard, 0, ',', ' ') }} FCFA
                                                </div>
                                            @endif
                                        @elseif($isEchue && isset($echeance->statut_calcul) && $echeance->statut_calcul == 'partiel')
                                            @if(isset($echeance->montant_retard) && $echeance->montant_retard > 0)
                                                <div class="text-[#db6344]">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    Partiellement payée
                                                </div>
                                                <div class="text-[#c55638] font-medium mt-1">
                                                    Reste : {{ number_format($echeance->montant_retard, 0, ',', ' ') }} FCFA
                                                </div>
                                            @endif
                                        @elseif($isEchue)
                                            <div class="text-green-600">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Échéance réglée
                                            </div>
                                        @else
                                            <div class="text-gray-600">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Échéance future
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- LÉGENDE --}}
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-bold text-gray-700 mb-2"><i class="fas fa-key mr-2 text-[#f24c21]"></i>Légende des statuts</h4>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded text-xs">
                                    <i class="fas fa-check-circle"></i> Payée
                                </span>
                                <span class="text-gray-600 text-xs">Échéance entièrement payée</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-orange-100 text-[#db6344] rounded text-xs">
                                    <i class="fas fa-exclamation-circle"></i> Partiel
                                </span>
                                <span class="text-gray-600 text-xs">Partiellement payée</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 rounded text-xs">
                                    <i class="fas fa-exclamation-triangle"></i> En retard
                                </span>
                                <span class="text-gray-600 text-xs">Échue et non payée</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                    <i class="fas fa-clock"></i> Future
                                </span>
                                <span class="text-gray-600 text-xs">Date future</span>
                            </div>
                        </div>
                    </div>
                </div>
                @elseif(isset($echeancier) && $echeancier->montant_total)
                {{-- CARTE MONTANT TOTAL SANS ÉCHÉANCES --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-[#f24c21]">
                    <div class="flex items-center gap-3 mb-3">
                        <i class="fas fa-exclamation-circle text-[#db6344] text-2xl"></i>
                        <h3 class="text-xl font-bold text-[#db6344]">Montant Total à Régler</h3>
                    </div>
                    <div class="bg-orange-100 rounded-lg p-4">
                        <p class="text-3xl font-bold text-gray-800">
                            {{ number_format($echeancier->montant_total, 0, ',', ' ') }} FCFA
                        </p>
                        <p class="text-[#db6344] text-sm mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            La somme de vos échéances doit être <strong>EXACTEMENT</strong> égale à ce montant
                        </p>
                        <div class="mt-4 p-3 bg-white rounded-lg">
                            <p class="text-gray-600">
                                <i class="fas fa-lightbulb mr-2 text-[#db6344]"></i>
                                Pour le moment, vous n'avez pas encore défini d'échéances. Utilisez le formulaire ci-dessous pour proposer votre échéancier.
                            </p>
                        </div>
                    </div>
                </div>
                @else
                {{-- AUCUN ÉCHÉANCIER --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-200">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-info-circle text-[#db6344] text-2xl"></i>
                        <div>
                            <h3 class="text-xl font-bold text-gray-700">Aucun échéancier enregistré</h3>
                            <p class="text-gray-600 mt-2">Vous n'avez pas encore d'échéancier. Utilisez le formulaire ci-dessous pour proposer votre premier échéancier de paiement.</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- PROPOSITION NOUVEL ÉCHÉANCIER --}}
                @if(!isset($echeancier) || $echeancier->Engagement != 1)
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200" id="propositionSection">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="fas fa-plus-circle text-[#f24c21] text-2xl"></i>
                        <h3 class="text-xl font-bold text-[#f24c21]">
                            @if(isset($echeancier) && $echeances && $echeances->count() > 0)
                                Modifier l'échéancier
                            @else
                                Proposer un nouvel échéancier
                            @endif
                        </h3>
                    </div>
                    <p class="text-gray-600 mb-6">
                        @if(isset($echeancier) && $echeances && $echeances->count() > 0)
                            Pour modifier votre échéancier existant, utilisez le formulaire ci-dessous.
                        @else
                            Pour proposer un nouvel échéancier, utilisez le formulaire ci-dessous.
                        @endif
                    </p>

                    <form id="ajouterEcheanceForm" class="bg-gray-50 rounded-lg p-5 mb-6 border border-gray-200">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="date_echeance" class="block text-gray-700 font-medium mb-2">
                                    <i class="fas fa-calendar text-[#f24c21] mr-2"></i>Date d'échéance
                                </label>
                                <input type="date" name="date_echeance" id="date_echeance" required
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:border-[#f24c21] transition-all">
                            </div>
                            <div>
                                <label for="montant" class="block text-gray-700 font-medium mb-2">
                                    <i class="fas fa-money-bill text-[#f24c21] mr-2"></i>Montant (FCFA)
                                </label>
                                <input type="number" name="montant" id="montant" required placeholder="Ex: 200000"
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:border-[#f24c21] transition-all">
                            </div>
                        </div>
                        <button type="button" id="ajouterBtn"
                            class="w-full md:w-auto px-6 py-2.5 bg-[#f24c21] hover:bg-black text-white rounded-lg shadow-lg transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-plus-circle"></i> Ajouter l'échéance
                        </button>
                    </form>

                    {{-- VALIDATION DU MONTANT TOTAL --}}
                    @if(isset($echeancier) && $echeancier->montant_total)
                    <div id="validationMontant" class="bg-white rounded-lg border-2 p-5 mb-6">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Montant Total Requis</p>
                                <p class="text-2xl font-bold text-gray-800">
                                    <span id="montantTotal">{{ number_format($echeancier->montant_total, 0, ',', ' ') }}</span> FCFA
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Somme de vos Échéances</p>
                                <p class="text-2xl font-bold" id="sommeEcheancesDisplay">
                                    <span id="sommeEcheances">0</span> FCFA
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 p-4 rounded-lg bg-gray-50 border-2 border-gray-300" id="statutValidation">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-info-circle text-gray-500"></i>
                                <p class="text-gray-600">Ajoutez des échéances pour voir le statut de validation</p>
                            </div>
                        </div>

                        <div id="difference" class="mt-3 hidden">
                            <p class="text-sm font-medium"></p>
                        </div>
                    </div>
                    @endif

                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full w-full bg-white rounded-lg overflow-hidden">
                            <thead>
                                <tr class="bg-gray-50 border-b-2 border-[#f24c21]">
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">
                                        <i class="fas fa-calendar mr-2"></i>Date Limite
                                    </th>
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">
                                        <i class="fas fa-money-bill-wave mr-2"></i>Montant
                                    </th>
                                    <th class="py-3 px-4 text-left text-[#f24c21] font-semibold">
                                        <i class="fas fa-cog mr-2"></i>Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="nouvellesEcheances">
                                <tr>
                                    <td colspan="3" class="text-center text-gray-500 py-8">
                                        <i class="fas fa-inbox text-3xl mb-2 text-gray-400 block"></i>
                                        Aucune échéance ajoutée
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Bouton pour demander des facilités -->
                    <button id="showDiv" type="button"
                        class="w-full md:w-auto px-8 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg shadow-lg transition-all flex items-center justify-center gap-2 font-semibold">
                        <i class="fas fa-hand-holding-usd"></i>
                        @if(isset($echeancier) && $echeances && $echeances->count() > 0)
                            Mettre à jour les Facilités De Paiement
                        @else
                            Demander Des Facilités De Paiement
                        @endif
                    </button>

                    <!-- AVERTISSEMENT ET VALIDATION -->
                    <div id="facilitePaiement" class="hidden transition-all duration-500 mt-8">
                        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-[#f24c21] border border-r border-t border-b border-gray-200">
                            <div class="flex items-center gap-3 mb-6">
                                <i class="fas fa-exclamation-triangle text-[#f24c21] text-3xl"></i>
                                <h2 class="text-2xl md:text-3xl font-bold text-[#f24c21]">AVERTISSEMENT</h2>
                            </div>

                            <form action="{{ route('auditeur.engagement.valider') }}" method="POST" class="space-y-5" id="formValidation">
                                @csrf

                                @if(isset($echeancier) && $echeancier->id)
                                    <input type="hidden" name="echeancier_id" value="{{ $echeancier->id }}">
                                @endif

                                <div class="bg-gray-50 rounded-lg p-5 border-l-4 border-[#f24c21]">
                                    <p class="text-gray-800 leading-relaxed">
                                        <strong class="text-[#f24c21]">A-</strong> L'octroi de facilités de paiement est sous la seule initiative et
                                        responsabilité de Monsieur Brissaud (CAF). N'est considéré comme définitivement admis que
                                        l'auditeur ayant soldé la totalité de ses frais de scolarité.
                                        Vous êtes redevable de la totalité des frais de scolarité même en cas d'abandon pendant la scolarité.
                                    </p>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-5 border-l-4 border-[#f24c21]">
                                    <p class="text-gray-800 font-semibold mb-3">
                                        <strong class="text-[#f24c21]">B-</strong> Conseils pour établir votre demande :
                                    </p>
                                    <ul class="text-gray-700 space-y-2 ml-6">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-check-circle text-[#f24c21] mt-1"></i>
                                            <span>Avoir réglé l'acompte de 200 000 FCFA</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-check-circle text-[#f24c21] mt-1"></i>
                                            <span>Les montants des échéances correspondant à votre capacité réelle</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-check-circle text-[#f24c21] mt-1"></i>
                                            <span>Régularité minimum mensuelle</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="bg-white rounded-lg p-5 border-l-4 border-red-500">
                                    <p class="text-gray-800 leading-relaxed">
                                        <strong class="text-red-700">C-</strong> Le non-respect d'une échéance entraîne votre suspension de la formation,
                                        le non-respect de 2 échéances consécutives vous exposera à une exclusion définitive et cela
                                        sans aucun recours possible de votre part ni aucun remboursement des sommes versées et
                                        vous vous exposez à une action en justice pour le recouvrement des sommes restant dues.
                                    </p>
                                </div>

                                <div class="bg-gray-50 border-2 border-[#f24c21] rounded-lg p-5">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="acceptation" id="acceptation" required
                                            class="w-5 h-5 mt-1 text-[#f24c21] border-gray-300 rounded focus:ring-[#f24c21]">
                                        <span class="text-gray-800 font-medium">
                                            En cochant cette case, vous confirmez avoir lu et accepté les conditions A, B et C énoncées ci-dessus
                                        </span>
                                    </label>
                                </div>

                                <input type="hidden" name="nouvelles_echeances" id="hiddenEcheances">

                                <button type="submit" id="btnSubmit" disabled
                                    class="w-full md:w-auto px-8 py-3 bg-black text-white rounded-lg shadow-lg hover:bg-gray-800 transition-all flex items-center justify-center gap-2 font-semibold disabled:opacity-50 disabled:cursor-not-allowed">
                                    <i class="fas fa-check-circle"></i>
                                    @if(isset($echeancier) && $echeances && $echeances->count() > 0)
                                        Mettre à jour la Demande
                                    @else
                                        Valider la Demande
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-green-500 border border-gray-200 text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lock text-green-600 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Engagement Validé</h3>
                    <p class="text-gray-600 max-w-md mx-auto">
                        Votre échéancier de paiement a été validé par l'administration. Il n'est plus possible de le modifier.
                    </p>
                    <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 rounded-lg font-semibold border border-green-200">
                        <i class="fas fa-check-circle"></i>
                        Statut : Définitif
                    </div>
                </div>
                @endif

            </div>

            {{-- SIDEBAR PROFIL --}}
            <div class="space-y-6">
                {{-- CARTE PROFIL --}}
                <div class="bg-[#f24c21] rounded-xl shadow-lg p-6 text-white">
                    <div class="text-center mb-4">
                        <div class="mx-auto w-36 h-36 rounded-full overflow-hidden
            bg-gray-100
            border-4 border-[#db6344]
            shadow-2xl
            flex items-center justify-center
            mb-6">

    @if(!empty($user->photo) && Storage::disk('public')->exists($user->photo))
        <img
            src="{{ asset('storage/' . $user->photo) }}"
            alt="Photo de {{ $user->nom }}"
            class="w-full h-full object-cover"
        >
    @else
        <div class="w-full h-full bg-[#f24c21] flex items-center justify-center">
            <span class="text-white text-4xl font-bold">
                {{ strtoupper(substr($user->nom, 0, 1)) }}{{ strtoupper(substr($user->prenoms, 0, 1)) }}
            </span>
        </div>
    @endif

</div>

                        <h3 class="font-bold text-lg">{{ $user->nom }} {{ $user->prenoms }}</h3>
                        <p class="text-white/80 text-sm">Auditeur</p>
                    </div>
                </div>

                {{-- INFORMATIONS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-info-circle text-[#db6344]"></i>
                        Mes Informations
                    </h4>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start gap-3 p-3 bg-orange-50 rounded-lg">
                            <i class="fas fa-id-card text-[#db6344] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Matricule</p>
                                <p class="font-semibold text-gray-800">{{ $user->Matricule ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-orange-50 rounded-lg">
                            <i class="fas fa-envelope text-[#db6344] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Email</p>
                                <p class="font-semibold text-gray-800 break-all">{{ $user->mail }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-orange-50 rounded-lg">
                            <i class="fas fa-phone text-[#db6344] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Téléphone</p>
                                <p class="font-semibold text-gray-800">{{ $user->indicatif_pays }} {{ $user->contact_tel }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-orange-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-cog text-[#db6344]"></i>
                        Actions Rapides
                    </h4>
                    <div class="space-y-3">
                        <a href="{{ route('auditeur.profil') }}"
                           class="flex items-center gap-3 px-4 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg transition-all">
                            <i class="fas fa-user-edit"></i>
                            <span class="font-medium">Modifier Mon Profil</span>
                        </a>
                    
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ************JAVASCRIPT SECTION -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let nouvellesEcheances = [];
    const montantTotalRequis = {{ $echeancier->montant_total ?? 0 }};

    // Fonction pour valider le montant total
    function validerMontantTotal() {
        const somme = nouvellesEcheances.reduce((total, e) => total + e.montant, 0);
        const sommeDisplay = document.getElementById('sommeEcheances');
        const statutDiv = document.getElementById('statutValidation');
        const differenceDiv = document.getElementById('difference');
        const btnSubmit = document.getElementById('btnSubmit');
        const acceptationCheckbox = document.getElementById('acceptation');

        if (!sommeDisplay || !statutDiv) return;

        // Mettre à jour l'affichage de la somme
        sommeDisplay.textContent = somme.toLocaleString('fr-FR');

        const difference = montantTotalRequis - somme;

        if (somme === 0) {
            // Aucune échéance
            statutDiv.className = 'mt-4 p-4 rounded-lg bg-gray-50 border-2 border-gray-300';
            statutDiv.innerHTML = `
                <div class="flex items-center gap-2">
                    <i class="fas fa-info-circle text-gray-500"></i>
                    <p class="text-gray-600">Ajoutez des échéances pour voir le statut de validation</p>
                </div>
            `;
            if (differenceDiv) differenceDiv.classList.add('hidden');
            if (btnSubmit) btnSubmit.disabled = true;

        } else if (difference === 0) {
            // Montant correct
            statutDiv.className = 'mt-4 p-4 rounded-lg bg-green-50 border-2 border-green-500';
            statutDiv.innerHTML = `
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    <p class="text-green-700 font-semibold">✅ Parfait ! La somme correspond exactement au montant total requis</p>
                </div>
            `;
            if (differenceDiv) differenceDiv.classList.add('hidden');
            // Activer le bouton seulement si acceptation cochée
            if (btnSubmit) {
                btnSubmit.disabled = !acceptationCheckbox?.checked;
            }

        } else if (difference > 0) {
            // Montant insuffisant
            statutDiv.className = 'mt-4 p-4 rounded-lg bg-red-50 border-2 border-red-500';
            statutDiv.innerHTML = `
                <div class="flex items-center gap-2">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    <p class="text-red-700 font-semibold">❌ La somme est inférieure au montant requis</p>
                </div>
            `;
            if (differenceDiv) {
                differenceDiv.classList.remove('hidden');
                differenceDiv.className = 'mt-3 p-3 bg-red-100 rounded-lg';
                differenceDiv.innerHTML = `
                    <p class="text-sm font-medium text-red-800">
                        <i class="fas fa-arrow-down mr-2"></i>
                        Il manque <strong>${difference.toLocaleString('fr-FR')} FCFA</strong>
                    </p>
                `;
            }
            if (btnSubmit) btnSubmit.disabled = true;

        } else {
            // Montant dépassé
            statutDiv.className = 'mt-4 p-4 rounded-lg bg-orange-50 border-2 border-[#f24c21]';
            statutDiv.innerHTML = `
                <div class="flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-[#f24c21] text-xl"></i>
                    <p class="text-[#f24c21] font-semibold">⚠️ La somme dépasse le montant requis</p>
                </div>
            `;
            if (differenceDiv) {
                differenceDiv.classList.remove('hidden');
                differenceDiv.className = 'mt-3 p-3 bg-orange-100 rounded-lg';
                differenceDiv.innerHTML = `
                    <p class="text-sm font-medium text-[#f24c21]">
                        <i class="fas fa-arrow-up mr-2"></i>
                        Vous avez <strong>${Math.abs(difference).toLocaleString('fr-FR')} FCFA</strong> en trop
                    </p>
                `;
            }
            if (btnSubmit) btnSubmit.disabled = true;
        }
    }

    // Toggle facilité paiement div
    const btnShowDiv = document.getElementById("showDiv");
    const divFacilite = document.getElementById("facilitePaiement");

    if (btnShowDiv) {
        btnShowDiv.addEventListener("click", () => {
            // Vérifier avant d'afficher si un montant total est requis
            if (montantTotalRequis > 0) {
                const somme = nouvellesEcheances.reduce((total, e) => total + e.montant, 0);

                if (somme !== montantTotalRequis) {
                    alert('⚠️ ATTENTION : La somme de vos échéances (' + somme.toLocaleString('fr-FR') + ' FCFA) ne correspond pas au montant total requis (' + montantTotalRequis.toLocaleString('fr-FR') + ' FCFA).\n\n❌ Veuillez ajuster vos échéances avant de continuer.\n\n' +
                    (somme < montantTotalRequis ? '📉 Il manque ' + (montantTotalRequis - somme).toLocaleString('fr-FR') + ' FCFA' : '📈 Vous avez ' + (somme - montantTotalRequis).toLocaleString('fr-FR') + ' FCFA en trop'));
                    return;
                }
            }

            divFacilite.classList.toggle("hidden");
        });
    }

    // Bouton modifier échéancier
    const modifierBtn = document.getElementById('modifierEcheancier');
    if (modifierBtn) {
        modifierBtn.addEventListener('click', function() {
            const form = document.getElementById('ajouterEcheanceForm');
            if (form) {
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    // Événement sur la checkbox d'acceptation
    const acceptationCheckbox = document.getElementById('acceptation');
    if (acceptationCheckbox) {
        acceptationCheckbox.addEventListener('change', function() {
            validerMontantTotal();
        });
    }

    // Ajouter une nouvelle échéance
    const ajouterBtn = document.getElementById('ajouterBtn');
    if (ajouterBtn) {
        ajouterBtn.addEventListener('click', function() {
            const date = document.getElementById('date_echeance').value;
            const montant = document.getElementById('montant').value;

            if (!date || !montant) {
                alert('⚠️ Veuillez remplir tous les champs');
                return;
            }

            if (parseFloat(montant) <= 0) {
                alert('⚠️ Le montant doit être supérieur à 0');
                return;
            }

            const echeance = {
                date: date,
                montant: parseFloat(montant),
                isExisting: false
            };

            nouvellesEcheances.push(echeance);
            afficherNouvellesEcheances();
            validerMontantTotal();

            // Réinitialiser le formulaire
            document.getElementById('date_echeance').value = '';
            document.getElementById('montant').value = '';

            // Scroll vers la validation
            const validationDiv = document.getElementById('validationMontant');
            if (validationDiv) {
                validationDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    // Afficher les nouvelles échéances dans le tableau de saisie
    function afficherNouvellesEcheances() {
        const tbody = document.getElementById('nouvellesEcheances');
        if (!tbody) return;

        tbody.innerHTML = '';

        if (nouvellesEcheances.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center text-gray-500 py-8">
                        <i class="fas fa-inbox text-3xl mb-2 text-gray-400 block"></i>
                        Aucune échéance ajoutée
                    </td>
                </tr>
            `;
        } else {
            nouvellesEcheances.forEach((echeance, index) => {
                const tr = document.createElement('tr');
                tr.className = 'border-b hover:bg-orange-50 transition';
                tr.innerHTML = `
                    <td class="py-4 px-4 text-gray-700">
                        <i class="fas fa-calendar-day text-[#db6344] mr-2"></i>
                        ${new Date(echeance.date).toLocaleDateString('fr-FR')}
                    </td>
                    <td class="py-4 px-4 font-semibold text-gray-800">
                        ${echeance.montant.toLocaleString('fr-FR')} FCFA
                    </td>
                    <td class="py-4 px-4">
                        <button type="button" onclick="supprimerEcheance(${index})"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:shadow-lg hover:bg-black transition-all flex items-center gap-2 text-sm">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Mettre à jour le champ hidden
        const hiddenInput = document.getElementById('hiddenEcheances');
        if (hiddenInput) {
            hiddenInput.value = JSON.stringify(nouvellesEcheances);
        }
    }

    // Fonction globale pour supprimer une échéance
    window.supprimerEcheance = function(index) {
        nouvellesEcheances.splice(index, 1);
        afficherNouvellesEcheances();
        validerMontantTotal();
    };

    // Validation avant soumission du formulaire
    const formValidation = document.getElementById('formValidation');
    if (formValidation) {
        formValidation.addEventListener('submit', function(e) {
            if (montantTotalRequis > 0) {
                const somme = nouvellesEcheances.reduce((total, echeance) => total + echeance.montant, 0);

                if (somme !== montantTotalRequis) {
                    e.preventDefault();
                    alert('❌ ERREUR DE VALIDATION\n\n' +
                          'La somme de vos échéances (' + somme.toLocaleString('fr-FR') + ' FCFA) ne correspond pas au montant total requis (' + montantTotalRequis.toLocaleString('fr-FR') + ' FCFA).\n\n' +
                          (somme < montantTotalRequis ?
                              '📉 Il manque ' + (montantTotalRequis - somme).toLocaleString('fr-FR') + ' FCFA' :
                              '📈 Vous avez ' + (somme - montantTotalRequis).toLocaleString('fr-FR') + ' FCFA en trop') +
                          '\n\nVeuillez corriger avant de valider.');
                    return false;
                }
            }

            if (nouvellesEcheances.length === 0) {
                e.preventDefault();
                alert('❌ Veuillez ajouter au moins une échéance avant de valider.');
                return false;
            }
        });
    }

    // Initialiser l'affichage
    afficherNouvellesEcheances();
    validerMontantTotal();
});
</script>

@endsection
