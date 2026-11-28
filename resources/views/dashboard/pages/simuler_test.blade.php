@extends('dashboard.layouts.dashboard')

@section('title', 'Simulation - ' . $test->titre)

@section('content')
@php
    $estResultat = !is_null($resultat);
    $choixPrecedents = old('reponses', request()->input('reponses', []));
@endphp

<div class="container mx-auto px-4 py-8 max-w-5xl">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-orange-500 mb-6">
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
            <div class="flex justify-between items-center flex-wrap gap-3">
                <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                    <i class="fas fa-flask"></i>
                    Simulation : {{ $test->titre }}
                </h1>
                <div class="flex gap-2">
                    <a href="{{ route('test.preview', $test->id) }}"
                        class="px-4 py-2 bg-white text-orange-600 rounded-lg font-bold hover:bg-orange-50 transition-all">
                        <i class="fas fa-eye mr-1"></i>Aperçu
                    </a>
                    <a href="{{ route('add_test') }}"
                        class="px-4 py-2 bg-white text-orange-600 rounded-lg font-bold hover:bg-orange-50 transition-all">
                        <i class="fas fa-arrow-left mr-1"></i>Retour
                    </a>
                </div>
            </div>
        </div>
        <div class="px-6 py-3 bg-orange-50 text-sm text-orange-800 flex flex-wrap gap-x-6 gap-y-1">
            <span><i class="fas fa-info-circle mr-1"></i>Mode simulation : <strong>aucune réponse n'est enregistrée</strong>.</span>
            <span><i class="fas fa-graduation-cap mr-1"></i>{{ $test->filiere->nom ?? 'N/A' }}</span>
            <span><i class="fas fa-clock mr-1"></i>{{ $test->duree_minutes }} min (non chronométré ici)</span>
        </div>
    </div>

    {{-- Résultat --}}
    @if($estResultat)
    @php
        $pct = $resultat['note'];
        // classes écrites en entier pour que Tailwind les garde à la compilation
        [$boite, $texte] = $pct >= 70 ? ['bg-green-50 border-green-300', 'text-green-700']
            : ($pct >= 50 ? ['bg-yellow-50 border-yellow-300', 'text-yellow-700']
            : ['bg-red-50 border-red-300', 'text-red-700']);
    @endphp
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-center">
            <div class="col-span-2 md:col-span-1 p-4 rounded-lg border-2 {{ $boite }}">
                <p class="text-xs text-gray-500 uppercase font-bold">Note finale</p>
                <p class="text-3xl font-extrabold {{ $texte }}">{{ $resultat['note'] + 0 }} / 100</p>
                <p class="text-sm font-semibold text-gray-600">{{ $resultat['points'] + 0 }} pts sur {{ $resultat['points_max'] + 0 }}</p>
            </div>
            <div class="p-4 rounded-lg bg-green-50 border-2 border-green-200">
                <p class="text-xs text-gray-500 uppercase font-bold">Bonnes réponses</p>
                <p class="text-3xl font-extrabold text-green-700">{{ $resultat['correctes'] }}</p>
            </div>
            <div class="p-4 rounded-lg bg-yellow-50 border-2 border-yellow-200">
                <p class="text-xs text-gray-500 uppercase font-bold">Partielles</p>
                <p class="text-3xl font-extrabold text-yellow-700">{{ $resultat['partielles'] }}</p>
                <p class="text-xs text-yellow-700">choix multiple</p>
            </div>
            <div class="p-4 rounded-lg bg-red-50 border-2 border-red-200">
                <p class="text-xs text-gray-500 uppercase font-bold">Mauvaises réponses</p>
                <p class="text-3xl font-extrabold text-red-700">{{ $resultat['fausses'] }}</p>
                <p class="text-sm font-semibold text-red-600">pénalités : -{{ $resultat['penalites'] + 0 }} pts</p>
            </div>
            <div class="p-4 rounded-lg bg-gray-50 border-2 border-gray-200">
                <p class="text-xs text-gray-500 uppercase font-bold">Sans réponse</p>
                <p class="text-3xl font-extrabold text-gray-700">{{ $resultat['sans_reponse'] }}</p>
            </div>
        </div>
        <p class="mt-3 text-xs text-gray-500 text-center">
            Barème : bonne réponse = points de la question · mauvaise réponse = -{{ \App\Services\CalculScoreTest::PENALITE_MAUVAISE_REPONSE }} pt · sans réponse = 0 · note ramenée sur 100<br>
            Choix multiple : chaque bonne case cochée = points ÷ nombre de bonnes réponses · chaque mauvaise case cochée = -{{ \App\Services\CalculScoreTest::PENALITE_MAUVAISE_REPONSE }} pt
        </p>

        {{-- Scores par catégorie --}}
        <h2 class="mt-6 mb-3 font-bold text-gray-800"><i class="fas fa-layer-group mr-2 text-purple-600"></i>Score par catégorie</h2>
        <div class="space-y-3">
            @foreach($resultat['categories'] as $cat)
            @php $barre = max(0, min(100, $cat['note'])); @endphp
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-semibold text-gray-700">{{ $cat['nom'] }}</span>
                    <span class="font-bold {{ $cat['note'] < 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $cat['note'] + 0 }} / 100 <span class="font-normal text-gray-500">({{ $cat['points'] + 0 }} / {{ $cat['points_max'] + 0 }} pts)</span></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-purple-600 h-3 rounded-full" style="width: {{ $barre }}%"></div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="flex justify-center gap-3 mt-6">
            <a href="{{ route('test.simuler', $test->id) }}"
                class="px-6 py-3 bg-orange-500 text-white rounded-lg font-bold hover:bg-orange-600 transition-all">
                <i class="fas fa-redo mr-2"></i>Recommencer
            </a>
            <button type="button" onclick="window.print()"
                class="px-6 py-3 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition-all">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
        </div>
    </div>
    @endif

    {{-- Questions --}}
    <form action="{{ route('test.simuler.resultat', $test->id) }}" method="POST">
        @csrf

        @forelse($test->categories as $categorie)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border-l-4 border-purple-600 mb-6">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span class="bg-white text-purple-600 w-8 h-8 rounded-full flex items-center justify-center font-bold">{{ $loop->iteration }}</span>
                    {{ $categorie->nom }}
                    @if($estResultat)
                    <span class="ml-auto text-sm bg-white/20 px-3 py-1 rounded-full">
                        {{ $resultat['categories'][$categorie->id]['points'] + 0 }} / {{ $resultat['categories'][$categorie->id]['points_max'] + 0 }} pts
                    </span>
                    @endif
                </h2>
            </div>

            <div class="p-6 space-y-4">
                @forelse($categorie->questions as $question)
                @php
                    $res = $estResultat ? $resultat['questions'][$question->id] : null;
                    $bordure = match($res['statut'] ?? null) {
                        'correcte' => 'border-green-400',
                        'partielle' => 'border-yellow-400',
                        'fausse' => 'border-red-400',
                        'sans_reponse' => 'border-gray-400 border-dashed',
                        default => 'border-gray-200',
                    };
                @endphp
                <div class="bg-gray-50 rounded-lg p-4 border-2 {{ $bordure }}">
                    <div class="flex justify-between items-start gap-3 mb-3">
                        <p class="font-semibold text-gray-900">
                            {{ $loop->parent->iteration }}.{{ $loop->iteration }}. {{ $question->libelle }}
                        </p>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            @if($estResultat)
                                @if($res['statut'] === 'correcte')
                                <span class="text-xs px-2 py-1 bg-green-600 text-white rounded-full font-bold"><i class="fas fa-check mr-1"></i>+{{ $res['points'] + 0 }} pts</span>
                                @elseif($res['statut'] === 'partielle')
                                <span class="text-xs px-2 py-1 bg-yellow-500 text-white rounded-full font-bold"><i class="fas fa-adjust mr-1"></i>{{ $res['points'] > 0 ? '+' : '' }}{{ $res['points'] + 0 }} pts (partiel)</span>
                                @elseif($res['statut'] === 'fausse')
                                <span class="text-xs px-2 py-1 bg-red-600 text-white rounded-full font-bold"><i class="fas fa-times mr-1"></i>{{ $res['points'] + 0 }} pt</span>
                                @else
                                <span class="text-xs px-2 py-1 bg-gray-500 text-white rounded-full font-bold"><i class="fas fa-minus mr-1"></i>Sans réponse</span>
                                @endif
                            @endif
                            @if($question->type === 'qcm_multiple')
                            <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full font-bold">
                                <i class="fas fa-check-square mr-1"></i>Choix multiple
                            </span>
                            @endif
                            <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full font-bold">
                                <i class="fas fa-star mr-1"></i>{{ $question->score + 0 }} pts
                            </span>
                        </div>
                    </div>

                    @if($question->reponses->isEmpty())
                        <p class="text-sm text-gray-500 italic">Aucune réponse proposée pour cette question (question texte : non notée automatiquement).</p>
                    @endif

                    <div class="space-y-2">
                        @foreach($question->reponses as $reponse)
                        @php
                            $multiple = $question->type === 'qcm_multiple';
                            $estChoisie = $estResultat
                                ? in_array($reponse->id, $res['reponse_ids'], true)
                                : in_array((string) $reponse->id, array_map('strval', (array) ($choixPrecedents[$question->id] ?? [])), true);
                            $style = 'bg-white border-gray-200 hover:border-orange-400';
                            if ($estResultat) {
                                if ($reponse->est_correcte) {
                                    $style = 'bg-green-50 border-green-400';
                                } elseif ($estChoisie) {
                                    $style = 'bg-red-50 border-red-400';
                                } else {
                                    $style = 'bg-white border-gray-200';
                                }
                            }
                        @endphp
                        <label class="flex items-center gap-3 p-3 rounded-lg border-2 transition {{ $style }} {{ $estResultat ? '' : 'cursor-pointer' }}">
                            <input type="{{ $multiple ? 'checkbox' : 'radio' }}"
                                name="reponses[{{ $question->id }}]{{ $multiple ? '[]' : '' }}"
                                value="{{ $reponse->id }}"
                                @checked($estChoisie)
                                @disabled($estResultat)
                                class="w-5 h-5 accent-orange-500">
                            <span class="font-bold text-purple-700">{{ chr(65 + $loop->index) }}.</span>
                            <span class="text-gray-900 flex-1">{{ $reponse->libelle }}</span>
                            @if($estResultat && $reponse->est_correcte)
                                <span class="text-xs px-2 py-1 bg-green-600 text-white rounded-full font-bold"><i class="fas fa-check mr-1"></i>Bonne réponse</span>
                            @endif
                            @if($estResultat && $estChoisie)
                                <span class="text-xs px-2 py-1 bg-gray-800 text-white rounded-full font-bold">Votre choix</span>
                            @endif
                        </label>
                        @endforeach
                    </div>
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

        @if(!$estResultat && $test->categories->isNotEmpty())
        <div class="flex justify-center mt-8">
            <button type="submit"
                class="px-8 py-4 bg-orange-500 text-white rounded-lg font-bold text-lg hover:bg-orange-600 transition-all">
                <i class="fas fa-check-circle mr-2"></i>Voir le résultat
            </button>
        </div>
        @endif
    </form>
</div>

<style>
@media print {
    .sidebar, nav, button, a { display: none !important; }
}
</style>
@endsection
