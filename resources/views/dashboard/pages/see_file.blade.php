@extends('dashboard.layouts.dashboard')

@section('title', 'Voir Fichiers')

@section('content')

<style>
[x-cloak] { display: none !important; }
</style>

<div x-data="fichierApp()" class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Fichiers de la Messagerie
                </h1>
                <p class="text-white/80 text-sm">Gérez les fichiers partagés</p>
            </div>
            <a href="{{ route('Add_files') }}" class="bg-white text-[#b31c79] hover:bg-gray-100 px-4 py-2 rounded-lg text-sm flex items-center space-x-2 mt-2 md:mt-0 shadow">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajouter</span>
            </a>
        </div>
    </div>

    {{-- STATISTIQUES --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-3 text-white shadow">
            <p class="text-blue-100 text-xs uppercase mb-1">Total</p>
            <h3 class="text-2xl font-bold" x-text="stats.total"></h3>
        </div>
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-3 text-white shadow">
            <p class="text-green-100 text-xs uppercase mb-1">Actifs</p>
            <h3 class="text-2xl font-bold" x-text="stats.actifs"></h3>
        </div>
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg p-3 text-white shadow">
            <p class="text-orange-100 text-xs uppercase mb-1">Programmés</p>
            <h3 class="text-2xl font-bold" x-text="stats.programmes"></h3>
        </div>
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg p-3 text-white shadow">
            <p class="text-red-100 text-xs uppercase mb-1">Expirés</p>
            <h3 class="text-2xl font-bold" x-text="stats.expires"></h3>
        </div>
    </div>

    {{-- FILTRES --}}
    <div class="bg-white rounded-lg shadow p-3">
        <div class="flex flex-col md:flex-row gap-3">
            <input type="text" x-model="searchTerm" placeholder="Rechercher..."
                   class="flex-1 border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]">
            <select x-model="filterStatus" class="md:w-48 border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]">
                <option value="all">Tous</option>
                <option value="actif">Actifs</option>
                <option value="programme">Programmés</option>
                <option value="expire">Expirés</option>
            </select>
        </div>
    </div>

    {{-- TABLEAU --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] text-white">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs">ID</th>
                        <th class="px-3 py-2 text-left text-xs">Titre</th>
                        <th class="px-3 py-2 text-left text-xs">Classes</th>
                        <th class="px-3 py-2 text-left text-xs">Dates</th>
                        <th class="px-3 py-2 text-left text-xs">Statut</th>
                        <th class="px-3 py-2 text-left text-xs">Fichier</th>
                        <th class="px-3 py-2 text-left text-xs">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <template x-for="fichier in filteredFichiers" :key="fichier.id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 font-mono" x-text="fichier.id"></td>
                            <td class="px-3 py-2">
                                <div class="font-semibold" x-text="fichier.titre"></div>
                                <div class="text-xs text-gray-500 truncate max-w-xs" x-text="fichier.texte || '...'"></div>
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex flex-wrap gap-1">
                                    <template x-for="classe in fichier.classes.slice(0,2)" :key="classe.id">
                                        <span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded text-xs" x-text="classe.nom"></span>
                                    </template>
                                    <span x-show="fichier.classes.length>2" class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-xs" x-text="'+'+(fichier.classes.length-2)"></span>
                                </div>
                            </td>
                            <td class="px-3 py-2 text-xs">
                                <div><span class="text-gray-500">Début:</span> <span x-text="formatDate(fichier.date_affichage)||'Immédiat'"></span></div>
                                <div><span class="text-gray-500">Fin:</span> <span x-text="formatDate(fichier.date_suppression)||'Permanent'"></span></div>
                            </td>
                            <td class="px-3 py-2">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap"
                                      :class="getStatusClass(fichier)" x-text="getStatusLabel(fichier)"></span>
                            </td>
                            <td class="px-3 py-2">
                                <a x-show="fichier.file_path" :href="'/fichiers/'+fichier.file_path" target="_blank"
                                   class="text-blue-600 hover:text-blue-800 text-xs flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    PDF
                                </a>
                            </td>
                            <td class="px-3 py-2">
                                <button @click="viewDetails(fichier)" class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs hover:bg-purple-200">
                                    Détails
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- MESSAGE SI AUCUN --}}
        <template x-if="filteredFichiers.length === 0">
            <div class="p-8 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-gray-500">Aucun fichier trouvé</p>
            </div>
        </template>
    </div>

    {{-- MODAL DÉTAILS (version simplifiée) --}}
    <div x-show="showModal"
         x-cloak
         @click.self="showModal = false"
         class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] p-4 text-white flex justify-between items-center">
                <div>
                    <h3 class="font-bold" x-text="selectedFichier?.titre"></h3>
                    <p class="text-xs opacity-80">ID: <span x-text="selectedFichier?.id"></span></p>
                </div>
                <button @click="showModal = false" class="hover:bg-white/20 rounded-lg p-1">&times;</button>
            </div>

            {{-- Contenu --}}
            <div class="p-4 overflow-y-auto max-h-[calc(90vh-120px)] space-y-3">
                <div x-show="selectedFichier?.texte" class="bg-gray-50 p-3 rounded">
                    <p class="text-xs font-semibold text-gray-600 mb-1">Description</p>
                    <p class="text-sm" x-text="selectedFichier?.texte"></p>
                </div>

                <div x-show="selectedFichier?.message" class="bg-purple-50 p-3 rounded">
                    <p class="text-xs font-semibold text-purple-600 mb-1">Message</p>
                    <p class="text-sm" x-text="selectedFichier?.message"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-gray-50 p-2 rounded">
                        <p class="text-xs text-gray-500">Affichage</p>
                        <p class="text-sm font-semibold" x-text="formatDate(selectedFichier?.date_affichage)||'Immédiat'"></p>
                    </div>
                    <div class="bg-gray-50 p-2 rounded">
                        <p class="text-xs text-gray-500">Suppression</p>
                        <p class="text-sm font-semibold" x-text="formatDate(selectedFichier?.date_suppression)||'Permanent'"></p>
                    </div>
                </div>

                <div x-show="selectedFichier?.signature" class="bg-amber-50 p-3 rounded">
                    <p class="text-xs font-semibold text-amber-600 mb-1">Signé par</p>
                    <p class="text-sm italic" x-text="selectedFichier?.signature"></p>
                </div>

                <div class="bg-gray-50 p-3 rounded">
                    <p class="text-xs font-semibold text-gray-600 mb-2">Classes concernées</p>
                    <div class="flex flex-wrap gap-1">
                        <template x-for="classe in selectedFichier?.classes" :key="classe.id">
                            <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs" x-text="classe.nom"></span>
                        </template>
                    </div>
                </div>

                <div x-show="selectedFichier?.file_path" class="bg-green-50 p-3 rounded">
                    <a :href="'/fichiers/'+selectedFichier.file_path" target="_blank"
                       class="inline-flex items-center px-3 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Télécharger
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript (inchangé) --}}
<script>
function fichierApp() {
    const fichiers = @json($fichiers);

    return {
        fichiers: fichiers,
        searchTerm: '',
        filterStatus: 'all',
        showModal: false,
        selectedFichier: null,

        get stats() {
            const now = new Date();
            const total = this.fichiers.length;
            const actifs = this.fichiers.filter(f => this.isActif(f, now)).length;
            const programmes = this.fichiers.filter(f => this.isProgramme(f, now)).length;
            const expires = this.fichiers.filter(f => this.isExpire(f, now)).length;
            return {total, actifs, programmes, expires};
        },

        get filteredFichiers() {
            let list = this.fichiers;
            if (this.filterStatus !== 'all') {
                const now = new Date();
                list = list.filter(f => {
                    if (this.filterStatus === 'actif') return this.isActif(f, now);
                    if (this.filterStatus === 'programme') return this.isProgramme(f, now);
                    if (this.filterStatus === 'expire') return this.isExpire(f, now);
                });
            }
            if (this.searchTerm) {
                const term = this.searchTerm.toLowerCase();
                list = list.filter(f =>
                    (f.titre?.toLowerCase().includes(term)) ||
                    (f.texte?.toLowerCase().includes(term)) ||
                    (f.message?.toLowerCase().includes(term))
                );
            }
            return list;
        },

        isActif(f, now) {
            const debut = f.date_affichage ? new Date(f.date_affichage) : null;
            const fin = f.date_suppression ? new Date(f.date_suppression) : null;
            return (!debut || now >= debut) && (!fin || now <= fin);
        },

        isProgramme(f, now) {
            const debut = f.date_affichage ? new Date(f.date_affichage) : null;
            return debut && now < debut;
        },

        isExpire(f, now) {
            const fin = f.date_suppression ? new Date(f.date_suppression) : null;
            return fin && now > fin;
        },

        getStatusLabel(f) {
            const now = new Date();
            if (this.isExpire(f, now)) return 'Expiré';
            if (this.isProgramme(f, now)) return 'Programmé';
            if (this.isActif(f, now)) return 'Actif';
            return 'Indéfini';
        },

        getStatusClass(f) {
            const now = new Date();
            if (this.isExpire(f, now)) return 'bg-red-100 text-red-700';
            if (this.isProgramme(f, now)) return 'bg-orange-100 text-orange-700';
            if (this.isActif(f, now)) return 'bg-green-100 text-green-700';
            return 'bg-gray-100 text-gray-700';
        },

        formatDate(date) {
            if (!date) return null;
            return new Date(date).toLocaleDateString('fr-FR', {day:'2-digit', month:'2-digit', year:'numeric'});
        },

        viewDetails(f) {
            this.selectedFichier = f;
            this.showModal = true;
        }
    };
}
</script>

@endsection
