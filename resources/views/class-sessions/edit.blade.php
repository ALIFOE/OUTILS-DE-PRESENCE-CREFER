@extends('layouts.admin')
@section('title', 'Modifier Séance')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Modifier la Séance</h1>
        <p class="text-muted">{{ $classSession->course->name }}</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('courses.show', $classSession->course) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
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

                <form action="{{ route('class-sessions.update', $classSession) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="session_date" class="form-label">Date de la Séance</label>
                        <input type="date" name="session_date" id="session_date" class="form-control @error('session_date') is-invalid @enderror" value="{{ old('session_date', $classSession->session_date) }}" required>
                        @error('session_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="start_time" class="form-label">Heure de Début</label>
                            <input type="time" name="start_time" id="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', $classSession->start_time) }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="end_time" class="form-label">Heure de Fin</label>
                            <input type="time" name="end_time" id="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', $classSession->end_time) }}" required>
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Lieu</label>
                        <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $classSession->location) }}">
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4">{{ old('notes', $classSession->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Statut</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="scheduled" {{ old('status', $classSession->status) === 'scheduled' ? 'selected' : '' }}>Planifiée</option>
                            <option value="completed" {{ old('status', $classSession->status) === 'completed' ? 'selected' : '' }}>Terminée</option>
                            <option value="cancelled" {{ old('status', $classSession->status) === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Mettre à Jour</button>
                        <a href="{{ route('courses.show', $classSession->course) }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
