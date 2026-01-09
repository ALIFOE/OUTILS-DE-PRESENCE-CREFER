@extends('layouts.admin')
@section('title', 'Modifier Présence')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Éditer la Présence</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('attendances.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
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

                <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="target_id" class="form-label">Étudiant</label>
                            <select id="target_id" name="target_id" class="form-select @error('target_id') is-invalid @enderror" required>
                                <option value="">Sélectionner</option>
                                @forelse ($profiles as $profile)
                                    <option value="{{ $profile->id }}" {{ old('target_id', $attendance->target_id) == $profile->id ? 'selected' : '' }}>{{ $profile->first_name }} {{ $profile->last_name }}</option>
                                @empty
                                @endforelse
                            </select>
                            @error('target_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" id="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" class="form-control @error('date') is-invalid @enderror" required>
                            @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="course_id" class="form-label">Cours</label>
                            <select id="course_id" name="course_id" class="form-select">
                                <option value="">Sélectionner</option>
                                @forelse ($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id', $attendance->course_id) == $course->id ? 'selected' : '' }}>{{ $course->name ?? 'N/A' }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="practice_id" class="form-label">Pratique</label>
                            <select id="practice_id" name="practice_id" class="form-select">
                                <option value="">Sélectionner</option>
                                @forelse ($practices as $practice)
                                    <option value="{{ $practice->id }}" {{ old('practice_id', $attendance->practice_id) == $practice->id ? 'selected' : '' }}>{{ $practice->name ?? 'N/A' }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="hour_id" class="form-label">Heure</label>
                            <select id="hour_id" name="hour_id" class="form-select">
                                <option value="">Sélectionner</option>
                                @forelse ($hours as $hour)
                                    <option value="{{ $hour->id }}" {{ old('hour_id', $attendance->hour_id) == $hour->id ? 'selected' : '' }}>{{ $hour->time_slot ?? 'N/A' }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label">Statut</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>Présent</option>
                                <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>Retard</option>
                                <option value="justified" {{ old('status', $attendance->status) == 'justified' ? 'selected' : '' }}>Justifié</option>
                            </select>
                            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="observations" class="form-label">Observations</label>
                        <textarea id="observations" name="observations" rows="4" class="form-control">{{ old('observations', $attendance->observations) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Mettre à Jour</button>
                        <a href="{{ route('attendances.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
