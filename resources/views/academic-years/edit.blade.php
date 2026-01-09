@extends('layouts.admin')

@section('title', 'Éditer Année Académique')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Éditer l'Année Académique</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('academic-years.index') }}" class="btn btn-secondary">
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

                <form action="{{ route('academic-years.update', $academicYear->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nom de l'Année *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $academicYear->name) }}" placeholder="Ex: 2024-2025" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Statut *</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="pending" {{ old('status', $academicYear->status) === 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="active" {{ old('status', $academicYear->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="closed" {{ old('status', $academicYear->status) === 'closed' ? 'selected' : '' }}>Fermée</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Date de Début</label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $academicYear->start_date) }}" class="form-control @error('start_date') is-invalid @enderror">
                            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Date de Fin</label>
                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $academicYear->end_date) }}" class="form-control @error('end_date') is-invalid @enderror">
                            @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Mettre à Jour
                        </button>
                        <a href="{{ route('academic-years.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
