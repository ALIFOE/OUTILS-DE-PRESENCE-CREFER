@extends('layouts.admin')
@section('title', 'Séances de Classe')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Séances de Classe</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\ClassSession::class)
            <a href="{{ route('class-sessions.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouvelle Séance</a>
        @endcan
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($classSessions->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucune séance trouvée. <a href="{{ route('class-sessions.create') }}" class="alert-link">Créer la première</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Cours</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Salle</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($classSessions as $session)
                    <tr>
                        <td>{{ $session->course->name ?? 'N/A' }}</td>
                        <td>{{ $session->date->format('d/m/Y') ?? 'N/A' }}</td>
                        <td>{{ $session->hour->time_slot ?? 'N/A' }}</td>
                        <td>{{ $session->classroom->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge
                                @if ($session->status === 'completed') bg-success
                                @elseif ($session->status === 'pending') bg-warning
                                @else bg-info
                                @endif">
                                {{ $session->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('class-sessions.show', $session->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('class-sessions.edit', $session->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('class-sessions.destroy', $session->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
