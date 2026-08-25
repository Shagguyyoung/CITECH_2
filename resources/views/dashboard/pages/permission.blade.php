@extends('dashboard.layouts.dashboard')

@section('title', 'Permissions du Rôle : ' . $role->name)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card card-outline card-info">
                <div class="card-header bg-gradient-info">
                    <h3 class="card-title text-white">
                        <i class="fas fa-shield-alt mr-2"></i>Permissions du Rôle : {{ $role->name }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('dashboard.roles.edit', $role) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Modifier
                        </a>
                        <a href="{{ route('dashboard.roles.index') }}" class="btn btn-light btn-sm ml-2">
                            <i class="fas fa-arrow-left mr-1"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Aperçu du rôle -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="font-weight-bold text-info">
                                        <i class="fas fa-tag mr-2"></i>Informations du Rôle
                                    </h6>
                                    <p class="mb-1"><strong>Nom :</strong> {{ $role->name }}</p>
                                    @if($role->description)
                                    <p class="mb-1"><strong>Description :</strong> {{ $role->description }}</p>
                                    @endif
                                    <p class="mb-0"><strong>Créé le :</strong> {{ $role->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="font-weight-bold text-success">
                                        <i class="fas fa-users mr-2"></i>Utilisateurs
                                    </h6>
                                    <h3 class="text-center text-success">{{ $role->users->count() }}</h3>
                                    <p class="text-center mb-0">utilisateur(s) possèdent ce rôle</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="font-weight-bold text-primary">
                                        <i class="fas fa-shield-alt mr-2"></i>Permissions
                                    </h6>
                                    <h3 class="text-center text-primary">{{ $role->permissions->count() }}</h3>
                                    <p class="text-center mb-0">permission(s) attribuée(s)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des permissions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">
                                        <i class="fas fa-list mr-2"></i>Détail des Permissions
                                    </h4>
                                </div>
                                <div class="card-body">
                                    @if($permissions->count() > 0)
                                        @foreach($permissions as $category => $categoryPermissions)
                                        <div class="mb-5">
                                            <h5 class="font-weight-bold text-dark mb-3">
                                                <i class="fas fa-folder text-info mr-2"></i>
                                                {{ ucfirst(str_replace('-', ' ', $category)) }}
                                                <span class="badge badge-info ml-2">{{ count($categoryPermissions) }}</span>
                                            </h5>

                                            <div class="row">
                                                @foreach($categoryPermissions as $permission)
                                                <div class="col-md-6 mb-3">
                                                    <div class="card card-outline card-success h-100">
                                                        <div class="card-body">
                                                            <div class="d-flex justify-content-between align-items-start">
                                                                <div>
                                                                    <h6 class="font-weight-bold text-success mb-1">
                                                                        <i class="fas fa-check-circle mr-2"></i>
                                                                        {{ $permission->name }}
                                                                    </h6>
                                                                    @if($permission->description)
                                                                    <p class="text-muted mb-0 small">
                                                                        {{ $permission->description }}
                                                                    </p>
                                                                    @endif
                                                                </div>
                                                                <span class="badge badge-success badge-pill">
                                                                    <i class="fas fa-check"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-5">
                                            <i class="fas fa-shield-slash fa-4x text-muted mb-3"></i>
                                            <h5 class="text-muted">Aucune permission attribuée</h5>
                                            <p class="text-muted">Ce rôle ne possède aucune permission spécifique</p>
                                            <a href="{{ route('dashboard.roles.edit', $role) }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-1"></i> Ajouter des permissions
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">
                                <i class="fas fa-info-circle mr-1"></i>
                                Dernière modification : {{ $role->updated_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('dashboard.roles.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                            </a>
                            <a href="{{ route('dashboard.roles.edit', $role) }}" class="btn btn-primary ml-2">
                                <i class="fas fa-edit mr-1"></i> Modifier les permissions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card-outline {
        border-top: 3px solid;
        transition: transform 0.2s;
    }

    .card-outline:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .badge-pill {
        padding: 0.5em 0.8em;
    }

    h5 .badge {
        font-size: 0.7em;
        vertical-align: middle;
    }
</style>
@endsection
