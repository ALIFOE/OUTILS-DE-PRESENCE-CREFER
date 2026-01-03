@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Gestion des Enseignants</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un Enseignant
            </a>
        </div>
    </div>

    <!-- Messages -->
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if ($teachers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Cours Assignés</th>
                                        <th>Statut</th>
                                        <th>Créé le</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($teachers as $teacher)
                                    <tr>
                                        <td><strong>{{ $teacher->name }}</strong></td>
                                        <td>{{ $teacher->email }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $teacher->courses->count() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $teacher->is_active ? 'success' : 'danger' }}">
                                                {{ $teacher->is_active ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </td>
                                        <td>{{ $teacher->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-edit"></i> Éditer
                                            </a>
                                            <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">
                                                    <i class="fas fa-trash"></i> Supprimer
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $teachers->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            Aucun enseignant trouvé.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
