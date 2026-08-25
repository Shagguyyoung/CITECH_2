@extends('auditeur.layouts.app')

@section('title', 'Ma Situation')

@section('content')

<style>
[x-cloak] {
    display: none !important;
}
</style>

<div x-data="situationApp()" class="min-h-screen bg-gray-50">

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
            Situation Financiere
        </h1>
        
        <!-- Logo droit -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
    </div>
</div>
</div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8 space-y-6">

        {{-- MESSAGES --}}
        @if(session('success'))
            <div class="bg-black border-l-4 border-gray-700 text-white p-4 rounded-xl shadow-md animate-pulse">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-black text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Succès!</p>
                        <p class="text-sm text-gray-300">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-[#f24c21] border-l-4 border-[#c13d1b] text-white p-4 rounded-xl shadow-md">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-[#f24c21] text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Erreur!</p>
                        <p class="text-sm text-white/90">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border-2 border-[#f24c21] rounded-lg p-4 shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-bold mb-1">Total Versements</p>
                        <h3 class="text-xl font-bold text-gray-800">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="bg-[#f24c21]/10 rounded-full p-3">
                        <i class="fas fa-money-bill-wave text-lg text-[#f24c21]"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border-2 border-yellow-400 rounded-xl p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-bold mb-1">En Attente</p>
                        <h3 class="text-xl font-bold text-gray-800">{{ $stats['en_attente'] }}</h3>
                    </div>
                    <div class="bg-yellow-50 rounded-full p-4">
                        <i class="fas fa-clock text-2xl text-yellow-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-black rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-300 text-xs uppercase font-bold mb-1">Validés</p>
                        <h3 class="text-xl font-bold">{{ $stats['valide'] }}</h3>
                    </div>
                    <div class="bg-white/20 rounded-full p-4">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-[#f24c21] rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-xs uppercase font-bold mb-1">Refusés</p>
                        <h3 class="text-xl font-bold">{{ $stats['refuse'] }}</h3>
                    </div>
                    <div class="bg-white/20 rounded-full p-4">
                        <i class="fas fa-times-circle text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- RÉCAPITULATIF DES PAIEMENTS --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
            <div class="bg-[#f24c21] px-4 py-3">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i>
                    Récapitulatif de mes paiements
                </h2>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Total Attendu --}}
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="w-10 h-10 bg-[#f24c21] rounded-full flex items-center justify-center">
                                <i class="fas fa-calendar-check text-white text-base"></i>
                            </div>
                            <span class="text-xs font-bold text-[#f24c21] uppercase tracking-wider">Échéances échues</span>
                        </div>
                        <p class="text-xl font-bold text-gray-900">
                            {{ number_format($totalAttendu, 0, ',', ' ') }} <span class="text-sm">FCFA</span>
                        </p>
                        <p class="text-xs text-gray-600 mt-1">Montant total à payer à ce jour</p>
                    </div>

                    {{-- Total Payé --}}
                    <div class="bg-black rounded-lg p-4 border border-gray-800 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-black text-base"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-300 uppercase tracking-wider">Paiements validés</span>
                        </div>
                        <p class="text-xl font-bold">
                            {{ number_format($totalPaye, 0, ',', ' ') }} <span class="text-sm">FCFA</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-1">Montant total payé et validé</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTRES --}}
        <div class="bg-white rounded-lg shadow-md p-4">
            <form method="GET" action="{{ route('auditeur.situation') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Statut --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-filter mr-2 text-[#f24c21]"></i>Statut
                        </label>
                        <select name="statut"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#f24c21] focus:border-transparent">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="valide" {{ request('statut') == 'valide' ? 'selected' : '' }}>Validé</option>
                            <option value="refuse" {{ request('statut') == 'refuse' ? 'selected' : '' }}>Refusé</option>
                        </select>
                    </div>

                    {{-- Type de paiement --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-credit-card mr-2 text-[#f24c21]"></i>Type de paiement
                        </label>
                        <select name="type_paiement"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#f24c21] focus:border-transparent">
                            <option value="">Tous les types</option>
                            <option value="mobile_money" {{ request('type_paiement') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                            <option value="virement" {{ request('type_paiement') == 'virement' ? 'selected' : '' }}>Virement Bancaire</option>
                            <option value="carte_bancaire" {{ request('type_paiement') == 'carte_bancaire' ? 'selected' : '' }}>Carte Bancaire</option>
                        </select>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex items-end gap-2">
                        <button type="submit"
                                class="flex-1 bg-[#f24c21] hover:bg-black text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all">
                            <i class="fas fa-search mr-2"></i>Filtrer
                        </button>
                        <a href="{{ route('auditeur.situation') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- LISTE DES VERSEMENTS --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
            <div class="bg-[#f24c21] px-4 py-3">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-history"></i>
                    Historique de mes versements
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">Montant</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">Détails</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-[#f24c21] uppercase tracking-wider">Remarques</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($versements as $versement)
                            <tr class="hover:bg-orange-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $versement->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $versement->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($versement->type_paiement == 'mobile_money')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-mobile-alt mr-2"></i>Mobile Money
                                        </span>
                                    @elseif($versement->type_paiement == 'virement')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            <i class="fas fa-university mr-2"></i>Virement
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="fas fa-credit-card mr-2"></i>Carte
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                    {{ number_format($versement->montant, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4">
                                    @if($versement->type_paiement == 'mobile_money')
                                        <div class="text-xs space-y-1">
                                            <div><span class="font-semibold">Opérateur:</span> {{ $versement->operateur_nom ?? ucfirst($versement->operateur) }}</div>
                                            <div><span class="font-semibold">Tél:</span> {{ $versement->telephone }}</div>
                                            <div><span class="font-semibold">Réf:</span> {{ $versement->reference_transaction }}</div>
                                            <div class="text-xs space-y-1">
                                                @if ($versement->recu_path)
                                                    <a href="{{ asset('recus_versements/' . basename($versement->recu_path)) }}"
                                                    target="_blank"
                                                    class="text-[#b31c79] hover:underline flex items-center gap-1">
                                                        <i class="fas fa-file-pdf"></i>
                                                        <span>Voir reçu</span>
                                                    </a>
                                                @endif
                                        </div>
                                    @elseif($versement->type_paiement == 'virement')
                                        <div class="text-xs space-y-1">
                                            <div><span class="font-semibold">Bordereau:</span> {{ $versement->bordereau }}</div>
                                            @if($versement->recu_path)
                                                <a href="{{ asset('recus_versements/' . basename($versement->recu_path)) }}"
                                                   target="_blank"
                                                   class="text-[#db6344] hover:underline flex items-center">
                                                    <i class="fas fa-file-pdf mr-1"></i>Voir le reçu
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $versement->statut_badge }}">
                                        @if($versement->statut == 'en_attente')
                                            <i class="fas fa-clock mr-2"></i>
                                        @elseif($versement->statut == 'valide')
                                            <i class="fas fa-check-circle mr-2"></i>
                                        @else
                                            <i class="fas fa-times-circle mr-2"></i>
                                        @endif
                                        {{ $versement->statut_format }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    @if($versement->remarques)
                                        <button @click="showRemarques('{{ addslashes($versement->remarques) }}')"
                                                class="text-[#db6344] hover:underline flex items-center gap-1">
                                            <i class="fas fa-comment-alt"></i>Voir remarques
                                        </button>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-500">
                                        <i class="fas fa-inbox text-5xl mb-4 text-gray-300"></i>
                                        <p class="text-lg font-medium">Aucun versement trouvé</p>
                                        <p class="text-sm">Vos paiements apparaîtront ici une fois soumis</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($versements->hasPages())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    {{ $versements->links() }}
                </div>
            @endif
        </div>

        {{-- BOUTON EFFECTUER UN NOUVEAU VERSEMENT --}}
        <div class="flex justify-center">
            <a href="{{ route('auditeur.versement') }}"
               class="inline-flex items-center gap-2 bg-[#f24c21] hover:bg-black text-white px-6 py-3 rounded-lg font-bold shadow-md hover:shadow-lg transition-all duration-200 text-sm">
                <i class="fas fa-plus-circle text-base"></i>
                <span>Effectuer un Nouveau Versement</span>
            </a>
        </div>

    </div>

    {{-- MODAL REMARQUES --}}
    <div x-show="showRemarquesModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showRemarquesModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 @click="showRemarquesModal = false"></div>

            <div x-show="showRemarquesModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto bg-orange-100 rounded-full mb-4">
                        <i class="fas fa-comment-alt text-3xl text-[#db6344]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Remarques de l'Administration</h3>
                    <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-700" x-text="remarquesText"></p>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4">
                    <button type="button"
                            @click="showRemarquesModal = false"
                            class="w-full px-4 py-2 bg-[#f24c21] text-white rounded-lg hover:bg-black transition-all">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function situationApp() {
    return {
        showRemarquesModal: false,
        remarquesText: '',

        showRemarques(text) {
            this.remarquesText = text;
            this.showRemarquesModal = true;
        }
    }
}
</script>

@endsection
