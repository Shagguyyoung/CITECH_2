@extends('dashboard.layouts.dashboard')

@section('title', 'Importation des données')

@section('content')
<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    <!-- Messages de notification -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded-lg shadow-md mb-4 animate-fade-in">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">
                <p class="font-bold text-green-800 text-sm">{{ session('success') }}</p>
                @if(session('import_errors') && count(session('import_errors')) > 0)
                <details class="mt-1">
                    <summary class="cursor-pointer text-xs text-green-700 hover:text-green-900 font-semibold">Voir les erreurs ({{ count(session('import_errors')) }})</summary>
                    <ul class="mt-1 text-xs text-green-700 list-disc list-inside space-y-0.5 max-h-32 overflow-y-auto">
                        @foreach(session('import_errors') as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </details>
                @endif
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded-lg shadow-md mb-4 animate-fade-in">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">
                <p class="font-bold text-red-800 text-sm">{{ session('error') }}</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    @endif

    @if(session('warning'))
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-3 rounded-lg shadow-md mb-4 animate-fade-in">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div class="flex-1">
                <p class="font-bold text-yellow-800 text-sm">{{ session('warning') }}</p>
                @if(session('import_errors') && count(session('import_errors')) > 0)
                <details class="mt-1">
                    <summary class="cursor-pointer text-xs text-yellow-700 hover:text-yellow-900 font-semibold">Voir les détails ({{ count(session('import_errors')) }})</summary>
                    <ul class="mt-1 text-xs text-yellow-700 list-disc list-inside space-y-0.5 max-h-32 overflow-y-auto">
                        @foreach(session('import_errors') as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </details>
                @endif
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-yellow-500 hover:text-yellow-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded-lg shadow-md mb-4 animate-fade-in">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-red-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">
                <p class="font-bold text-red-800 mb-1 text-sm">Erreurs de validation :</p>
                <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    @endif

    <!-- En-tête -->
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-5 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold mb-1 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Importation des données
                </h1>
                <p class="text-white/90 text-sm">Sélectionnez une école, une filière et une classe pour importer les données</p>
            </div>
            <div class="hidden md:block">
                <svg class="w-16 h-16 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 00-4-4H5m14 4v2a4 4 0 004 4h1m-1-4h.01M9 3h10a2 2 0 012 2v12a2 2 0 01-2 2H9a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Disposition en 2 colonnes -->
    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Colonne de gauche - Étapes de sélection -->
        <div class="lg:w-2/3 space-y-6">

            <!-- Étape 1: Sélection de l'école -->
            <div class="bg-white rounded-xl shadow-lg p-5 border-t-4 border-[#b31c79]">
                <div class="flex items-center mb-4">
                    <span class="flex items-center justify-center w-7 h-7 rounded-full bg-[#b31c79] text-white font-bold text-sm mr-2">1</span>
                    <h2 class="text-lg font-bold text-gray-800">Sélectionner une école</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="ecoles-container">
                    @foreach($ecoles as $ecole)
                    <button type="button"
                            class="group relative flex flex-col items-center p-3 border-2 border-gray-100 rounded-lg hover:border-[#b31c79] hover:bg-purple-50 transition-all duration-200 text-center ecole-btn"
                            data-ecole-id="{{ $ecole->id }}"
                            data-ecole-nom="{{ $ecole->nom }}">
                        <div class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center mb-2 group-hover:bg-[#b31c79] transition-colors">
                            <i class="fas fa-university text-gray-400 group-hover:text-white transition-colors text-sm"></i>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-[#b31c79] text-sm">{{ $ecole->nom }}</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wider mt-0.5">{{ $ecole->abreviation }}</span>
                        <div class="absolute top-1 right-1 opacity-0 group-[.active]:opacity-100">
                            <svg class="w-4 h-4 text-[#b31c79]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Étape 2: Sélection de la filière -->
            <div class="bg-white rounded-xl shadow-lg p-5 border-t-4 border-green-500" id="filieres-section" style="display: none;">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <span class="flex items-center justify-center w-7 h-7 rounded-full bg-green-500 text-white font-bold text-sm mr-2">2</span>
                        <h2 class="text-lg font-bold text-gray-800">Sélectionner une filière</h2>
                    </div>
                    <span class="px-2 py-0.5 bg-purple-100 text-[#b31c79] rounded-full text-xs font-bold" id="nom-ecole-selectionnee"></span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="filieres-container"></div>
            </div>

            <!-- Étape 3: Sélection de la classe -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-blue-500" id="classes-section" style="display: none;">
                <div class="p-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="flex items-center justify-center w-7 h-7 rounded-full bg-blue-500 text-white font-bold text-sm mr-2">3</span>
                            <h2 class="text-lg font-bold text-gray-800">Sélectionner une classe</h2>
                        </div>
                        <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-bold" id="nom-filiere-selectionnee"></span>
                    </div>
                </div>
                <div class="overflow-x-auto max-h-[400px] overflow-y-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Sélection</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Nom de la classe</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Niveau</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Promotion</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100" id="classes-container"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Colonne de droite - Section Import -->
        <div class="lg:w-1/3">
            <div class="sticky top-20 space-y-6">

                <!-- Prévisualisation de la sélection -->
                <div class="bg-white rounded-xl shadow-lg p-4 border-t-4 border-gray-400">
                    <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Sélection en cours
                    </h3>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">École :</span>
                            <span class="font-bold text-[#b31c79]" id="preview-ecole">Non sélectionnée</span>
                        </div>
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Filière :</span>
                            <span class="font-bold text-green-600" id="preview-filiere">Non sélectionnée</span>
                        </div>
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Classe :</span>
                            <span class="font-bold text-blue-600" id="preview-classe">Non sélectionnée</span>
                        </div>
                    </div>
                </div>

                <!-- Formulaire d'importation -->
                <div class="bg-white rounded-xl shadow-lg p-5 border-t-4 border-gray-300" id="import-section">
                    <div class="flex items-center mb-4">
                        <span class="flex items-center justify-center w-7 h-7 rounded-full bg-orange-500 text-white font-bold text-sm mr-2">4</span>
                        <h2 class="text-lg font-bold text-gray-800">Importer les données</h2>
                    </div>

                    <!-- Message si aucune classe sélectionnée -->
                    <div class="mb-4 p-3 bg-yellow-50 rounded-lg border border-yellow-200" id="no-selection-message">
                        <p class="text-xs text-yellow-800 flex items-center">
                            <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Veuillez sélectionner une école, une filière et une classe
                        </p>
                    </div>

                    <!-- Cible sélectionnée (cachée par défaut) -->
                    <div class="mb-4 p-3 bg-blue-50 rounded-lg border border-blue-100 hidden" id="selection-info">
                        <p class="text-xs text-blue-800 font-bold uppercase mb-0.5">Cible sélectionnée</p>
                        <p class="text-sm text-gray-700 italic" id="nom-classe-selectionnee"></p>
                    </div>

                    <form action="{{ route('importation.import') }}" method="POST" enctype="multipart/form-data" id="import-form">
                        @csrf
                        <input type="hidden" name="ecole_id"  id="ecole_id">
                        <input type="hidden" name="filiere_id" id="filiere_id">
                        <input type="hidden" name="classe_id"  id="classe_id">

                        <!-- ── Type d'importation ── -->
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Type d'importation</label>
                            <div class="grid grid-cols-4 gap-2">

                                <!-- Recrutement -->
                                <label class="relative flex flex-col items-center p-2 border-2 border-gray-100 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors [&:has(input:checked)]:border-[#b31c79] [&:has(input:checked)]:bg-purple-50 group">
                                    <input type="radio" name="type_import" value="recrutement" class="sr-only" checked>
                                    <i class="fas fa-user-plus text-gray-400 group-[&:has(input:checked)]:text-[#b31c79] mb-1 text-sm"></i>
                                    <span class="text-xs font-bold text-gray-600 group-[&:has(input:checked)]:text-[#b31c79] text-center leading-tight">Recrutement</span>
                                </label>

                                <!-- Versement -->
                                <label class="relative flex flex-col items-center p-2 border-2 border-gray-100 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors [&:has(input:checked)]:border-[#b31c79] [&:has(input:checked)]:bg-purple-50 group">
                                    <input type="radio" name="type_import" value="versement" class="sr-only">
                                    <i class="fas fa-money-bill-wave text-gray-400 group-[&:has(input:checked)]:text-[#b31c79] mb-1 text-sm"></i>
                                    <span class="text-xs font-bold text-gray-600 group-[&:has(input:checked)]:text-[#b31c79] text-center leading-tight">Versement</span>
                                </label>

                                <!-- Report --> 
                                <label class="relative flex flex-col items-center p-2 border-2 border-gray-100 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors [&:has(input:checked)]:border-[#b31c79] [&:has(input:checked)]:bg-purple-50 group">
                                    <input type="radio" name="type_import" value="report" class="sr-only">
                                    <i class="fas fa-clock text-gray-400 group-[&:has(input:checked)]:text-[#b31c79] mb-1 text-sm"></i>
                                    <span class="text-xs font-bold text-gray-600 group-[&:has(input:checked)]:text-[#b31c79] text-center leading-tight">Report</span>
                                </label>

                                <!-- Abandon -->
                                <label class="relative flex flex-col items-center p-2 border-2 border-gray-100 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors [&:has(input:checked)]:border-[#b31c79] [&:has(input:checked)]:bg-purple-50 group">
                                    <input type="radio" name="type_import" value="abandon" class="sr-only">
                                    <i class="fas fa-user-slash text-gray-400 group-[&:has(input:checked)]:text-[#b31c79] mb-1 text-sm"></i>
                                    <span class="text-xs font-bold text-gray-600 group-[&:has(input:checked)]:text-[#b31c79] text-center leading-tight">Abandon</span>
                                </label>

                            </div>
                        </div>

                        <!-- ── Upload fichier Excel ── -->
                        <div class="mb-4">
                            <label for="fichier_excel" class="block text-sm font-bold text-gray-700 mb-2">Fichier Excel</label>
                            <div class="mt-1 flex justify-center px-4 pt-4 pb-4 border-2 border-gray-300 border-dashed rounded-lg hover:border-[#b31c79] transition-colors">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="fichier_excel" class="relative cursor-pointer bg-white rounded-md font-bold text-[#b31c79] hover:text-[#9c1863] focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-purple-500">
                                            <span>Télécharger un fichier</span>
                                            <input id="fichier_excel" name="fichier_excel" type="file" class="sr-only" accept=".xlsx,.xls,.csv" required>
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500" id="file-name">XLSX, XLS, CSV</p>
                                </div>
                            </div>

                            <!-- ── Format attendu dynamique ── -->
                            <div class="mt-2 p-2 bg-blue-50 rounded-lg border border-blue-200">
                                <p class="text-xs text-blue-800 font-semibold mb-1">📋 Format attendu :</p>
                                <div class="text-xs text-blue-700 space-y-0.5" id="format-info">
                                    {{-- Rempli dynamiquement par le JS --}}
                                </div>
                            </div>
                        </div>

                        <!-- ── Boutons d'action ── -->
                        <div class="flex flex-col gap-2">
                            <button type="submit"
                                    class="w-full bg-[#b31c79] hover:bg-[#9c1863] text-white font-bold py-2 px-4 rounded-lg shadow hover:shadow-md transition duration-200 flex items-center justify-center text-sm"
                                    id="btn-submit" disabled>
                                <i class="fas fa-upload mr-2"></i> Importer
                            </button>
                            <button type="button"
                                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center text-sm"
                                    id="btn-reset">
                                <i class="fas fa-redo mr-2"></i> Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    let ecoleId   = null;
    let filiereId = null;
    let classeId  = null;

    // ── Éléments du DOM ────────────────────────────────────────────────────────
    const previewEcole        = document.getElementById('preview-ecole');
    const previewFiliere      = document.getElementById('preview-filiere');
    const previewClasse       = document.getElementById('preview-classe');
    const noSelectionMessage  = document.getElementById('no-selection-message');
    const selectionInfo       = document.getElementById('selection-info');
    const submitBtn           = document.getElementById('btn-submit');
    const importSection       = document.getElementById('import-section');
    const formatInfo          = document.getElementById('format-info');

    // ── Formats par type d'importation ────────────────────────────────────────
    const formats = {
        recrutement: `
            <p><strong>Colonnes :</strong></p>
            <p>B : Matricule &nbsp;·&nbsp; C : Mot de passe &nbsp;·&nbsp; D : Centre</p>
            <p>E : Pays &nbsp;·&nbsp; F : Nom &nbsp;·&nbsp; G : Prénoms</p>
            <p>H : Téléphone &nbsp;·&nbsp; I : Email</p>
        `,
        versement: `
            <p><strong>Colonnes :</strong></p>
            <p>A : Matricule &nbsp;·&nbsp; B : Mot de passe &nbsp;·&nbsp; C : Nom</p>
            <p>D : Prénoms &nbsp;·&nbsp; E : Ville &nbsp;·&nbsp; F : Téléphone &nbsp;·&nbsp; G : Email</p>
        `,
        report: `
            <p><strong>Colonnes :</strong></p>
            <p>A : Matricule &nbsp;·&nbsp; B : Mot de passe &nbsp;·&nbsp; C : Nom</p>
            <p>D : Prénoms &nbsp;·&nbsp; E : Ville &nbsp;·&nbsp; F : Téléphone &nbsp;·&nbsp; G : Email</p>
            <p class="mt-1 text-orange-700 font-semibold flex items-center gap-1">
                <i class="fas fa-info-circle"></i>
                Si le matricule existe déjà, la ligne sera ignorée.
            </p>
        `,
        abandon: `
            <p><strong>Colonnes :</strong></p>
            <p>A : Matricule &nbsp;·&nbsp; B : Mot de passe &nbsp;·&nbsp; C : Nom</p>
            <p>D : Prénoms &nbsp;·&nbsp; E : Ville &nbsp;·&nbsp; F : Téléphone &nbsp;·&nbsp; G : Email</p>
            <p class="mt-1 text-red-700 font-semibold flex items-center gap-1">
                <i class="fas fa-exclamation-triangle"></i>
                Les auditeurs seront importés avec le statut Abandon (État = 1).
            </p>
        `,
    };

    function updateFormatInfo() {
        const selected = document.querySelector('input[name="type_import"]:checked');
        if (selected && formatInfo) {
            formatInfo.innerHTML = formats[selected.value] || '';
        }
    }

    // Initialiser le format au chargement
    updateFormatInfo();

    // Mettre à jour le format au changement de type
    document.querySelectorAll('input[name="type_import"]').forEach(radio => {
        radio.addEventListener('change', updateFormatInfo);
    });

    // ── Sélection d'une école ──────────────────────────────────────────────────
    document.querySelectorAll('.ecole-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            ecoleId = this.dataset.ecoleId;
            const ecoleNom = this.dataset.ecoleNom;

            document.querySelectorAll('.ecole-btn').forEach(b => b.classList.remove('active', 'border-[#b31c79]', 'bg-purple-50'));
            this.classList.add('active', 'border-[#b31c79]', 'bg-purple-50');

            document.getElementById('nom-ecole-selectionnee').textContent = ecoleNom;
            document.getElementById('ecole_id').value = ecoleId;
            previewEcole.textContent = ecoleNom;

            // Réinitialiser les sélections suivantes
            filiereId = null;
            classeId  = null;
            previewFiliere.textContent = 'Non sélectionnée';
            previewClasse.textContent  = 'Non sélectionnée';
            document.getElementById('nom-filiere-selectionnee').textContent = '';
            document.getElementById('nom-classe-selectionnee').textContent  = '';
            document.getElementById('classes-section').style.display = 'none';

            importSection.classList.remove('border-orange-500');
            importSection.classList.add('border-gray-300');
            selectionInfo.classList.add('hidden');
            noSelectionMessage.classList.remove('hidden');
            submitBtn.disabled = true;

            chargerFilieres(ecoleId);
        });
    });

    // ── Charger les filières ───────────────────────────────────────────────────
    function chargerFilieres(ecoleId) {
        fetch(`/admin/api/ecoles/${ecoleId}/filieres`)
            .then(r => r.json())
            .then(data => {
                const container = document.getElementById('filieres-container');
                container.innerHTML = '';

                if (data.length === 0) {
                    container.innerHTML = `
                        <div class="col-span-full py-6 text-center">
                            <div class="inline-flex items-center px-3 py-1.5 rounded-lg bg-orange-50
                                        text-orange-700 border border-orange-100 text-xs font-bold">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Aucune filière disponible
                            </div>
                        </div>`;
                } else {
                    data.forEach(filiere => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'group relative flex flex-col items-start p-3 border-2 border-gray-100 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all duration-200 filiere-btn';
                        btn.dataset.filiereId  = filiere.id;
                        btn.dataset.filiereNom = filiere.nom;
                        btn.innerHTML = `
                            <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center mb-2 group-hover:bg-green-500 transition-colors">
                                <i class="fas fa-book text-gray-400 group-hover:text-white transition-colors text-xs"></i>
                            </div>
                            <span class="font-bold text-gray-800 text-left group-hover:text-green-700 leading-tight text-sm">${filiere.nom}</span>
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest mt-0.5">${filiere.abreviation || ''} - Niveau ${filiere.niveau || 'N/A'}</span>
                            <div class="absolute top-1 right-1 opacity-0 group-[.active]:opacity-100">
                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0
                                        00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414
                                        0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        `;
                        container.appendChild(btn);
                    });

                    document.querySelectorAll('.filiere-btn').forEach(btn => {
                        btn.addEventListener('click', function () {
                            filiereId = this.dataset.filiereId;
                            const filiereNom = this.dataset.filiereNom;

                            document.querySelectorAll('.filiere-btn').forEach(b => b.classList.remove('active', 'border-green-500', 'bg-green-50'));
                            this.classList.add('active', 'border-green-500', 'bg-green-50');

                            document.getElementById('nom-filiere-selectionnee').textContent = filiereNom;
                            document.getElementById('filiere_id').value = filiereId;
                            previewFiliere.textContent = filiereNom;

                            // Réinitialiser la classe
                            classeId = null;
                            previewClasse.textContent = 'Non sélectionnée';
                            document.getElementById('nom-classe-selectionnee').textContent = '';

                            chargerClasses(filiereId);

                            importSection.classList.remove('border-orange-500');
                            importSection.classList.add('border-gray-300');
                            selectionInfo.classList.add('hidden');
                            noSelectionMessage.classList.remove('hidden');
                            submitBtn.disabled = true;
                        });
                    });
                }

                document.getElementById('filieres-section').style.display = 'block';
            })
            .catch(err => {
                console.error('Erreur:', err);
                alert('Erreur lors du chargement des filières');
            });
    }

    // ── Charger les classes ────────────────────────────────────────────────────
    function chargerClasses(filiereId) {
        fetch(`/admin/api/filieres/${filiereId}/classes`)
            .then(r => r.json())
            .then(data => {
                const container = document.getElementById('classes-container');
                container.innerHTML = '';

                if (data.length === 0) {
                    container.innerHTML = `
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500 italic text-sm">
                                Aucune classe disponible
                            </td>
                        </tr>`;
                } else {
                    data.forEach(classe => {
                        const tr = document.createElement('tr');
                        tr.className = 'hover:bg-blue-50 cursor-pointer transition-colors group';
                        tr.dataset.classeId  = classe.id;
                        tr.dataset.classeNom = classe.nom;
                        tr.innerHTML = `
                            <td class="px-4 py-3 whitespace-nowrap">
                                <input type="radio" name="classe_selection" value="${classe.id}"
                                       class="w-3.5 h-3.5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded-full classe-radio">
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-800">${classe.nom || 'N/A'}${(classe.is_open && classe.promotion?.is_open) ? '' : ' <span class="ml-1 px-1.5 py-0.5 rounded bg-gray-200 text-gray-600 text-[10px] font-medium">Fermée</span>'}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-600">Niveau ${classe.niveau || 'N/A'}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-600">${classe.promotion?.nom || 'N/A'}</td>
                        `;

                        tr.addEventListener('click', function () {
                            this.querySelector('.classe-radio').checked = true;
                            document.querySelectorAll('#classes-container tr').forEach(r => r.classList.remove('bg-blue-50'));
                            this.classList.add('bg-blue-50');

                            classeId = this.dataset.classeId;
                            const classeNom = this.dataset.classeNom;

                            document.getElementById('nom-classe-selectionnee').textContent = classeNom;
                            document.getElementById('classe_id').value = classeId;
                            previewClasse.textContent = classeNom;

                            importSection.classList.remove('border-gray-300');
                            importSection.classList.add('border-orange-500');
                            selectionInfo.classList.remove('hidden');
                            noSelectionMessage.classList.add('hidden');
                            submitBtn.disabled = false;
                        });

                        container.appendChild(tr);
                    });
                }

                document.getElementById('classes-section').style.display = 'block';
            })
            .catch(err => {
                console.error('Erreur:', err);
                alert('Erreur lors du chargement des classes');
            });
    }

    // ── Réinitialiser le formulaire ────────────────────────────────────────────
    document.getElementById('btn-reset').addEventListener('click', function () {
        if (confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ?')) {
            location.reload();
        }
    });

    // ── Nom du fichier sélectionné ─────────────────────────────────────────────
    document.getElementById('fichier_excel').addEventListener('change', function (e) {
        const fileNames       = Array.from(e.target.files).map(f => f.name).join(', ');
        const fileNameElement = document.getElementById('file-name');
        if (fileNames) {
            fileNameElement.textContent = fileNames;
            fileNameElement.classList.remove('text-gray-500');
            fileNameElement.classList.add('text-[#b31c79]', 'font-bold');
        }
    });

    // ── Loader pendant l'importation ───────────────────────────────────────────
    document.getElementById('import-form').addEventListener('submit', function () {
        const btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Importation en cours...';
        btn.classList.add('opacity-75', 'cursor-not-allowed');
    });
});
</script>
@endpush

@push('styles')
<style>
    .ecole-btn.active,
    .filiere-btn.active {
        box-shadow: 0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06);
    }

    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in { animation: fade-in 0.3s ease-out; }

    .sticky          { position: sticky; top: 5rem; z-index: 10; }
    .sticky.top-0    { position: sticky; top: 0;    z-index: 5;  }
</style>
@endpush

@endsection