@extends('layouts.admin')

@section('title', 'Gestion des Années Académiques')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Années Académiques</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\AcademicYear::class)
            <a href="{{ route('academic-years.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouvelle Année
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

@if ($academicYears->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucune année trouvée. 
        <a href="{{ route('academic-years.create') }}" class="alert-link">Créer la première</a>
    </div>
@else
    <div class="card">
        <div class="card-header bg-light">
            <strong><i class="bi bi-list-ul"></i> Total: {{ $academicYears->count() }} année(s)</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Statut</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($academicYears as $year)
                            <tr>
                                <td>
                                    <strong>{{ $year->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge {{ $year->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                        <i class="bi {{ $year->status == 'active' ? 'bi-check-circle' : 'bi-dash-circle' }}"></i>
                                        {{ ucfirst($year->status) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $year->start_date }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $year->end_date }}</small>
                                </td>
                                <td class="text-end">
                                    @can('view', $year)
                                        <a href="{{ route('academic-years.show', $year->id) }}" class="btn btn-sm btn-info" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan
                                    @can('update', $year)
                                        <a href="{{ route('academic-years.edit', $year->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $year)
                                        <form method="POST" action="{{ route('academic-years.destroy', $year->id) }}" class="d-inline">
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
