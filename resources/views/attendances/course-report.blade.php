@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Rapport de Présence du Cours</h1>
            <p class="text-muted">{{ $course->name }} ({{ $course->code }})</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Retour</a>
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
                    <button type="submit" class="btn btn-primary">Filtrer</button>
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
                            <td>{{ $report['present'] }}</td>
                            <td>{{ $report['late'] }}</td>
                            <td>{{ $report['absent'] }}</td>
                            <td>
                                {{ $report['percentage'] }}%
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar {{ $report['percentage'] >= 75 ? 'bg-success' : ($report['percentage'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                         style="width: {{ $report['percentage'] }}%"></div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Aucun étudiant trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
