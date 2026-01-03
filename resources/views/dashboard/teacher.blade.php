@extends('layouts.teacher')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-chalkboard-user me-2"></i>Dashboard Professeur
        </h1>
        <div class="text-muted small">{{ now()->format('d M Y - H:i') }}</div>
    </div>

    <!-- Key Statistics -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Mes Cours</p>
                            <h4 class="mb-0 text-primary fw-bold">{{ $totalCourses }}</h4>
                        </div>
                        <i class="fas fa-book fa-2x text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Présences</p>
                            <h4 class="mb-0 text-success fw-bold">{{ $totalAttendances }}</h4>
                        </div>
                        <i class="fas fa-list-check fa-2x text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Taux de Présence</p>
                            <h4 class="mb-0 text-info fw-bold">{{ $attendanceRate }}%</h4>
                        </div>
                        <i class="fas fa-chart-pie fa-2x text-info opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Mes Étudiants</p>
                            <h4 class="mb-0 text-warning fw-bold">{{ $myStudents->count() }}</h4>
                        </div>
                        <i class="fas fa-users fa-2x text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- My Courses -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-book-open me-2"></i>Mes Cours</h5>
                </div>
                <div class="card-body">
                    @if($myCourses->isNotEmpty())
                        <div class="list-group list-group-flush">
                            @foreach($myCourses as $course)
                                <a href="{{ route('courses.show', $course) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $course->name }}</h6>
                                            <small class="text-muted">
                                                Code: {{ $course->code ?? 'N/A' }}
                                            </small>
                                        </div>
                                        <span class="badge bg-primary">{{ $course->classSessions->count() }} sessions</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-4">Aucun cours assigné</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Attendance Summary -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Résumé des Présences</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6 mb-3">
                            <div class="text-primary">
                                <h3 class="fw-bold">{{ $presentCount }}</h3>
                                <p class="text-muted small">Présents</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-danger">
                                <h3 class="fw-bold">{{ $absentCount }}</h3>
                                <p class="text-muted small">Absents</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Taux Global</span>
                            <span class="badge bg-success">{{ $attendanceRate }}%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: {{ $attendanceRate }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Attendance Statistics by Course -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Présences par Cours</h5>
                </div>
                <div class="card-body">
                    @if($attendanceStats)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cours</th>
                                        <th class="text-center">Présent</th>
                                        <th class="text-end">Taux</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($attendanceStats as $stat)
                                        <tr>
                                            <td class="small"><strong>{{ $stat['course'] }}</strong></td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ $stat['present'] }}/{{ $stat['total'] }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="progress" style="height: 20px; width: 60px;">
                                                    <div class="progress-bar bg-info" style="width: {{ $stat['rate'] }}%">
                                                        {{ $stat['rate'] }}%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Aucune donnée</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Upcoming Classes -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Prochains Cours</h5>
                </div>
                <div class="card-body">
                    @if($upcomingClasses->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($upcomingClasses as $session)
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="small">
                                            <strong>{{ $session->course?->name }}</strong>
                                            <div class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>{{ $session->session_date->format('d/m/Y H:i') }}
                                            </div>
                                            <div class="text-muted">
                                                <i class="fas fa-door-open me-1"></i>{{ $session->classroom?->name }}
                                            </div>
                                        </div>
                                        <a href="{{ route('attendances.create', ['course_id' => $session->course_id]) }}" 
                                           class="btn btn-sm btn-primary">
                                            Présences
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center py-4">Aucun cours à venir</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Attendances -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-list-check me-2"></i>Dernières Présences</h5>
                </div>
                <div class="card-body">
                    @if($recentAttendances->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($recentAttendances as $attendance)
                                <li class="list-group-item small">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $attendance->profile?->full_name }}</strong>
                                            <div class="text-muted">{{ $attendance->course?->name }}</div>
                                        </div>
                                        <span class="badge {{ $attendance->is_student ? 'bg-success' : 'bg-danger' }}">
                                            {{ $attendance->is_student ? 'Présent' : 'Absent' }}
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center py-4">Aucune présence enregistrée</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Sessions -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Cours Récents</h5>
                </div>
                <div class="card-body">
                    @if($recentSessions->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($recentSessions as $session)
                                <li class="list-group-item small">
                                    <strong>{{ $session->course?->name }}</strong>
                                    <div class="text-muted">
                                        {{ $session->session_date->format('d/m/Y H:i') }} - {{ $session->classroom?->name }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center py-4">Aucun cours récent</p>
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
                                        @if($activity['type'] === 'attendance')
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
    .opacity-25 { opacity: 0.25; }
</style>
@endsection
