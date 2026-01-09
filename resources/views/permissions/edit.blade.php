@extends('layouts.admin')

@section('title', 'Éditer Permission')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Éditer la Permission</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h6 class="mb-2"><i class="bi bi-exclamation-circle"></i> Erreurs trouvées:</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Titre *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $permission->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Date de Début</label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $permission->start_date) }}" class="form-control @error('start_date') is-invalid @enderror">
                            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Date de Fin</label>
                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $permission->end_date) }}" class="form-control @error('end_date') is-invalid @enderror">
                            @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="number_of_days" class="form-label">Nombre de Jours</label>
                            <input type="number" id="number_of_days" name="number_of_days" value="{{ old('number_of_days', $permission->number_of_days) }}" class="form-control @error('number_of_days') is-invalid @enderror">
                            @error('number_of_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="form-label">Active</label>
                            <div class="form-check mt-2">
                                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $permission->is_active) ? 'checked' : '' }} class="form-check-input">
                                <label class="form-check-label" for="is_active">Cocher pour activer</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $permission->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="observations" class="form-label">Observations</label>
                        <textarea id="observations" name="observations" rows="3" class="form-control @error('observations') is-invalid @enderror">{{ old('observations', $permission->observations) }}</textarea>
                        @error('observations') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Mettre à Jour
                        </button>
                        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
