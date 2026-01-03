@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Mes Cours</h1>
        </div>
        <div class="col-md-4 text-end">
            <span class="badge bg-primary">{{ $courses->count() }} cours</span>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Aucun cours assigné pour le moment.
        </div>
    @else
        <div class="row">
            @foreach($courses as $course)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">{{ $course->name }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3">
                                <i class="fas fa-book"></i> {{ $course->code }}
                            </p>
                            <div class="mb-3">
                                <small class="text-muted">Description:</small>
                                <p>{{ $course->description ?? 'Aucune description' }}</p>
                            </div>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="stat-box">
                                        <strong>{{ $course->students->count() }}</strong>
                                        <small class="text-muted d-block">Étudiants</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-box">
                                        <strong>{{ $course->classSessions->count() }}</strong>
                                        <small class="text-muted d-block">Sessions</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-light">
                            <a href="{{ route('teacher.course-detail', $course->id) }}" class="btn btn-sm btn-primary w-100">
                                <i class="fas fa-eye"></i> Détails & Présences
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .stat-box {
        padding: 10px 0;
    }
    
    .stat-box strong {
        font-size: 1.5rem;
        color: #007bff;
    }
</style>
@endsection
