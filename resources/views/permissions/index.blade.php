@extends('layouts.admin')

@section('title', 'Gestion des Permissions')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Permissions</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\Permission::class)
            <a href="{{ route('permissions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouvelle Permission
            </a>
        @endcan
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($permissions->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucune permission trouvée. 
        <a href="{{ route('permissions.create') }}" class="alert-link">Créer la première</a>
    </div>
@else
    <div class="card">
        <div class="card-header bg-light">
            <strong><i class="bi bi-list-ul"></i> Total: {{ $permissions->count() }} permission(s)</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Début</th>
                            <th>Fin</th>
                            <th>Jours</th>
                            <th>Active</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permissions as $permission)
                            <tr>
                                <td>
                                    <strong>{{ $permission->title }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $permission->start_date }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $permission->end_date }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $permission->number_of_days }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $permission->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $permission->is_active ? 'Oui' : 'Non' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @can('view', $permission)
                                        <a href="{{ route('permissions.show', $permission->id) }}" class="btn btn-sm btn-info" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan
                                    @can('update', $permission)
                                        <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $permission)
                                        <form method="POST" action="{{ route('permissions.destroy', $permission->id) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
