@extends('layouts.admin')
@section('title', 'Rapport Présence Cours')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Rapport de Présence du Cours</h1>
        <p class="text-muted">{{ $course->name }} ({{ $course->code }})</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="from_date" class="form-label">À partir du</label>
                <input type="date" name="from_date" id="from_date" class="form-control" value="{{ $fromDate }}">
            </div>
            <div class="col-md-4">
                <label for="to_date" class="form-label">Jusqu'au</label>
                <input type="date" name="to_date" id="to_date" class="form-control" value="{{ $toDate }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrer</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom Complet</th>
                    <th>Matricule</th>
                    <th>Total Séances</th>
                    <th>Présents</th>
                    <th>Retards</th>
                    <th>Absents</th>
                    <th>Taux (%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reportData as $report)
                    <tr>
                        <td><strong>{{ $report['student']->full_name }}</strong></td>
                        <td>{{ $report['student']->registration_number }}</td>
                        <td>{{ $report['total_sessions'] }}</td>
                        <td><span class="badge bg-success">{{ $report['present'] }}</span></td>
                        <td><span class="badge bg-warning">{{ $report['late'] }}</span></td>
                        <td><span class="badge bg-danger">{{ $report['absent'] }}</span></td>
                        <td>
                            {{ $report['percentage'] }}%
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar {{ $report['percentage'] >= 75 ? 'bg-success' : ($report['percentage'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                     style="width: {{ $report['percentage'] }}%"></div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4"><i class="bi bi-info-circle"></i> Aucun étudiant trouvé</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
