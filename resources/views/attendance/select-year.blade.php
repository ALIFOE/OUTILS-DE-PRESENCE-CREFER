@extends('layouts.admin')
@section('title', 'Gestion Présences')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1><i class="bi bi-clipboard-list"></i> Gestion des Présences</h1>
    </div>
</div>

@if($years->isEmpty())
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="bi bi-info-circle"></i> Aucune année scolaire disponible. Veuillez créer une année scolaire d'abord.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@else
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Étape 1: Sélectionnez l'Année Scolaire</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('attendance.select-filiere') }}" method="POST">
                @csrf
                <div class="row">
                    @foreach($years as $year)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 cursor-pointer year-card" onclick="selectYear({{ $year->id }}, this)" style="border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                <div class="card-body text-center">
                                    <div class="fs-1 text-primary mb-2">
                                        <i class="bi bi-calendar-alt"></i>
                                    </div>
                                    <h5 class="card-title">{{ $year->name }}</h5>
                                    @if($year->start_date && $year->end_date)
                                        <p class="card-text text-muted small">
                                            {{ $year->start_date->format('d/m/Y') }} - {{ $year->end_date->format('d/m/Y') }}
                                        </p>
                                    @endif
                                    <input type="hidden" name="year_id" value="{{ $year->id }}" class="year-input">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-none" id="submitSection">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-arrow-right"></i> Continuer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

<script>
    function selectYear(yearId, element) {
        document.querySelectorAll('.year-card').forEach(card => {
            card.style.borderColor = '#e9ecef';
            card.style.backgroundColor = 'white';
        });

        element.style.borderColor = '#0d6efd';
        element.style.backgroundColor = '#f0f7ff';

        document.querySelector('input[name="year_id"]').value = yearId;
        document.getElementById('submitSection').classList.remove('d-none');
    }
</script>
@endsection
