@extends('dashboard.layouts.dashboard')
@section('title', 'Gestion des Promotions')

@section('content')
<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
            <div>
                <h1 class="text-2xl font-bold text-white mb-1">Gestion des Promotions</h1>
                <p class="text-white/80 text-sm">Gérer les promotions et leur statut d'ouverture</p>
            </div>
            <button id="openModal" class="bg-white hover:bg-gray-100 text-[#b31c79] px-4 py-2.5 rounded-lg flex items-center space-x-2 transition-all hover:scale-[1.02] shadow-md font-semibold text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Ajouter une Promotion</span>
            </button>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-3 rounded-lg shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-md overflow-hidden border-t-4 border-[#b31c79]">

        {{-- Vue Desktop (md et plus) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">#</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">École</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nom</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Type</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">N° Promo</th>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Statut</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($promotions as $index => $promo)
                    <tr class="hover:bg-gray-50 transition" data-id="{{ $promo->id }}">
                        <td class="px-3 py-2.5 text-gray-600">{{ $index + 1 }}</td>
                        <td class="px-3 py-2.5 font-semibold text-gray-800">{{ $promo->ecole->nom }}</td>
                        <td class="px-3 py-2.5 text-gray-700">{{ $promo->nom }}</td>
                        <td class="px-3 py-2.5">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $promo->type_rentree === 'normale' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-[#b31c79]' }}">
                                {{ ucfirst($promo->type_rentree) }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-gray-600">{{ $promo->num_promo }}</td>
                        <td class="px-3 py-2.5">
                            <div class="flex flex-col items-center gap-1">
                                <label class="inline-flex relative items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only toggle-promo" data-id="{{ $promo->id }}" {{ $promo->is_open ? 'checked' : '' }}>
                                    <div class="toggle-bg w-12 h-6 rounded-full relative transition-all duration-300 {{ $promo->is_open ? 'bg-green-500' : 'bg-red-500' }}">
                                        <span class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform duration-300 shadow-md {{ $promo->is_open ? 'translate-x-6' : '' }}"></span>
                                    </div>
                                </label>
                                <div class="toggle-message text-xs font-medium"></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="text-lg font-bold text-gray-600 mb-1">Aucune promotion disponible</p>
                            <p class="text-sm text-gray-500">Cliquez sur "Ajouter une Promotion" pour commencer</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Vue Mobile (moins de md) --}}
        <div class="md:hidden divide-y divide-gray-200">
            @forelse($promotions as $index => $promo)
            <div class="p-3 hover:bg-gray-50 transition-colors" data-id="{{ $promo->id }}">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-gray-800 mb-1">{{ $promo->nom }}</div>
                        <div class="text-xs text-gray-600 mb-1">{{ $promo->ecole->nom }}</div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $promo->type_rentree === 'normale' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ ucfirst($promo->type_rentree) }}
                            </span>
                            <span class="text-xs text-gray-500">N° {{ $promo->num_promo }}</span>
                        </div>
                    </div>
                    <label class="inline-flex relative items-center cursor-pointer ml-2">
                        <input type="checkbox" class="sr-only toggle-promo" data-id="{{ $promo->id }}" {{ $promo->is_open ? 'checked' : '' }}>
                        <div class="toggle-bg w-10 h-5 rounded-full relative transition-all duration-300 {{ $promo->is_open ? 'bg-green-500' : 'bg-red-500' }}">
                            <span class="absolute left-1 top-1 w-3 h-3 bg-white rounded-full transition-transform duration-300 shadow-sm {{ $promo->is_open ? 'translate-x-5' : '' }}"></span>
                        </div>
                    </label>
                </div>
                <div class="toggle-message text-xs font-medium text-center"></div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                <svg class="w-10 h-10 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <p class="text-sm">Aucune promotion disponible</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- MODAL --}}
<div id="modalPromo" class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl max-h-[90vh] overflow-hidden flex flex-col">

        {{-- HEADER MODAL --}}
        <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-5 py-3 flex justify-between items-center">
            <h2 class="text-lg font-bold text-white">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvelle Promotion
            </h2>
            <button id="closeModal" class="text-white hover:text-gray-200 text-2xl font-bold transition">&times;</button>
        </div>

        {{-- CORPS MODAL --}}
        <div class="flex-1 overflow-y-auto p-5">
            <form method="POST" action="{{ route('dashboard.promotions.store') }}" id="promoForm">
                @csrf

                <div class="space-y-3">
                    {{-- École --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            École *
                        </label>
                        <select name="ecole_id" id="ecoleSelect" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" required>
                        <option value="">-- Sélectionner une école --</option>
                        @foreach($ecoles as $ecole)
                            <option value="{{ $ecole->id }}">{{ $ecole->nom }}</option>
                        @endforeach
                    </select>
                </div>

                    {{-- Nom --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                            Nom de la promotion *
                        </label>
                        <input type="text" name="nom" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" placeholder="Ex: Promotion 2024-2025" required>
                    </div>

                    {{-- Dates --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Date début *
                            </label>
                            <input type="date" name="annee_debut" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Date fin *
                            </label>
                            <input type="date" name="annee_fin" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" required>
                        </div>
                    </div>

                    {{-- Type de rentrée --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Type de rentrée *
                        </label>
                        <select name="type_rentree" class="w-full border-2 border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:border-[#b31c79]" required>
                        <option value="normale">Normale</option>
                        <option value="decalee">Décalée</option>
                    </select>
                </div>

                    {{-- Filières --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            Filières concernées
                        </label>
                        <div id="filieresContainer" class="bg-gray-50 border-2 border-gray-300 rounded-lg p-3 min-h-[70px]">
                            <small class="text-gray-500 text-xs">Sélectionnez d'abord une école pour voir ses filières actives.</small>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- FOOTER --}}
        <div class="px-5 py-3 bg-gray-50 border-t flex justify-end gap-2">
            <button type="button" id="cancelBtn" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition flex items-center gap-1 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>Annuler</span>
            </button>
            <button type="submit" form="promoForm" class="px-4 py-2 bg-[#b31c79] hover:bg-[#9c1863] text-white rounded-lg font-semibold transition flex items-center gap-1 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Créer la promotion</span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalPromo');
    const openModalBtn = document.getElementById('openModal');
    const closeModalBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const ecoleSelect = document.getElementById('ecoleSelect');
    const filieresContainer = document.getElementById('filieresContainer');

    // Données des écoles et filières depuis le serveur
    const ecoles = @json($ecoles);

    // Ouvrir/fermer modal
    openModalBtn?.addEventListener('click', () => modal.classList.remove('hidden'));
    closeModalBtn?.addEventListener('click', () => modal.classList.add('hidden'));
    cancelBtn?.addEventListener('click', () => modal.classList.add('hidden'));
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.add('hidden');
    });

    // Gestion de la sélection d'école
    ecoleSelect?.addEventListener('change', function() {
        const ecoleId = this.value;

        if (!ecoleId) {
            filieresContainer.innerHTML = '<small class="text-gray-500 text-xs">Sélectionnez d\'abord une école pour voir ses filières actives.</small>';
            return;
        }

        // Trouver l'école sélectionnée
        const ecole = ecoles.find(e => e.id == ecoleId);

        if (!ecole || !ecole.filieres || ecole.filieres.length === 0) {
            filieresContainer.innerHTML = '<small class="text-gray-500 text-xs">Aucune filière active pour cette école.</small>';
            return;
        }

        // Filtrer uniquement les filières actives
        const filieresActives = ecole.filieres.filter(f => f.actif === 1);

        if (filieresActives.length === 0) {
            filieresContainer.innerHTML = '<small class="text-gray-500 text-xs">Aucune filière active pour cette école.</small>';
            return;
        }

        // Construire les checkboxes
        let html = `
            <div class="space-y-2">
                <div class="flex items-center justify-between pb-2 border-b border-gray-300">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" id="selectAll" class="w-4 h-4 text-[#b31c79] border-2 border-gray-300 rounded focus:outline-none focus:border-[#b31c79] focus:ring-0">
                        <span class="ml-2 text-sm font-semibold text-gray-700">Tout sélectionner</span>
                    </label>
                    <span class="text-xs text-gray-500" id="selectedCount">0 / ${filieresActives.length}</span>
                </div>
                <div class="space-y-2 max-h-40 overflow-y-auto pr-1">
        `;

        filieresActives.forEach(filiere => {
            html += `
                <label class="flex items-start p-1.5 hover:bg-gray-100 rounded-lg cursor-pointer transition-colors">
                    <input type="checkbox" name="filieres[]" value="${filiere.id}" class="filiere-checkbox w-4 h-4 mt-0.5 text-[#b31c79] border-2 border-gray-300 rounded focus:outline-none focus:border-[#b31c79] focus:ring-0">
                    <div class="ml-2 flex-1">
                        <span class="text-sm font-medium text-gray-800">${filiere.nom}</span>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-gray-500">${filiere.niveau}</span>
                            <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">${filiere.abreviation}</span>
                        </div>
                    </div>
                </label>
            `;
        });

        html += `
                </div>
            </div>
        `;

        filieresContainer.innerHTML = html;

        // Gérer le "Tout sélectionner"
        const selectAllCheckbox = document.getElementById('selectAll');
        const filiereCheckboxes = document.querySelectorAll('.filiere-checkbox');
        const selectedCountSpan = document.getElementById('selectedCount');

        function updateCount() {
            const checked = document.querySelectorAll('.filiere-checkbox:checked').length;
            selectedCountSpan.textContent = `${checked} / ${filiereCheckboxes.length}`;
            selectAllCheckbox.checked = checked === filiereCheckboxes.length;
            selectAllCheckbox.indeterminate = checked > 0 && checked < filiereCheckboxes.length;
        }

        selectAllCheckbox?.addEventListener('change', function() {
            filiereCheckboxes.forEach(cb => cb.checked = this.checked);
            updateCount();
        });

        filiereCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateCount);
        });
    });

    // Toggle promotions - Version simplifiée et efficace
    const toggles = document.querySelectorAll('.toggle-promo');

    toggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const promoId = this.dataset.id;

            const isChecked = this.checked;
            const row = this.closest('tr, div[data-id]');
            const bg = this.nextElementSibling;
            const span = bg.querySelector('span');
            const messageDiv = row.querySelector('.toggle-message');

            // Désactiver temporairement
            this.disabled = true;
            messageDiv.textContent = '⏳ Traitement...';
            messageDiv.className = 'toggle-message text-xs font-medium text-gray-600';

            // Créer FormData pour la requête
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');

            // Requête AJAX avec FormData
            fetch(`/admin/add_promo/toggle/${promoId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(res => {
                console.log('Response status:', res.status);
                if (!res.ok) {
                    return res.text().then(text => {
                        console.error('Response error:', text);
                        throw new Error(`HTTP ${res.status}: ${text}`);
                    });
                }
                return res.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Mise à jour visuelle
                    if (data.is_open) {
                        bg.classList.remove('bg-red-500');
                        bg.classList.add('bg-green-500');
                        span.classList.add('translate-x-5');
                        messageDiv.textContent = '✓ Ouverte';
                        messageDiv.className = 'toggle-message text-xs font-medium text-green-600';
                    } else {
                        bg.classList.remove('bg-green-500');
                        bg.classList.add('bg-red-500');
                        span.classList.remove('translate-x-5');
                        messageDiv.textContent = '✖ Fermée';
                        messageDiv.className = 'toggle-message text-xs font-medium text-red-600';
                    }

                    // Recharger après 1.5s pour refléter les changements sur les autres promotions
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error('Échec de la mise à jour');
                }
            })
            .catch(error => {
                console.error('Erreur toggle:', error);
                // Restaurer l'état précédent
                this.checked = !isChecked;
                messageDiv.textContent = '⚠ Erreur: ' + error.message;
                messageDiv.className = 'toggle-message text-xs font-medium text-orange-600';

                // Effacer le message après 5s
                setTimeout(() => {
                    messageDiv.textContent = '';
                }, 5000);
            })
            .finally(() => {
                this.disabled = false;
            });
        });
    });
});
</script>

@endsection
