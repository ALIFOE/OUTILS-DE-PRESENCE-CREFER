@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>
                <i class="fas fa-chart-bar"></i> Rapport de Présence
            </h1>
            <p class="text-muted">{{ $course->name }} ({{ $course->code }})</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('teacher.course-detail', $course->id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary">
                <i class="fas fa-print"></i> Imprimer
            </button>
        </div>
    </div>

    <!-- Statistiques globales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Nombre d'étudiants</h6>
                    <h3 class="text-primary">{{ count($attendanceStats) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Sessions de cours</h6>
                    <h3 class="text-info">{{ $attendanceStats[array_key_first($attendanceStats)]['total_sessions'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Moyenne de présence</h6>
                    <h3 class="text-success">
                        @if(count($attendanceStats) > 0)
                            {{ round(collect($attendanceStats)->avg('percentage'), 2) }}%
                        @else
                            0%
                        @endif
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Présents en moyenne</h6>
                    <h3 class="text-warning">
                        @if(count($attendanceStats) > 0)
                            {{ round(collect($attendanceStats)->avg('attended'), 1) }}
                        @else
                            0
                        @endif
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau détaillé -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Détails de Présence par Étudiant</h5>
        </div>
        <div class="card-body">
            @if(count($attendanceStats) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Étudiant</th>
                                <th>Email</th>
                                <th class="text-center">Sessions Totales</th>
                                <th class="text-center">Présents</th>
                                <th class="text-center">Absents</th>
                                <th class="text-center">Taux de Présence</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attendanceStats as $stats)
                                @php
                                    $absents = $stats['total_sessions'] - $stats['attended'];
                                    $percentage = $stats['percentage'];
                                    $statusBadge = $percentage >= 80 ? 'success' : ($percentage >= 60 ? 'warning' : 'danger');
                                    $statusText = $percentage >= 80 ? 'Bon' : ($percentage >= 60 ? 'Moyen' : 'Faible');
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $stats['student']->name }}</strong>
                                    </td>
                                    <td>{{ $stats['student']->email }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $stats['total_sessions'] }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ $stats['attended'] }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger">{{ $absents }}</span>
                                    </td>
                                    <td class="text-center">
                                        <strong class="text-primary">{{ $percentage }}%</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $statusBadge }}">{{ $statusText }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Aucun étudiant assigné à ce cours.
                </div>
            @endif
        </div>
    </div>

    <!-- Légende -->
    <div class="mt-4">
        <p class="text-muted small">
            <strong>Légende:</strong>
            <span class="badge bg-success">Bon</span> = ≥ 80% | 
            <span class="badge bg-warning">Moyen</span> = 60-79% | 
            <span class="badge bg-danger">Faible</span> = &lt; 60%
        </p>
    </div>
</div>

<style media="print">
    .btn, .card-header, .no-print {
        display: none !important;
    }
    body {
        background: white;
    }
</style>
@endsection
