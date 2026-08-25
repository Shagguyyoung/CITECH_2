@extends('dashboard.layouts.dashboard')

@section('title', 'Détails filière')

@section('content')

<div class="p-6 space-y-6 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-2xl shadow-2xl p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Portail Interne - Filière</h1>
                <p class="text-white/90">Configuration du contenu pour <span class="font-bold">{{ $filiere->nom }}</span></p>
            </div>
            <a href="{{ route('redirect_interne') }}"
               class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white px-5 py-3 rounded-xl font-semibold transition-all hover:scale-[1.02] shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour
            </a>
        </div>
    </div>

    {{-- CLASSES AVEC PROMOTION OUVERTE --}}
    @if($filiere->classes->filter(fn($c) => $c->promotion && $c->promotion->is_open)->count() > 0)
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-[#b31c79]">
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-[#b31c79] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <h3 class="text-lg font-bold text-gray-800">Classes avec promotion ouverte</h3>
            </div>
            <div class="flex flex-wrap gap-3">
                @foreach($filiere->classes as $classe)
                    @if($classe->promotion && $classe->promotion->is_open)
                        <a href="{{ route('details_portail_interne', $classe->id) }}"
                           class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-[#b31c79] to-[#9c1863] text-white font-semibold rounded-xl hover:shadow-lg transition-all duration-200 hover:scale-[1.05]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                            </svg>
                            {{ $classe->nom }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">

        {{-- Formulaire de création ou mise à jour --}}
        @if($portail && $portail->id)
            <form action="{{ route('portail.update', $portail->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
                @csrf
                @method('PUT')
        @else
            <form action="{{ route('portail.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
                @csrf
                <input type="hidden" name="filiere_id" value="{{ $filiere->id }}">
        @endif

            {{-- SECTION TYPE DE MÉDIA --}}
            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border-2 border-emerald-100">
                <div class="flex items-center mb-4">
                    <svg class="w-6 h-6 text-[#b31c79] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="text-lg font-bold text-gray-800">Média d'illustration</h3>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Type d'illustration</label>
                        <select name="media_type" id="mediaType" class="block w-full border-2 border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-[#b31c79] focus:border-transparent transition py-3 px-4">
                            <option value="">-- Sélectionner un type --</option>
                            <option value="image" {{ !empty($portail->image_path) ? 'selected' : '' }}>📷 Image</option>
                            <option value="video" {{ !empty($portail->video_url) ? 'selected' : '' }}>🎥 Vidéo YouTube</option>
                        </select>
                    </div>

                    {{-- Input image --}}
                    <div id="imageInput" class="hidden">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Image d'illustration
                        </label>
                        <input type="file" name="image_path" accept="image/*" class="block w-full border-2 border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-[#b31c79] focus:border-transparent transition py-3 px-4">
                        @if(!empty($portail->image_path))
                            <div class="mt-4 bg-white p-4 rounded-lg border-2 border-gray-200">
                                <p class="text-sm font-semibold text-gray-700 mb-2">Image actuelle :</p>
                                <img src="{{ asset('storage/' . $portail->image_path) }}" class="max-h-48 rounded-lg shadow-md">
                            </div>
                        @endif
                    </div>

                    {{-- Input vidéo --}}
                    <div id="videoInput" class="hidden">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Lien vidéo YouTube
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                            </div>
                            <input type="text" name="video_url" value="{{ $portail->video_url ?? '' }}" placeholder="https://youtube.com/watch?v=..."
                                   class="pl-10 block w-full border-2 border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-[#b31c79] focus:border-transparent transition py-3">
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTIONS CKEDITOR --}}
            @php
                $ckeditorFields = [
                    'presentation' => ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'blue', 'label' => 'Présentation'],
                    'programme' => ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'purple', 'label' => 'Programme'],
                    'modalite' => ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'amber', 'label' => 'Modalités'],
                    'equipe' => ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'indigo', 'label' => 'Équipe']
                ];
            @endphp

            @foreach($ckeditorFields as $field => $config)
                <div class="bg-gradient-to-br from-{{ $config['color'] }}-50 to-{{ $config['color'] }}-100 rounded-xl p-6 border-2 border-{{ $config['color'] }}-100">
                    <div class="flex items-center mb-4">
                        <svg class="w-6 h-6 text-[#b31c79] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $config['icon'] }}"/>
                        </svg>
                        <h3 class="text-lg font-bold text-gray-800">{{ $config['label'] }}</h3>
                    </div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Contenu (éditeur riche)</label>
                    <div class="bg-white rounded-lg border-2 border-gray-200 overflow-hidden">
                        <textarea id="{{ $field }}" name="{{ $field }}" class="ckeditor w-full">{{ $portail->$field ?? '' }}</textarea>
                    </div>
                </div>
            @endforeach

            {{-- BOUTONS --}}
            <div class="pt-6 pb-4 px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button type="button"
                            onclick="if(confirm('Êtes-vous sûr de vouloir vider tous les champs ?')) { document.querySelectorAll('textarea, input[type=text], input[type=file]').forEach(e => e.value=''); Object.keys(CKEDITOR.instances).forEach(key => CKEDITOR.instances[key].setData('')); }"
                            class="w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-[1.01] flex items-center justify-center gap-3 text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Vider tous les champs
                    </button>

                    <button type="submit" class="w-full bg-gradient-to-r from-[#b31c79] to-[#9c1863] hover:from-[#9c1863] hover:to-[#7d1450] text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-[1.01] flex items-center justify-center gap-3 text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer les Modifications
                    </button>
                </div>
            </div>

        </form>

    </div><!-- Fin carte principale -->

