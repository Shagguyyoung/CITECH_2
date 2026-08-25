@extends('dashboard.layouts.dashboard')

@section('title', 'Portail public')

@section('content')

<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-xl font-bold text-white">Portail Public</h1>
                <p class="text-white/80 text-sm">Configuration du contenu public</p>
            </div>
            <div class="flex items-center bg-white/20 rounded-lg px-3 py-1.5 mt-2 md:mt-0">
                <svg class="w-4 h-4 text-white mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
                <span class="text-white text-xs font-semibold">Public</span>
            </div>
        </div>
    </div>

    {{-- MESSAGE SUCCESS --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 rounded-lg p-3 text-sm text-green-700 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">
        <form action="{{ route('portail_public.store') }}" method="POST" enctype="multipart/form-data" class="p-4 space-y-4">
            @csrf
            <input type="hidden" name="ecole_id" value="{{ $ecole_id }}">

            {{-- SECTION VIDÉO --}}
            <div class="bg-purple-50 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-[#b31c79] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="font-bold text-gray-800">Vidéo</h3>
                </div>
                <input type="url" name="lien_youtube" value="{{ $portail->lien_youtube ?? '' }}"
                       placeholder="https://youtube.com/watch?v=..."
                       class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-[#b31c79]">
            </div>

            {{-- SECTION TEXTE DESCRIPTIF --}}
            <div class="bg-blue-50 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-[#b31c79] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="font-bold text-gray-800">Présentation</h3>
                </div>
                <textarea id="texte_descriptif" name="texte_descriptif" rows="4" class="ckeditor w-full">{!! $portail->texte_descriptif ?? '' !!}</textarea>
            </div>

            {{-- SECTION TEXTE DÉFILANT --}}
            <div class="bg-amber-50 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-[#b31c79] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    <h3 class="font-bold text-gray-800">Annonces</h3>
                </div>
                <textarea id="texte_defilant" name="texte_defilant" rows="3" class="ckeditor w-full">{!! $portail->texte_defilant ?? '' !!}</textarea>
            </div>

            {{-- SECTION GALERIE --}}
            <div class="bg-emerald-50 rounded-lg p-4">
                <div class="flex items-center mb-3">
                    <svg class="w-5 h-5 text-[#b31c79] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="font-bold text-gray-800">Galerie</h3>
                </div>

                @if($images->count())
                    <div class="mb-4">
                        <p class="text-xs font-semibold text-gray-600 mb-2">Images existantes</p>
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2">
                            @foreach($images as $img)
                                <div class="group relative bg-white border rounded-lg p-2 hover:border-[#b31c79]">
                                    <img src="{{ asset($img->path) }}" alt="{{ $img->alt_text }}"
                                         class="w-full h-20 object-cover rounded mb-1 cursor-pointer"
                                         onclick="document.getElementById('image-{{ $img->id }}').click()">
                                    <form action="{{ route('portail_public.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="ecole_id" value="{{ $ecole_id }}">
                                        <input type="file" name="images[{{ $img->id }}]" id="image-{{ $img->id }}" class="hidden" accept="image/*" onchange="this.form.submit()">
                                    </form>
                                    <p class="text-[10px] text-gray-500 truncate">{{ $img->filename }}</p>
                                    <form action="{{ route('images.delete', $img->id) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-full mt-1 bg-red-500 hover:bg-red-600 text-white text-[10px] font-semibold py-1 rounded flex items-center justify-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Suppr
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Ajouter des images</label>
                    <input type="file" name="images_new[]" multiple accept="image/*"
                           class="w-full text-sm file:bg-[#b31c79] file:text-white file:rounded-lg file:px-4 file:py-2 file:border-0 hover:file:bg-[#9c1863]">
                </div>
            </div>

            {{-- BOUTON --}}
            <button type="submit" class="w-full bg-gradient-to-r from-[#b31c79] to-[#9c1863] hover:from-[#9c1863] hover:to-[#7d1450] text-white px-4 py-3 rounded-lg font-semibold shadow flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Enregistrer
            </button>
        </form>
    </div>
</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
<script>
document.querySelectorAll('.ckeditor').forEach(textarea => {
    CKEDITOR.replace(textarea.id, {
        height: 200,
        toolbar: [
            { name: 'basicstyles', items: ['Bold','Italic','Underline'] },
            { name: 'paragraph', items: ['NumberedList','BulletedList','JustifyLeft','JustifyCenter','JustifyRight'] },
            { name: 'links', items: ['Link','Unlink'] },
            { name: 'styles', items: ['Font','FontSize'] },
            { name: 'colors', items: ['TextColor'] }
        ],
        filebrowserUploadUrl: "{{ url('/ckeditor/upload') }}?_token={{ csrf_token() }}",
        colorButton_colors: 'b31c79,9c1863,7d1450',
        font_names: 'Arial;Times New Roman;Verdana;Georgia',
        fontSize_sizes: '12/12px;14/14px;16/16px;18/18px;24/24px'
    });
});
</script>

@endsection
