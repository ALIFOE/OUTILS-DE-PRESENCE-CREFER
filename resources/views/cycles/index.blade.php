@extends('layouts.admin')

@section('title', 'Gestion des Cycles')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Cycles</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\Cycle::class)
            <a href="{{ route('cycles.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouveau Cycle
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

@if ($cycles->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucun cycle trouvé. 
        <a href="{{ route('cycles.create') }}" class="alert-link">Créer le premier</a>
    </div>
@else
    <div class="card">
        <div class="card-header bg-light">
            <strong><i class="bi bi-list-ul"></i> Total: {{ $cycles->count() }} cycle(s)</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th>Description</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cycles as $cycle)
                            <tr>
                                <td>
                                    <strong>{{ $cycle->name }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $cycle->start_date }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $cycle->end_date }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($cycle->description, 50) }}</small>
                                </td>
                                <td class="text-end">
                                    @can('view', $cycle)
                                        <a href="{{ route('cycles.show', $cycle->id) }}" class="btn btn-sm btn-info" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan
                                    @can('update', $cycle)
                                        <a href="{{ route('cycles.edit', $cycle->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $cycle)
                                        <form method="POST" action="{{ route('cycles.destroy', $cycle->id) }}" class="d-inline">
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
