@extends('layouts.admin')
@section('title', 'Nouveau Créneau')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Créer un Nouveau Créneau Horaire</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('hours.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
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

                <form action="{{ route('hours.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="time_slot" class="form-label">Créneau Horaire</label>
                        <input type="text" id="time_slot" name="time_slot" value="{{ old('time_slot') }}" placeholder="Ex: 08:00 - 10:00" class="form-control @error('time_slot') is-invalid @enderror" required>
                        @error('time_slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Créer</button>
                        <a href="{{ route('hours.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
