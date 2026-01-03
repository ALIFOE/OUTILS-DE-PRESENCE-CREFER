@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Tableau de Bord Enseignant</h1>
            <p class="text-muted">Bienvenue, {{ $teacher->name }}</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('teacher.courses') }}" class="btn btn-primary">
                <i class="fas fa-book"></i> Mes Cours
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Cours Assignés</h6>
                    <h2>{{ $courses->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Étudiants</h6>
                    <h2>{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Sessions à Venir</h6>
                    <h2>{{ $upcomingSessions->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Statut</h6>
                    <h5>{{ $teacher->is_active ? 'Actif' : 'Inactif' }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- My Courses -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Mes Cours</h5>
                </div>
                <div class="card-body">
                    @if ($courses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Code</th>
                                        <th>Titre</th>
                                        <th>Étudiants</th>
                                        <th>Statut</th>
                                        <th>Sessions</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($courses as $course)
                                    <tr>
                                        <td><strong>{{ $course->code }}</strong></td>
                                        <td>{{ $course->name }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $course->students->count() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $course->status === 'ongoing' ? 'success' : 'warning' }}">
                                                {{ ucfirst($course->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $course->classSessions->count() }}</td>
                                        <td>
                                            <a href="{{ route('teacher.course-detail', $course->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Détail
                                            </a>
                                            <a href="{{ route('teacher.attendance-report', $course->id) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-chart-bar"></i> Rapport
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Vous n'avez aucun cours assigné pour le moment.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Sessions -->
    @if ($upcomingSessions->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Sessions à Venir</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach ($upcomingSessions as $session)
                        <div class="timeline-item mb-3">
                            <div class="row">
                                <div class="col-md-2">
                                    <strong>{{ $session->session_date->format('d/m/Y') }}</strong><br>
                                    <small class="text-muted">{{ $session->start_time }} - {{ $session->end_time }}</small>
                                </div>
                                <div class="col-md-5">
                                    <strong>{{ $session->course->name }}</strong><br>
                                    <small>{{ $session->location ?? 'Lieu non défini' }}</small>
                                </div>
                                <div class="col-md-5 text-end">
                                    <a href="{{ route('teacher.course-detail', $session->course->id) }}" class="btn btn-sm btn-outline-primary">
                                        Enregistrer présences
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
