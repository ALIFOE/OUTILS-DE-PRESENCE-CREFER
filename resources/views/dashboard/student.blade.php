@extends('layouts.student')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-dark fw-bold">
                <i class="fas fa-graduation-cap me-2"></i>Mon Dashboard Étudiant
            </h1>
            @if($student)
                <p class="text-muted">Bienvenue, <strong>{{ $student->full_name }}</strong></p>
            @endif
        </div>
        <div class="text-muted small">{{ now()->format('d M Y - H:i') }}</div>
    </div>

    @if($student)
    <!-- Student Info Card -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-user fa-2x"></i>
                            </div>
                        </div>
                        <div class="col">
                            <h5 class="mb-1">{{ $student->full_name }}</h5>
                            <p class="text-muted mb-0">
                                <i class="fas fa-door-open me-1"></i>Classe: <strong>{{ $classroom?->name ?? 'Non assignée' }}</strong>
                            </p>
                            @if($currentCycle)
                                <p class="text-muted mb-0">
                                    <i class="fas fa-graduation-cap me-1"></i>Cycle: <strong>{{ $currentCycle->name }}</strong>
                                </p>
                            @endif
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('profiles.edit', $student->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-edit me-1"></i>Modifier Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                            <p class="text-muted small mb-1">Présent</p>
                            <h4 class="mb-0 text-success fw-bold">{{ $totalPresentDays }}</h4>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Absent</p>
                            <h4 class="mb-0 text-danger fw-bold">{{ $totalAbsentDays }}</h4>
                        </div>
                        <i class="fas fa-times-circle fa-2x text-danger opacity-25"></i>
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
                        <i class="fas fa-chart-pie fa-2x text-info opacity-25"></i>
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
                                            <small class="text-muted">Code: {{ $course->code ?? 'N/A' }}</small>
                                        </div>
                                        <span class="badge bg-primary">{{ $course->classSessions->count() }}</span>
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
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Résumé de Ma Présence</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-md-4">
                            <div>
                                <h3 class="fw-bold text-success">{{ $totalPresentDays }}</h3>
                                <p class="text-muted small">Présent</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div>
                                <h3 class="fw-bold text-danger">{{ $totalAbsentDays }}</h3>
                                <p class="text-muted small">Absent</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div>
                                <h3 class="fw-bold text-info">{{ $attendanceRate }}%</h3>
                                <p class="text-muted small">Taux</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" style="width: {{ $attendanceRate }}%">
                                {{ $attendanceRate }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Attendance by Course -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Présences par Cours</h5>
                </div>
                <div class="card-body">
                    @if($attendanceStats)
                        <div class="table-responsive">
                            <table class="table table-sm">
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
                                                    <div class="progress-bar" style="width: {{ $stat['rate'] }}%">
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
                                <li class="list-group-item small">
                                    <strong>{{ $session->course?->name }}</strong>
                                    <div class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>{{ $session->session_date->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="text-muted">
                                        <i class="fas fa-door-open me-1"></i>{{ $session->classroom?->name }}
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
                    <h5 class="mb-0"><i class="fas fa-list-check me-2"></i>Mes Dernières Présences</h5>
                </div>
                <div class="card-body">
                    @if($myAttendances->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($myAttendances as $attendance)
                                <li class="list-group-item small">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $attendance->course?->name }}</strong>
                                            <div class="text-muted">{{ $attendance->created_at->format('d/m/Y H:i') }}</div>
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

        <!-- My Events -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-star me-2"></i>Mes Événements</h5>
                </div>
                <div class="card-body">
                    @if($myEvents->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($myEvents as $event)
                                <li class="list-group-item small">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>{{ $event->event_type }}</strong>
                                            <div class="text-muted">{{ $event->created_at->format('d/m/Y') }}</div>
                                        </div>
                                        @if($event->description)
                                            <span class="badge bg-info">{{ strlen($event->description) > 20 ? substr($event->description, 0, 20) . '...' : $event->description }}</span>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center py-4">Aucun événement</p>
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
                                            <i class="fas fa-star text-warning"></i>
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

    @else
    <!-- No Student Profile -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
                    <h5>Profil étudiant non trouvé</h5>
                    <p class="text-muted">Veuillez contacter l'administration pour mettre à jour votre profil.</p>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

<style>
    .opacity-25 { opacity: 0.25; }
    .avatar-lg { flex-shrink: 0; }
</style>
@endsection
