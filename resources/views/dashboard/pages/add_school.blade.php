@extends('dashboard.layouts.dashboard')

@section('title', 'Gestion des Écoles')

@section('content')

<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
            <div>
                <h1 class="text-2xl font-bold text-white mb-1">Gestion des Écoles</h1>
                <p class="text-white/80 text-sm">Gérer les écoles, leurs filières et spécialisations</p>
            </div>
            <button id="openModal" class="bg-white hover:bg-gray-100 text-[#b31c79] px-4 py-2.5 rounded-lg flex items-center space-x-2 transition-all hover:scale-[1.02] shadow-md font-semibold text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajouter une École</span>
            </button>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-3 rounded-lg shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Messages d'erreur --}}
    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-3 rounded-lg shadow-sm">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <ul class="list-disc list-inside space-y-0.5 text-sm">
                    @foreach($errors->all() as $error)
                        <li class="font-medium">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-md overflow-hidden border-t-4 border-[#b31c79]">

        {{-- Vue Desktop (md et plus) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">École</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Abrév.</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Adresse</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Téléphone</th>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Filières</th>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Spé.</th>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($ecoles as $index => $ecole)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-3 py-2.5 font-semibold text-gray-800">{{ $ecole->nom }}</td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $ecole->abreviation }}
                            </span>
                        </td>
                        
                        <td class="px-3 py-2.5 text-gray-700 text-sm">{{ Str::limit($ecole->adresse ?? '-', 20) }}</td>
                        <td class="px-3 py-2.5 text-gray-700 text-sm">{{ $ecole->telephone ?? '-' }}</td>
                        <td class="px-3 py-2.5 text-center">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                {{ $ecole->filieres->count() }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-center">
                            @php
                                $totalSpecs = $ecole->filieres->sum(function($filiere) {
                                    return $filiere->specialisations->count();
                                });
                            @endphp
                            @if($totalSpecs > 0)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $totalSpecs }}
                                </span>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-3 py-2.5">
                            <div class="flex items-center justify-center gap-1.5">
                                <div class="relative group">
                                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white p-1.5 rounded-lg transition-all hover:scale-110 editEcoleBtn"
                                        data-ecole='@json($ecole)'>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10">
                                        Modifier
                                    </div>
                                </div>

                                <form action="{{ route('dashboard.ecoles.destroy', $ecole->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <div class="relative group">
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white p-1.5 rounded-lg transition-all hover:scale-110"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette école et toutes ses données ?')">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10">
                                            Supprimer
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-12 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <p class="text-lg font-bold text-gray-600 mb-1">Aucune école enregistrée</p>
                            <p class="text-sm text-gray-500">Cliquez sur "Ajouter une École" pour commencer</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Vue Mobile (moins de md) --}}
        <div class="md:hidden divide-y divide-gray-200">
            @forelse($ecoles as $index => $ecole)
            <div class="p-3 hover:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex-1">
                        <div class="font-semibold text-gray-800 text-sm mb-1">{{ $ecole->nom }}</div>
                        <div class="flex items-center gap-1.5 flex-wrap mb-1.5">
                            <span class="inline-flex px-1.5 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $ecole->abreviation }}
                            </span>
                            <span class="inline-flex px-1.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                {{ $ecole->filieres->count() }} fil.
                            </span>
                            @php
                                $totalSpecs = $ecole->filieres->sum(function($filiere) {
                                    return $filiere->specialisations->count();
                                });
                            @endphp
                            @if($totalSpecs > 0)
                                <span class="inline-flex px-1.5 py-0.5 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $totalSpecs }} spé.
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-600 space-y-0.5">
                            @if($ecole->adresse)
                                <div class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate">{{ Str::limit($ecole->adresse, 25) }}</span>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
                <div class="flex gap-2 mt-2 justify-center">
                    <div class="relative group">
                        <button class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg transition-all hover:scale-110 editEcoleBtn"
                            data-ecole='@json($ecole)'>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10">
                            Modifier
                        </div>
                    </div>
                    <form action="{{ route('dashboard.ecoles.destroy', $ecole->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="relative group">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg transition-all hover:scale-110"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette école et toutes ses données ?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10">
                                Supprimer
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                <svg class="w-10 h-10 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <p class="text-sm">Aucune école enregistrée</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- MODAL --}}
<div id="modalEcole" class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl max-h-[90vh] overflow-hidden flex flex-col">

        {{-- HEADER MODAL --}}
        <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-5 py-3 flex justify-between items-center">
            <h2 class="text-lg font-bold text-white" id="modalTitle">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Créer une Nouvelle École
            </h2>
            <button id="closeModal" class="text-white hover:text-gray-200 text-2xl font-bold transition">&times;</button>
        </div>

        {{-- CORPS MODAL --}}
        <div class="flex-1 overflow-y-auto p-5">
            <form id="ecoleForm" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                {{-- Infos École --}}
                <div class="bg-blue-50 border-l-4 border-blue-500 p-3 rounded-lg mb-4">
                    <h5 class="font-bold text-base text-blue-900 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Informations de l'École
                    </h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Nom <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nom" id="nom" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="Ex: École Polytechnique" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Abréviation <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="abreviation" id="abreviation" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="Ex: EP" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Téléphone
                            </label>
                            <input type="text" name="telephone" id="telephone" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="+33 1 23 45 67 89">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Lien du site
                            </label>
                            <input type="url" name="lien_site" id="lien_site" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="https://exemple.com">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Adresse
                            </label>
                            <input type="text" name="adresse" id="adresse" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="Ex: 123 Rue de l'Université, Paris">
                        </div>
                    </div>
                </div>

                {{-- Filières --}}
                <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded-lg">
                    <div class="flex justify-between items-center mb-3">
                        <h5 class="font-bold text-base text-green-900 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Filières
                        </h5>
                        <button type="button" id="addFiliere" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg font-semibold transition-all hover:scale-105 flex items-center gap-1 text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Ajouter une Filière
                        </button>
                    </div>
                    <div id="filiereContainer" class="space-y-3"></div>
                </div>
            </form>
        </div>

        {{-- FOOTER --}}
        <div class="px-5 py-3 bg-gray-50 border-t flex justify-end gap-2">
            <button type="button" id="closeModalFooter" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition flex items-center gap-1 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>Annuler</span>
            </button>
            <button type="submit" form="ecoleForm" class="px-4 py-2 bg-[#b31c79] hover:bg-[#9c1863] text-white rounded-lg font-semibold transition flex items-center gap-1 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Enregistrer</span>
            </button>
        </div>
    </div>
