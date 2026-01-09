@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="bi bi-speedometer"></i> Tableau de Bord</h1>
        <p class="text-muted">Bienvenue dans le système de gestion des étudiants CREFER</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1"><i class="bi bi-people"></i> Total Étudiants</p>
                        <h4 class="mb-0 text-primary fw-bold">{{ $totalStudents }}</h4>
                        <div class="text-muted small mt-2">Nombre total d'étudiants inscrits</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1"><i class="bi bi-book"></i> Total Cours</p>
                        <h4 class="mb-0 text-success fw-bold">{{ $totalCourses }}</h4>
                        <div class="text-muted small mt-2">Nombre total de cours</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1"><i class="bi bi-layers"></i> Cycles</p>
                        <h4 class="mb-0 text-warning fw-bold">{{ $totalCycles }}</h4>
                        <div class="text-muted small mt-2">Cycles d'études</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1"><i class="bi bi-door-closed"></i> Classes</p>
                        <h4 class="mb-0 text-info fw-bold">{{ $totalClasses }}</h4>
                        <div class="text-muted small mt-2">Nombre de salles</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Metrics Row -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-success small mb-1 fw-bold"><i class="bi bi-percent"></i> Taux de Présence</p>
                <div class="h3 mb-0 text-dark">{{ $attendanceRate }}%</div>
                <div class="progress mt-2" style="height: 20px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $attendanceRate }}%" 
                         aria-valuenow="{{ $attendanceRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-danger small mb-1 fw-bold"><i class="bi bi-x-circle"></i> Taux d'Absence</p>
                <div class="h3 mb-0 text-dark">{{ $absenteeRate }}%</div>
                <div class="progress mt-2" style="height: 20px;">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $absenteeRate }}%" 
                         aria-valuenow="{{ $absenteeRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                    <div class="text-info fw-bold text-uppercase mb-1">
                        Ratio Étudiant/Classe
                    </div>
                    <div class="h3 mb-0 text-dark">{{ $studentToClassRatio }}</div>
                    <div class="text-muted small mt-2">Moyenne par classe</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Top Classes -->
        <div class="col-xl-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="bi bi-bar-chart"></i> Top 5 Salles
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($topClasses) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Classe</th>
                                        <th class="text-end">Étudiants</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topClasses as $class)
                                        <tr>
                                            <td>{{ $class['name'] }}</td>
                                            <td class="text-end">
                                                <span class="badge bg-primary">{{ $class['students'] }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Aucune donnée disponible</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Attendance by Course -->
        <div class="col-xl-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="bi bi-check-circle"></i> Présences par Cours
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($attendanceStats) > 0)
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cours</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Présent</th>
                                        <th class="text-center">Taux</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendanceStats as $stat)
                                        <tr>
                                            <td>{{ $stat['course'] }}</td>
                                            <td class="text-center">{{ $stat['total'] }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ $stat['present'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <small class="text-muted">{{ $stat['rate'] }}%</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Aucune donnée disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Students -->
        <div class="col-xl-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-info">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="bi bi-person-plus"></i> Étudiants Récents
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($recentStudents) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentStudents as $student)
                                <a href="{{ route('profiles.show', $student) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $student->full_name }}</h6>
                                        <small class="text-muted">
                                            {{ $student->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <p class="mb-1 small text-muted">
                                        <i class="bi bi-envelope"></i> {{ $student->email }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Aucun étudiant récent</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Upcoming Classes -->
        <div class="col-xl-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-warning">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="bi bi-calendar-event"></i> Prochaines Classes
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($upcomingClasses) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($upcomingClasses as $session)
                                <a href="{{ route('class-sessions.show', $session) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $session->course?->name }}</h6>
                                        <small class="text-muted">
                                            {{ $session->session_date->format('d/m/Y') }}
                                        </small>
                                    </div>
                                    <p class="mb-1 small text-muted">
                                        <i class="bi bi-door-closed"></i> {{ $session->classroom?->name }} 
                                        • <i class="bi bi-clock"></i> {{ $session->hour?->time_slot }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Aucune classe à venir</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-dark">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="bi bi-clock-history"></i> Activités Récentes
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($recentActivities) > 0)
                        <div class="timeline">
                            @foreach($recentActivities as $activity)
                                <div class="timeline-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            @switch($activity['type'])
                                                @case('student')
                                                    <span class="badge bg-primary">
                                                        <i class="bi bi-person"></i> Étudiant
                                                    </span>
                                                    @break
                                                @case('attendance')
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check"></i> Présence
                                                    </span>
                                                    @break
                                                @case('event')
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="bi bi-bell"></i> Événement
                                                    </span>
                                                    @break
                                            @endswitch
                                            <p class="mb-0 mt-2">{{ $activity['message'] }}</p>
                                        </div>
                                        <small class="text-muted ms-2">
                                            {{ $activity['time']->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Aucune activité récente</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Students by Class -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-secondary">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="bi bi-people-fill"></i> Distribution Étudiants par Classe
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($studentsByClass) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Classe</th>
                                        <th class="text-end">Nombre d'Étudiants</th>
                                        <th class="text-center">Progression</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($studentsByClass as $item)
                                        <tr>
                                            <td>
                                                <a href="{{ route('classrooms.show', ['classroom' => explode(' ', $item['classroom'])[0]]) }}">
                                                    {{ $item['classroom'] }}
                                                </a>
                                            </td>
                                            <td class="text-end fw-bold">{{ $item['total'] }}</td>
                                            <td>
                                                <div class="progress" style="height: 25px;">
                                                    <div class="progress-bar bg-info" role="progressbar" 
                                                         style="width: {{ (($item['total'] / max(array_column($studentsByClass, 'total'))) * 100) }}%" 
                                                         aria-valuenow="{{ $item['total'] }}" aria-valuemin="0" 
                                                         aria-valuemax="{{ max(array_column($studentsByClass, 'total')) }}">
                                                        {{ $item['total'] }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Aucune donnée disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline-item {
        position: relative;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -30px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #007bff;
        border: 2px solid #fff;
    }

    .progress {
        background-color: #e9ecef;
    }
</style>
@endsection
