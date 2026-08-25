@extends('dashboard.layouts.dashboard')

@section('title', 'E-projets')

@section('content')

<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- ALERTE D'ERREUR GLOBALE --}}
    <div id="globalErrorAlert" class="hidden fixed top-4 left-1/2 transform -translate-x-1/2 z-[100] w-full max-w-md">
        <div class="bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span id="globalErrorMsg" class="text-sm flex-1"></span>
            <button onclick="closeGlobalError()" class="text-white/80 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                    Gestion des E-projets
                </h1>
                <p class="text-white/80 text-sm">Projets d'entreprise et études de cas</p>
            </div>
            <button onclick="openModal('add')" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm flex items-center space-x-2 mt-2 md:mt-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajouter un e-projet</span>
            </button>
        </div>
    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#b31c79]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total e-projets</p>
                    <p class="text-2xl font-bold text-gray-800 stats-total">{{ $eprojets->total() }}</p>
                </div>
                <div class="bg-pink-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#b31c79]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Écoles</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $ecoles->count() }}</p>
                </div>
                <div class="bg-pink-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#b31c79]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Années</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $annees->count() }}</p>
                </div>
                <div class="bg-pink-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#b31c79]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Documents</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $eprojets->sum(fn($e) => $e->documents->count()) }}</p>
                </div>
                <div class="bg-pink-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLEAU --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">
        <div class="px-4 py-3 border-b bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <h2 class="text-lg font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Liste des e-projets
                </h2>
                <div class="relative">
                    <input type="text" id="searchInput" onkeyup="filterTable()"
                           placeholder="Rechercher..."
                           class="w-full md:w-64 pl-10 pr-3 py-2 border-2 border-gray-200 rounded-lg text-sm focus:border-[#b31c79] outline-none">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Titre</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Filière</th>
                        
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Année</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Documents</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="divide-y divide-gray-200">
                    @forelse($eprojets as $i => $p)
                    <tr id="eprojet-row-{{ $p->id }}" class="hover:bg-gray-50 transition"
                        data-search="{{ strtolower($p->titre . ' ' . ($p->filiere->nom ?? '') . ' ' . ($p->client ?? '')) }}">
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $eprojets->firstItem() + $i }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $p->titre }}</div>
                            @if($p->description)
                                <div class="text-xs text-gray-500 mt-1">{{ Str::limit($p->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">
                                {{ $p->filiere->nom ?? '—' }}
                            </span>
                        </td>
                        
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $p->annee ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @php
                                $statusColors = [
                                    'en_cours' => 'bg-yellow-100 text-yellow-700',
                                    'termine' => 'bg-green-100 text-green-700',
                                    'archive' => 'bg-gray-100 text-gray-700'
                                ];
                                $statusLabels = [
                                    'en_cours' => 'En cours',
                                    'termine' => 'Terminé',
                                    'archive' => 'Archivé'
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full {{ $statusColors[$p->statut] ?? 'bg-gray-100' }}">
                                {{ $statusLabels[$p->statut] ?? $p->statut }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse($p->documents as $doc)
                                    <a href="{{ route('eprojet.document', $doc->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded bg-gray-100 text-gray-600 hover:bg-gray-200"
                                       title="{{ $doc->nom_original }}">
                                        {{ $doc->icone }} {{ $doc->type_fichier }}
                                    </a>
                                @empty
                                    <span class="text-xs text-gray-400">—</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button onclick='openEditModal(@json($p))'
                                        class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                        title="Modifier">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button onclick="openDeleteModal({{ $p->id }}, '{{ addslashes($p->titre) }}')"
                                        class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition"
                                        title="Supprimer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p>Aucun e-projet enregistré</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($eprojets->hasPages())
        <div class="px-4 py-3 border-t">
            {{ $eprojets->links() }}
        </div>
        @endif
    </div>
</div>

{{-- MODAL AJOUT/MODIFICATION --}}
<div id="eprojetModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-6 py-4 flex justify-between items-center">
            <h2 id="modalTitle" class="text-xl font-bold text-white">Nouveau E-projet</h2>
            <button onclick="closeModal('eprojetModal')" class="text-white/80 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div id="formErrors" class="hidden mx-6 mt-4 bg-red-50 border-l-4 border-red-500 p-3 rounded">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-500 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-red-700">
                    <ul id="errorsList" class="list-disc pl-4 space-y-1"></ul>
                </div>
            </div>
        </div>

        <form id="eprojetForm" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="eprojetId">
            <input type="hidden" id="formMethod" value="POST">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Titre <span class="text-red-500">*</span></label>
                <input type="text" name="titre" id="fTitre" required
                       class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" id="fDescription" rows="3"
                          class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Année</label>
                    <input type="number" name="annee" id="fAnnee" min="1990" max="2099"
                           class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none">
                </div>
               
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Statut</label>
                <select name="statut" id="fStatut"
                        class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none">
                    <option value="termine">Terminé</option>
                   
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">École <span class="text-red-500">*</span></label>
                    <select name="ecole_id" id="fEcole" required onchange="loadFilieres()"
                            class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none">
                        <option value="">-- Sélectionner --</option>
                        @foreach($ecoles as $ecole)
                            <option value="{{ $ecole->id }}">{{ $ecole->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Filière <span class="text-red-500">*</span></label>
                    <select name="filiere_id" id="fFiliere" required onchange="loadAuditeurs()" disabled
                            class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none">
                        <option value="">-- Choisir une école d'abord --</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Auditeurs associés</label>
                <div class="border-2 border-gray-200 rounded-lg overflow-hidden">
                    <div class="p-3 border-b bg-gray-50">
                        <div class="relative">
                            <input type="text" id="auditeurSearch" placeholder="Rechercher par matricule ou nom..."
                                   class="w-full pl-8 pr-3 py-1.5 border border-gray-300 rounded-lg text-sm"
                                   onkeyup="filterAuditeurs()" disabled>
                            <svg class="absolute left-2 top-2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div id="auditeurList" class="max-h-48 overflow-y-auto">
                        <div class="p-4 text-center text-gray-400 text-sm">Sélectionnez une filière</div>
                    </div>
                    <div class="p-3 border-t bg-gray-50 text-sm text-gray-600">
                        <span id="selectedCount">0</span> auditeur(s) sélectionné(s)
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Documents</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
                    <div id="documentsList" class="space-y-2 mb-3">
                        <!-- Les documents existants apparaîtront ici -->
                    </div>
                    <button type="button" onclick="addDocumentField()"
                            class="text-[#b31c79] hover:text-[#9c1863] text-sm flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter un document
                    </button>
                    <p class="text-xs text-gray-500 mt-2">Tous types de fichiers acceptés (PDF, DOC, JPG, ZIP, etc.) - max 50MB par fichier</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="closeModal('eprojetModal')"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-sm">
                    Annuler
                </button>
                <button type="submit" id="submitBtn"
                        class="px-5 py-2 bg-gradient-to-r from-[#b31c79] to-[#9c1863] hover:from-[#9c1863] hover:to-[#8a2c66] text-white rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL SUPPRESSION --}}
<div id="deleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full">
        <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">Confirmation de suppression</h2>
        </div>
        <div class="p-6 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Supprimer cet e-projet ?</h3>
            <p class="text-gray-500 text-sm">L'e-projet <strong id="delTitle" class="text-gray-800"></strong> sera définitivement supprimé avec tous ses documents associés.</p>
        </div>
        <div class="flex justify-end gap-3 p-6 pt-0">
            <button onclick="closeModal('deleteModal')"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-sm">
                Annuler
            </button>
            <button id="confirmDelBtn" onclick="confirmDelete()"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm">
                Supprimer
            </button>
        </div>
    </div>
</div>

{{-- TOAST NOTIFICATION --}}
<div id="toast" class="fixed bottom-4 right-4 z-50 hidden">
    <div class="bg-gray-800 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 min-w-[250px]">
        <span id="toastIcon"></span>
        <span id="toastMsg" class="text-sm"></span>
    </div>
</div>

<script>
const BASE_URL = '{{ url("") }}';
let deleteId = null;
let allAuditeurs = [];
let documentIndex = 0;
let existingDocuments = [];

function showGlobalError(message) {
    const errorDiv = document.getElementById('globalErrorAlert');
    const errorMsg = document.getElementById('globalErrorMsg');
    errorMsg.textContent = message;
    errorDiv.classList.remove('hidden');
    setTimeout(() => closeGlobalError(), 5000);
}

function closeGlobalError() {
    document.getElementById('globalErrorAlert').classList.add('hidden');
}

function showToast(type, message) {
    const toast = document.getElementById('toast');
    const icon = document.getElementById('toastIcon');
    const msg = document.getElementById('toastMsg');

    if (type === 'success') {
        icon.innerHTML = '<svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    } else {
        icon.innerHTML = '<svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    }
    msg.textContent = message;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 3000);
}

function addDocumentField() {
    const container = document.getElementById('documentsList');
    const newIndex = documentIndex++;

    const div = document.createElement('div');
    div.className = 'flex gap-2 items-start p-2 bg-gray-50 rounded-lg';
    div.id = `doc-field-${newIndex}`;
    div.innerHTML = `
        <div class="flex-1">
            <input type="file" name="documents[]" id="doc_${newIndex}"
                   class="w-full text-sm border border-gray-300 rounded p-1.5"
                   onchange="updateDocName(${newIndex})"
                   accept=".*">
            <input type="text" name="doc_descriptions[${newIndex}]" placeholder="Description (optionnelle)"
                   class="w-full mt-1 text-sm border border-gray-200 rounded p-1.5">
        </div>
        <button type="button" onclick="document.getElementById('doc-field-${newIndex}').remove()"
                class="text-red-500 hover:text-red-700 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    `;
    container.appendChild(div);
}

function updateDocName(index) {
    const input = document.getElementById(`doc_${index}`);
    if (input && input.files[0]) {
        const fileName = input.files[0].name;
        const label = input.parentElement.querySelector('.text-xs');
        if (!label) {
            const nameSpan = document.createElement('div');
            nameSpan.className = 'text-xs text-gray-500 mt-1';
            nameSpan.textContent = fileName;
            input.parentElement.appendChild(nameSpan);
        } else {
            label.textContent = fileName;
        }
    }
}

function renderExistingDocuments(documents) {
    const container = document.getElementById('documentsList');
    container.innerHTML = '';
    documentIndex = 0;
    existingDocuments = documents;

    if (documents && documents.length > 0) {
        documents.forEach(doc => {
            const div = document.createElement('div');
            div.className = 'flex gap-2 items-start p-2 bg-green-50 rounded-lg border border-green-200';
            div.id = `existing-doc-${doc.id}`;
            div.innerHTML = `
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-lg">${doc.icone}</span>
                        <span class="text-sm font-medium">${doc.nom_original}</span>
                        <span class="text-xs text-gray-500">(${doc.taille_formatee})</span>
                    </div>
                    <input type="text" name="doc_descriptions[${doc.id}]" value="${doc.description || ''}"
                           placeholder="Description"
                           class="w-full text-sm border border-gray-200 rounded p-1.5">
                    <input type="hidden" name="keep_document_${doc.id}" value="1">
                </div>
                <button type="button" onclick="markDocumentForDeletion(${doc.id})"
                        class="text-red-500 hover:text-red-700 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            `;
            container.appendChild(div);
        });
    }

    // Ajouter un champ pour nouveau document
    addDocumentField();
}

function markDocumentForDeletion(docId) {
    if (confirm('Supprimer ce document définitivement ?')) {
        const docDiv = document.getElementById(`existing-doc-${docId}`);
        if (docDiv) {
            // Ajouter un champ caché pour indiquer la suppression
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'documents_to_delete[]';
            hiddenInput.value = docId;
            docDiv.appendChild(hiddenInput);
            docDiv.style.opacity = '0.5';
            docDiv.style.backgroundColor = '#fef2f2';

            // Désactiver les champs
            const inputs = docDiv.querySelectorAll('input');
            inputs.forEach(input => {
                if (input.type !== 'hidden') input.disabled = true;
            });

            // Changer le bouton en annuler
            const btn = docDiv.querySelector('button');
            btn.onclick = () => cancelDocumentDeletion(docId);
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
            btn.classList.remove('text-red-500', 'hover:text-red-700');
            btn.classList.add('text-gray-500', 'hover:text-gray-700');
        }
    }
}

function cancelDocumentDeletion(docId) {
    const docDiv = document.getElementById(`existing-doc-${docId}`);
    if (docDiv) {
        const hiddenInput = docDiv.querySelector('input[name="documents_to_delete[]"]');
        if (hiddenInput) hiddenInput.remove();
        docDiv.style.opacity = '1';
        docDiv.style.backgroundColor = '#f0fdf4';

        // Réactiver les champs
        const inputs = docDiv.querySelectorAll('input');
        inputs.forEach(input => {
            if (input.type !== 'hidden') input.disabled = false;
        });

        // Remettre le bouton original
        const btn = docDiv.querySelector('button');
        btn.onclick = () => markDocumentForDeletion(docId);
        btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';
        btn.classList.remove('text-gray-500', 'hover:text-gray-700');
        btn.classList.add('text-red-500', 'hover:text-red-700');
    }
}

function openModal(mode) {
    document.getElementById('formErrors').classList.add('hidden');
    document.getElementById('eprojetForm').reset();
    document.getElementById('eprojetId').value = '';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('documentsList').innerHTML = '';
    documentIndex = 0;
    existingDocuments = [];
    document.getElementById('selectedCount').textContent = '0';
    document.getElementById('fFiliere').disabled = true;
    document.getElementById('fFiliere').innerHTML = '<option value="">-- Choisir une école d\'abord --</option>';
    document.getElementById('auditeurSearch').disabled = true;
    document.getElementById('auditeurList').innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Sélectionnez une filière</div>';
    document.getElementById('modalTitle').innerHTML = mode === 'add' ? 'Nouvel E-projet' : 'Modifier l\'E-projet';

    if (mode === 'add') {
        addDocumentField();
    }

    document.getElementById('eprojetModal').classList.remove('hidden');
    document.getElementById('eprojetModal').classList.add('flex');
}

async function openEditModal(eprojet) {
    openModal('edit');

    document.getElementById('eprojetId').value = eprojet.id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('fTitre').value = eprojet.titre || '';
    document.getElementById('fDescription').value = eprojet.description || '';
    document.getElementById('fAnnee').value = eprojet.annee || '';
    document.getElementById('fClient').value = eprojet.client || '';
    document.getElementById('fStatut').value = eprojet.statut || 'termine';

    if (eprojet.filiere && eprojet.filiere.ecole_id) {
        document.getElementById('fEcole').value = eprojet.filiere.ecole_id;
        await loadFilieresWithCallback(eprojet.filiere.ecole_id, async () => {
            const filiereSelect = document.getElementById('fFiliere');
            filiereSelect.value = eprojet.filiere_id;
            if (eprojet.filiere_id) {
                const preselectedIds = eprojet.auditeurs ? eprojet.auditeurs.map(a => a.id_auditeur) : [];
                await loadAuditeursWithPreselected(eprojet.filiere_id, preselectedIds);
            }
        });
    }

    // Afficher les documents existants
    if (eprojet.documents && eprojet.documents.length > 0) {
        renderExistingDocuments(eprojet.documents);
    } else {
        addDocumentField();
    }
}

async function loadFilieresWithCallback(ecoleId, callback) {
    const sel = document.getElementById('fFiliere');
    sel.disabled = true;
    sel.innerHTML = '<option value="">Chargement...</option>';

    try {
        const res = await fetch(`${BASE_URL}/admin/api/ecoles/${ecoleId}/filieres`);
        const data = await res.json();
        sel.innerHTML = '<option value="">-- Sélectionner --</option>';
        data.forEach(f => {
            const opt = document.createElement('option');
            opt.value = f.id;
            opt.textContent = f.nom;
            sel.appendChild(opt);
        });
        sel.disabled = false;
        if (callback) callback();
    } catch (error) {
        sel.innerHTML = '<option value="">Erreur de chargement</option>';
        console.error('Erreur:', error);
    }
}

async function loadAuditeursWithPreselected(filiereId, preselected) {
    const list = document.getElementById('auditeurList');
    const search = document.getElementById('auditeurSearch');
    list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Chargement...</div>';
    search.disabled = true;

    if (!filiereId) {
        list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Sélectionnez une filière</div>';
        return;
    }

    try {
        const res = await fetch(`${BASE_URL}/admin/api/filieres/${filiereId}/auditeurs`);
        allAuditeurs = await res.json();
        renderAuditeurs(allAuditeurs, preselected);
        search.disabled = false;
    } catch (error) {
        list.innerHTML = '<div class="p-4 text-center text-red-500 text-sm">Erreur de chargement</div>';
        console.error('Erreur:', error);
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}

function openDeleteModal(id, title) {
    deleteId = id;
    document.getElementById('delTitle').textContent = title;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

async function loadFilieres() {
    const ecoleId = document.getElementById('fEcole').value;
    const sel = document.getElementById('fFiliere');
    sel.disabled = true;
    sel.innerHTML = '<option value="">Chargement...</option>';

    document.getElementById('auditeurList').innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Sélectionnez une filière</div>';
    document.getElementById('auditeurSearch').disabled = true;

    if (!ecoleId) {
        sel.innerHTML = '<option value="">-- Choisir une école d\'abord --</option>';
        return;
    }

    try {
        const res = await fetch(`${BASE_URL}/admin/api/ecoles/${ecoleId}/filieres`);
        const data = await res.json();
        sel.innerHTML = '<option value="">-- Sélectionner --</option>';
        data.forEach(f => {
            const opt = document.createElement('option');
            opt.value = f.id;
            opt.textContent = f.nom;
            sel.appendChild(opt);
        });
        sel.disabled = false;
    } catch (error) {
        sel.innerHTML = '<option value="">Erreur de chargement</option>';
        console.error('Erreur:', error);
    }
}

async function loadAuditeurs() {
    const filiereId = document.getElementById('fFiliere').value;
    const list = document.getElementById('auditeurList');
    const search = document.getElementById('auditeurSearch');
    list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Chargement...</div>';
    search.disabled = true;

    if (!filiereId) {
        list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Sélectionnez une filière</div>';
        return;
    }

    try {
        const res = await fetch(`${BASE_URL}/admin/api/filieres/${filiereId}/auditeurs`);
        allAuditeurs = await res.json();
        renderAuditeurs(allAuditeurs, []);
        search.disabled = false;
    } catch (error) {
        list.innerHTML = '<div class="p-4 text-center text-red-500 text-sm">Erreur de chargement</div>';
        console.error('Erreur:', error);
    }
}

function renderAuditeurs(auditeurs, preselected = []) {
    const list = document.getElementById('auditeurList');
    if (!auditeurs.length) {
        list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Aucun auditeur trouvé</div>';
        return;
    }

    list.innerHTML = auditeurs.map(a => {
        const checked = preselected.includes(a.id_auditeur) ? 'checked' : '';
        return `
            <div class="flex items-center gap-3 px-3 py-2 hover:bg-gray-50 border-b">
                <input type="checkbox" name="auditeur_ids[]" value="${a.id_auditeur}" ${checked}
                       onchange="updateSelectedCount()" class="w-4 h-4 text-[#b31c79] rounded">
                <span class="text-sm font-medium text-gray-700 w-28">${a.Matricule}</span>
                <span class="text-sm text-gray-500">${a.prenoms} ${a.nom}</span>
            </div>
        `;
    }).join('');
    updateSelectedCount();
}

function filterAuditeurs() {
    const query = document.getElementById('auditeurSearch').value.toLowerCase();
    const filtered = allAuditeurs.filter(a =>
        a.Matricule.toLowerCase().includes(query) ||
        a.nom.toLowerCase().includes(query) ||
        a.prenoms.toLowerCase().includes(query)
    );
    const checked = [...document.querySelectorAll('#auditeurList input:checked')].map(cb => parseInt(cb.value));
    renderAuditeurs(filtered, checked);
}

function updateSelectedCount() {
    const count = document.querySelectorAll('#auditeurList input:checked').length;
    document.getElementById('selectedCount').textContent = count;
}

function filterTable() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody tr[data-search]');
    rows.forEach(row => {
        const searchText = row.dataset.search;
        row.style.display = searchText.includes(query) ? '' : 'none';
    });
}

document.getElementById('eprojetForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<div class="spinner-border animate-spin w-4 h-4 border-2 border-white border-t-transparent rounded-full mr-2"></div> Enregistrement...';
    btn.disabled = true;

    const formData = new FormData(this);
    const id = document.getElementById('eprojetId').value;
    const method = document.getElementById('formMethod').value;

    let url = '';
    let fetchMethod = 'POST';

    if (id && method === 'PUT') {
        url = `${BASE_URL}/admin/eprojet/${id}`;
        fetchMethod = 'POST';
        formData.append('_method', 'PUT');
    } else {
        url = `${BASE_URL}/admin/eprojet`;
        fetchMethod = 'POST';
    }

    try {
        const res = await fetch(url, {
            method: fetchMethod,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await res.json();

        if (!res.ok) {
            throw new Error(data.message || 'Une erreur est survenue');
        }

        showToast('success', id ? 'E-projet modifié avec succès' : 'E-projet ajouté avec succès');
        closeModal('eprojetModal');
        setTimeout(() => location.reload(), 1500);
    } catch (error) {
        showToast('error', error.message);
        console.error('Erreur:', error);
    } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
});

async function confirmDelete() {
    const btn = document.getElementById('confirmDelBtn');
    btn.disabled = true;
    btn.innerHTML = 'Suppression...';

    try {
        const response = await fetch(`${BASE_URL}/admin/eprojet/${deleteId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });

        const responseText = await response.text();
        let data;

        try {
            data = JSON.parse(responseText);
        } catch (e) {
            console.error('Erreur parsing JSON:', responseText);
            throw new Error('Le serveur a retourné une réponse invalide');
        }

        if (!response.ok || (data && data.success === false)) {
            throw new Error(data?.message || 'Erreur lors de la suppression');
        }

        showToast('success', data.message || 'E-projet supprimé avec succès');
        closeModal('deleteModal');

        const row = document.getElementById(`eprojet-row-${deleteId}`);
        if (row) {
            row.remove();
        }

        const totalElement = document.querySelector('.stats-total');
        if (totalElement) {
            let currentTotal = parseInt(totalElement.textContent);
            if (!isNaN(currentTotal) && currentTotal > 0) {
                totalElement.textContent = currentTotal - 1;
            }
        }

        if (!row && document.querySelector('#tableBody tr')) {
            setTimeout(() => location.reload(), 1500);
        }

    } catch (error) {
        console.error('Erreur:', error);
        showToast('error', error.message);
        showGlobalError(error.message);
    } finally {
        btn.disabled = false;
        btn.innerHTML = 'Supprimer';
    }
}
</script>

<style>
    .spinner-border {
        display: inline-block;
        width: 1rem;
        height: 1rem;
        border: 0.2em solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        animation: spinner-border .75s linear infinite;
    }
    @keyframes spinner-border {
        to { transform: rotate(360deg); }
    }
</style>

@endsection
