@extends('layouts.admin')
@section('title', 'Rapport Présence Étudiant')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Rapport de Présence</h1>
        <p class="text-muted">Étudiant: {{ $student->full_name }}</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('students.show', $student) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="row">
    @forelse($attendanceStats as $courseId => $data)
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">{{ $data['course']->name }}</h5>
                    <small class="text-muted">Code: {{ $data['course']->code }}</small>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <th>Total des Séances</th>
                                <td><strong>{{ $data['total'] }}</strong></td>
                            </tr>
                            <tr>
                                <th>Présences</th>
                                <td><strong>{{ $data['present'] }}</strong></td>
                            </tr>
                            <tr>
                                <th>Absences</th>
                                <td><strong>{{ $data['total'] - $data['present'] }}</strong></td>
                            </tr>
                            <tr>
                                <th>Taux de Présence</th>
                                <td>
                                    <strong>{{ $data['percentage'] }}%</strong>
                                    <div class="progress mt-2" style="height: 20px;">
                                        <div class="progress-bar {{ $data['percentage'] >= 75 ? 'bg-success' : ($data['percentage'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                             role="progressbar" 
                                             style="width: {{ $data['percentage'] }}%"
                                             aria-valuenow="{{ $data['percentage'] }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="col-md-12">
            <div class="alert alert-info"><i class="bi bi-info-circle"></i> Aucun cours inscrit</div>
        </div>
    @endforelse
</div>
@endsection
