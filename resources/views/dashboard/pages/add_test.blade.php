@extends('dashboard.layouts.dashboard')

@section('title', 'Créer un test QCM')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <i class="fas fa-clipboard-list text-blue-600"></i>
            Créer un test QCM
        </h1>
        <p class="text-gray-600 mt-2">Créez votre test et ajoutez des questions avec leurs réponses</p>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-xl shadow-lg mb-6 flex items-center">
            <i class="fas fa-check-circle text-2xl mr-3"></i>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-xl shadow-lg mb-6">
            <strong class="font-bold flex items-center mb-2">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Erreurs de validation
            </strong>
            <ul class="mt-2 ml-8 list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Colonne principale (3/4) --}}
        <div class="lg:col-span-3 space-y-6">
            <form method="POST" action="{{ route('test.store') }}" id="testForm">
                @csrf

                {{-- ÉTAPE 1: INFORMATIONS DU TEST --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-blue-600">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <span class="bg-white text-blue-600 w-8 h-8 rounded-full flex items-center justify-center font-bold">1</span>
                            Informations du test
                        </h2>
                    </div>

                    <div class="p-6 bg-gradient-to-br from-blue-50 to-white">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Titre du test <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="titre" required placeholder="Ex: Test d'admission 2024"
                                    class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Filière <span class="text-red-500">*</span>
                                </label>
                                <select name="filiere_id" required
                                    class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                                    <option value="">-- Choisir une filière --</option>
                                    @foreach($filieres as $filiere)
                                        <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Durée (minutes) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="duree_minutes" value="60" min="1" required
                                    class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            </div>

                            <div>
                                <label class="inline-flex items-center mt-8 cursor-pointer">
                                    <input type="checkbox" name="actif" value="1" checked
                                        class="w-5 h-5 rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    <span class="ml-3 font-semibold text-gray-700">Test actif</span>
                                </label>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea name="description" rows="2" placeholder="Description optionnelle du test"
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 2: CATÉGORIES ET QUESTIONS --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-purple-600">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <span class="bg-white text-purple-600 w-8 h-8 rounded-full flex items-center justify-center font-bold">2</span>
                            Catégories et Questions
                        </h2>
                        <button type="button" onclick="ajouterCategorie()"
                            class="bg-white text-purple-600 px-4 py-2 rounded-lg font-bold hover:bg-purple-50 transition-all">
                            <i class="fas fa-plus mr-2"></i>Ajouter catégorie
                        </button>
                    </div>

                    <div class="p-6 bg-gradient-to-br from-purple-50 to-white">
                        <div id="categories-container"></div>
                    </div>
                </div>

                {{-- Boutons d'action --}}
                <div class="flex justify-end gap-4">
                    <a href="{{ route('see_test') }}"
                        class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition-all">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                        <i class="fas fa-save mr-2"></i>Enregistrer le test
                    </button>
                </div>
            </form>
        </div>

        {{-- Sidebar (1/4) --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden sticky top-4">
                    <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-4 py-3">
                        <h3 class="font-bold text-white">
                            <i class="fas fa-list mr-2"></i>Tests existants
                        </h3>
                    </div>

                    <div class="p-4 max-h-[500px] overflow-y-auto">
                        @forelse($tests as $test)
                            <div class="mb-3 p-3 rounded-lg border-2 border-gray-200 hover:border-orange-400 transition-all">
                                <h4 class="font-bold text-gray-900 text-sm">{{ $test->titre }}</h4>
                                <p class="text-xs text-gray-600 mt-1">{{ $test->filiere->nom ?? 'N/A' }}</p>
                                <div class="flex items-center gap-3 text-xs text-gray-500 mt-2">
                                    <span><i class="fas fa-clock mr-1"></i>{{ $test->duree_minutes }}min</span>
                                    <span><i class="fas fa-layer-group mr-1"></i>{{ $test->categories->count() }}</span>
                                </div>
                                <div class="mt-2 flex gap-2">
                                    <a href="{{ route('test.preview', $test->id) }}" target="_blank"
                                        class="flex-1 px-3 py-1 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700 text-center">
                                        <i class="fas fa-eye mr-1"></i>Voir
                                    </a>
                                    <a href="{{ route('test.simuler', $test->id) }}" target="_blank"
                                        class="flex-1 px-3 py-1 bg-orange-500 text-white rounded text-xs font-bold hover:bg-orange-600 text-center">
                                        <i class="fas fa-flask mr-1"></i>Simuler
                                    </a>
                                    <form action="{{ route('test.destroy', $test->id) }}" method="POST" class="flex-1"
                                        onsubmit="return confirm('Supprimer ce test ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full px-3 py-1 bg-red-600 text-white rounded text-xs font-bold hover:bg-red-700">
                                            <i class="fas fa-trash mr-1"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500 text-sm py-4">Aucun test</p>
                        @endforelse
                    </div>
                </div>
            </div>
    </div>
</div>

{{-- Modal de sélection/création de catégorie --}}
<div id="categorieModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4 flex justify-between items-center">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fas fa-layer-group"></i>
                Sélectionner ou créer une catégorie
            </h3>
            <button onclick="fermerModalCategorie()" class="text-white hover:text-gray-200 transition-all">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto max-h-[calc(90vh-80px)]">
            {{-- Formulaire de création --}}
            <div class="bg-purple-50 border-2 border-purple-200 rounded-xl p-4 mb-6">
                <h4 class="font-bold text-purple-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-plus-circle"></i>
                    Créer une nouvelle catégorie
                </h4>
                <form id="nouvelleCategorieForm" onsubmit="creerCategorie(event)" data-no-loader="true" class="space-y-3">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Nom de la catégorie <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nouveauNomCategorie" required
                            placeholder="Ex: Mathématiques, Logique, Culture générale..."
                            class="w-full px-4 py-2 rounded-lg border-2 border-purple-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Description (optionnelle)
                        </label>
                        <textarea id="nouvelleDescriptionCategorie" rows="2"
                            placeholder="Description de la catégorie..."
                            class="w-full px-4 py-2 rounded-lg border-2 border-purple-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 resize-none"></textarea>
                    </div>
                    <button type="submit"
                        class="w-full px-4 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                        <i class="fas fa-plus mr-2"></i>Créer et ajouter au test
                    </button>
                </form>
            </div>

            {{-- Liste des catégories existantes --}}
            <div>
                <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-list"></i>
                    Catégories existantes
                </h4>
                <div id="listeCategoriesExistantes" class="space-y-2">
                    <p class="text-center text-gray-500 py-4">Chargement...</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let categorieCount = 0;

// Ouvrir le modal de catégorie
function ajouterCategorie() {
    ouvrirModalCategorie();
}

// Ouvrir le modal
function ouvrirModalCategorie() {
    document.getElementById('categorieModal').classList.remove('hidden');
    document.getElementById('categorieModal').classList.add('flex');
    chargerCategoriesExistantes();
}

// Fermer le modal
function fermerModalCategorie() {
    document.getElementById('categorieModal').classList.add('hidden');
    document.getElementById('categorieModal').classList.remove('flex');
    document.getElementById('nouvelleCategorieForm').reset();
}

// Charger les catégories existantes
function chargerCategoriesExistantes() {
    fetch('{{ route('categories.templates') }}')
        .then(response => response.json())
        .then(categories => {
            const container = document.getElementById('listeCategoriesExistantes');
            if (categories.length === 0) {
                container.innerHTML = '<p class="text-center text-gray-500 py-4">Aucune catégorie existante</p>';
            } else {
                container.innerHTML = categories.map(cat => `
                    <div class="bg-white border-2 border-gray-200 rounded-lg p-4 hover:border-purple-400 transition-all cursor-pointer"
                        onclick="selectionnerCategorie('${cat.nom.replace(/'/g, "\\'")}')">
                        <div class="flex justify-between items-center">
                            <div>
                                <h5 class="font-bold text-gray-900">${cat.nom}</h5>
                                ${cat.description ? `<p class="text-sm text-gray-600 mt-1">${cat.description}</p>` : ''}
                            </div>
                            <button type="button" class="px-3 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                                <i class="fas fa-plus mr-1"></i>Ajouter
                            </button>
                        </div>
                    </div>
                `).join('');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('listeCategoriesExistantes').innerHTML =
                '<p class="text-center text-red-500 py-4">Erreur de chargement</p>';
        });
}

// Créer une nouvelle catégorie
function creerCategorie(event) {
    event.preventDefault();

    const nom = document.getElementById('nouveauNomCategorie').value;
    const description = document.getElementById('nouvelleDescriptionCategorie').value;

    fetch('{{ route('categories.templates.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ nom, description })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            ajouterCategorieAuFormulaire(data.categorie.nom);
            fermerModalCategorie();
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la création de la catégorie');
    });
}

// Sélectionner une catégorie existante
function selectionnerCategorie(nom) {
    ajouterCategorieAuFormulaire(nom);
    fermerModalCategorie();
}

// Ajouter une catégorie au formulaire
function ajouterCategorieAuFormulaire(nomCategorie) {
    const catIndex = categorieCount++;
    const html = `
        <div class="mb-6 border-2 border-purple-200 rounded-xl overflow-hidden bg-white" id="categorie-${catIndex}">
            <div class="bg-purple-100 px-4 py-3 flex justify-between items-center">
                <input type="text" name="categories[${catIndex}][nom]" required
                    value="${nomCategorie}"
                    class="flex-1 px-3 py-2 rounded-lg border-2 border-purple-300 focus:border-purple-500 font-semibold">
                <input type="hidden" name="categories[${catIndex}][ordre]" value="${catIndex}">
                <button type="button" onclick="ajouterQuestion(${catIndex})"
                    class="ml-3 px-4 py-2 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700">
                    <i class="fas fa-plus mr-1"></i>Question
                </button>
                <button type="button" onclick="supprimerCategorie(${catIndex})"
                    class="ml-2 px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="p-4" id="questions-container-${catIndex}">
                <p class="text-gray-500 text-center py-4" id="empty-${catIndex}">Aucune question. Cliquez sur "Question" pour ajouter.</p>
            </div>
        </div>
    `;
    document.getElementById('categories-container').insertAdjacentHTML('beforeend', html);
}

// Supprimer une catégorie
function supprimerCategorie(catIndex) {
    if (confirm('Supprimer cette catégorie ?')) {
        document.getElementById(`categorie-${catIndex}`).remove();
    }
}

// Ajouter une question
function ajouterQuestion(catIndex) {
    const container = document.getElementById(`questions-container-${catIndex}`);
    const empty = document.getElementById(`empty-${catIndex}`);
    if (empty) empty.remove();

    const qIndex = container.querySelectorAll('.question-card').length;

    const html = `
        <div class="question-card mb-4 border-2 border-gray-200 rounded-lg p-4 bg-gray-50" id="question-${catIndex}-${qIndex}">
            <div class="flex justify-between items-start mb-3">
                <div class="flex items-center gap-2">
                    <div class="bg-purple-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm">
                        ${qIndex + 1}
                    </div>
                    <h4 class="font-bold text-gray-800">Question ${qIndex + 1}</h4>
                </div>
                <button type="button" onclick="supprimerQuestion(${catIndex}, ${qIndex})"
                    class="text-red-600 hover:text-red-800">
                    <i class="fas fa-times-circle text-xl"></i>
                </button>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-bold text-gray-700 mb-2">Énoncé de la question</label>
                <textarea name="categories[${catIndex}][questions][${qIndex}][libelle]" required rows="2"
                    placeholder="Tapez votre question ici..."
                    class="w-full px-3 py-2 rounded-lg border-2 border-gray-300 focus:border-purple-500 resize-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Type</label>
                    <select name="categories[${catIndex}][questions][${qIndex}][type]"
                        class="w-full px-3 py-2 rounded-lg border-2 border-gray-300 focus:border-purple-500">
                        <option value="qcm_unique">QCM Unique</option>
                        <option value="qcm_multiple">QCM Multiple</option>
                        <option value="vrai_faux">Vrai/Faux</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-star text-yellow-500 mr-1"></i>Points de la question
                    </label>
                    <input type="number" step="0.5" name="categories[${catIndex}][questions][${qIndex}][score]"
                        value="1" min="0" required
                        class="w-full px-3 py-2 rounded-lg border-2 border-gray-300 focus:border-purple-500"
                        id="question-score-${catIndex}-${qIndex}"
                        onchange="updateReponsesMaxScore(${catIndex}, ${qIndex})">
                </div>
            </div>

            <div class="mb-3">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-bold text-gray-700">
                        <i class="fas fa-check-double text-green-600 mr-1"></i>Réponses possibles
                    </label>
                    <button type="button" onclick="ajouterReponse(${catIndex}, ${qIndex})"
                        class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700">
                        <i class="fas fa-plus mr-1"></i>Ajouter réponse
                    </button>
                </div>
                <div id="reponses-container-${catIndex}-${qIndex}" class="space-y-2">
                    <!-- Réponses ici -->
                </div>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-3 rounded">
                <p class="text-xs text-blue-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    <strong>Info:</strong> Cochez "Correcte" pour la/les bonne(s) réponse(s).
                    Les points attribués à chaque réponse ne peuvent pas dépasser les points de la question.
                </p>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);

    // Ajouter 2 réponses par défaut
    ajouterReponse(catIndex, qIndex);
    ajouterReponse(catIndex, qIndex);
}

// Supprimer une question
function supprimerQuestion(catIndex, qIndex) {
    if (confirm('Supprimer cette question ?')) {
        document.getElementById(`question-${catIndex}-${qIndex}`).remove();
    }
}

// Ajouter une réponse
function ajouterReponse(catIndex, qIndex) {
    const container = document.getElementById(`reponses-container-${catIndex}-${qIndex}`);
    const rIndex = container.children.length;
    const letter = String.fromCharCode(65 + rIndex);

    // Récupérer le score maximum de la question
    const questionScore = document.getElementById(`question-score-${catIndex}-${qIndex}`).value;

    const html = `
        <div class="flex items-center gap-2 p-2 bg-white rounded-lg border-2 border-gray-200" id="reponse-${catIndex}-${qIndex}-${rIndex}">
            <div class="bg-purple-100 text-purple-700 w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm">
                ${letter}
            </div>
            <input type="text" name="categories[${catIndex}][questions][${qIndex}][reponses][${rIndex}][libelle]"
                required placeholder="Choix ${letter}"
                class="flex-1 px-3 py-2 rounded border border-gray-300 focus:border-purple-500">
            <div class="flex items-center gap-2">
                <input type="number" step="0.5" name="categories[${catIndex}][questions][${qIndex}][reponses][${rIndex}][score]"
                    value="${questionScore}" min="0" max="${questionScore}"
                    class="w-20 px-2 py-2 rounded border border-gray-300 focus:border-purple-500 text-center"
                    title="Points attribués">
                <label class="flex items-center gap-1 bg-green-100 px-2 py-2 rounded border-2 border-green-300 cursor-pointer">
                    <input type="checkbox" name="categories[${catIndex}][questions][${qIndex}][reponses][${rIndex}][est_correcte]"
                        value="1" class="w-4 h-4 rounded border-gray-300 text-green-600">
                    <span class="text-xs font-bold text-green-700">Correcte</span>
                </label>
                <button type="button" onclick="supprimerReponse(${catIndex}, ${qIndex}, ${rIndex})"
                    class="text-red-600 hover:text-red-800 p-1">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
}

// Mettre à jour le max score de toutes les réponses d'une question
function updateReponsesMaxScore(catIndex, qIndex) {
    const questionScore = document.getElementById(`question-score-${catIndex}-${qIndex}`).value;
    const container = document.getElementById(`reponses-container-${catIndex}-${qIndex}`);

    if (container) {
        // Parcourir toutes les réponses et mettre à jour leur max
        const reponseInputs = container.querySelectorAll('input[type="number"]');
        reponseInputs.forEach(input => {
            input.setAttribute('max', questionScore);
            // Si la valeur actuelle dépasse le nouveau max, l'ajuster
            if (parseFloat(input.value) > parseFloat(questionScore)) {
                input.value = questionScore;
            }
        });
    }
}

// Supprimer une réponse
function supprimerReponse(catIndex, qIndex, rIndex) {
    const container = document.getElementById(`reponses-container-${catIndex}-${qIndex}`);
    if (container.children.length <= 2) {
        alert('Une question doit avoir au moins 2 réponses.');
        return;
    }
    document.getElementById(`reponse-${catIndex}-${qIndex}-${rIndex}`).remove();
}
</script>
@endpush
@endsection
