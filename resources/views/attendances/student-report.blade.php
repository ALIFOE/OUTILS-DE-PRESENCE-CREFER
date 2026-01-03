@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Rapport de Présence</h1>
            <p class="text-muted">Étudiant: {{ $student->full_name }}</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    <div class="row">
        @forelse($attendanceStats as $courseId => $data)
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $data['course']->name }}</h5>
                        <p class="text-muted">Code: {{ $data['course']->code }}</p>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th>Total des Séances</th>
                                <td><strong>{{ $data['total'] }}</strong></td>
                            </tr>
                            <tr>
                                <th>Présences</th>
                                <td><strong>{{ $data['present'] }}</strong></td>
                            </tr>
                            <tr>
                                <th>Taux de Présence</th>
                                <td>
                                    <strong>{{ $data['percentage'] }}%</strong>
                                    <div class="progress mt-2">
                                        <div class="progress-bar {{ $data['percentage'] >= 75 ? 'bg-success' : ($data['percentage'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                             role="progressbar" 
                                             style="width: {{ $data['percentage'] }}%">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="alert alert-info">Aucun cours inscrit</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
