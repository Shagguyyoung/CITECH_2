{{-- resources/views/dashboard/partials/modal-profil-complet.blade.php --}}

<div x-show="showProfilModal"
     x-transition.opacity
     @click.self="closeProfilModal()"
     class="fixed inset-0 bg-black bg-opacity-60 z-[60] flex items-center justify-center p-4"
     style="display: none;">

    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] overflow-y-auto">

        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-6 py-4 flex justify-between items-center sticky top-0">
            <div>
                <h2 class="text-2xl font-bold"><i class="fas fa-user-circle mr-2"></i>Profil Complet de l'Auditeur</h2>
                <p class="text-blue-100 text-sm">
                    Matricule: <span x-text="profilData.matricule"></span> |
                    <span x-text="profilData.nom + ' ' + profilData.prenoms"></span>
                </p>
            </div>
            <button @click="closeProfilModal()" class="text-white hover:text-gray-200 text-3xl">&times;</button>
        </div>

        {{-- CORPS --}}
        <div class="p-6 space-y-8">

            {{-- INFOS PERSONNELLES --}}
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-4 border-b-2 border-blue-600 pb-2">
                    <i class="fas fa-id-card mr-2"></i>Informations Personnelles
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="(value, key) in profilData.infosPersonnelles" :key="key">
                        <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                            <label class="text-sm font-semibold text-gray-600 block mb-1" x-text="value.label"></label>
                            <p class="text-lg font-medium" x-text="value.valeur || 'Non renseigné'"></p>
                        </div>
                    </template>
                </div>
            </div>

            {{-- PARCOURS UNIVERSITAIRE --}}
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-4 border-b-2 border-green-600 pb-2">
                    <i class="fas fa-graduation-cap mr-2"></i>Parcours Universitaire
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full border text-sm">
                        <thead class="bg-green-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold border">Diplôme</th>
                                <th class="px-4 py-3 text-left font-semibold border">Université</th>
                                <th class="px-4 py-3 text-left font-semibold border">Niveau BAC</th>
                                <th class="px-4 py-3 text-left font-semibold border">Année</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-if="!profilData.parcoursUniversitaires || profilData.parcoursUniversitaires.length === 0">
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500 border">
                                        Aucun parcours universitaire enregistré
                                    </td>
                                </tr>
                            </template>
                            <template x-for="(parcours, index) in profilData.parcoursUniversitaires" :key="index">
                                <tr class="border-t hover:bg-gray-50" :class="index % 2 === 0 ? '' : 'bg-gray-50'">
                                    <td class="px-4 py-3 border" x-text="parcours.diplome"></td>
                                    <td class="px-4 py-3 border" x-text="parcours.universite"></td>
                                    <td class="px-4 py-3 border" x-text="parcours.niveau_bac || '-'"></td>
                                    <td class="px-4 py-3 border" x-text="parcours.annee"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PARCOURS PROFESSIONNEL --}}
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-4 border-b-2 border-purple-600 pb-2">
                    <i class="fas fa-briefcase mr-2"></i>Parcours Professionnel
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full border text-sm">
                        <thead class="bg-purple-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold border">Fonction</th>
                                <th class="px-4 py-3 text-left font-semibold border">Employeur</th>
                                <th class="px-4 py-3 text-left font-semibold border">Contact</th>
                                <th class="px-4 py-3 text-left font-semibold border">Expérience</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-if="!profilData.parcoursProfessionnels || profilData.parcoursProfessionnels.length === 0">
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500 border">
                                        Aucun parcours professionnel enregistré
                                    </td>
                                </tr>
                            </template>
                            <template x-for="(parcours, index) in profilData.parcoursProfessionnels" :key="index">
                                <tr class="border-t hover:bg-gray-50" :class="index % 2 === 0 ? '' : 'bg-gray-50'">
                                    <td class="px-4 py-3 border" x-text="parcours.fonction_occupee"></td>
                                    <td class="px-4 py-3 border">
                                        <div x-text="parcours.nom_employeur" class="font-medium"></div>
                                        <div x-text="parcours.adresse_employeur" class="text-xs text-gray-500"></div>
                                    </td>
                                    <td class="px-4 py-3 border">
                                        <div x-text="parcours.telephone_bureau" class="text-sm"></div>
                                        <div x-text="parcours.email_employeur" class="text-xs text-gray-500"></div>
                                    </td>
                                    <td class="px-4 py-3 border" x-text="parcours.annees_experience + ' ans'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- FORMATIONS COMPLÉMENTAIRES --}}
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-4 border-b-2 border-orange-600 pb-2">
                    <i class="fas fa-certificate mr-2"></i>Formations Complémentaires
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full border text-sm">
                        <thead class="bg-orange-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold border">Formation/Certificat</th>
                                <th class="px-4 py-3 text-left font-semibold border">Institution</th>
                                <th class="px-4 py-3 text-left font-semibold border">Année</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-if="!profilData.formations || profilData.formations.length === 0">
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500 border">
                                        Aucune formation complémentaire enregistrée
                                    </td>
                                </tr>
                            </template>
                            <template x-for="(formation, index) in profilData.formations" :key="index">
                                <tr class="border-t hover:bg-gray-50" :class="index % 2 === 0 ? '' : 'bg-gray-50'">
                                    <td class="px-4 py-3 border" x-text="formation.formation_certificat"></td>
                                    <td class="px-4 py-3 border" x-text="formation.institution_delivrante"></td>
                                    <td class="px-4 py-3 border" x-text="formation.annee"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t">
            <button @click="closeProfilModal()" class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold">
                <i class="fas fa-times mr-2"></i>Fermer
            </button>
            <button class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
        </div>

    </div>
</div>
