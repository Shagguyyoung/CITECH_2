@extends('citech.layouts.app')
@section('title', 'Inscriptions closes')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#f24c21] px-4">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md text-center">
        <h1 class="text-xl font-black text-gray-800 mb-2">Inscriptions closes</h1>
        <p class="text-sm text-gray-600">
            Les inscriptions pour {{ $classe->nom ?? 'cette formation' }} ne sont plus ouvertes.
        </p>
    </div>
</div>
@endsection