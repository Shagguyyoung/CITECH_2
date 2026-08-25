@extends('dashboard.layouts.dashboard')

@section('title', 'Gestion des Rôles')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Gestion des Rôles</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roleModal" onclick="resetForm()">
                    <i class="fas fa-plus"></i> Ajouter un Rôle
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="rolesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Guard</th>
                            <th>Permissions</th>
                            <th>Utilisateurs</th>
                            <th>Date de création</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>
                                <strong>{{ $role->name }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $role->guard_name }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $role->permissions->count() }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $role->users->count() }}</span>
                            </td>
                            <td>{{ $role->created_at->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#roleModal"
                                        onclick="editRole({{ $role->id }}, '{{ $role->name }}', '{{ $role->guard_name }}')">
                                    <i class="fas fa-edit"></i> Modifier
                                </button>
                                <button type="button" class="btn btn-sm btn-danger"
                                        onclick="confirmDelete({{ $role->id }}, '{{ $role->name }}')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Aucun rôle trouvé</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($roles->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $roles->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal pour Ajouter/Modifier un Rôle -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="roleForm" method="POST" action="{{ route('roles.store') }}">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="role_id" id="roleId">

                <div class="modal-header">
                    <h5 class="modal-title" id="roleModalLabel">Ajouter un Rôle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="roleName" class="form-label">Nom du Rôle <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="roleName"
                               name="name"
                               required
                               placeholder="Ex: Administrateur">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="guardName" class="form-label">Guard Name <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('guard_name') is-invalid @enderror"
                               id="guardName"
                               name="guard_name"
                               value="web"
                               required
                               placeholder="Ex: web">
                        @error('guard_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="permissions" class="form-label">Permissions (Optionnel)</label>
                        <select class="form-select" id="permissions" name="permissions[]" multiple size="5">
                            @foreach($permissions ?? [] as $permission)
                                <option value="{{ $permission->id }}">{{ $permission->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Maintenez Ctrl (Cmd sur Mac) pour sélectionner plusieurs permissions</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Formulaire de suppression caché -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
<script>
function resetForm() {
    document.getElementById('roleForm').reset();
    document.getElementById('roleModalLabel').textContent = 'Ajouter un Rôle';
    document.getElementById('roleForm').action = "{{ route('roles.store') }}";
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('roleId').value = '';
    document.getElementById('guardName').value = 'web';
}

function editRole(id, name, guardName) {
    document.getElementById('roleModalLabel').textContent = 'Modifier le Rôle';
    document.getElementById('roleForm').action = `/roles/${id}`;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('roleId').value = id;
    document.getElementById('roleName').value = name;
    document.getElementById('guardName').value = guardName;
}

function confirmDelete(id, name) {
    if (confirm(`Êtes-vous sûr de vouloir supprimer le rôle "${name}" ?\n\nCette action est irréversible.`)) {
        const form = document.getElementById('deleteForm');
        form.action = `/admin/roles/${id}`;
        form.submit();
    }
}
</script>

<style>
.table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.card {
    border: none;
    border-radius: 0.5rem;
}

.modal-content {
    border-radius: 0.5rem;
}

.badge {
    padding: 0.35em 0.65em;
    font-weight: 500;
}
</style>
@endsection

