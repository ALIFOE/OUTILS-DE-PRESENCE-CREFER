@extends('layouts.admin')
@section('title', 'Modifier Stage')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Éditer le Stage</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('internships.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle"></i> <strong>Erreurs:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('internships.update', $internship->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Titre du Stage</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $internship->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="company" class="form-label">Entreprise</label>
                            <input type="text" id="company" name="company" value="{{ old('company', $internship->company) }}" class="form-control @error('company') is-invalid @enderror">
                            @error('company')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="place" class="form-label">Lieu</label>
                            <input type="text" id="place" name="place" value="{{ old('place', $internship->place) }}" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="startDate" class="form-label">Date de Début</label>
                            <input type="date" id="startDate" name="startDate" value="{{ old('startDate', $internship->startDate) }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="endDate" class="form-label">Date de Fin</label>
                            <input type="date" id="endDate" name="endDate" value="{{ old('endDate', $internship->endDate) }}" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="duration" class="form-label">Durée</label>
                        <input type="text" id="duration" name="duration" value="{{ old('duration', $internship->duration) }}" placeholder="Ex: 3 mois" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $internship->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="report" class="form-label">Rapport</label>
                        <textarea id="report" name="report" rows="4" class="form-control">{{ old('report', $internship->report) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Mettre à Jour</button>
                        <a href="{{ route('internships.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
