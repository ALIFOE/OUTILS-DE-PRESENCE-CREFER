@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>{{ $course->name }}</h1>
            <p class="text-muted">Code: {{ $course->code }}</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Éditer</a>
            <a href="{{ route('attendance.course-report', $course) }}" class="btn btn-info">Rapport Présence</a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5>Informations du Cours</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Description</th>
                            <td>{{ $course->description ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Durée</th>
                            <td>{{ $course->duration_hours }} heures</td>
                        </tr>
                        <tr>
                            <th>Date de Début</th>
                            <td>{{ $course->start_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Date de Fin</th>
                            <td>{{ $course->end_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                <span class="badge bg-{{ $course->status === 'ongoing' ? 'success' : 'info' }}">
                                    {{ $course->status }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5>Séances de Cours</h5>
                    <a href="{{ route('courses.sessions.create', $course) }}" class="btn btn-sm btn-primary">Ajouter une Séance</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Lieu</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($classSessions as $session)
                                    <tr>
                                        <td>{{ $session->session_date->format('d/m/Y') }}</td>
                                        <td>{{ $session->start_time }} - {{ $session->end_time }}</td>
                                        <td>{{ $session->location ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $session->status }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('attendance.index', $session) }}" class="btn btn-sm btn-success">Présence</a>
                                            <a href="{{ route('class-sessions.edit', $session) }}" class="btn btn-sm btn-warning">Éditer</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3">Aucune séance créée</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{ $classSessions->links() }}
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5>Étudiants Inscrits</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom Complet</th>
                                    <th>Matricule</th>
                                    <th>Email</th>
                                    <th>Statut d'Inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    <tr>
                                        <td>{{ $student->full_name }}</td>
                                        <td>{{ $student->registration_number }}</td>
                                        <td>{{ $student->email }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $student->pivot->enrollment_status }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">Voir</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3">Aucun étudiant inscrit</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection
