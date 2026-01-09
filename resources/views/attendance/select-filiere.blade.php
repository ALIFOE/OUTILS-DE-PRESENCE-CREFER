@extends('layouts.admin')
@section('title', 'Sélectionner Filière')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Sélectionner la Filière</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('attendance.select-year') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle"></i>
            <strong>Année Scolaire:</strong> {{ $year->name }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>

@if($classrooms->isEmpty())
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> Aucune classe/filière disponible pour cette année scolaire.
    </div>
@else
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Étape 2: Sélectionnez la Filière/Classe</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('attendance.view-courses') }}" method="POST">
                @csrf
                <input type="hidden" name="year_id" value="{{ $year->id }}">

                <div class="row">
                    @foreach($classrooms as $classroom)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 cursor-pointer filiere-card" onclick="selectFiliere({{ $classroom->id }}, this)" style="border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                <div class="card-body text-center">
                                    <div class="fs-1 text-primary mb-2">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <h5 class="card-title">{{ $classroom->name }}</h5>
                                    @if($classroom->cycle)
                                        <p class="card-text text-muted small">
                                            <strong>Cycle:</strong> {{ $classroom->cycle->name }}
                                        </p>
                                    @endif
                                    
                                    @php
                                        $studentCount = \App\Models\Profile::where('classroom_id', $classroom->id)
                                            ->where('user_type', 'student')
                                            ->count();
                                    @endphp
                                    <p class="card-text text-success">
                                        <i class="bi bi-people"></i>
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
                        <i class="bi bi-arrow-right"></i> Voir les Cours
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

<script>
    function selectFiliere(classroomId, element) {
        document.querySelectorAll('.filiere-card').forEach(card => {
            card.style.borderColor = '#e9ecef';
            card.style.backgroundColor = 'white';
        });

        element.style.borderColor = '#0dcaf0';
        element.style.backgroundColor = '#e7f5ff';

        document.querySelector('input[name="classroom_id"]').value = classroomId;
        document.getElementById('submitSection').classList.remove('d-none');
    }
</script>
@endsection
