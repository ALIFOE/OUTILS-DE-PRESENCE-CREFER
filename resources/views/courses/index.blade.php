@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Gestion des Cours</h1>
        </div>
        <div class="col-md-6 text-end">
            @can('create', App\Models\Course::class)
                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Ajouter un Cours
                </a>
            @endcan
        </div>
    </div>

    @if($message = Session::get('success'))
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
                        <th>Code</th>
                        <th>Durée (h)</th>
                        <th>Période</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td><strong>{{ $course->name }}</strong></td>
                            <td>{{ $course->code }}</td>
                            <td>{{ $course->duration_hours }}</td>
                            <td>{{ $course->start_date->format('d/m/Y') }} - {{ $course->end_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $course->status === 'ongoing' ? 'success' : 'info' }}">
                                    {{ $course->status }}
                                </span>
                            </td>
                            <td>
                                @can('view', $course)
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">Voir</a>
                                @endcan
                                @can('update', $course)
                                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Éditer</a>
                                @endcan
                                @can('delete', $course)
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Aucun cours trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $courses->links() }}
    </div>
</div>
@endsection
