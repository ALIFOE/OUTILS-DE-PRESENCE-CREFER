@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-2 text-gray-800">
                <i class="fas fa-tachometer-alt"></i> Tableau de Bord
            </h1>
            <p class="text-muted">Bienvenue dans le système de gestion des étudiants CREFER</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-primary font-weight-bold text-uppercase mb-1">
                        <i class="fas fa-users"></i> Total Étudiants
                    </div>
                    <div class="h3 mb-0 text-gray-800">{{ $totalStudents }}</div>
                    <div class="text-muted small mt-2">Nombre total d'étudiants inscrits</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">
                        <i class="fas fa-book"></i> Total Cours
                    </div>
                    <div class="h3 mb-0 text-gray-800">{{ $totalCourses }}</div>
                    <div class="text-muted small mt-2">Nombre total de cours</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-warning font-weight-bold text-uppercase mb-1">
                        <i class="fas fa-layer-group"></i> Cycles
                    </div>
                    <div class="h3 mb-0 text-gray-800">{{ $totalCycles }}</div>
                    <div class="text-muted small mt-2">Cycles d'études</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-info font-weight-bold text-uppercase mb-1">
                        <i class="fas fa-door-open"></i> Classes
                    </div>
                    <div class="h3 mb-0 text-gray-800">{{ $totalClasses }}</div>
                    <div class="text-muted small mt-2">Nombre de salles</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Metrics Row -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">
                        Taux de Présence
                    </div>
                    <div class="h3 mb-0 text-gray-800">{{ $attendanceRate }}%</div>
                    <div class="progress mt-2" style="height: 20px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $attendanceRate }}%" 
                             aria-valuenow="{{ $attendanceRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-danger font-weight-bold text-uppercase mb-1">
                        Taux d'Absence
                    </div>
                    <div class="h3 mb-0 text-gray-800">{{ $absenteeRate }}%</div>
                    <div class="progress mt-2" style="height: 20px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $absenteeRate }}%" 
                             aria-valuenow="{{ $absenteeRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-info font-weight-bold text-uppercase mb-1">
                        Ratio Étudiant/Classe
                    </div>
                    <div class="h3 mb-0 text-gray-800">{{ $studentToClassRatio }}</div>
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
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-chart-bar"></i> Top 5 Salles
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($topClasses) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Classe</th>
                                        <th class="text-right">Étudiants</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topClasses as $class)
                                        <tr>
                                            <td>{{ $class['name'] }}</td>
                                            <td class="text-right">
                                                <span class="badge badge-primary">{{ $class['students'] }}</span>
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
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-check-circle"></i> Présences par Cours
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
                                                <span class="badge badge-success">{{ $stat['present'] }}</span>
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
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-user-plus"></i> Étudiants Récents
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
                                        <i class="fas fa-envelope"></i> {{ $student->email }}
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
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-calendar-alt"></i> Prochaines Classes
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
                                        <i class="fas fa-door-open"></i> {{ $session->classroom?->name }} 
                                        • <i class="fas fa-clock"></i> {{ $session->hour?->time_slot }}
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
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-history"></i> Activités Récentes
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
                                                    <span class="badge badge-primary">
                                                        <i class="fas fa-user"></i> Étudiant
                                                    </span>
                                                    @break
                                                @case('attendance')
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-check"></i> Présence
                                                    </span>
                                                    @break
                                                @case('event')
                                                    <span class="badge badge-warning">
                                                        <i class="fas fa-bell"></i> Événement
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
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-users-class"></i> Distribution Étudiants par Classe
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($studentsByClass) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Classe</th>
                                        <th class="text-right">Nombre d'Étudiants</th>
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
                                            <td class="text-right font-weight-bold">{{ $item['total'] }}</td>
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