</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
<script>
    // Initialisation CKEditor avec configuration complète
    document.querySelectorAll('.ckeditor').forEach(textarea => {
        CKEDITOR.replace(textarea.id, {
            height: 300,
            extraPlugins: 'colorbutton,font,justify,image2,uploadimage,autogrow',
            removePlugins: 'resize,elementspath',
            autoGrow_minHeight: 300,
            autoGrow_maxHeight: 600,
            toolbar: [
                { name: 'document', items: [ 'Source', '-', 'Save', 'NewPage', 'Preview', 'Print' ] },
                { name: 'clipboard', items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
                { name: 'editing', items: [ 'Find', 'Replace', '-', 'SelectAll', '-', 'Scayt' ] },
                '/',
                { name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat' ] },
                { name: 'paragraph', items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
                { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
                { name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'SpecialChar', 'PageBreak' ] },
                '/',
                { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
                { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
                { name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] }
            ],
            filebrowserUploadUrl: "{{ url('/ckeditor/upload') }}?_token={{ csrf_token() }}",
            filebrowserUploadMethod: 'form',
            colorButton_colors: 'b31c79,9c1863,7d1450,FF6B6B,4ECDC4,45B7D1,96CEB4,FFEAA7,DFE6E9,2D3436',
            colorButton_enableAutomatic: true,
            colorButton_enableMore: true,
            font_names: 'Arial/Arial, Helvetica, sans-serif;' +
                'Times New Roman/Times New Roman, Times, serif;' +
                'Verdana;Georgia;Courier New;Comic Sans MS;Impact;Lucida Sans Unicode;Tahoma;Trebuchet MS;',
            fontSize_sizes: '8/8px;9/9px;10/10px;11/11px;12/12px;14/14px;16/16px;18/18px;20/20px;22/22px;24/24px;26/26px;28/28px;36/36px;48/48px;72/72px',
            contentsCss: [
                'https://cdn.ckeditor.com/4.22.1/full-all/contents.css',
                'data:text/css,' + encodeURIComponent(`
                    body {
                        font-family: Arial, sans-serif;
                        font-size: 14px;
                        line-height: 1.6;
                        padding: 15px;
                    }
                    h1, h2, h3, h4, h5, h6 {
                        color: #b31c79;
                    }
                    a {
                        color: #b31c79;
                    }
                `)
            ]
        });
    });

    // Gestion de l'affichage des inputs médias
    function toggleMediaInputs() {
        const type = document.getElementById("mediaType").value;
        document.getElementById("imageInput").classList.add("hidden");
        document.getElementById("videoInput").classList.add("hidden");

        if (type === "image") document.getElementById("imageInput").classList.remove("hidden");
        else if (type === "video") document.getElementById("videoInput").classList.remove("hidden");
    }

    document.getElementById("mediaType").addEventListener("change", toggleMediaInputs);
    // Initialiser l'affichage au chargement
    toggleMediaInputs();
</script>

@endsection
