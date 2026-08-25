@extends('dashboard.layouts.dashboard')

@section('title', 'Portail interne')

@section('content')

<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-4">
        <div>
            <h1 class="text-xl font-bold text-white">Portail Interne</h1>
            <p class="text-white/80 text-sm">Filières par École</p>
        </div>
    </div>

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">
        <div class="p-4">

            @forelse($ecoles as $ecole)

                {{-- Nom de l'école --}}
                <div class="mt-4 mb-3 first:mt-0">
                    <h4 class="text-gray-700 font-semibold text-base px-3 py-2 border-l-4 border-[#b31c79] bg-purple-50 rounded">
                        <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        {{ $ecole->nom }}
                    </h4>
                </div>

                {{-- Filières --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2 mb-6">

                    @forelse($ecole->filieres as $filiere)
                        <a href="{{ route('portail_interne', ['filiere' => $filiere->id]) }}"
                           class="flex items-center bg-white border-2 border-gray-200 rounded-lg py-2 px-2 hover:bg-purple-50 hover:border-[#b31c79] transition-all group">

                            <svg class="w-4 h-4 text-[#b31c79] mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="font-medium text-gray-700 text-xs truncate group-hover:text-[#b31c79]">{{ $filiere->nom }}</span>

                        </a>
                    @empty
                        <div class="col-span-full text-center text-gray-500 py-6">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                            </svg>
                            <p class="text-sm">Aucune filière</p>
                        </div>
                    @endforelse

                </div>

            @empty
                <div class="text-center text-gray-500 py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <p class="text-lg font-bold text-gray-600 mb-1">Aucune école</p>
                    <p class="text-sm text-gray-500">Configurez les écoles et filières</p>
                </div>
            @endforelse

        </div>
    </div>

</div>

@endsection
