@extends('dashboard.layouts.dashboard')

@section('title', 'Détails de la classe')

@section('content')

<div class="p-6 space-y-6 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-2xl shadow-2xl p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Informations Pédagogiques</h1>
                <p class="text-white/90">Configuration pour la classe <span class="font-bold">{{ $classe->nom }}</span></p>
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

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">

        {{-- Formulaire de création ou mise à jour --}}
        @if($infoPedagogique && $infoPedagogique->id)
            <form action="{{ route('info_pedagogique.update', $infoPedagogique->id) }}" method="POST" class="p-6 space-y-8">
                @csrf
                @method('PUT')
        @else
            <form action="{{ route('info_pedagogique.store') }}" method="POST" class="p-6 space-y-8">
                @csrf
                <input type="hidden" name="classe_id" value="{{ $classe->id }}">
        @endif

            {{-- SECTION DATES IMPORTANTES --}}
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border-2 border-blue-100">
                <div class="flex items-center mb-6">
                    <svg class="w-6 h-6 text-[#b31c79] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="text-lg font-bold text-gray-800">Calendrier Important</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Limite Candidature --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Limite Candidature
                        </label>
                        <input type="date" name="limite_candidature" value="{{ $infoPedagogique->limite_candidature ?? '' }}"
                               class="block w-full border-2 border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-[#b31c79] focus:border-transparent transition py-3 px-4">
                    </div>

                    {{-- Limite Admission --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Limite Admission
                        </label>
                        <input type="date" name="limite_admission" value="{{ $infoPedagogique->limite_admission ?? '' }}"
                               class="block w-full border-2 border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-[#b31c79] focus:border-transparent transition py-3 px-4">
                    </div>

                    {{-- Rentrée Pédagogique --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Rentrée Pédagogique
                        </label>
                        <input type="date" name="rentree_pedagogique" value="{{ $infoPedagogique->rentree_pedagogique ?? '' }}"
                               class="block w-full border-2 border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-[#b31c79] focus:border-transparent transition py-3 px-4">
                    </div>
                </div>
            </div>

            {{-- SECTION EXTRANET --}}
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border-2 border-purple-100">
                <div class="flex items-center mb-4">
                    <svg class="w-6 h-6 text-[#b31c79] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-lg font-bold text-gray-800">Informations Extranet</h3>
                </div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Contenu extranet (éditeur riche)</label>
                <div class="bg-white rounded-lg border-2 border-gray-200 overflow-hidden">
                    <textarea id="extranet" name="extranet" class="ckeditor w-full">{{ $infoPedagogique->extranet ?? '' }}</textarea>
                </div>
            </div>

            {{-- BOUTON ENREGISTRER --}}
            <div class="pt-6 pb-4 px-4">
                <button type="submit" class="w-full bg-gradient-to-r from-[#b31c79] to-[#9c1863] hover:from-[#9c1863] hover:to-[#7d1450] text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-[1.01] flex items-center justify-center gap-3 text-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer les Modifications
                </button>
            </div>

        </form>

    </div><!-- Fin carte principale -->

</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
<script>
    CKEDITOR.replace('extranet', {
        height: 300,
        extraPlugins: 'colorbutton,font,justify,image2,uploadimage,autogrow',
        removePlugins: 'resize',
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
        // Couleurs personnalisées avec le thème violet
        colorButton_colors: 'b31c79,9c1863,7d1450,FF6B6B,4ECDC4,45B7D1,96CEB4,FFEAA7,DFE6E9,2D3436',
        colorButton_enableAutomatic: true,
        colorButton_enableMore: true,
        // Configuration des polices
        font_names: 'Arial/Arial, Helvetica, sans-serif;' +
            'Times New Roman/Times New Roman, Times, serif;' +
            'Verdana;' +
            'Georgia;' +
            'Courier New;' +
            'Comic Sans MS;' +
            'Impact;' +
            'Lucida Sans Unicode;' +
            'Tahoma;' +
            'Trebuchet MS;',
        fontSize_sizes: '8/8px;9/9px;10/10px;11/11px;12/12px;14/14px;16/16px;18/18px;20/20px;22/22px;24/24px;26/26px;28/28px;36/36px;48/48px;72/72px',
        // Style du contenu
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
</script>

@endsection
