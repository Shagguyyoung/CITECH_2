@extends('dashboard.layouts.dashboard')

@section('title', 'Personnalités')

@section('content')

<div class="p-2 space-y-3 bg-gray-50 min-h-screen" x-data="personnaliteManager()">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-3">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-base font-bold text-white flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Gestion des Personnalités
                </h1>
                <p class="text-white/70 text-xs">Gérer les personnalités liées aux formations</p>
            </div>
            <button
                @click="openCreateModal()"
                class="bg-white hover:bg-gray-100 text-[#b31c79] px-3 py-1.5 rounded-lg flex items-center space-x-1 transition-all hover:scale-[1.02] shadow text-xs font-medium mt-2 md:mt-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajouter</span>
            </button>
        </div>
    </div>

    {{-- MESSAGES DE SUCCÈS/ERREUR --}}
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-2 rounded shadow-sm">
        <div class="flex items-center">
            <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-xs font-semibold text-green-800">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-2 rounded shadow-sm">
        <div class="flex items-center">
            <svg class="w-4 h-4 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-xs font-semibold text-red-800">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-lg shadow-sm overflow-hidden border-t-2 border-[#b31c79]">

    {{-- TABLEAU DES PERSONNALITÉS --}}
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-gray-200 text-xs">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-2 py-2 text-left text-[10px] font-bold text-gray-700 uppercase">Photo</th>
                    <th class="px-2 py-2 text-left text-[10px] font-bold text-gray-700 uppercase">Nom</th>
                    <th class="px-2 py-2 text-left text-[10px] font-bold text-gray-700 uppercase">Métier</th>
                    <th class="px-2 py-2 text-left text-[10px] font-bold text-gray-700 uppercase">Niveau</th>
                    <th class="px-2 py-2 text-left text-[10px] font-bold text-gray-700 uppercase">Filières</th>
                    <th class="px-2 py-2 text-left text-[10px] font-bold text-gray-700 uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($personnalites as $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-2 py-1.5">
                        @if($p->photo && file_exists(public_path($p->photo)))
                            <img src="{{ asset($p->photo) }}" class="w-8 h-8 rounded-full object-cover shadow-sm border border-[#b31c79]" alt="{{ $p->nom }}">
                        @else
                            <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center border border-[#b31c79]">
                                <svg class="w-4 h-4 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        @endif
                    </td>
                    <td class="px-2 py-1.5 font-semibold text-gray-800">{{ $p->nom }}</td>
                    <td class="px-2 py-1.5 text-gray-700">{{ $p->metier }}</td>
                    <td class="px-2 py-1.5 text-gray-700">{{ $p->niveau }}</td>
                    <td class="px-2 py-1.5">
                        <div class="flex flex-wrap gap-0.5">
                            @forelse ($p->filieres->take(2) as $f)
                                <span class="bg-purple-100 text-[#b31c79] px-1.5 py-0.5 text-[9px] rounded-full font-semibold">{{ $f->abreviation }}</span>
                            @empty
                                <span class="text-gray-400 text-[9px] italic">-</span>
                            @endforelse
                            @if($p->filieres->count() > 2)
                                <span class="bg-gray-100 text-gray-600 px-1.5 py-0.5 text-[9px] rounded-full">+{{ $p->filieres->count()-2 }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-2 py-1.5">
                        <div class="flex gap-1">
                            <button
                                @click="openEditModal({{ json_encode([
                                    'id' => $p->id,
                                    'nom' => $p->nom,
                                    'metier' => $p->metier,
                                    'niveau' => $p->niveau,
                                    'description' => $p->description,
                                    'photo' => $p->photo,
                                    'filieres' => $p->filieres->pluck('id')->toArray(),
                                    'ecoles' => $p->ecoles->pluck('id')->toArray()
                                ]) }})"
                                class="relative group p-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 px-1.5 py-0.5 bg-gray-900 text-white text-[9px] rounded opacity-0 group-hover:opacity-100 whitespace-nowrap pointer-events-none">Modifier</span>
                            </button>

                            <form action="{{ route('personnalite.delete', $p->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette personnalité ?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="relative group p-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 px-1.5 py-0.5 bg-gray-900 text-white text-[9px] rounded opacity-0 group-hover:opacity-100 whitespace-nowrap pointer-events-none">Supprimer</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-3 py-6 text-center">
                        <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-sm font-bold text-gray-600 mb-1">Aucune personnalité</p>
                        <p class="text-[10px] text-gray-500">Cliquez sur "Ajouter" pour commencer</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    </div><!-- Fin carte principale -->

    {{-- MODAL AJOUTER/MODIFIER --}}
    <div
        x-show="openModal"
        x-transition.opacity
        @click.self="closeModal()"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-3"
        style="display: none;">

        <div @click.stop class="bg-white rounded-lg shadow-xl w-full max-w-lg max-h-[90vh] overflow-hidden flex flex-col">

            {{-- HEADER MODAL --}}
            <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-3 py-2 flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-bold text-white">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span x-text="isEditMode ? 'Modifier' : 'Ajouter'"></span>
                    </h2>
                </div>
                <button @click="closeModal()" class="text-white hover:text-gray-200 text-lg font-bold">
                    &times;
                </button>
            </div>

            {{-- CORPS MODAL --}}
            <div class="flex-1 overflow-y-auto p-3">
                <form :action="formAction" method="POST" enctype="multipart/form-data" id="personnaliteForm">
                    @csrf
                    <input type="hidden" name="_method" x-model="formMethod">

                    <div class="space-y-2">
                        {{-- Photo actuelle (en mode édition) --}}
                        <div x-show="isEditMode && currentPhoto" class="text-center">
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">Photo actuelle</label>
                            <img :src="currentPhotoUrl" class="w-12 h-12 rounded-full object-cover shadow-sm border border-[#b31c79] mx-auto" alt="Photo actuelle">
                        </div>

                        {{-- Nom --}}
                        <div>
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">
                                <svg class="w-3 h-3 inline mr-0.5 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Nom *
                            </label>
                            <input type="text" name="nom" x-model="formData.nom" required
                                   class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:outline-none focus:border-[#b31c79]">
                        </div>

                        {{-- Métier --}}
                        <div>
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">
                                <svg class="w-3 h-3 inline mr-0.5 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Métier *
                            </label>
                            <input type="text" name="metier" x-model="formData.metier" required
                                   class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:outline-none focus:border-[#b31c79]">
                        </div>

                        {{-- Niveau --}}
                        <div>
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">
                                <svg class="w-3 h-3 inline mr-0.5 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                </svg>
                                Niveau
                            </label>
                            <input type="text" name="niveau" x-model="formData.niveau"
                                   class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:outline-none focus:border-[#b31c79]">
                        </div>

                        {{-- Description --}}
                        <div>
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">Description</label>
                            <textarea name="description" x-model="formData.description" rows="2"
                                      class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:outline-none focus:border-[#b31c79]"></textarea>
                        </div>

                        {{-- Photo --}}
                        <div>
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">
                                <svg class="w-3 h-3 inline mr-0.5 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span x-text="isEditMode ? 'Changer la photo' : 'Photo'"></span>
                            </label>
                            <input type="file" name="photo" accept="image/*"
                                   class="w-full border border-gray-300 rounded px-2 py-1 text-xs focus:outline-none focus:border-[#b31c79]">
                        </div>

                        {{-- Filières --}}
                        <div>
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">Filières</label>
                            <div class="grid grid-cols-2 gap-1 bg-gray-50 p-2 rounded border border-gray-200 max-h-32 overflow-y-auto">
                                @foreach ($filieres as $f)
                                    <label class="flex items-center gap-1 text-[10px] cursor-pointer hover:text-[#b31c79]">
                                        <input type="checkbox" name="filieres[]" value="{{ $f->id }}"
                                               :checked="formData.filieres.includes({{ $f->id }})"
                                               class="rounded text-[#b31c79] border border-gray-300 w-3 h-3">
                                        <span class="truncate">{{ $f->nom }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Écoles --}}
                        <div>
                            <label class="block mb-1 text-[10px] font-semibold text-gray-700">Écoles</label>
                            <div class="grid grid-cols-2 gap-1 bg-gray-50 p-2 rounded border border-gray-200 max-h-32 overflow-y-auto">
                                @foreach ($ecoles as $e)
                                    <label class="flex items-center gap-1 text-[10px] cursor-pointer hover:text-[#b31c79]">
                                        <input type="checkbox" name="ecoles[]" value="{{ $e->id }}"
                                               :checked="formData.ecoles.includes({{ $e->id }})"
                                               class="rounded text-[#b31c79] border border-gray-300 w-3 h-3">
                                        <span class="truncate">{{ $e->abreviation }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- FOOTER --}}
            <div class="px-3 py-2 bg-gray-50 border-t flex justify-end gap-1">
                <button @click="closeModal()" type="button"
                        class="px-2 py-1 bg-gray-500 hover:bg-gray-600 text-white rounded text-[10px] font-medium flex items-center gap-0.5">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>Annuler</span>
                </button>
                <button type="submit" form="personnaliteForm"
                        class="px-2 py-1 bg-[#b31c79] hover:bg-[#9c1863] text-white rounded text-[10px] font-medium flex items-center gap-0.5">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span x-text="isEditMode ? 'Mettre à jour' : 'Enregistrer'"></span>
                </button>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
function personnaliteManager() {
    return {
        openModal: false,
        isEditMode: false,
        currentId: null,
        currentPhoto: null,
        formMethod: 'POST',
        formAction: '{{ route("personnalite.store") }}',
        formData: {
            nom: '',
            metier: '',
            niveau: '',
            description: '',
            filieres: [],
            ecoles: []
        },

        get currentPhotoUrl() {
            if (this.currentPhoto) {
                return '{{ asset("") }}' + this.currentPhoto;
            }
            return '';
        },

        openCreateModal() {
            this.isEditMode = false;
            this.currentId = null;
            this.currentPhoto = null;
            this.formMethod = 'POST';
            this.formAction = '{{ route("personnalite.store") }}';
            this.resetFormData();
            this.openModal = true;
        },

        openEditModal(personnalite) {
            this.isEditMode = true;
            this.currentId = personnalite.id;
            this.currentPhoto = personnalite.photo;
            this.formMethod = 'PUT';
            this.formAction = `/admin/personnalite/update/${personnalite.id}`;

            this.formData = {
                nom: personnalite.nom || '',
                metier: personnalite.metier || '',
                niveau: personnalite.niveau || '',
                description: personnalite.description || '',
                filieres: personnalite.filieres || [],
                ecoles: personnalite.ecoles || []
            };

            this.openModal = true;
        },

        closeModal() {
            this.openModal = false;
            this.resetFormData();
            const fileInput = document.querySelector('input[type="file"]');
            if (fileInput) fileInput.value = '';
        },

        resetFormData() {
            this.formData = {
                nom: '',
                metier: '',
                niveau: '',
                description: '',
                filieres: [],
                ecoles: []
            };
            this.currentPhoto = null;
            this.currentId = null;
        }
    }
}
</script>
@endpush

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.2s ease-out;
    }
</style>
@endpush

@endsection
