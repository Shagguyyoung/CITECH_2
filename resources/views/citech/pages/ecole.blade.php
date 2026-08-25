@extends('citech.layouts.app')

@section('title', $label)

@section('content')

<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">

    <div class="max-w-4xl mx-auto">

        <!-- Titre de la page -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-[#f24c21] via-[#e63e1a] to-[#f24c21] bg-clip-text text-transparent mb-4">
                {{ $label }}
            </h1>
            <p class="text-gray-600 text-lg">
                Choisissez votre école
            </p>
        </div>

        <!-- Liste des écoles -->
        <div class="space-y-4">

    @forelse ($ecoles as $ecole)
        <a href="{{ route('ecole.filieres.niveau', [
                'ecole'  => $ecole->abreviation,
                'niveau' => $niveau
            ]) }}"
           class="block w-full bg-gradient-to-r from-[#f24c21] via-[#e63e1a] to-[#f24c21]
                  text-white font-bold py-5 px-8 rounded-xl
                  hover:shadow-2xl transform transition duration-300
                  hover:scale-[1.02] focus:outline-none focus:ring-2
                  focus:ring-offset-2 focus:ring-[#f24c21] shadow-lg">

            <div class="flex items-center justify-center text-center">

                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 21h8m-4-4v4m5-13H7l-4 4h18l-4-4zM5 9v8a2 2 0 002 2h10a2 2 0 002-2V9"/>
                </svg>

                <span class="text-lg md:text-xl">
                    {{ strtoupper($ecole->nom) }}
                </span>

            </div>
        </a>
    @empty
        <div class="bg-white/90 backdrop-blur-sm rounded-xl p-8 text-center shadow-lg">
            <p class="text-gray-700 font-semibold text-lg">
                Aucune école disponible pour le niveau {{ $niveau }}
            </p>
        </div>
    @endforelse

</div>


        <!-- Bouton retour -->
        <div class="mt-12 text-center">
            <a href="{{ url()->previous() }}"
               class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour
            </a>
        </div>

    </div>
</div>

@endsection
