@extends('dashboard.layouts.dashboard')

@section('title', 'Mémoires')

@section('content')

{{-- META CSRF dans la vue (à placer idéalement dans le layout <head>) --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Gestion des Mémoires
                </h1>
                <p class="text-white/80 text-sm">Archivage et consultation des travaux de fin d'études</p>
            </div>
            <button onclick="openModal('add')" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm flex items-center space-x-2 mt-2 md:mt-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajouter un mémoire</span>
            </button>
        </div>
    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-[#b31c79]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total mémoires</p>
                    <p class="text-2xl font-bold text-gray-800 stats-total">{{ $memoires->total() }}</p>
                </div>
                <div class="bg-pink-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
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
                    <p class="text-gray-500 text-sm">Années distinctes</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $annees->count() }}</p>
                </div>
                <div class="bg-pink-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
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
                    Liste des mémoires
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
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pomotion</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">École</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Année</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Auditeurs</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Document</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="divide-y divide-gray-200">
                    @forelse($memoires as $i => $m)
                    <tr id="memoire-row-{{ $m->id }}" class="hover:bg-gray-50 transition"
                        data-search="{{ strtolower($m->theme . ' ' . ($m->filiere->nom ?? '') . ' ' . ($m->filiere->ecole->nom ?? '')) }}">
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $memoires->firstItem() + $i }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $m->theme }}</div>
                            @if($m->description)
                                <div class="text-xs text-gray-500 mt-1">{{ Str::limit($m->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">
                                {{ $m->filiere->nom ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $m->filiere->ecole->nom ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $m->annee ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse($m->auditeurs->take(3) as $a)
                                    <span class="inline-flex px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600" title="{{ $a->prenoms }} {{ $a->nom }}">
                                        {{ $a->Matricule }}
                                    </span>
                                @empty
                                    <span class="text-xs text-gray-400">—</span>
                                @endforelse
                                @if($m->auditeurs->count() > 3)
                                    <span class="inline-flex px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600">
                                        +{{ $m->auditeurs->count() - 3 }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($m->lien)
                                <a href="{{ asset($m->lien) }}" target="_blank"
                                   class="text-[#b31c79] hover:text-[#9c1863] text-sm flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Voir
                                </a>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button onclick='openEditModal(@json($m))'
                                        class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                        title="Modifier">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button onclick="openDeleteModal({{ $m->id }}, '{{ addslashes($m->theme) }}')"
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
                            <p>Aucun mémoire enregistré</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($memoires->hasPages())
        <div class="px-4 py-3 border-t">
            {{ $memoires->links() }}
        </div>
        @endif
    </div>
</div>

{{-- MODAL AJOUT/MODIFICATION --}}
<div id="memoireModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-6 py-4 flex justify-between items-center">
            <h2 id="modalTitle" class="text-xl font-bold text-white">Nouveau Mémoire</h2>
            <button onclick="closeModal('memoireModal')" class="text-white/80 hover:text-white">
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

        <form id="memoireForm" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="memoireId">
            <input type="hidden" id="formMethod" value="POST">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Titre <span class="text-red-500">*</span></label>
                <input type="text" name="theme" id="fTheme" required
                       class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Resumé</label>
                <textarea name="description" id="fDescription" rows="3"
                          class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Fichier PDF</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-[#b31c79] transition">
                    <input type="file" name="fichier_pdf" id="fFichier" accept=".pdf" class="hidden" onchange="handleFileSelect(this)">
                    <button type="button" onclick="document.getElementById('fFichier').click()"
                            class="text-[#b31c79] hover:text-[#9c1863] text-sm">
                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Cliquez pour sélectionner un fichier
                    </button>
                    <p class="text-xs text-gray-500 mt-1">PDF uniquement — laissez vide pour conserver l'ancien fichier</p>
                    <div id="fileDisplay" class="hidden mt-2 text-sm text-green-600">
                        <span id="fileNameText"></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Année</label>
                    <input type="number" name="annee" id="fAnnee" min="1990" max="2099"
                           class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-[#b31c79] outline-none">
                </div>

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

                <div class="md:col-span-2">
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

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="closeModal('memoireModal')"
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
            <h2 class="text-xl font-bold text-white">Confirmation</h2>
        </div>
        <div class="p-6 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Supprimer ce mémoire ?</h3>
            <p class="text-gray-500 text-sm">Le mémoire <strong id="delTitle" class="text-gray-800"></strong> sera définitivement supprimé.</p>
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

// ─── CORRECTION 1 : récupérer le token CSRF depuis le meta tag (plus fiable)
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content
        ?? document.querySelector('input[name="_token"]')?.value
        ?? '';
}

let deleteId = null;
let allAuditeurs = [];

// ─── Affichage des erreurs globales ───────────────────────────────────────────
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

// ─── Toast ────────────────────────────────────────────────────────────────────
function showToast(type, message) {
    const toast = document.getElementById('toast');
    const icon  = document.getElementById('toastIcon');
    const msg   = document.getElementById('toastMsg');

    if (type === 'success') {
        icon.innerHTML = '<svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    } else {
        icon.innerHTML = '<svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    }
    msg.textContent = message;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 3000);
}

// ─── Modals ───────────────────────────────────────────────────────────────────
function openModal(mode) {
    document.getElementById('formErrors').classList.add('hidden');
    document.getElementById('memoireForm').reset();
    document.getElementById('memoireId').value = '';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('fileDisplay').classList.add('hidden');
    document.getElementById('selectedCount').textContent = '0';
    document.getElementById('fFiliere').disabled = true;
    document.getElementById('fFiliere').innerHTML = '<option value="">-- Choisir une école d\'abord --</option>';
    document.getElementById('auditeurSearch').disabled = true;
    document.getElementById('auditeurList').innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Sélectionnez une filière</div>';
    document.getElementById('modalTitle').textContent = mode === 'add' ? 'Nouveau Mémoire' : 'Modifier le Mémoire';
    document.getElementById('memoireModal').classList.remove('hidden');
    document.getElementById('memoireModal').classList.add('flex');
}

async function openEditModal(memoire) {
    openModal('edit');

    document.getElementById('memoireId').value = memoire.id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('fTheme').value = memoire.theme || '';
    document.getElementById('fDescription').value = memoire.description || '';
    document.getElementById('fAnnee').value = memoire.annee || '';

    if (memoire.filiere && memoire.filiere.ecole_id) {
        document.getElementById('fEcole').value = memoire.filiere.ecole_id;
        await loadFilieresWithCallback(memoire.filiere.ecole_id, async () => {
            document.getElementById('fFiliere').value = memoire.filiere_id;
            if (memoire.filiere_id) {
                const preselectedIds = memoire.auditeurs ? memoire.auditeurs.map(a => a.id_auditeur) : [];
                await loadAuditeursWithPreselected(memoire.filiere_id, preselectedIds);
            }
        });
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

// ─── Chargement filières ──────────────────────────────────────────────────────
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
        const res = await fetch(`${BASE_URL}/admin/api/ecoles/${ecoleId}/filieres`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() }
        });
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
        console.error('Erreur chargement filières:', error);
    }
}

async function loadFilieresWithCallback(ecoleId, callback) {
    const sel = document.getElementById('fFiliere');
    sel.disabled = true;
    sel.innerHTML = '<option value="">Chargement...</option>';

    try {
        const res = await fetch(`${BASE_URL}/admin/api/ecoles/${ecoleId}/filieres`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() }
        });
        const data = await res.json();
        sel.innerHTML = '<option value="">-- Sélectionner --</option>';
        data.forEach(f => {
            const opt = document.createElement('option');
            opt.value = f.id;
            opt.textContent = f.nom;
            sel.appendChild(opt);
        });
        sel.disabled = false;
        if (callback) await callback();
    } catch (error) {
        sel.innerHTML = '<option value="">Erreur de chargement</option>';
        console.error('Erreur chargement filières:', error);
    }
}

// ─── Chargement auditeurs ─────────────────────────────────────────────────────
async function loadAuditeurs() {
    const filiereId = document.getElementById('fFiliere').value;
    await loadAuditeursWithPreselected(filiereId, []);
}

async function loadAuditeursWithPreselected(filiereId, preselected) {
    const list   = document.getElementById('auditeurList');
    const search = document.getElementById('auditeurSearch');
    list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Chargement...</div>';
    search.disabled = true;

    if (!filiereId) {
        list.innerHTML = '<div class="p-4 text-center text-gray-400 text-sm">Sélectionnez une filière</div>';
        return;
    }

    try {
        const res = await fetch(`${BASE_URL}/admin/api/filieres/${filiereId}/auditeurs`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() }
        });
        allAuditeurs = await res.json();
        renderAuditeurs(allAuditeurs, preselected);
        search.disabled = false;
    } catch (error) {
        list.innerHTML = '<div class="p-4 text-center text-red-500 text-sm">Erreur de chargement</div>';
        console.error('Erreur chargement auditeurs:', error);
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
    const query   = document.getElementById('auditeurSearch').value.toLowerCase();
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

// ─── Fichier ──────────────────────────────────────────────────────────────────
function handleFileSelect(input) {
    const file = input.files[0];
    if (!file) return;
    if (file.type !== 'application/pdf') {
        showToast('error', 'Seuls les fichiers PDF sont acceptés');
        input.value = '';
        return;
    }
    document.getElementById('fileNameText').textContent = file.name;
    document.getElementById('fileDisplay').classList.remove('hidden');
}

// ─── Recherche tableau ────────────────────────────────────────────────────────
function filterTable() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#tableBody tr[data-search]').forEach(row => {
        row.style.display = row.dataset.search.includes(query) ? '' : 'none';
    });
}

