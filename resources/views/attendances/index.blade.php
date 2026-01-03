@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Gestion de la Présence</h1>
            <p class="text-muted">
                Cours: {{ $classSession->course->name }} <br>
                Date: {{ $classSession->session_date->format('d/m/Y') }} - 
                {{ $classSession->start_time }} à {{ $classSession->end_time }}
            </p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('courses.show', $classSession->course) }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Erreurs:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-light">
            <h5>Étudiants et Présence</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('attendance.bulk', $classSession) }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nom Complet</th>
                                <th>Matricule</th>
                                <th>Statut</th>
                                <th>Remarques</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($course->students()->where('course_student.enrollment_status', 'active')->get() as $student)
                                <tr>
                                    <td>{{ $student->full_name }}</td>
                                    <td>{{ $student->registration_number }}</td>
                                    <td>
                                        @php
                                            $attendance = $attendances->firstWhere('student_id', $student->id);
                                            $currentStatus = $attendance?->status ?? 'absent';
                                        @endphp
                                        <select name="attendances[{{ $loop->index }}][student_id]" style="display:none;">
                                            <option value="{{ $student->id }}"></option>
                                        </select>
                                        <select name="attendances[{{ $loop->index }}][status]" class="form-select form-select-sm">
                                            <option value="absent" {{ $currentStatus === 'absent' ? 'selected' : '' }}>Absent</option>
                                            <option value="present" {{ $currentStatus === 'present' ? 'selected' : '' }}>Présent</option>
                                            <option value="late" {{ $currentStatus === 'late' ? 'selected' : '' }}>Retard</option>
                                            <option value="excused" {{ $currentStatus === 'excused' ? 'selected' : '' }}>Justifié</option>
                                        </select>
                                        <input type="hidden" name="attendances[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" placeholder="Remarques..." value="{{ $attendance?->remarks ?? '' }}" disabled>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3">Aucun étudiant inscrit à ce cours</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-success">Enregistrer la Présence</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