</div>

{{-- Script inchangé --}}
<script>
// Référence modal et formulaire
const modal = document.getElementById('modalEcole');
const form = document.getElementById('ecoleForm');
const formMethod = document.getElementById('formMethod');
const openModalBtn = document.getElementById('openModal');
const closeModalBtn = document.getElementById('closeModal');
const closeModalFooter = document.getElementById('closeModalFooter');
const filiereContainer = document.getElementById('filiereContainer');

let filiereGlobalCounter = 0;

// Fonction pour créer une filière
function createFiliereRow(filiereData = null) {
    const index = filiereGlobalCounter++;
    const row = document.createElement('div');
    row.classList.add('bg-white', 'border-2', 'border-gray-300', 'rounded-lg', 'p-3', 'shadow-sm', 'hover:shadow-md', 'transition-all', 'filiereItem');

    row.innerHTML = `
        <div class="flex justify-between items-center mb-3 pb-2 border-b-2 border-gray-200">
            <h6 class="font-bold text-sm text-gray-800 flex items-center gap-2">
                <span class="bg-[#b31c79] text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">${index + 1}</span>
                Filière #${index + 1}
            </h6>
            <button type="button" class="removeFiliere bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded-lg text-xs font-semibold transition-all hover:scale-105 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Supprimer
            </button>
        </div>

        ${filiereData ? `<input type="hidden" name="filiere_id[]" value="${filiereData.id}">` : '<input type="hidden" name="filiere_id[]" value="">'}

        <div class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-3">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                <input type="text" name="nom_filiere[]" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="Ex: Informatique" value="${filiereData?.nom||''}" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Abrév. <span class="text-red-500">*</span></label>
                <input type="text" name="abreviation_filiere[]" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="Ex: INFO" value="${filiereData?.abreviation||''}" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Description</label>
                <input type="text" name="description_filiere[]" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="Description courte" value="${filiereData?.description||''}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Niveau</label>
                <select name="niveau_filiere[]" class="niveauSelect w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]">
                    <option value="Bachelor" ${filiereData?.niveau==='Bachelor'?'selected':''}>Bachelor</option>
                    <option value="Master" ${filiereData?.niveau==='Master'?'selected':''}>Master</option>
                    <option value="Doctorat" ${filiereData?.niveau==='Doctorat'?'selected':''}>Doctorat</option>
                </select>
            </div>
        </div>
        <div class="specialisationZone hidden bg-purple-50 border-2 border-purple-300 rounded-lg p-3">
            <div class="flex justify-between items-center mb-2">
                <h6 class="font-bold text-xs text-purple-900 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Spécialisations (Master)
                </h6>
                <button type="button" class="addSpec bg-purple-600 hover:bg-purple-700 text-white px-2 py-1 rounded-lg text-xs font-semibold transition-all hover:scale-105 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter
                </button>
            </div>
            <div class="specContainer space-y-2"></div>
        </div>
    `;

    // Supprimer la filière
    row.querySelector('.removeFiliere').onclick = () => row.remove();

    const niveauSelect = row.querySelector('.niveauSelect');
    const specZone = row.querySelector('.specialisationZone');
    const specContainer = row.querySelector('.specContainer');
    const addSpecBtn = row.querySelector('.addSpec');

    // Affichage spécialisation seulement si Master
    function toggleSpecZone() {
        if(niveauSelect.value==='Master') specZone.classList.remove('hidden');
        else { specZone.classList.add('hidden'); specContainer.innerHTML=''; }
    }
    niveauSelect.onchange = toggleSpecZone;
    toggleSpecZone();

    // Ajouter spécialisation
    addSpecBtn.onclick = () => {
        const spec = document.createElement('div');
        spec.classList.add('specItem','bg-white','border','border-purple-200','rounded-lg','p-2','grid','grid-cols-2','gap-2');
        spec.innerHTML = `
            <input type="hidden" name="specialisation_filiere_id[]" value="filiere_${index}">
            <input type="hidden" name="specialisation_id[]" value="">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nom</label>
                <input type="text" name="specialisation_nom[]" class="w-full border-2 border-gray-300 rounded-lg p-1.5 text-xs focus:outline-none focus:border-purple-500" placeholder="Ex: Intelligence Artificielle">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Abrév.</label>
                <input type="text" name="specialisation_abreviation[]" class="w-full border-2 border-gray-300 rounded-lg p-1.5 text-xs focus:outline-none focus:border-purple-500" placeholder="Ex: IA">
            </div>
        `;
        specContainer.appendChild(spec);
    }

    // Si filièreData contient des spécialisations, on les pré-remplit
    if(filiereData?.specialisations){
        specZone.classList.remove('hidden');
        filiereData.specialisations.forEach(spec => {
            const specRow = document.createElement('div');
            specRow.classList.add('specItem','bg-white','border','border-purple-200','rounded-lg','p-2','grid','grid-cols-2','gap-2');
            specRow.innerHTML = `
                <input type="hidden" name="specialisation_filiere_id[]" value="filiere_${index}">
                <input type="hidden" name="specialisation_id[]" value="${spec.id}">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nom</label>
                    <input type="text" name="specialisation_nom[]" class="w-full border-2 border-gray-300 rounded-lg p-1.5 text-xs focus:outline-none focus:border-purple-500" value="${spec.nom}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Abrév.</label>
                    <input type="text" name="specialisation_abreviation[]" class="w-full border-2 border-gray-300 rounded-lg p-1.5 text-xs focus:outline-none focus:border-purple-500" value="${spec.abreviation||''}">
                </div>
            `;
            specContainer.appendChild(specRow);
        });
    }

    filiereContainer.appendChild(row);
}

