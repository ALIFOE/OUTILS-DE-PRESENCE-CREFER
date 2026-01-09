@extends('layouts.admin')

@section('title', 'Gestion des Administrateurs')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Gestion des Administrateurs</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Ajouter un Administrateur
        </a>
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admins as $admin)
                <tr>
                    <td><strong>{{ $admin->name }}</strong></td>
                    <td>{{ $admin->email }}</td>
                    <td>
                        <span class="badge bg-{{ $admin->is_active ? 'success' : 'danger' }}">
                            {{ $admin->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>{{ $admin->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Éditer
                        </a>
                        @if ($admin->id !== Auth::id())
                            <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Aucun administrateur trouvé</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $admins->links() }}
</div>
@endsection
