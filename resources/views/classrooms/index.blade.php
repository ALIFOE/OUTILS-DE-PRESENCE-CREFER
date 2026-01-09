@extends('layouts.admin')

@section('title', 'Gestion des Salles de Classe')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Salles de Classe</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\Classroom::class)
            <a href="{{ route('classrooms.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouvelle Salle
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

@if ($classrooms->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucune salle trouvée. 
        <a href="{{ route('classrooms.create') }}" class="alert-link">Créer la première</a>
    </div>
@else
    <div class="card">
        <div class="card-header bg-light">
            <strong><i class="bi bi-list-ul"></i> Total: {{ $classrooms->count() }} salle(s)</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($classrooms as $classroom)
                            <tr>
                                <td>
                                    <strong>{{ $classroom->name }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($classroom->description, 50) }}</small>
                                </td>
                                <td class="text-end">
                                    @can('view', $classroom)
                                        <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-sm btn-info" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan
                                    @can('update', $classroom)
                                        <a href="{{ route('classrooms.edit', $classroom->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $classroom)
                                        <form method="POST" action="{{ route('classrooms.destroy', $classroom->id) }}" class="d-inline">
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
