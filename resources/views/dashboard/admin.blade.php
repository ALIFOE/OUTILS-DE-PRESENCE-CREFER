@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-chart-line me-2"></i>Dashboard Administrateur
        </h1>
        <div class="d-flex gap-2">
            @can('create', App\Models\Profile::class)
                <a href="{{ route('admin.import-students') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-upload me-1"></i>Import Étudiants
                </a>
            @endcan
            @can('create', App\Models\Attendance::class)
                <a href="{{ route('attendance.select-year') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-clipboard-list me-1"></i>Gestion Présences
                </a>
            @endcan
            <div class="text-muted small">{{ now()->format('d M Y - H:i') }}</div>
        </div>
    </div>

    <!-- Key Statistics -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Étudiants</p>
                            <h4 class="mb-0 text-primary fw-bold">{{ $totalStudents }}</h4>
                        </div>
                        <i class="fas fa-users fa-2x text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Professeurs</p>
                            <h4 class="mb-0 text-success fw-bold">{{ $totalTeachers }}</h4>
                        </div>
                        <i class="fas fa-chalkboard-user fa-2x text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Cours</p>
                            <h4 class="mb-0 text-warning fw-bold">{{ $totalCourses }}</h4>
                        </div>
                        <i class="fas fa-book fa-2x text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Taux Présence</p>
                            <h4 class="mb-0 text-info fw-bold">{{ $attendanceRate }}%</h4>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-info opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Salles</p>
                            <h4 class="mb-0 text-danger fw-bold">{{ $totalClasses }}</h4>
                        </div>
                        <i class="fas fa-door-open fa-2x text-danger opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Cycles</p>
                            <h4 class="mb-0 text-purple fw-bold">{{ $totalCycles }}</h4>
                        </div>
                        <i class="fas fa-graduation-cap fa-2x text-purple opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Sessions</p>
                            <h4 class="mb-0 text-secondary fw-bold">{{ $totalSessions }}</h4>
                        </div>
                        <i class="fas fa-calendar fa-2x text-secondary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Ratio Étudiants/Salle</p>
                            <h4 class="mb-0 text-teal fw-bold">{{ $studentToClassRatio }}</h4>
                        </div>
                        <i class="fas fa-chart-pie fa-2x text-teal opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Attendance Statistics -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistiques de Présence par Cours</h5>
                </div>
                <div class="card-body">
                    @if($attendanceStats)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cours</th>
                                        <th class="text-center">Présent</th>
                                        <th class="text-center">Absent</th>
                                        <th class="text-end">Taux</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($attendanceStats as $stat)
                                        <tr>
                                            <td class="small"><strong>{{ $stat['course'] }}</strong></td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ $stat['present'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-danger">{{ $stat['absent'] }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success" style="width: {{ $stat['rate'] }}%">
                                                        {{ $stat['rate'] }}%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Aucune donnée</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Students by Class -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Étudiants par Classe</h5>
                </div>
                <div class="card-body">
                    @if($studentsByClass)
                        @forelse($studentsByClass as $class)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-bold">{{ $class['classroom'] }}</span>
                                    <span class="badge bg-primary">{{ $class['total'] }}</span>
                                </div>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar" style="width: {{ ($class['total'] / 100) * 100 }}%">
                                        {{ $class['total'] }} étudiant{{ $class['total'] > 1 ? 's' : '' }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center py-3">Aucune donnée</p>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Top Classes -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-crown me-2"></i>Top 5 Salles</h5>
                </div>
                <div class="card-body">
                    @if($topClasses)
                        <ol class="list-group list-group-numbered">
                            @forelse($topClasses as $class)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $class['name'] }}
                                    <span class="badge bg-primary rounded-pill">{{ $class['students'] }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted text-center">Aucune donnée</li>
                            @endforelse
                        </ol>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Students -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Nouveaux Étudiants</h5>
                </div>
                <div class="card-body">
                    @if($recentStudents->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($recentStudents as $student)
                                <li class="list-group-item small">
                                    <strong>{{ $student->full_name }}</strong>
                                    <div class="text-muted small">
                                        {{ $student->classroom?->name ?? 'Pas de classe' }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center py-3">Aucun étudiant récent</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Upcoming Classes -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Prochains Cours</h5>
                </div>
                <div class="card-body">
                    @if($upcomingClasses->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($upcomingClasses as $session)
                                <li class="list-group-item small">
                                    <strong>{{ $session->course?->name }}</strong>
                                    <div class="text-muted small">
                                        {{ $session->session_date->format('d/m/Y H:i') }} - {{ $session->classroom?->name }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center py-3">Aucun cours à venir</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Activités Récentes</h5>
                </div>
                <div class="card-body">
                    @if($recentActivities)
                        <div class="activity-feed">
                            @forelse($recentActivities as $activity)
                                <div class="activity-item d-flex mb-3 pb-3 border-bottom">
                                    <div class="activity-icon me-3">
                                        @if($activity['type'] === 'student')
                                            <i class="fas fa-user-plus text-primary"></i>
                                        @elseif($activity['type'] === 'attendance')
                                            <i class="fas fa-check-circle text-success"></i>
                                        @else
                                            <i class="fas fa-calendar text-warning"></i>
                                        @endif
                                    </div>
                                    <div class="activity-content flex-grow-1">
                                        <p class="mb-1 small">{{ $activity['message'] }}</p>
                                        <small class="text-muted">{{ $activity['time']->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted text-center py-3">Aucune activité</p>
                            @endforelse
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .text-purple { color: #6f42c1; }
    .text-teal { color: #20c997; }
    .opacity-25 { opacity: 0.25; }
</style>
@endsection
