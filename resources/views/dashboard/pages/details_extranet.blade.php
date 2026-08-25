@extends('dashboard.layouts.dashboard')

@section('title', 'Détails classe')

@section('content')

@php
    // Récupération du portail interne existant pour cette classe
    $portail = $classe->portailInterne ?? null;
@endphp

<div class="p-3">

    {{-- TITRE --}}
    <h2 class="text-base font-semibold text-gray-700 mb-2">
        Détails de la classe : {{ $classe->nom }}
    </h2>

    {{-- INFOS CLASSE --}}
    <div class="bg-white p-3 rounded shadow-sm mb-3">
        <p class="text-xs"><b>Nom :</b> {{ $classe->nom }}</p>
        <p class="text-xs"><b>Niveau :</b> {{ $classe->niveau }}</p>
        <p class="text-xs"><b>Numéro :</b> {{ $classe->numero_classe }}</p>
        <p class="text-xs"><b>Filière :</b> {{ $classe->filiere->nom ?? '---' }}</p>
        <p class="text-xs"><b>École :</b> {{ $classe->filiere->ecole->abreviation ?? '---' }}</p>
    </div>

    {{-- ====================== FORMULAIRE COMPLET ====================== --}}
    <div class="bg-white p-3 rounded-lg shadow-sm space-y-3">
        <form action="{{ $portail ? route('portail.update', $portail->id) : route('portail.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($portail)
                @method('PUT')
            @endif

            <input type="hidden" name="classe_id" value="{{ $classe->id }}">

            {{-- Textes statiques --}}
            <h3 class="text-sm font-semibold text-gray-700">Accueil EXTRANET</h3>
            <textarea id="editor_programme" name="programme" rows="2"
                class="w-full border rounded p-1.5 text-xs focus:ring focus:border-blue-400">{{ old('extranet', $portail->programme ?? '') }}</textarea>

            <div class="mt-2">
                <button type="submit" class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                    {{ $portail ? 'Mettre à jour' : 'Enregistrer' }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- CKEditor & script Image/Video --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
function createEditor(selector) {
    ClassicEditor.create(document.querySelector(selector), {
        toolbar: [
            'undo', 'redo', '|',
            'heading', '|',
            'bold', 'italic', 'underline', 'strikethrough', '|',
            'bulletedList', 'numberedList', 'outdent', 'indent', '|',
            'alignment:left', 'alignment:center', 'alignment:right', '|',
            'link', 'blockQuote'
        ]
    }).catch(error => console.error(error));
}

createEditor('#editor_programme');
</script>

<script>
document.getElementById('btnImage')?.addEventListener('click', () => {
    document.getElementById('inputImage')?.classList.remove('hidden');
    document.getElementById('inputVideo')?.classList.add('hidden');
});
document.getElementById('btnVideo')?.addEventListener('click', () => {
    document.getElementById('inputVideo')?.classList.remove('hidden');
    document.getElementById('inputImage')?.classList.add('hidden');
});
</script>

@endsection
