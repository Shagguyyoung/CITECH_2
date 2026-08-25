@extends('dashboard.layouts.dashboard')

@section('title', 'Redirect Public')

@section('content')

<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-4">
        <div>
            <h1 class="text-xl font-bold text-white">Redirection par École</h1>
            <p class="text-white/80 text-sm">Sélectionnez une école pour accéder au portail public</p>
        </div>
    </div>

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">
        <div class="p-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($ecoles as $ecole)
                    <a href="{{ route('portail_public', ['ecole_id' => $ecole->id]) }}"
                       class="flex items-center justify-center text-center px-4 py-4 bg-gradient-to-r from-[#b31c79] to-[#9c1863] text-white font-medium rounded-lg hover:shadow-lg transition-all hover:scale-[1.01]">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        {{ $ecole->nom }}
                    </a>
                @endforeach
            </div>

            @if($ecoles->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <p class="text-lg font-bold text-gray-600 mb-1">Aucune école</p>
                    <p class="text-sm text-gray-500">Configurez les écoles</p>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection