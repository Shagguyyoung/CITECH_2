@extends('citech.layouts.app2')

@section('title', 'Programme - ' . ($filiere->nom ?? 'Formation'))

@section('content')

        <!-- Boutons de navigation -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('accueil', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
               class="bg-gray-900 text-white text-center font-bold py-4 px-6 rounded-xl hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow-lg hover:shadow-xl">
                Accueil
            </a>
           
        

<a href="{{ route('modalites', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
               class="bg-gray-900 text-white text-center font-bold py-4 px-6 rounded-xl hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow-lg hover:shadow-xl">
                Modalités
            </a>


            <a href="{{ route('equipe', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
               class="bg-gray-900 text-white text-center font-bold py-4 px-6 rounded-xl hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow-lg hover:shadow-xl">
                L'Équipe pédagogique
            </a>
            <a href="{{ route('conditions', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
               class="bg-gray-900 text-white text-center font-bold py-4 px-6 rounded-xl hover:bg-black transform transition duration-300 hover:scale-[1.02] shadow-lg hover:shadow-xl">
                Conditions
            </a>

        </div>

    <div class="bg-gradient-to-br from-white to-gray-50  shadow-2xl p-6 md:p-8 border-2 border-black mb-8 overflow-hidden">
    <!-- Décoration de fond -->
    <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-[#f24c21]/5 to-transparent rounded-full -mr-16 -mt-16"></div>
    <div class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-[#f24c21]/5 to-transparent rounded-full -ml-12 -mb-12"></div>

      @isset($filiere)
    @php
        $includesParFiliere = [
            'COMPORTEMENTAL' => 'citech.inc.programme.ProgramComport',
            'COMPLEXITE'     => 'citech.inc.programme.ProgramComplex',
            'LOGISTIQUE'     => 'citech.inc.programme.ProgramLog',
            'FINANCE'        => 'citech.inc.programme.ProgramFin',
            'DATA'           => 'citech.inc.programme.ProgramData',
            'EDE'           => 'citech.inc.programme.ProgramEde',

        ];

        $nomFiliere = strtoupper($filiere->nom ?? '');
    @endphp

    @if(array_key_exists($nomFiliere, $includesParFiliere))
        @include($includesParFiliere[$nomFiliere])
    @else
        @include('citech.inc.accueil.default')
    @endif
@else
    @include('citech.inc.accueil.default')
@endisset
</div>       

  
        <!-- Bouton retour -->
        <div class="text-center">
            <a href="{{ route('accueil', ['filiere' => $filiere->abreviation ?? '', 'niveau' => $niveau ?? '']) }}"
               class="inline-flex items-center px-6 py-3 bg-gray-900 text-white font-semibold rounded-xl hover:bg-black transform transition duration-300 hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour à l'accueil
            </a>
        </div>

@endsection
