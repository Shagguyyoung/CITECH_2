@extends('dashboard.layouts.dashboard')

@section('title', 'Utilisateurs')

@section('content')
<div class="p-2 space-y-4 bg-gray-50 min-h-screen">

    <!-- En-tête compact -->
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg px-6 py-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white">Gestion des Utilisateurs</h1>
                <p class="text-white/80 text-sm">Gérez les comptes utilisateurs et leurs rôles</p>
            </div>
        </div>
    </div>

    <!-- Messages de succès/erreur -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-2 rounded-lg shadow flex items-center text-sm" role="alert">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-2 rounded-lg shadow flex items-center text-sm" role="alert">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Barre de recherche alignée avec les boutons -->
    <div class="flex items-center space-x-3">
        <div class="flex-1 relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input
                type="text"
                id="searchInput"
                placeholder="Rechercher..."
                class="w-full pl-9 pr-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#b31c79] transition"
                onkeyup="searchUsers()"
            >
        </div>
        <div class="flex space-x-2">
            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg flex items-center space-x-1 transition-all text-sm shadow">
                <i class="fas fa-file-excel text-xs"></i><span class="font-medium">Excel</span>
            </button>
            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg flex items-center space-x-1 transition-all text-sm shadow">
                <i class="fas fa-file-pdf text-xs"></i><span class="font-medium">PDF</span>
            </button>
            <button onclick="openAddModal()" class="bg-[#b31c79] hover:bg-[#9c1863] text-white px-3 py-2 rounded-lg flex items-center space-x-1 transition-all text-sm shadow font-medium">
                <i class="fas fa-plus text-xs"></i><span>Ajouter</span>
            </button>
        </div>
    </div>

    <!-- Carte principale avec tableau -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Nom</th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Prénom</th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Rôles</th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Statut</th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="userTableBody">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-3 py-1.5 whitespace-nowrap">
                            <span class="text-gray-900 font-medium text-xs">{{ $user->nom }}</span>
                        </td>
                        <td class="px-3 py-1.5 whitespace-nowrap">
                            <span class="text-gray-900 font-medium text-xs">{{ $user->prenom }}</span>
                        </td>
                        <td class="px-3 py-1.5">
                            <div class="flex flex-wrap gap-0.5">
                                @forelse($user->roles as $role)
                                    <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-full bg-[#b31c79] text-white">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="text-[10px] text-gray-500 italic">Aucun rôle</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-3 py-1.5 whitespace-nowrap">
                            <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-full {{ $user->statut == 'actif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($user->statut) }}
                            </span>
                        </td>
                        <td class="px-3 py-1.5 whitespace-nowrap">
                            <div class="flex space-x-1">
                                <button onclick="openEditModal({{ $user->id }})" class="bg-[#b31c79] text-white p-1 rounded hover:bg-[#9c1863] transition-colors shadow-sm">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button onclick="openDeleteModal({{ $user->id }}, '{{ $user->nom }} {{ $user->prenom }}')" class="bg-red-500 text-white p-1 rounded hover:bg-red-600 transition-colors shadow-sm">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-3 py-4 text-center">
                            <svg class="w-8 h-8 mx-auto text-gray-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="text-gray-500 text-xs">Aucun utilisateur trouvé</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-3 py-2 bg-gray-50 border-t border-gray-200 text-xs">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Modal Ajout Utilisateur Compact -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-4 border-0 w-full max-w-2xl shadow-xl rounded-lg bg-white">
        <!-- En-tête compact -->
        <div class="flex justify-between items-center pb-2 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <svg class="w-4 h-4 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Ajouter un utilisateur
            </h3>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 transition p-1 hover:bg-gray-100 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        @if ($errors->any())
        <div class="mt-2 bg-red-50 border-l-4 border-red-500 text-red-700 px-3 py-2 rounded text-xs">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST" class="mt-3">
            @csrf
            <!-- Grille 2 colonnes -->
            <div class="grid grid-cols-2 gap-3">
                <!-- Nom -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Prénom -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Prénom</label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Email -->
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Téléphone -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone') }}" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Mot de passe -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" name="password" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <h1 class="col-span-2 text-xs text-gray-600 bg-gray-100 p-2 rounded">
                    Mot de passe actuel :
                    <span class="font-semibold">
                        {{ auth()->user()->password_confirm ?? 'NULL' }}
                    </span>
                    <br>

                    Nombre de changements :
                    <span class="font-semibold">
                        {{ auth()->user()->password_changed_count ?? 0 }}
                    </span>
                    <br>

                    Dernier changement :
                    <span class="font-semibold">
                        {{ auth()->user()->password_changed_at ?? 'NULL' }}
                    </span>
                </h1>

                <!-- Statut -->
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Statut</label>
                    <select name="statut" class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                        <option value="actif" {{ old('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="inactif" {{ old('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>

                <!-- Rôles -->
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Rôles</label>
                    <div class="border border-gray-300 rounded p-2 max-h-28 overflow-y-auto grid grid-cols-2 gap-1">
                        @forelse($roles as $role)
                            <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                       {{ is_array(old('roles')) && in_array($role->id, old('roles')) ? 'checked' : '' }}
                                       class="w-3 h-3 text-[#b31c79] border-gray-300 rounded focus:ring-[#b31c79]">
                                <span class="text-xs text-gray-700">{{ $role->name }}</span>
                            </label>
                        @empty
                            <p class="text-xs text-gray-500 italic col-span-2">Aucun rôle disponible</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex justify-end space-x-2 mt-4 pt-2 border-t border-gray-200">
                <button type="button" onclick="closeAddModal()"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-3 py-1.5 rounded transition">
                    Annuler
                </button>
                <button type="submit"
                        class="bg-[#b31c79] hover:bg-[#9c1863] text-white text-xs font-medium px-3 py-1.5 rounded transition shadow">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification Utilisateur Compact -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-4 border-0 w-full max-w-2xl shadow-xl rounded-lg bg-white">
        <div class="flex justify-between items-center pb-2 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <svg class="w-4 h-4 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier l'utilisateur
            </h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition p-1 hover:bg-gray-100 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="editForm" method="POST" class="mt-3">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <!-- Nom -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nom</label>
                    <input type="text" name="nom" id="edit_nom" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Prénom -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Prénom</label>
                    <input type="text" name="prenom" id="edit_prenom" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Email -->
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="edit_email" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Téléphone -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Téléphone</label>
                    <input type="text" name="telephone" id="edit_telephone" required
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Mot de passe -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        Nouveau mot de passe <span class="text-gray-400">(optionnel)</span>
                    </label>
                    <input type="hidden" id="edit_current_password" name="current_password">
                    <input type="password" name="password" id="edit_password" placeholder="Laisser vide pour conserver"
                           class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                </div>

                <!-- Statut -->
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Statut</label>
                    <select name="statut" id="edit_statut" class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]">
                        <option value="actif">Actif</option>
                        <option value="inactif">Inactif</option>
                    </select>
                </div>

                <!-- Rôles -->
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Rôles</label>
                    <div id="edit_roles_container" class="border border-gray-300 rounded p-2 max-h-28 overflow-y-auto grid grid-cols-2 gap-1">
                        @foreach($roles as $role)
                            <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                       class="edit-role-checkbox w-3 h-3 text-[#b31c79] border-gray-300 rounded focus:ring-[#b31c79]"
                                       data-role-id="{{ $role->id }}">
                                <span class="text-xs text-gray-700">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-2 mt-4 pt-2 border-t border-gray-200">
                <button type="button" onclick="closeEditModal()"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-3 py-1.5 rounded transition">
                    Annuler
                </button>
                <button type="submit"
                        class="bg-[#b31c79] hover:bg-[#9c1863] text-white text-xs font-medium px-3 py-1.5 rounded transition shadow">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Suppression Compact -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-4 border-0 w-full max-w-sm shadow-xl rounded-lg bg-white">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-10 w-10 rounded-full bg-red-100 mb-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Confirmer la suppression</h3>
            <div class="px-2">
                <p class="text-sm text-gray-600">
                    Supprimer <span class="font-semibold" id="deleteUserName"></span> ?
                </p>
                <p class="text-xs text-red-600 mt-1 font-medium">⚠️ Action irréversible</p>
            </div>
            <form id="deleteForm" method="POST" class="mt-3">
                @csrf
                @method('DELETE')
                <div class="flex justify-center space-x-2">
                    <button type="button" onclick="closeDeleteModal()"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-3 py-1.5 rounded transition">
                        Annuler
                    </button>
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white text-xs font-medium px-3 py-1.5 rounded transition shadow flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// URLs avec le préfixe Dashboard
const BASE_URL = '/admin/Utilisateur';

// Fonctions pour les modals
function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

function openEditModal(userId) {
    fetch(`${BASE_URL}/${userId}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_nom').value = data.nom || '';
            document.getElementById('edit_prenom').value = data.prenom || '';
            document.getElementById('edit_email').value = data.email || '';
            document.getElementById('edit_telephone').value = data.telephone || '';
            document.getElementById('edit_statut').value = data.statut || 'actif';
            document.getElementById('edit_current_password').value = data.hashed_password || '';

            // Cocher les rôles
            const userRoles = data.roles || [];
            document.querySelectorAll('.edit-role-checkbox').forEach(checkbox => {
                checkbox.checked = userRoles.includes(parseInt(checkbox.dataset.roleId));
            });

            document.getElementById('editForm').action = `${BASE_URL}/${userId}`;
            document.getElementById('edit_password').value = '';
            document.getElementById('editModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement');
        });
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function openDeleteModal(userId, userName) {
    document.getElementById('deleteUserName').textContent = userName;
    document.getElementById('deleteForm').action = `${BASE_URL}/${userId}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Fonction de recherche
function searchUsers() {
    const filter = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.getElementById('userTableBody').getElementsByTagName('tr');

    for (let row of rows) {
        let found = false;
        for (let cell of row.getElementsByTagName('td')) {
            if (cell.textContent.toLowerCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }
        row.style.display = found ? '' : 'none';
    }
}

// Fermer les modals en cliquant dehors
window.onclick = function(event) {
    if (event.target.classList.contains('fixed')) {
        closeAddModal();
        closeEditModal();
        closeDeleteModal();
    }
}

// Ouvrir modal d'ajout s'il y a des erreurs
@if ($errors->any() && old('_token'))
    document.addEventListener('DOMContentLoaded', openAddModal);
@endif
</script>

<style>
/* Style pour les tooltips personnalisés si besoin */
</style>

@endsection