// ─── SOUMISSION FORMULAIRE ────────────────────────────────────────────────────
document.getElementById('memoireForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<div class="spinner-border"></div> Enregistrement...';
    btn.disabled = true;

    const formData = new FormData(this);
    const id       = document.getElementById('memoireId').value;
    const method   = document.getElementById('formMethod').value;

    let url = `${BASE_URL}/admin/memoire`;
    if (id && method === 'PUT') {
        url = `${BASE_URL}/admin/memoire/${id}`;
        formData.append('_method', 'PUT');
    }

    try {
        const res = await fetch(url, {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept'      : 'application/json'
            },
            body: formData
        });

        // ─── CORRECTION 2 : lire la réponse une seule fois en texte puis parser
        const responseText = await res.text();
        let data;
        try {
            data = JSON.parse(responseText);
        } catch (e) {
            console.error('Réponse brute du serveur :', responseText.substring(0, 500));
            throw new Error(`Réponse invalide du serveur (HTTP ${res.status})`);
        }

        if (!res.ok) {
            // Laravel renvoie les erreurs de validation dans data.errors
            if (data.errors) {
                const errList = document.getElementById('errorsList');
                errList.innerHTML = Object.values(data.errors).flat().map(e => `<li>${e}</li>`).join('');
                document.getElementById('formErrors').classList.remove('hidden');
                return;
            }
            throw new Error(data.message || 'Une erreur est survenue');
        }

        showToast('success', id ? 'Mémoire modifié avec succès' : 'Mémoire ajouté avec succès');
        closeModal('memoireModal');
        setTimeout(() => location.reload(), 1500);

    } catch (error) {
        showToast('error', error.message);
        console.error('Erreur soumission formulaire:', error);
    } finally {
        btn.innerHTML = originalHTML;
        btn.disabled = false;
    }
});

