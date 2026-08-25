@extends('dashboard.layouts.dashboard')

@section('title', 'Prévisualisation - ' . $test->titre)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-blue-600 mb-6">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                    <i class="fas fa-clipboard-list"></i>
                    {{ $test->titre }}
                </h1>
                <a href="{{ route('add_test') }}" class="px-4 py-2 bg-white text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>

        <div class="p-6 bg-gradient-to-br from-blue-50 to-white">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Filière</p>
                        <p class="font-bold text-gray-900">{{ $test->filiere->nom ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <i class="fas fa-clock text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Durée</p>
                        <p class="font-bold text-gray-900">{{ $test->duree_minutes }} minutes</p>
                    </div>
                </div>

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

            @if($test->description)
                <div class="mt-4 p-4 bg-white rounded-lg border-2 border-blue-200">
                    <p class="text-gray-700">{{ $test->description }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Catégories et Questions --}}
    @forelse($test->categories as $categorie)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-purple-600 mb-6">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span class="bg-white text-purple-600 w-8 h-8 rounded-full flex items-center justify-center font-bold">
                        {{ $loop->iteration }}
                    </span>
                    {{ $categorie->nom }}
                </h2>
            </div>

            <div class="p-6 space-y-4">
                @forelse($categorie->questions as $question)
                    <div class="bg-gray-50 rounded-lg p-4 border-2 border-gray-200">
                        {{-- Question --}}
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-start gap-3 flex-1">
                                <div class="bg-purple-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-900 text-base">{{ $question->libelle }}</p>
                                    <div class="flex items-center gap-4 mt-2">
                                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full font-bold">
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
                                        <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full font-bold">
                                            <i class="fas fa-star mr-1"></i>{{ $question->score }} points
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Réponses --}}
                        @if($question->reponses->count() > 0)
                            <div class="ml-11 space-y-2">
                                @foreach($question->reponses as $reponse)
                                    <div class="flex items-center gap-3 p-3 bg-white rounded-lg border-2 {{ $reponse->est_correcte ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">
                                        <div class="bg-purple-100 text-purple-700 w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm">
                                            {{ chr(65 + $loop->index) }}
                                        </div>
                                        <span class="flex-1 text-gray-800">{{ $reponse->libelle }}</span>
                                        @if($reponse->est_correcte)
                                            <span class="px-2 py-1 bg-green-600 text-white rounded-full text-xs font-bold">
                                                <i class="fas fa-check mr-1"></i>Correcte
                                            </span>
                                        @endif
                                        <span class="text-xs text-gray-600 font-semibold">
                                            {{ $reponse->score }} pts
                                        </span>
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
        <a href="{{ route('add_test') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Retour aux tests
        </a>
        <button onclick="window.print()" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition-all">
            <i class="fas fa-print mr-2"></i>Imprimer
        </button>
    </div>
</div>

<style>
    @media print {
        .sidebar, nav, button, a[href*="retour"] {
            display: none !important;
        }
    }
</style>
@endsection
