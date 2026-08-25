@extends('dashboard.layouts.dashboard')

@section('title', 'Gestion des Rôles')

@section('content')
<div class="p-3 space-y-3 bg-gray-50 min-h-screen">

    <!-- En-tête compact -->
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-2 md:space-y-0">
            <div>
                <h1 class="text-xl font-bold text-white">Gestion des Rôles</h1>
                <p class="text-white/80 text-xs">Administrez les rôles et leurs permissions</p>
            </div>
            <button type="button" onclick="openRoleModal()"
                    class="bg-white text-[#b31c79] px-3 py-1.5 rounded-lg flex items-center space-x-1 transition-all hover:scale-[1.02] shadow text-sm font-medium">
                <i class="fas fa-plus text-xs"></i>
                <span>Ajouter</span>
            </button>
        </div>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-3 py-2 rounded-lg shadow-sm flex items-center text-xs" role="alert">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-3 py-2 rounded-lg shadow-sm flex items-center text-xs" role="alert">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Carte principale -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden border-t-2 border-[#b31c79]">
        <!-- Barre de recherche -->
        <div class="px-3 py-2 border-b border-gray-200 bg-gray-50">
            <div class="relative">
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Rechercher un rôle..."
                    class="w-full pl-8 pr-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-[#b31c79] focus:ring-1 focus:ring-[#b31c79]"
                    onkeyup="searchRoles()"
                >
                <svg class="w-4 h-4 text-gray-400 absolute left-2 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>

        <!-- Tableau des rôles -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Libellé</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Guard</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Permissions</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Utilisateurs</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Création</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Mise à jour</th>

                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="roleTableBody">
                    @forelse($roles as $role)
                    <tr class="hover:bg-gray-50 transition text-sm">
                        <td class="px-3 py-2 whitespace-nowrap font-medium text-sm">{{ $role->name }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800">{{ $role->guard_name }}</span>
                        </td>
                        <td class="px-3 py-2">
                            <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-800">{{ $role->permissions->count() }}</span>
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="px-2 py-0.5 text-xs rounded-full bg-purple-100 text-purple-800">{{ $role->users->count() }}</span>
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-600">{{ $role->created_at->format('d/m/y') }}</td>
                        <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-600">{{ $role->updated_at->format('d/m/y') }}</td>

                        <td class="px-3 py-2 whitespace-nowrap">
                            <div class="flex space-x-1">
                                <button onclick="openEditModal({{ $role->id }})" class="p-1 text-[#b31c79] hover:bg-[#b31c79] hover:text-white rounded transition" title="Modifier">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button onclick="openDeleteModal({{ $role->id }}, '{{ $role->name }}')" class="p-1 text-red-500 hover:bg-red-500 hover:text-white rounded transition" title="Supprimer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-4 text-center text-gray-500 text-sm">
                            <p>Aucun rôle</p>
                            <button onclick="openRoleModal()" class="mt-2 bg-[#b31c79] text-white px-3 py-1 rounded-lg text-xs">Créer</button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($roles->hasPages())
        <div class="px-3 py-2 bg-gray-50 border-t border-gray-200 text-xs">
            {{ $roles->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Ajout/Modification Rôle -->
<div id="roleModal" class="fixed inset-0 bg-black bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-4 border-0 w-full max-w-2xl shadow-lg rounded-lg bg-white">
        <!-- En-tête -->
        <div class="flex justify-between items-center pb-2 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900 flex items-center" id="modalTitle">
                <svg class="w-5 h-5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Ajouter un rôle
            </h3>
            <button onclick="closeRoleModal()" class="text-gray-400 hover:text-gray-600 p-1 hover:bg-gray-100 rounded">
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

        <form id="roleForm" method="POST" action="{{ route('roles.store') }}">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">
            <input type="hidden" id="roleId" name="role_id">

            <div class="space-y-3 mt-3">
                <!-- Champs du rôle -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Libellé <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="roleName" required placeholder="Ex: Administrateur" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-[#b31c79]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Guard</label>
                        <select name="guard_name" id="guardName" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-[#b31c79]">
                            <option value="web">web</option>
                            <option value="api">api</option>
                            <option value="sanctum">sanctum</option>
                        </select>
                    </div>
                </div>

                <!-- Tableau des permissions -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-2">Permissions</label>
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        @php
                            $permissionsByCategory = collect($permissions ?? [])->groupBy(function($permission) {
                                $parts = explode('.', $permission->name);
                                return $parts[0] ?? 'general';
                            })->sortKeys();
                            $oldPermissions = old('permissions', []);
                        @endphp

                        <table class="w-full text-xs border-collapse">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Catégorie</th>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Permissions</th>
                                    <th class="px-3 py-2 text-center font-semibold text-gray-700 border-b border-gray-200 w-16">Tout</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permissionsByCategory as $category => $categoryPermissions)
                                <tr class="border-b border-gray-200 last:border-b-0">
                                    <!-- Catégorie -->
                                    <td class="px-3 py-2 align-top font-medium bg-gray-50" style="width: 120px;">
                                        {{ ucfirst($category) }}
                                        <span class="ml-1 text-[10px] bg-gray-200 px-1.5 py-0.5 rounded-full">{{ $categoryPermissions->count() }}</span>
                                    </td>

                                    <!-- Permissions en grille -->
                                    <td class="px-3 py-2">
                                        <div class="grid grid-cols-3 gap-1">
                                            @foreach($categoryPermissions as $permission)
                                                @php
                                                    $parts = explode('.', $permission->name, 2);
                                                    $action = isset($parts[1]) ? $parts[1] : $permission->name;
                                                    $actionFr = match($action) {
                                                        'view' => 'Voir',
                                                        'create' => 'Créer',
                                                        'edit', 'update' => 'Modifier',
                                                        'delete' => 'Supprimer',
                                                        'index' => 'Lister',
                                                        'show' => 'Afficher',
                                                        'store' => 'Enregistrer',
                                                        default => ucfirst(str_replace('_', ' ', $action))
                                                    };
                                                @endphp
                                                <label class="flex items-center space-x-1 cursor-pointer hover:bg-gray-50 p-1 rounded">
                                                    <input type="checkbox"
                                                           name="permissions[]"
                                                           value="{{ $permission->id }}"
                                                           class="permission-checkbox w-3.5 h-3.5 text-[#b31c79] rounded border-gray-400"
                                                           data-category="{{ $category }}"
                                                           {{ in_array($permission->id, $oldPermissions) ? 'checked' : '' }}>
                                                    <span class="text-gray-700 text-[11px]">{{ $actionFr }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </td>

                                    <!-- Checkbox tout sélectionner -->
                                    <td class="px-3 py-2 text-center align-middle">
                                        <input type="checkbox"
                                               class="category-checkbox w-3.5 h-3.5 text-[#b31c79] rounded border-gray-400"
                                               data-category="{{ $category }}"
                                               onchange="toggleAllPermissions('{{ $category }}', this.checked)">
                                    </td>
                                </tr>
                                @endforeach

                                @if(empty($permissions))
                                <tr>
                                    <td colspan="3" class="px-3 py-4 text-center text-gray-500 italic">Aucune permission disponible</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <p class="text-[10px] text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>Cochez les permissions à attribuer
                    </p>
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex justify-end space-x-2 mt-4 pt-2 border-t border-gray-200">
                <button type="button" onclick="closeRoleModal()" class="px-3 py-1.5 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">
                    Annuler
                </button>
                <button type="submit" class="px-3 py-1.5 text-xs bg-[#b31c79] hover:bg-[#9c1863] text-white rounded-lg transition shadow flex items-center">
                    <i class="fas fa-save mr-1 text-xs"></i>
                    <span id="submitButtonText">Enregistrer</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Suppression -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-4 border-0 w-full max-w-sm shadow-lg rounded-lg bg-white">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-3">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Confirmer la suppression</h3>
            <p class="text-sm text-gray-600 mb-3">
                Supprimer le rôle <strong class="text-gray-900" id="deleteRoleName"></strong> ?
            </p>
            <p class="text-xs text-red-600 mb-3">⚠️ Cette action est irréversible</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center space-x-2">
                    <button type="button" onclick="closeDeleteModal()" class="px-3 py-1.5 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">
                        Annuler
                    </button>
                    <button type="submit" class="px-3 py-1.5 text-xs bg-red-500 hover:bg-red-600 text-white rounded-lg transition flex items-center">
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
const BASE_URL = '{{ url("/admin/roles") }}';

// Sélectionner/désélectionner toutes les permissions d'une catégorie
function toggleAllPermissions(category, isChecked) {
    document.querySelectorAll(`.permission-checkbox[data-category="${category}"]`).forEach(cb => {
        cb.checked = isChecked;
    });
    updateCategoryCheckbox(category);
}

// Mettre à jour l'état de la checkbox de catégorie
function updateCategoryCheckbox(category) {
    const checkboxes = document.querySelectorAll(`.permission-checkbox[data-category="${category}"]`);
    const catCheckbox = document.querySelector(`.category-checkbox[data-category="${category}"]`);
    if (!checkboxes.length) return;

    const checked = Array.from(checkboxes).filter(cb => cb.checked).length;
    catCheckbox.checked = checked === checkboxes.length;
    catCheckbox.indeterminate = checked > 0 && checked < checkboxes.length;
}

// Ouvrir modal d'ajout
function openRoleModal() {
    resetForm();
    document.getElementById('modalTitle').innerHTML = '<svg class="w-5 h-5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>Ajouter un rôle';
    document.getElementById('roleForm').action = "{{ route('roles.store') }}";
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('roleModal').classList.remove('hidden');
}

// Ouvrir modal d'édition
function openEditModal(roleId) {
    fetch(`${BASE_URL}/${roleId}/edit`).then(r => r.json()).then(data => {
        if (data.success) {
            document.getElementById('modalTitle').innerHTML = '<svg class="w-5 h-5 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Modifier le rôle';
            document.getElementById('submitButtonText').textContent = 'Mettre à jour';
            document.getElementById('roleForm').action = `${BASE_URL}/${roleId}`;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('roleId').value = data.role.id;
            document.getElementById('roleName').value = data.role.name;
            document.getElementById('guardName').value = data.role.guard_name;

            const perms = data.permissions || [];
            document.querySelectorAll('.permission-checkbox').forEach(cb => {
                cb.checked = perms.includes(parseInt(cb.value));
            });
            document.querySelectorAll('.category-checkbox').forEach(cb => {
                updateCategoryCheckbox(cb.dataset.category);
            });
            document.getElementById('roleModal').classList.remove('hidden');
        }
    }).catch(() => alert('Erreur de chargement'));
}

function closeRoleModal() { document.getElementById('roleModal').classList.add('hidden'); }
function openDeleteModal(id, name) {
    document.getElementById('deleteRoleName').textContent = name;
    document.getElementById('deleteForm').action = `${BASE_URL}/${id}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}
function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); }

function resetForm() {
    document.getElementById('roleForm').reset();
    document.getElementById('guardName').value = 'web';
    document.getElementById('roleId').value = '';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('roleForm').action = "{{ route('roles.store') }}";
    document.getElementById('submitButtonText').textContent = 'Enregistrer';
    document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.category-checkbox').forEach(cb => {
        cb.checked = false;
        cb.indeterminate = false;
    });
}

function searchRoles() {
    const filter = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#roleTableBody tr').forEach(row => {
        const name = row.cells[1]?.textContent.toLowerCase() || '';
        row.style.display = name.includes(filter) ? '' : 'none';
    });
}

window.onclick = function(e) {
    if (e.target == document.getElementById('roleModal')) closeRoleModal();
    if (e.target == document.getElementById('deleteModal')) closeDeleteModal();
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.category-checkbox').forEach(cb => {
        updateCategoryCheckbox(cb.dataset.category);
    });

    @if ($errors->any() && old('_token'))
        @if(old('role_id'))
            openEditModal({{ old('role_id') }});
        @else
            openRoleModal();
        @endif
    @endif
});
</script>

<style>
.category-checkbox:indeterminate {
    background-color: #b31c79;
    border-color: #b31c79;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10h8'/%3e%3c/svg%3e");
}
.permission-checkbox:checked { background-color: #b31c79; border-color: #b31c79; }
</style>

@endsection