// ─── SUPPRESSION ──────────────────────────────────────────────────────────────
async function confirmDelete() {
    const btn = document.getElementById('confirmDelBtn');
    btn.disabled = true;
    btn.textContent = 'Suppression...';

    try {
        const response = await fetch(`${BASE_URL}/admin/memoire/${deleteId}`, {
            method : 'DELETE',
            headers: {
                // ─── CORRECTION 3 : token depuis meta tag
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept'      : 'application/json',
                'Content-Type': 'application/json'
            }
        });

        // ─── CORRECTION 4 : lire la réponse une seule fois en texte
        const responseText = await response.text();
        console.log(`[DELETE] HTTP ${response.status} —`, responseText.substring(0, 300));

        let data;
        try {
            data = JSON.parse(responseText);
        } catch (e) {
            // Le serveur a renvoyé du HTML (419 CSRF, 302 redirect, 500 Laravel debug page…)
            // On extrait le statut HTTP pour aider au diagnostic
            throw new Error(`Réponse non-JSON du serveur (HTTP ${response.status}). Vérifiez la console.`);
        }

        if (!response.ok || data.success === false) {
            throw new Error(data?.message || 'Erreur lors de la suppression');
        }

        showToast('success', data.message || 'Mémoire supprimé avec succès');
        closeModal('deleteModal');

        // Retirer la ligne du tableau
        const row = document.getElementById(`memoire-row-${deleteId}`);
        if (row) {
            row.remove();
        }

        // Mettre à jour le compteur
        const totalEl = document.querySelector('.stats-total');
        if (totalEl) {
            const current = parseInt(totalEl.textContent);
            if (!isNaN(current) && current > 0) totalEl.textContent = current - 1;
        }

        // Si la ligne n'était pas dans le DOM courant, recharger
        if (!row) {
            setTimeout(() => location.reload(), 1500);
        }

    } catch (error) {
        console.error('Erreur suppression:', error);
        showToast('error', error.message);
        showGlobalError(error.message);
    } finally {
        btn.disabled = false;
        btn.textContent = 'Supprimer';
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
    animation: spin .75s linear infinite;
    vertical-align: middle;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>

@endsection