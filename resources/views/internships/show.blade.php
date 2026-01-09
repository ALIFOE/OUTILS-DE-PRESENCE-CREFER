@extends('layouts.admin')
@section('title', 'Détail Stage')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>{{ $internship->title }}</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('update', $internship)
            <a href="{{ route('internships.edit', $internship->id) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Éditer</a>
        @endcan
        <a href="{{ route('internships.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5 class="text-muted">Entreprise</h5>
                        <p class="lead">{{ $internship->company ?? 'Non définie' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-muted">Lieu</h5>
                        <p class="lead">{{ $internship->place ?? 'Non défini' }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5 class="text-muted">Date de Début</h5>
                        <p class="lead">{{ $internship->startDate ?? 'Non définie' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-muted">Date de Fin</h5>
                        <p class="lead">{{ $internship->endDate ?? 'Non définie' }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h5 class="text-muted">Durée</h5>
                        <p class="lead">{{ $internship->duration ?? 'Non définie' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Description</h5>
            </div>
            <div class="card-body">
                <p>{{ $internship->description ?? 'Non définie' }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Rapport</h5>
            </div>
            <div class="card-body">
                <p>{{ $internship->report ?? 'Non défini' }}</p>
            </div>
        </div>

        @can('delete', $internship)
            <div class="alert alert-danger mt-4">
                <form method="POST" action="{{ route('internships.destroy', $internship->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?');" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            </div>
        @endcan
    </div>
</div>
@endsection
