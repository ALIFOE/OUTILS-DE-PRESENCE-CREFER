@extends('layouts.admin')
@section('title', 'Détail Présence')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Présence de {{ $attendance->profile->first_name ?? 'N/A' }} {{ $attendance->profile->last_name ?? 'N/A' }}</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('update', $attendance)
            <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Éditer</a>
        @endcan
        <a href="{{ route('attendances.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5 class="text-muted">Date</h5>
                        <p class="lead">{{ $attendance->date->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-muted">Statut</h5>
                        <p class="lead">
                            <span class="badge 
                                @if ($attendance->status === 'present') bg-success
                                @elseif ($attendance->status === 'absent') bg-danger
                                @else bg-warning
                                @endif">
                                {{ $attendance->status }}
                            </span>
                        </p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5 class="text-muted">Heure</h5>
                        <p class="lead">{{ $attendance->hour->time_slot ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-muted">Cours</h5>
                        <p class="lead">{{ $attendance->course->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5 class="text-muted">Pratique</h5>
                        <p class="lead">{{ $attendance->practice->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Observations</h5>
            </div>
            <div class="card-body">
                <p>{{ $attendance->observations ?? 'Non définie' }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Informations</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Créée le: {{ $attendance->created_at->format('d/m/Y H:i') }}</p>
                <p class="text-muted">Modifiée le: {{ $attendance->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        @can('delete', $attendance)
            <div class="alert alert-danger mt-4">
                <form method="POST" action="{{ route('attendances.destroy', $attendance->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette présence ?');" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            </div>
        @endcan
    </div>
</div>
@endsection
