@extends('auditeur.layouts.app')

@section('title', 'Modifier le mot de passe')

@section('content')

<div class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-6">

        <h2 class="text-xl font-bold text-center mb-6 text-[#f24c21]">
            Modifier mon mot de passe
        </h2>

        {{-- MESSAGES --}}
        @if(session('success'))
            <div class="mb-4 bg-black text-white p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-[#f24c21] text-white p-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-[#f24c21] text-white p-3 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('auditeur.profil.update') }}" class="space-y-5">
            @csrf

            {{-- MOT DE PASSE --}}
            <div>
                <label class="block font-medium text-gray-700 mb-1">
                    Nouveau mot de passe
                </label>
                <input type="password" name="mot_de_passe"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-[#f24c21]">
            </div>

            {{-- CONFIRMATION --}}
            <div>
                <label class="block font-medium text-gray-700 mb-1">
                    Confirmer le mot de passe
                </label>
                <input type="password" name="mot_de_passe_confirmation"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-[#f24c21]">
            </div>

            {{-- BOUTON --}}
            <button type="submit"
                class="w-full bg-[#f24c21] text-white py-2 rounded-lg
                       hover:bg-black transition font-semibold">
                Mettre à jour
            </button>
        </form>

    </div>
</div>

@endsection
