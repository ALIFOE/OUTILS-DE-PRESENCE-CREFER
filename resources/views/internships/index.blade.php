@extends('layouts.admin')
@section('title', 'Gestion des Stages')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Stages</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\Internship::class)
            <a href="{{ route('internships.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouveau Stage</a>
        @endcan
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($internships->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucun stage trouvé. <a href="{{ route('internships.create') }}" class="alert-link">Créer le premier</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Titre</th>
                    <th>Entreprise</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($internships as $internship)
                    <tr>
                        <td>{{ $internship->title }}</td>
                        <td>{{ $internship->company }}</td>
                        <td>{{ $internship->startDate }}</td>
                        <td>{{ $internship->endDate }}</td>
                        <td>{{ $internship->duration }}</td>
                        <td>
                            @can('view', $internship)
                                <a href="{{ route('internships.show', $internship->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                            @endcan
                            @can('update', $internship)
                                <a href="{{ route('internships.edit', $internship->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                            @endcan
                            @can('delete', $internship)
                                <form method="POST" action="{{ route('internships.destroy', $internship->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')"><i class="bi bi-trash"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