// Ouvrir modal création
openModalBtn.onclick = () => {
    form.reset();
    form.action = "{{ route('dashboard.ecoles.store') }}";
    formMethod.value='POST';
    document.getElementById('modalTitle').innerText="Créer une Nouvelle École";
    filiereContainer.innerHTML='';
    filiereGlobalCounter=0;
    createFiliereRow();
    modal.classList.remove('hidden');
};

// Fermer modal
closeModalBtn.onclick = closeModalFooter.onclick = () => modal.classList.add('hidden');
window.onclick = e => { if(e.target===modal) modal.classList.add('hidden'); };
document.getElementById('addFiliere').onclick = () => createFiliereRow();

// Édition d'une école
document.querySelectorAll('.editEcoleBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        const ecole = JSON.parse(btn.dataset.ecole);

        form.action = `/admin/add_school/${ecole.id}`;
        formMethod.value = 'PUT';
        document.getElementById('modalTitle').innerText = `Modifier : ${ecole.nom}`;
        modal.classList.remove('hidden');

        // Pré-remplir champs école
        form.nom.value = ecole.nom;
        form.abreviation.value = ecole.abreviation;
        form.telephone.value = ecole.telephone ?? '';
        form.lien_site.value = ecole.lien_site ?? '';
        form.adresse.value = ecole.adresse ?? '';

        // Réinitialiser et ajouter filières
        filiereContainer.innerHTML = '';
        filiereGlobalCounter = 0;
        if(ecole.filieres.length){
            ecole.filieres.forEach(filiere => createFiliereRow(filiere));
        } else {
            createFiliereRow();
        }
    });
});
</script>

@endsection
