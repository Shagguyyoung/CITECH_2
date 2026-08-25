{{-- MODAL VERSEMENTS --}}
<div x-show="showVersementsModal"
     x-cloak
     @click.self="closeVersementsModal()"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4"
     style="display: none;">

    <div @click.stop
         class="bg-white rounded-lg shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-hidden flex flex-col">

        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex justify-between items-center">
            <div>
                <h3 class="text-xl font-bold text-white">
                    <i class="fas fa-money-bill-wave mr-2"></i>
                    Historique des Paiements
                </h3>
                <p class="text-blue-100 text-sm mt-1">
                    <span x-text="versementsData.nom"></span>
                    <span x-text="versementsData.prenoms"></span>
                    <span class="mx-2">•</span>
                    Matricule: <span x-text="versementsData.matricule" class="font-semibold"></span>
                </p>
            </div>
            <button @click="closeVersementsModal()"
                    class="text-white hover:text-gray-200 transition-colors">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        {{-- BODY --}}
        <div class="flex-1 overflow-y-auto p-6">

            {{-- MESSAGE SI AUCUN PAIEMENT --}}
            <div x-show="versementsData.paiements.length === 0"
                 class="text-center py-12">
                <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-lg">Aucun paiement enregistré pour cet auditeur</p>
            </div>

            {{-- TABLEAU DES PAIEMENTS --}}
            <div x-show="versementsData.paiements.length > 0"
                 class="overflow-x-auto">

                <table class="min-w-full border border-gray-300 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 border text-left font-semibold text-gray-700">
                                <i class="fas fa-hashtag mr-1"></i>
                                Réf.
                            </th>
                            <th class="px-4 py-3 border text-left font-semibold text-gray-700">
                                <i class="fas fa-calendar mr-1"></i>
                                Date
                            </th>
                            <th class="px-4 py-3 border text-right font-semibold text-gray-700">
                                <i class="fas fa-coins mr-1"></i>
                                Montant
                            </th>
                            <th class="px-4 py-3 border text-left font-semibold text-gray-700">
                                <i class="fas fa-credit-card mr-1"></i>
                                Mode
                            </th>
                            <th class="px-4 py-3 border text-left font-semibold text-gray-700">
                                <i class="fas fa-tag mr-1"></i>
                                Type
                            </th>
                            <th class="px-4 py-3 border text-left font-semibold text-gray-700">
                                <i class="fas fa-building mr-1"></i>
                                Agence
                            </th>
                            <th class="px-4 py-3 border text-center font-semibold text-gray-700">
                                <i class="fas fa-info-circle mr-1"></i>
                                Statut
                            </th>
                            <th class="px-4 py-3 border text-center font-semibold text-gray-700">
                                <i class="fas fa-image mr-1"></i>
                                Reçu
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <template x-for="(paiement, index) in versementsData.paiements" :key="index">
                            <tr class="hover:bg-gray-50 transition-colors">

                                {{-- RÉFÉRENCE --}}
                                <td class="px-4 py-3 border">
                                    <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded"
                                          x-text="paiement.reference || 'N/A'"></span>
                                </td>

                                {{-- DATE --}}
                                <td class="px-4 py-3 border">
                                    <span x-text="formatDate(paiement.date_paiement)"
                                          class="text-gray-700"></span>
                                </td>

                                {{-- MONTANT --}}
                                <td class="px-4 py-3 border text-right">
                                    <span class="font-bold text-blue-700"
                                          x-text="formatMontant(paiement.montant)"></span>
                                </td>

                                {{-- MODE DE PAIEMENT --}}
                                <td class="px-4 py-3 border">
                                    <span class="inline-flex items-center">
                                        <i class="mr-1"
                                           :class="{
                                               'fas fa-university text-blue-500': paiement.mode_paiement === 'Virement',
                                               'fas fa-money-bill-wave text-green-500': paiement.mode_paiement === 'Espèces',
                                               'fas fa-mobile-alt text-purple-500': paiement.mode_paiement === 'Mobile Money',
                                               'fas fa-credit-card text-orange-500': paiement.mode_paiement === 'Carte',
                                               'fas fa-question-circle text-gray-400': !paiement.mode_paiement
                                           }"></i>
                                        <span x-text="paiement.mode_paiement || 'N/A'"></span>
                                    </span>
                                </td>

                                {{-- TYPE DE VERSEMENT --}}
                                <td class="px-4 py-3 border">
                                    <span class="text-xs px-2 py-1 rounded-full bg-indigo-100 text-indigo-800"
                                          x-text="paiement.type_versement || 'Standard'"></span>
                                </td>

                                {{-- AGENCE --}}
                                <td class="px-4 py-3 border">
                                    <span x-text="paiement.agence || 'N/A'"
                                          class="text-gray-600 text-sm"></span>
                                </td>

                                {{-- STATUT --}}
                                <td class="px-4 py-3 border text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold"
                                          :class="getStatutClass(paiement.statut)">
                                        <i class="mr-1"
                                           :class="{
                                               'fas fa-check-circle': paiement.statut === 'Validé',
                                               'fas fa-clock': paiement.statut === 'En attente',
                                               'fas fa-times-circle': paiement.statut === 'Rejeté'
                                           }"></i>
                                        <span x-text="paiement.statut || 'N/A'"></span>
                                    </span>
                                </td>

                                {{-- IMAGE / REÇU --}}
                                <td class="px-4 py-3 border text-center">
                                    <template x-if="paiement.img">
                                        <a :href="'/storage/' + paiement.img"
                                           target="_blank"
                                           class="inline-flex items-center text-blue-600 hover:text-blue-800 hover:underline">
                                            <i class="fas fa-file-image mr-1"></i>
                                            Voir
                                        </a>
                                    </template>
                                    <template x-if="!paiement.img">
                                        <span class="text-gray-400 text-sm">
                                            <i class="fas fa-ban"></i>
                                        </span>
                                    </template>
                                </td>

                            </tr>
                        </template>
                    </tbody>

                    {{-- FOOTER AVEC TOTAL --}}
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td colspan="2" class="px-4 py-3 border text-right">
                                <i class="fas fa-calculator mr-2"></i>
                                Total payé :
                            </td>
                            <td class="px-4 py-3 border text-right">
                                <span class="text-lg font-bold text-green-700"
                                      x-text="formatMontant(
                                          versementsData.paiements
                                              .filter(p => p.statut === 'Validé')
                                              .reduce((sum, p) => sum + parseFloat(p.montant || 0), 0)
                                      )"></span>
                            </td>
                            <td colspan="5" class="px-4 py-3 border text-gray-500 text-sm">
                                <span x-text="versementsData.paiements.filter(p => p.statut === 'Validé').length"></span>
                                paiement(s) validé(s)
                            </td>
                        </tr>
                    </tfoot>

                </table>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="bg-gray-50 px-6 py-4 flex justify-end border-t">
            <button @click="closeVersementsModal()"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors font-semibold">
                <i class="fas fa-times mr-2"></i>
                Fermer
            </button>
        </div>

    </div>

</div>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>
