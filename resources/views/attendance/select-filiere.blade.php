@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">
                <a href="{{ route('attendance.select-year') }}" class="btn btn-outline-secondary btn-sm me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Sélectionner la Filière
            </h1>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Année Scolaire:</strong> {{ $year->name }}
            </div>
        </div>
    </div>

    @if($classrooms->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            Aucune classe/filière disponible pour cette année scolaire.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Étape 2: Sélectionnez la Filière/Classe</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('attendance.view-courses') }}" method="POST">
                    @csrf
                    <input type="hidden" name="year_id" value="{{ $year->id }}">

                    <div class="row">
                        @foreach($classrooms as $classroom)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100 cursor-pointer filiere-card" onclick="selectFiliere({{ $classroom->id }}, this)">
                                    <div class="card-body text-center">
                                        <div class="display-5 text-info mb-2">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                        <h5 class="card-title">{{ $classroom->name }}</h5>
                                        @if($classroom->cycle)
                                            <p class="card-text text-muted small">
                                                <strong>Cycle:</strong> {{ $classroom->cycle->name }}
                                            </p>
                                        @endif
                                        
                                        <!-- Student count -->
                                        @php
                                            $studentCount = \App\Models\Profile::where('classroom_id', $classroom->id)
                                                ->where('user_type', 'student')
                                                ->count();
                                        @endphp
                                        <p class="card-text text-success">
                                            <i class="fas fa-users"></i>
                                            {{ $studentCount }} étudiant(s)
                                        </p>

                                        <input type="hidden" name="classroom_id" value="{{ $classroom->id }}" class="classroom-input">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-none" id="submitSection">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-arrow-right"></i>
                            Voir les Cours
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<style>
    .filiere-card {
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .filiere-card:hover {
        border-color: #0dcaf0;
        box-shadow: 0 0.5rem 1rem rgba(13, 202, 240, 0.15) !important;
        transform: translateY(-2px);
    }

    .filiere-card.selected {
        border-color: #0dcaf0;
        background-color: #e7f5ff;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<script>
    function selectFiliere(classroomId, element) {
        // Remove previous selection
        document.querySelectorAll('.filiere-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Select the clicked card
        element.classList.add('selected');

        // Update hidden input
        document.querySelector('input[name="classroom_id"]').value = classroomId;

        // Show submit button
        document.getElementById('submitSection').classList.remove('d-none');
    }
</script>
@endsection
