@extends('dashboard.layouts.dashboard')

@section('title', 'Ajouter Fichier')

@section('content')

<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Ajouter un Fichier
                </h1>
                <p class="text-white/80 text-sm">Téléchargez et partagez des fichiers</p>
            </div>
            <a href="{{ url()->previous() }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm flex items-center space-x-2 mt-2 md:mt-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Retour</span>
            </a>
        </div>
    </div>

    {{-- MESSAGES D'ALERTE --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 rounded-lg flex items-center gap-2 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded-lg">
            <div class="flex items-center gap-2 mb-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="font-bold text-sm">Erreur</p>
            </div>
            @if(session('error'))
                <p class="text-sm ml-7">{{ session('error') }}</p>
            @endif
            @if($errors->any())
                <ul class="list-disc list-inside text-sm ml-7">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    {{-- FORMULAIRE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">
        <div class="px-4 py-3 border-b bg-gradient-to-r from-gray-50 to-white">
            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Formulaire d'ajout
            </h2>
        </div>

        <form action="{{ route('fichiers.store') }}" method="POST" enctype="multipart/form-data" class="p-4">
            @csrf

            {{-- SECTION CIBLAGE --}}
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-4 mb-4">
                <h3 class="text-base font-bold text-gray-800 flex items-center mb-3">
                    <svg class="w-4 h-4 mr-2 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Ciblage
                </h3>

                {{-- École --}}
                <select name="ecole_id" id="ecole_id"
                        class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79] mb-3"
                        required>
                    <option value="">-- Sélectionner une école --</option>
                    @foreach($ecoles as $ecole)
                        <option value="{{ $ecole->id }}">{{ $ecole->nom }}</option>
                    @endforeach
                </select>

                {{-- Filières --}}
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-700 mb-2">Filières</label>
                    <div id="filiere_checkboxes" class="grid grid-cols-2 gap-2">
                        <div class="text-xs text-gray-500 col-span-full italic">Sélectionnez d'abord une école</div>
                    </div>
                </div>

                {{-- Classes --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-2">Classes <span class="text-red-500">*</span></label>
                    <div id="classe_checkboxes" class="grid grid-cols-2 gap-2">
                        <div class="text-xs text-gray-500 col-span-full italic">Sélectionnez d'abord une ou plusieurs filières</div>
                    </div>
                    <div id="classe_error" class="hidden mt-2 text-xs text-red-600 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Sélectionnez au moins une classe</span>
                    </div>
                </div>
            </div>

            {{-- INFORMATIONS FICHIER --}}
            <div class="space-y-3 mb-4">
                <h3 class="text-base font-bold text-gray-800 flex items-center pb-2 border-b">
                    <svg class="w-4 h-4 mr-2 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Informations
                </h3>

                <input type="text" name="titre" placeholder="Titre du fichier *"
                       class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]" required>

                <textarea name="texte" rows="3" placeholder="Description..."
                          class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]"></textarea>

                <textarea name="message" rows="2" placeholder="Message de notification..."
                          class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]"></textarea>

                <input type="text" name="signature" placeholder="Signature (ex: L'administration)"
                       class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Date d'affichage</label>
                        <input type="date" name="date_affichage"
                               class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Date de suppression</label>
                        <input type="date" name="date_suppression"
                               class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]">
                    </div>
                </div>
            </div>

            {{-- FICHIER --}}
            <div class="bg-blue-50 border-2 border-dashed border-blue-300 rounded-lg p-4 mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    Fichier *
                </label>
                <input type="file" name="file_path"
                       class="w-full text-sm file:bg-[#b31c79] file:text-white file:rounded-lg file:px-4 file:py-2 file:border-0 file:mr-3 file:text-xs hover:file:bg-[#9c1863]"
                       required>
                <p class="text-xs text-gray-500 mt-2">PDF, DOC, XLS, PPT, ZIP (Max: 10MB)</p>
            </div>

            {{-- BOUTONS --}}
            <div class="flex justify-end space-x-3 pt-3 border-t">
                <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-sm">
                    Annuler
                </a>
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-[#b31c79] to-[#9c1863] hover:from-[#9c1863] hover:to-[#8a2c66] text-white rounded-lg text-sm flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Enregistrer</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript (inchangé) --}}
<script>
    const ecoles = @json($ecoles);
    const ecoleSelect = document.getElementById('ecole_id');
    const filiereContainer = document.getElementById('filiere_checkboxes');
    const classeContainer = document.getElementById('classe_checkboxes');
    const classeError = document.getElementById('classe_error');
    const form = document.querySelector('form');

    let selectedFilieres = [];

    form.addEventListener('submit', function(e) {
        const checkedClasses = document.querySelectorAll('input[name="classe_ids[]"]:checked');
        if (checkedClasses.length === 0) {
            e.preventDefault();
            classeError.classList.remove('hidden');
            classeError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            classeContainer.classList.add('animate-shake');
            setTimeout(() => classeContainer.classList.remove('animate-shake'), 500);
        } else {
            classeError.classList.add('hidden');
        }
    });

    ecoleSelect.addEventListener('change', function() {
        filiereContainer.innerHTML = '';
        classeContainer.innerHTML = '<div class="text-xs text-gray-500 col-span-full italic">Sélectionnez d\'abord une ou plusieurs filières</div>';
        selectedFilieres = [];
        classeError.classList.add('hidden');

        const ecole = ecoles.find(e => e.id == this.value);
        if (ecole?.filieres?.length) {
            ecole.filieres.forEach(f => {
                const div = document.createElement('div');
                div.className = 'flex items-center gap-2 border-2 border-gray-200 rounded-lg px-3 py-2 hover:bg-purple-50 hover:border-[#b31c79] cursor-pointer';
                div.innerHTML = `
                    <input type="checkbox" class="filiere_checkbox w-4 h-4 text-[#b31c79] rounded cursor-pointer" value="${f.id}" id="filiere_${f.id}">
                    <label for="filiere_${f.id}" class="text-xs font-medium cursor-pointer flex-1">${f.nom}</label>
                `;
                filiereContainer.appendChild(div);
            });

            document.querySelectorAll('.filiere_checkbox').forEach(cb => {
                cb.addEventListener('change', function() {
                    const id = parseInt(this.value);
                    this.checked ? selectedFilieres.push(id) : selectedFilieres = selectedFilieres.filter(v => v !== id);
                    updateClasses();
                });
            });
        } else {
            filiereContainer.innerHTML = '<div class="text-xs text-gray-500 col-span-full italic">Aucune filière</div>';
        }
    });

    function updateClasses() {
        classeContainer.innerHTML = '';
        classeError.classList.add('hidden');

        if (!selectedFilieres.length) {
            classeContainer.innerHTML = '<div class="text-xs text-gray-500 col-span-full italic">Sélectionnez d\'abord une ou plusieurs filières</div>';
            return;
        }

        const ecole = ecoles.find(e => e.id == ecoleSelect.value);
        selectedFilieres.forEach(id => {
            const filiere = ecole.filieres.find(f => f.id == id);
            filiere?.classes?.forEach(classe => {
                if (!document.querySelector(`#classe_checkbox_${classe.id}`)) {
                    const div = document.createElement('div');
                    div.className = 'flex items-center gap-2 border-2 border-gray-200 rounded-lg px-3 py-2 hover:bg-purple-50 hover:border-[#b31c79] cursor-pointer';
                    div.innerHTML = `
                        <input type="checkbox" name="classe_ids[]" id="classe_checkbox_${classe.id}" value="${classe.id}" class="classe-checkbox w-4 h-4 text-[#b31c79] rounded cursor-pointer">
                        <label for="classe_checkbox_${classe.id}" class="text-xs font-medium cursor-pointer flex-1">${classe.nom}</label>
                    `;
                    classeContainer.appendChild(div);

                    div.querySelector('.classe-checkbox').addEventListener('change', function() {
                        if (document.querySelectorAll('input[name="classe_ids[]"]:checked').length) {
                            classeError.classList.add('hidden');
                        }
                    });
                }
            });
        });

        if (!classeContainer.children.length) {
            classeContainer.innerHTML = '<div class="text-xs text-gray-500 col-span-full italic">Aucune classe disponible</div>';
        }
    }
</script>

<style>
    @keyframes shake {
        0%,100%{transform:translateX(0)}
        10%,30%,50%,70%,90%{transform:translateX(-5px)}
        20%,40%,60%,80%{transform:translateX(5px)}
    }
    .animate-shake{animation:shake 0.5s}
</style>

@endsection
