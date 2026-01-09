@extends('layouts.admin')

@section('title', $student->full_name)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>{{ $student->full_name }}</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Éditer
        </a>
        <a href="{{ route('attendance.student-report', $student) }}" class="btn btn-info">
            <i class="bi bi-graph-up"></i> Rapport Présence
        </a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-light">
                    <h5>Informations Personnelles</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Prénom</th>
                            <td>{{ $student->first_name }}</td>
                        </tr>
                        <tr>
                            <th>Nom</th>
                            <td>{{ $student->last_name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $student->email }}</td>
                        </tr>
                        <tr>
                            <th>Téléphone</th>
                            <td>{{ $student->phone ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Matricule</th>
                            <td><strong>{{ $student->registration_number }}</strong></td>
                        </tr>
                        <tr>
                            <th>Date de Naissance</th>
                            <td>{{ $student->date_of_birth?->format('d/m/Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Adresse</th>
                            <td>{{ $student->address ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Ville</th>
                            <td>{{ $student->city ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Code Postal</th>
                            <td>{{ $student->postal_code ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Date d'Inscription</th>
                            <td>{{ $student->enrollment_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'danger' }}">
                                    {{ $student->status }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5>Cours Inscrits</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Cours</th>
                                    <th>Code</th>
                                    <th>Statut</th>
                                    <th>Date d'Inscription</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($student->courses as $course)
                                    <tr>
                                        <td>{{ $course->name }}</td>
                                        <td>{{ $course->code }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $course->pivot->enrollment_status }}</span>
                                        </td>
                                        <td>{{ $course->pivot->enrollment_date->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Aucun cours inscrit</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
