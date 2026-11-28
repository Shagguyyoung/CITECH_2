@extends('dashboard.layouts.dashboard')

@section('title', 'Prévisualisation / Édition - ' . $test->titre)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl" x-data="{ editMode: false }">

    {{-- Messages de succès / erreur --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('test.update', $test->id) }}" method="POST" id="testForm">
        @csrf
        @method('PUT')

        {{-- Header --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-blue-600 mb-6">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-clipboard-list"></i>
                        <span x-show="!editMode">{{ $test->titre }}</span>
                        <input x-show="editMode" x-cloak type="text" name="titre"
                            value="{{ old('titre', $test->titre) }}"
                            class="text-gray-900 px-3 py-1 rounded-lg font-bold text-xl w-full max-w-md">
                    </h1>

                    <div class="flex gap-2">
                        <button type="button" @click="editMode = !editMode"
                            class="px-4 py-2 bg-white text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition-all">
                            <i class="fas" :class="editMode ? 'fa-eye' : 'fa-edit'"></i>
                            <span x-text="editMode ? 'Aperçu' : 'Mode édition'"></span>
                        </button>

                        <button x-show="editMode" x-cloak type="submit"
                            class="px-4 py-2 bg-green-500 text-white rounded-lg font-bold hover:bg-green-600 transition-all">
                            <i class="fas fa-save mr-1"></i> Enregistrer
                        </button>

                        <a href="{{ route('test.simuler', $test->id) }}"
                            class="px-4 py-2 bg-orange-500 text-white rounded-lg font-bold hover:bg-orange-600 transition-all">
                            <i class="fas fa-flask mr-1"></i>Simuler
                        </a>

                        <a href="{{ route('add_test') }}"
                            class="px-4 py-2 bg-white text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition-all">
                            <i class="fas fa-arrow-left mr-2"></i>Retour
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-gradient-to-br from-blue-50 to-white">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Filière --}}
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Filière</p>
                            <p class="font-bold text-gray-900">{{ $test->filiere->nom ?? 'N/A' }}</p>
                        </div>
                    </div>

                    {{-- Durée --}}
                    <div class="flex items-center gap-3">
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-clock text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Durée</p>
                            <div x-show="!editMode" class="font-bold text-gray-900">{{ $test->duree_minutes }} minutes
                            </div>
                            <div x-show="editMode" x-cloak class="flex items-center gap-2">
                                <input type="number" name="duree_minutes"
                                    value="{{ old('duree_minutes', $test->duree_minutes) }}"
                                    class="w-20 px-2 py-1 border rounded-lg font-bold" min="1">
                                <span class="text-sm text-gray-600">minutes</span>
                            </div>
                        </div>
                    </div>

                    {{-- Catégories --}}
                    <div class="flex items-center gap-3">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-layer-group text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Catégories</p>
                            <p class="font-bold text-gray-900">{{ $test->categories->count() }}</p>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="mt-4">
                    <div x-show="!editMode">
                        @if($test->description)
                        <div class="p-4 bg-white rounded-lg border-2 border-blue-200">
                            <p class="text-gray-700">{{ $test->description }}</p>
                        </div>
                        @endif
                    </div>
                    <div x-show="editMode" x-cloak>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                            class="w-full px-3 py-2 border-2 border-blue-200 rounded-lg focus:outline-none focus:border-blue-500">{{ old('description', $test->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catégories et Questions --}}
        @forelse($test->categories as $categorie)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-purple-600 mb-6">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span
                        class="bg-white text-purple-600 w-8 h-8 rounded-full flex items-center justify-center font-bold">
                        {{ $loop->iteration }}
                    </span>

                    <span x-show="!editMode">{{ $categorie->nom }}</span>
                    <input x-show="editMode" x-cloak type="text" name="categories[{{ $categorie->id }}][nom]"
                        value="{{ old('categories.'.$categorie->id.'.nom', $categorie->nom) }}"
                        class="text-gray-900 px-3 py-1 rounded-lg font-bold text-lg flex-1 max-w-md">
                </h2>
            </div>

            <div class="p-6 space-y-4">
                @forelse($categorie->questions as $question)
                <div class="bg-gray-50 rounded-lg p-4 border-2 border-gray-200">
                    {{-- Question --}}
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-start gap-3 flex-1">
                            <div
                                class="bg-purple-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">
                                {{ $loop->iteration }}
                            </div>

                            <div class="flex-1 space-y-2">
                                {{-- Libellé question --}}
                                <div x-show="!editMode">
                                    <p class="font-semibold text-gray-900 text-base">{{ $question->libelle }}</p>
                                </div>
                                <div x-show="editMode" x-cloak>
                                    <textarea
                                        name="categories[{{ $categorie->id }}][questions][{{ $question->id }}][libelle]"
                                        rows="2"
                                        class="w-full px-3 py-2 border rounded-lg font-semibold">{{ old('categories.'.$categorie->id.'.questions.'.$question->id.'.libelle', $question->libelle) }}</textarea>
                                </div>

                                <div class="flex items-center gap-4 flex-wrap">
                                    {{-- Type --}}
                                    <div x-show="!editMode">
                                        <span
                                            class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full font-bold">
                                            @switch($question->type)
                                            @case('qcm_unique')
                                            <i class="fas fa-circle-dot mr-1"></i>Choix unique
                                            @break
                                            @case('qcm_multiple')
                                            <i class="fas fa-check-square mr-1"></i>Choix multiple
                                            @break
                                            @case('vrai_faux')
                                            <i class="fas fa-check-circle mr-1"></i>Vrai/Faux
                                            @break
                                            @case('texte')
                                            <i class="fas fa-keyboard mr-1"></i>Texte libre
                                            @break
                                            @endswitch
                                        </span>
                                    </div>
                                    <div x-show="editMode" x-cloak>
                                        <select
                                            name="categories[{{ $categorie->id }}][questions][{{ $question->id }}][type]"
                                            class="text-xs px-2 py-1 border rounded-lg font-bold bg-blue-50">
                                            <option value="qcm_unique" @selected($question->type === 'qcm_unique')>Choix
                                                unique</option>
                                            <option value="qcm_multiple" @selected($question->type ===
                                                'qcm_multiple')>Choix multiple</option>
                                            <option value="vrai_faux" @selected($question->type ===
                                                'vrai_faux')>Vrai/Faux</option>
                                            <option value="texte" @selected($question->type === 'texte')>Texte libre
                                            </option>
                                        </select>
                                    </div>

                                    {{-- Score --}}
                                    <div x-show="!editMode">
                                        <span
                                            class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full font-bold">
                                            <i class="fas fa-star mr-1"></i>{{ $question->score }} points
                                        </span>
                                    </div>
                                    <div x-show="editMode" x-cloak class="flex items-center gap-1">
                                        <input type="number"
                                            name="categories[{{ $categorie->id }}][questions][{{ $question->id }}][score]"
                                            value="{{ old('categories.'.$categorie->id.'.questions.'.$question->id.'.score', $question->score) }}"
                                            class="w-16 px-2 py-1 border rounded-lg text-xs font-bold" min="0"
                                            step="0.5">
                                        <span class="text-xs text-gray-600">points</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Réponses --}}
                    @if($question->reponses->count() > 0)
                    <div class="ml-11 space-y-2">
                        @foreach($question->reponses as $reponse)
                        <div
                            class="flex items-center gap-3 p-3 bg-white rounded-lg border-2 
                                            {{ $reponse->est_correcte ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">

                            <div
                                class="bg-purple-100 text-purple-700 w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">
                                {{ chr(65 + $loop->index) }}
                            </div>

                            {{-- Libellé réponse --}}
                            <div class="flex-1" x-show="!editMode">
                                <span class="text-gray-800">{{ $reponse->libelle }}</span>
                            </div>
                            <div class="flex-1" x-show="editMode" x-cloak>
                                <input type="text"
                                    name="categories[{{ $categorie->id }}][questions][{{ $question->id }}][reponses][{{ $reponse->id }}][libelle]"
                                    value="{{ old('categories.'.$categorie->id.'.questions.'.$question->id.'.reponses.'.$reponse->id.'.libelle', $reponse->libelle) }}"
                                    class="w-full px-2 py-1 border rounded-lg">
                            </div>

                            {{-- Correcte --}}
                            <div x-show="!editMode">
                                @if($reponse->est_correcte)
                                <span class="px-2 py-1 bg-green-600 text-white rounded-full text-xs font-bold">
                                    <i class="fas fa-check mr-1"></i>Correcte
                                </span>
                                @endif
                            </div>
                            <div x-show="editMode" x-cloak class="flex items-center gap-2">
                                <label class="flex items-center gap-1 text-xs font-bold cursor-pointer">
                                    <input type="checkbox"
                                        name="categories[{{ $categorie->id }}][questions][{{ $question->id }}][reponses][{{ $reponse->id }}][est_correcte]"
                                        value="1" @checked($reponse->est_correcte)
                                    class="rounded">
                                    Correcte
                                </label>
                            </div>

                            {{-- Score réponse --}}
                            <div x-show="!editMode">
                                <span class="text-xs text-gray-600 font-semibold">{{ $reponse->score }} pts</span>
                            </div>
                            <div x-show="editMode" x-cloak>
                                <input type="number"
                                    name="categories[{{ $categorie->id }}][questions][{{ $question->id }}][reponses][{{ $reponse->id }}][score]"
                                    value="{{ old('categories.'.$categorie->id.'.questions.'.$question->id.'.reponses.'.$reponse->id.'.score', $reponse->score) }}"
                                    class="w-16 px-2 py-1 border rounded-lg text-xs" min="0" step="0.5">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @empty
                <p class="text-center text-gray-500 py-4">Aucune question dans cette catégorie</p>
                @endforelse
            </div>
        </div> 
        @empty
        <div class="bg-white rounded-xl shadow-lg p-8 text-center">
            <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
            <p class="text-gray-500 text-lg">Aucune catégorie dans ce test</p>
        </div>
        @endforelse

        {{-- Footer Actions --}}
        <div class="flex justify-center gap-4 mt-8">
            <a href="{{ route('add_test') }}"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition-all">
                <i class="fas fa-arrow-left mr-2"></i>Retour aux tests
            </a>

            <button x-show="editMode" x-cloak type="submit"
                class="px-6 py-3 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700 transition-all">
                <i class="fas fa-save mr-2"></i>Enregistrer les modifications
            </button>

            <button type="button" onclick="window.print()"
                class="px-6 py-3 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition-all">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
        </div>
    </form>
</div>

{{-- Alpine.js (si pas déjà chargé dans ton layout) --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<style>
[x-cloak] {
    display: none !important;
}

@media print {

    .sidebar,
    nav,
    button,
    a[href*="retour"] {
        display: none !important;
    }
}
</style>
@endsection