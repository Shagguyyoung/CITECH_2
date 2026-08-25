<div x-data="echeancierData()"
    x-show="showModal"
    @open-modal-echeancier.window="openModal($event.detail)"
    x-transition.opacity
    @click.self="closeModal"
    class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center p-4"
    style="display: none;">

    {{-- Ajout d'un écouteur pour fermer avec Echap --}}
    @keydown.escape.window="closeModal"

    <div @click.stop class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl max-h-[92vh] flex flex-col">

        {{-- HEADER MODAL --}}
        <div class="bg-gradient-to-r from-purple-600 via-purple-700 to-violet-800 px-6 py-5 flex justify-between items-center rounded-t-2xl">
            <div>
                <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                    <i class="fas fa-calendar-check"></i>
                    <span>Gestion de l'Échéancier</span>
                </h2>
                <p class="text-purple-100 text-sm mt-1.5 font-medium">
                    <i class="fas fa-user-circle mr-1"></i>
                    <span x-text="selected.nom"></span> <span x-text="selected.prenoms"></span>
                </p>
            </div>
            <button @click="closeModal"
                class="text-white hover:text-purple-200 hover:bg-white/10 w-10 h-10 rounded-lg transition flex items-center justify-center text-2xl font-bold">
                &times;
            </button>
        </div>

        {{-- FORMULAIRE GLOBAL --}}
        <form id="echeancier-form" action="{{ route('echeances.store') }}" method="POST" @submit="validateForm" class="flex-1 flex flex-col overflow-hidden">
            @csrf
            <input type="hidden" name="echeancier_id" :value="selected.echeancier_id">

            {{-- CORPS MODAL SCROLLABLE --}}
            <div class="flex-1 overflow-y-auto">
                <div class="p-6 space-y-6">

                    {{-- BADGES STATUT --}}
                    <div class="flex flex-wrap items-center gap-3">
                        {{-- Badge Engagement --}}
                        <div class="inline-flex items-center px-4 py-2.5 rounded-xl font-semibold text-sm shadow-sm"
                            :class="{
                                'bg-amber-50 border-2 border-amber-300 text-amber-800': selected.Engagement == 0,
                                'bg-emerald-50 border-2 border-emerald-400 text-emerald-800': selected.Engagement == 1
                            }">
                            <i class="fas mr-2 text-base"
                            :class="{
                                'fa-hourglass-half text-amber-600': selected.Engagement == 0,
                                'fa-check-circle text-emerald-600': selected.Engagement == 1
                            }"></i>
                            <span x-show="selected.Engagement == 0">Engagement Non Validé</span>
                            <span x-show="selected.Engagement == 1">Engagement Validé</span>
                        </div>

                        {{-- BOUTON DÉVERROUILLER --}}
                        <button type="button"
                            x-show="selected.Engagement == 1"
                            @click="deverrouillerEngagement"
                            class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-sm transition-all flex items-center gap-2">
                            <i class="fas fa-unlock"></i>
                            <span>Déverrouiller / Modifier l'Engagement</span>
                        </button>

                        {{-- Badge État --}}
                        <div class="inline-flex items-center px-4 py-2.5 rounded-xl font-semibold text-sm shadow-sm"
                            :class="{
                                'bg-blue-50 border-2 border-blue-300 text-blue-800': selected.Etat == 0,
                                'bg-green-50 border-2 border-green-400 text-green-800': selected.Etat == 1,
                                'bg-red-50 border-2 border-red-400 text-red-800': selected.Etat == 2
                            }">
                            <i class="fas mr-2 text-base"
                            :class="{
                                'fa-clock text-blue-600': selected.Etat == 0,
                                'fa-shield-check text-green-600': selected.Etat == 1,
                                'fa-ban text-red-600': selected.Etat == 2
                            }"></i>
                            <span x-show="selected.Etat == 0">En Attente</span>
                            <span x-show="selected.Etat == 1">Validé Admin</span>
                            <span x-show="selected.Etat == 2">Refusé</span>
                        </div>
                    </div>

                    {{-- RÉSUMÉ FINANCIER --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 border-2 border-purple-300 rounded-xl p-5 shadow-sm">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-wallet text-purple-600 text-lg"></i>
                                <div class="text-xs text-purple-700 font-bold uppercase tracking-wide">Montant Total</div>
                            </div>
                            <div class="text-2xl md:text-3xl font-extrabold text-purple-900">
                                <span x-text="formatMontant(selected.montantTotal)"></span>
                                <span class="text-lg ml-1 font-semibold">FCFA</span>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-violet-50 to-violet-100 border-2 border-violet-300 rounded-xl p-5 shadow-sm">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-calculator text-violet-600 text-lg"></i>
                                <div class="text-xs text-violet-700 font-bold uppercase tracking-wide">Total Échéances</div>
                            </div>
                            <div class="text-2xl md:text-3xl font-extrabold text-violet-900">
                                <span x-text="formatMontant(calculTotal)"></span>
                                <span class="text-lg ml-1 font-semibold">FCFA</span>
                            </div>
                        </div>

                        <div class="rounded-xl p-5 shadow-sm border-2"
                            :class="calculTotal === selected.montantTotal
                                ? 'bg-gradient-to-br from-emerald-50 to-emerald-100 border-emerald-400'
                                : 'bg-gradient-to-br from-rose-50 to-rose-100 border-rose-400'">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas text-lg"
                                    :class="calculTotal === selected.montantTotal ? 'fa-balance-scale text-emerald-600' : 'fa-exclamation-triangle text-rose-600'"></i>
                                <div class="text-xs font-bold uppercase tracking-wide"
                                    :class="calculTotal === selected.montantTotal ? 'text-emerald-700' : 'text-rose-700'">
                                    Différence
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="text-2xl md:text-3xl font-extrabold"
                                    :class="calculTotal === selected.montantTotal ? 'text-emerald-900' : 'text-rose-900'">
                                    <span x-text="formatMontant(Math.abs(selected.montantTotal - calculTotal))"></span>
                                    <span class="text-lg ml-1 font-semibold">FCFA</span>
                                </div>
                                <i class="fas text-2xl"
                                    :class="calculTotal === selected.montantTotal ? 'fa-check-circle text-emerald-500' : 'fa-times-circle text-rose-500'"></i>
                            </div>
                        </div>
                    </div>

                    {{-- ALERTE DIFFÉRENCE --}}
                    <div x-show="calculTotal !== selected.montantTotal"
                        class="bg-gradient-to-r from-amber-50 to-orange-50 border-l-4 border-amber-500 rounded-lg p-4 shadow-sm">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-exclamation-triangle text-amber-600 text-2xl flex-shrink-0 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-amber-900 font-bold text-base mb-1">⚠️ Attention : Incohérence Détectée</p>
                                <p class="text-amber-800 text-sm leading-relaxed">
                                    La somme des échéances
                                    <span x-show="calculTotal < selected.montantTotal" class="font-semibold">est inférieure de</span>
                                    <span x-show="calculTotal > selected.montantTotal" class="font-semibold">dépasse de</span>
                                    <strong class="text-amber-900" x-text="formatMontant(Math.abs(selected.montantTotal - calculTotal))"></strong> FCFA.
                                </p>
                                <p class="mt-2 text-amber-900 font-bold text-sm">
                                    → Vous devez ajuster les échéances avant validation.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- TABLEAU DES ÉCHÉANCES EXISTANTES --}}
                    <div x-show="echeances.length > 0">
                        <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <i class="fas fa-list-check text-purple-600"></i>
                            <span>Échéances Enregistrées (<span x-text="echeances.length"></span>)</span>
                        </h3>

                        <div class="border-2 border-purple-200 rounded-xl overflow-hidden shadow-sm">
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-gradient-to-r from-purple-100 to-violet-100">
                                        <tr>
                                            <th class="px-4 py-3 text-left font-bold text-purple-900">#</th>
                                            <th class="px-4 py-3 text-left font-bold text-purple-900">Date d'Échéance</th>
                                            <th class="px-4 py-3 text-left font-bold text-purple-900">Montant</th>
                                            <th class="px-4 py-3 text-center font-bold text-purple-900">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        <template x-for="(ec, index) in echeances" :key="index">
                                            <tr class="border-t border-purple-100 hover:bg-purple-50/50 transition">
                                                <td class="px-4 py-3 font-bold text-purple-700" x-text="index + 1"></td>
                                                <td class="px-4 py-3">
                                                    <input type="date"
                                                        :value="ec.date_echeance"
                                                        disabled
                                                        class="bg-gray-100 border-2 border-gray-300 px-3 py-2 rounded-lg w-full text-gray-700 cursor-not-allowed">
                                                </td>
                                                <td class="px-4 py-3">
                                                    <input type="text"
                                                        :value="formatMontant(ec.montant_attendu) + ' FCFA'"
                                                        disabled
                                                        class="bg-gray-100 border-2 border-gray-300 px-3 py-2 rounded-lg w-full font-bold text-gray-800 cursor-not-allowed">
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                                                        <i class="fas fa-lock mr-1.5"></i>Enregistrée
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end">
                            {{-- BOUTON MODIFIER - Visible uniquement si Engagement == 0 --}}
                            <button type="button"
                                x-show="selected.Engagement == 0"
                                @click="copierVersNouvellesEcheances"
                                class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
                                <i class="fas fa-edit"></i>
                                <span>Modifier l'échéancier existant</span>
                            </button>
                        </div>
                    </div>

                    {{-- DIV DE PROPOSITION DE NOUVELLES ÉCHÉANCES (APPARAIT APRÈS RÉINITIALISER) --}}
                    <div x-show="modeEdition && echeances.length > 0"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform translate-y-4"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         class="mt-6 border-4 border-orange-400 rounded-2xl overflow-hidden shadow-2xl">

                        {{-- HEADER DE LA DIV --}}
                        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xl font-bold text-white flex items-center gap-3">
                                    <i class="fas fa-exclamation-triangle animate-pulse"></i>
                                    <span>Mode Réinitialisation - Nouvelles Échéances</span>
                                </h3>
                                <button type="button"
                                    @click="annulerReinitialisation"
                                    class="text-white hover:text-orange-100 hover:bg-white/10 px-3 py-1 rounded-lg transition font-bold">
                                    <i class="fas fa-times mr-1"></i>Annuler
                                </button>
                            </div>
                            <p class="text-orange-100 text-sm mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Les anciennes échéances seront supprimées lors de l'enregistrement
                            </p>
                        </div>

                        <div class="bg-gradient-to-br from-orange-50 to-red-50 p-6 space-y-5">

                            {{-- ALERTE --}}
                            <div class="bg-white border-2 border-orange-400 rounded-xl p-4">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-lightbulb text-orange-600 text-2xl flex-shrink-0"></i>
                                    <div>
                                        <p class="text-orange-900 font-bold">⚠️ Important</p>
                                        <p class="text-orange-800 text-sm mt-1">
                                            Ajoutez de nouvelles échéances ci-dessous. La somme doit être égale à
                                            <strong x-text="formatMontant(selected.montantTotal)"></strong> FCFA.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- RÉSUMÉ NOUVELLES ÉCHÉANCES --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-white border-2 border-violet-300 rounded-xl p-4">
                                    <div class="text-xs text-violet-700 font-bold mb-1">TOTAL NOUVELLES ÉCHÉANCES</div>
                                    <div class="text-2xl font-extrabold text-violet-900">
                                        <span x-text="formatMontant(calculTotalNouvelles)"></span> FCFA
                                    </div>
                                </div>

                                <div class="rounded-xl p-4 border-2"
                                    :class="calculTotalNouvelles === selected.montantTotal
                                        ? 'bg-white border-emerald-400'
                                        : 'bg-white border-rose-400'">
                                    <div class="text-xs font-bold mb-1"
                                        :class="calculTotalNouvelles === selected.montantTotal ? 'text-emerald-700' : 'text-rose-700'">
                                        DIFFÉRENCE
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="text-2xl font-extrabold"
                                            :class="calculTotalNouvelles === selected.montantTotal ? 'text-emerald-900' : 'text-rose-900'">
                                            <span x-text="formatMontant(Math.abs(selected.montantTotal - calculTotalNouvelles))"></span> FCFA
                                        </div>
                                        <i class="fas text-xl"
                                            :class="calculTotalNouvelles === selected.montantTotal ? 'fa-check-circle text-emerald-500' : 'fa-times-circle text-rose-500'"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- TABLEAU NOUVELLES ÉCHÉANCES --}}
                            <div class="bg-white border-2 border-violet-300 rounded-xl overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-sm">
                                        <thead class="bg-gradient-to-r from-violet-100 to-purple-100">
                                            <tr>
                                                <th class="px-4 py-3 text-left font-bold text-violet-900">#</th>
                                                <th class="px-4 py-3 text-left font-bold text-violet-900">Date d'Échéance</th>
                                                <th class="px-4 py-3 text-left font-bold text-violet-900">Montant</th>
                                                <th class="px-4 py-3 text-center font-bold text-violet-900">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-if="nouvellesEcheances.length === 0">
                                                <tr>
                                                    <td colspan="4" class="px-4 py-8 text-center">
                                                        <i class="fas fa-calendar-xmark text-4xl text-gray-300 mb-2"></i>
                                                        <p class="text-gray-500 font-medium">Aucune nouvelle échéance</p>
                                                    </td>
                                                </tr>
                                            </template>

                                            <template x-for="(ec, index) in nouvellesEcheances" :key="index">
                                                <tr class="border-t border-violet-100 hover:bg-violet-50 transition">
                                                    <td class="px-4 py-3 font-bold text-violet-700" x-text="index + 1"></td>
                                                    <td class="px-4 py-3">
                                                        <input type="date"
                                                            x-model="ec.date_echeance"
                                                            class="border-2 border-violet-300 px-3 py-2 rounded-lg w-full focus:ring-2 focus:ring-violet-500">
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <input type="number"
                                                            x-model.number="ec.montant_attendu"
                                                            class="border-2 border-violet-300 px-3 py-2 rounded-lg w-full focus:ring-2 focus:ring-violet-500 font-semibold"
                                                            placeholder="Ex: 100000"
                                                            min="0"
                                                            step="1000">
                                                    </td>
                                                    <td class="px-4 py-3 text-center">
                                                        <button type="button"
                                                            @click="removeNouvelleEcheance(index)"
                                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg font-bold transition">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- FORMULAIRE AJOUT ÉCHÉANCE --}}
                            <div class="bg-white border-2 border-violet-300 rounded-xl p-5">
                                <h4 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                                    <i class="fas fa-plus-circle text-violet-600"></i>
                                    <span>Ajouter une Échéance</span>
                                </h4>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">
                                            <i class="fas fa-calendar-day text-violet-600 mr-1"></i>
                                            Date d'échéance
                                        </label>
                                        <input type="date"
                                            x-model="newDate"
                                            class="border-2 border-violet-300 px-4 py-2.5 rounded-lg w-full focus:ring-2 focus:ring-violet-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">
                                            <i class="fas fa-money-bill-wave text-violet-600 mr-1"></i>
                                            Montant (FCFA)
                                        </label>
                                        <input type="number"
                                            x-model.number="newMontant"
                                            class="border-2 border-violet-300 px-4 py-2.5 rounded-lg w-full focus:ring-2 focus:ring-violet-500"
                                            placeholder="Ex: 100000"
                                            min="0"
                                            step="1000">
                                    </div>
                                </div>

                                <button type="button"
                                    @click="addNouvelleEcheance"
                                    class="mt-4 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg transition-all w-full md:w-auto flex items-center justify-center gap-2">
                                    <i class="fas fa-plus"></i>
                                    <span>Ajouter l'Échéance</span>
                                </button>
                            </div>

                            {{-- BOUTON ENREGISTRER LES NOUVELLES ÉCHÉANCES --}}
                            <div class="flex justify-end gap-3 pt-4 border-t-2 border-orange-300">
                                <button type="button"
                                    @click="annulerReinitialisation"
                                    class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg transition-all flex items-center gap-2">
                                    <i class="fas fa-times"></i>
                                    <span>Annuler</span>
                                </button>

                                <button type="button"
                                    @click="enregistrerNouvellesEcheances"
                                    class="bg-gradient-to-r from-green-600 to-emerald-700 hover:from-green-700 hover:to-emerald-800 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all flex items-center gap-2"
                                    :disabled="nouvellesEcheances.length === 0 || calculTotalNouvelles !== selected.montantTotal"
                                    :class="(nouvellesEcheances.length === 0 || calculTotalNouvelles !== selected.montantTotal) ? 'opacity-50 cursor-not-allowed' : ''">
                                    <i class="fas fa-save"></i>
                                    <span>Enregistrer et Remplacer</span>
                                </button>
                            </div>

                        </div>
                    </div>

                    {{-- SECTION NOUVELLES ÉCHÉANCES (SI PAS D'ÉCHÉANCES EXISTANTES) --}}
                    <div x-show="echeances.length === 0">
                        <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <i class="fas fa-calendar-plus text-violet-600"></i>
                            <span>Nouvelles Échéances (<span x-text="nouvellesEcheances.length"></span>)</span>
                        </h3>

                        {{-- Tableau nouvelles échéances --}}
                        <div class="border-2 border-violet-200 rounded-xl overflow-hidden shadow-sm mb-4">
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-gradient-to-r from-violet-100 to-purple-100">
                                        <tr>
                                            <th class="px-4 py-3 text-left font-bold text-violet-900">#</th>
                                            <th class="px-4 py-3 text-left font-bold text-violet-900">Date d'Échéance</th>
                                            <th class="px-4 py-3 text-left font-bold text-violet-900">Montant</th>
                                            <th class="px-4 py-3 text-center font-bold text-violet-900">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        <template x-if="nouvellesEcheances.length === 0">
                                            <tr>
                                                <td colspan="4" class="px-4 py-10 text-center">
                                                    <i class="fas fa-calendar-xmark text-5xl text-gray-300 mb-3"></i>
                                                    <p class="text-gray-500 font-medium">Aucune échéance définie</p>
                                                    <p class="text-gray-400 text-sm mt-1">Ajoutez des échéances ci-dessous</p>
                                                </td>
                                            </tr>
                                        </template>

                                        <template x-for="(ec, index) in nouvellesEcheances" :key="index">
                                            <tr class="border-t border-violet-100 hover:bg-violet-50/50 transition">
                                                <td class="px-4 py-3 font-bold text-violet-700" x-text="index + 1"></td>
                                                <td class="px-4 py-3">
                                                    <input type="date"
                                                        :name="'dates[]'"
                                                        x-model="ec.date_echeance"
                                                        class="border-2 border-violet-300 px-3 py-2 rounded-lg w-full focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
                                                        required>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <input type="number"
                                                        :name="'montants[]'"
                                                        x-model.number="ec.montant_attendu"
                                                        class="border-2 border-violet-300 px-3 py-2 rounded-lg w-full focus:ring-2 focus:ring-violet-500 focus:border-violet-500 font-semibold"
                                                        placeholder="Ex: 100000"
                                                        min="0"
                                                        step="1000"
                                                        required>
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <button type="button"
                                                        @click="removeNouvelleEcheance(index)"
                                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg font-bold transition shadow-sm hover:shadow-md">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- AJOUTER ÉCHÉANCE --}}
                        <div class="bg-gradient-to-br from-violet-50 to-purple-50 border-2 border-violet-300 rounded-xl p-5 shadow-sm">
                            <h4 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <i class="fas fa-plus-circle text-violet-600"></i>
                                <span>Ajouter une Échéance</span>
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-calendar-day text-violet-600 mr-1"></i>
                                        Date d'échéance
                                    </label>
                                    <input type="date"
                                        x-model="newDate"
                                        class="border-2 border-violet-300 px-4 py-2.5 rounded-lg w-full focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-money-bill-wave text-violet-600 mr-1"></i>
                                        Montant (FCFA)
                                    </label>
                                    <input type="number"
                                        x-model.number="newMontant"
                                        class="border-2 border-violet-300 px-4 py-2.5 rounded-lg w-full focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
                                        placeholder="Ex: 100000"
                                        min="0"
                                        step="1000">
                                </div>
                            </div>

                            <button type="button"
                                @click="addNouvelleEcheance"
                                class="mt-4 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all w-full md:w-auto flex items-center justify-center gap-2">
                                <i class="fas fa-plus"></i>
                                <span>Ajouter l'Échéance</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            {{-- FOOTER FIXE --}}
            <div class="border-t-2 border-purple-200 px-6 py-4 bg-gradient-to-r from-purple-50 to-violet-50">
                <div class="flex flex-col lg:flex-row justify-end items-center gap-3">
                    <button type="button"
                        @click="closeModal"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
                        <i class="fas fa-times"></i>
                        <span>Fermer</span>
                    </button>

                    <button type="button"
                        x-show="selected.Engagement == 0 && (echeances.length > 0 || nouvellesEcheances.length > 0)"
                        @click="validerEngagementAdmin"
                        class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
                        <i class="fas fa-check-double"></i>
                        <span>Valider l'Engagement (Engagement = 1)</span>
                    </button>

                    <button type="submit"
                        class="bg-gradient-to-r from-purple-600 to-violet-700 hover:from-purple-700 hover:to-violet-800 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all flex items-center gap-2"
                        :disabled="nouvellesEcheances.length === 0 || calculTotalNouvelles !== selected.montantTotal"
                        :class="(nouvellesEcheances.length === 0 || calculTotalNouvelles !== selected.montantTotal) ? 'opacity-50 cursor-not-allowed' : ''">
                        <i class="fas fa-check-circle"></i>
                        <span>Enregistrer l'Échéancier</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
// Alpine.js component data
function echeancierData() {
    return {
        showModal: false,
        selected: {},
        echeances: [], // Échéances existantes (non modifiables)
        nouvellesEcheances: [], // Nouvelles échéances à ajouter
        modeEdition: false,
        newDate: '',
        newMontant: null,\n\n        openModal(detail) {\n            const { echeancier_id, auditeur_id, nom, prenoms, montantTotal, echeances, Engagement, Etat } = detail;\n            this.selected = {\n                echeancier_id,\n                auditeur_id,\n                nom,\n                prenoms,\n                montantTotal: Number(montantTotal),\n                Engagement: Engagement,\n                Etat: Etat\n            };\n            this.echeances = Array.isArray(echeances) ? JSON.parse(JSON.stringify(echeances)) : [];\n            this.showModal = true;\n            this.modeEdition = false;\n            this.nouvellesEcheances = [];\n            document.body.style.overflow = 'hidden';\n        },

        get calculTotal() {
            return this.echeances.reduce((sum, ec) => sum + (parseFloat(ec.montant_attendu) || 0), 0);
        },

        get calculTotalNouvelles() {
            return this.nouvellesEcheances.reduce((sum, ec) => sum + (parseFloat(ec.montant_attendu) || 0), 0);
        },

        formatMontant(montant) {
            return new Intl.NumberFormat('fr-FR').format(montant || 0);
        },

        addNouvelleEcheance() {
            if (!this.newDate || !this.newMontant || this.newMontant <= 0) {
                alert('⚠️ Veuillez remplir tous les champs correctement.');
                return;
            }

            this.nouvellesEcheances.push({
                date_echeance: this.newDate,
                montant_attendu: this.newMontant
            });

            this.newDate = '';
            this.newMontant = null;
        },

        removeNouvelleEcheance(index) {
            this.nouvellesEcheances.splice(index, 1);
        },

        annulerReinitialisation() {
            if (confirm('⚠️ Annuler la réinitialisation ?\n\nLes nouvelles échéances que vous avez ajoutées seront perdues.')) {
                this.modeEdition = false;
                this.nouvellesEcheances = [];
                this.newDate = '';
                this.newMontant = null;
            }
        },

        enregistrerNouvellesEcheances() {
            if (this.nouvellesEcheances.length === 0) {
                alert('⚠️ Vous devez ajouter au moins une échéance.');
                return;
            }

            if (this.calculTotalNouvelles !== this.selected.montantTotal) {
                alert(`⚠️ La somme des échéances (${this.formatMontant(this.calculTotalNouvelles)} FCFA) ne correspond pas au montant total (${this.formatMontant(this.selected.montantTotal)} FCFA).\n\nVeuillez corriger avant d'enregistrer.`);
                return;
            }

            if (!confirm('✅ Confirmer le remplacement des échéances ?\n\n• Les anciennes échéances seront SUPPRIMÉES\n• Les nouvelles échéances seront enregistrées\n• L\'engagement sera mis à 1 (validé)')) {
                return;
            }

            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';

            // Préparer les données
            const formData = {
                echeancier_id: this.selected.echeancier_id,
                echeances: this.nouvellesEcheances
            };

            fetch('{{ route("echeances.remplacer") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ ' + data.message);
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            })
            .catch(error => {
                alert('❌ Erreur lors de l\'enregistrement.');
                console.error('Erreur:', error);
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            });
        },

        validerEngagementAdmin() {
            if (!confirm('✅ Valider définitivement cet engagement ?\n\nCela verrouillera l\'échéancier pour l\'auditeur.')) {
                return;
            }

            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Validation...';

            fetch('{{ route("engagement.valider") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    echeancier_id: this.selected.echeancier_id
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ ' + data.message);
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            })
            .catch(error => {
                alert('❌ Erreur lors de la validation.');
                console.error('Erreur:', error);
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            });
        },

        validateForm(e) {
            e.preventDefault();

            if (this.nouvellesEcheances.length === 0) {
                alert('⚠️ Vous devez ajouter au moins une échéance.');
                return;
            }

            if (this.calculTotalNouvelles !== this.selected.montantTotal) {
                alert(`⚠️ La somme des échéances (${this.formatMontant(this.calculTotalNouvelles)} FCFA) ne correspond pas au montant total (${this.formatMontant(this.selected.montantTotal)} FCFA).\n\nVeuillez corriger avant d'enregistrer.`);
                return;
            }

            if (!confirm('✅ Confirmer l\'enregistrement de ces échéances ?\n\nL\'engagement sera automatiquement validé (Engagement = 1).')) {
                return;
            }

            e.target.submit();
        },

        copierVersNouvellesEcheances() {
            this.modeEdition = true;
            // Copie profonde des échéances existantes vers les nouvelles
            this.nouvellesEcheances = JSON.parse(JSON.stringify(this.echeances));
            this.newDate = '';
            this.newMontant = null;
        },

        deverrouillerEngagement() {
            if (!confirm('⚠️ Déverrouiller cet engagement ?\n\nCela permettra à l\'auditeur de modifier à nouveau son échéancier.\nL\'état repassera en "En Attente".')) {
                return;
            }

            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Action en cours...';

            fetch('{{ route("engagement.reinitialiser") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    echeancier_id: this.selected.echeancier_id
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ ' + data.message);
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            })
            .catch(error => {
                alert('❌ Erreur lors du déverrouillage.');
                console.error('Erreur:', error);
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            });
        },

        closeModal() {
            this.showModal = false;
            this.modeEdition = false;
            this.nouvellesEcheances = [];
            document.body.style.overflow = 'auto';
        }
    };
}
</script>
