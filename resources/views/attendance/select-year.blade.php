@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-4">
                <i class="fas fa-clipboard-list"></i>
                Gestion des Présences
            </h1>
        </div>
    </div>

    @if($years->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Aucune année scolaire disponible. Veuillez créer une année scolaire d'abord.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Étape 1: Sélectionnez l'Année Scolaire</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('attendance.select-filiere') }}" method="POST">
                    @csrf
                    <div class="row">
                        @foreach($years as $year)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100 cursor-pointer year-card" onclick="selectYear({{ $year->id }})">
                                    <div class="card-body text-center">
                                        <div class="display-4 text-primary mb-2">
                                            <i class="fas fa-calendar-alt"></i>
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
                            <i class="fas fa-arrow-right"></i>
                            Continuer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<style>
    .year-card {
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .year-card:hover {
        border-color: #0d6efd;
        box-shadow: 0 0.5rem 1rem rgba(13, 110, 253, 0.15) !important;
        transform: translateY(-2px);
    }

    .year-card.selected {
        border-color: #0d6efd;
        background-color: #f0f7ff;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<script>
    function selectYear(yearId) {
        // Remove previous selection
        document.querySelectorAll('.year-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Find and select the clicked card
        event.currentTarget.classList.add('selected');

        // Update hidden input
        const hiddenInput = event.currentTarget.querySelector('.year-input');
        document.querySelector('input[name="year_id"]').value = yearId;

        // Show submit button
        document.getElementById('submitSection').classList.remove('d-none');
    }
</script>
@endsection
