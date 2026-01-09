@extends('layouts.admin')
@section('title', 'Présences par Cours')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Cours - {{ $classroom->name }}</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('attendance.select-year') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<!-- Breadcrumb Info -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle"></i>
            <strong>Année:</strong> {{ $year->name }} | 
            <strong>Filière:</strong> {{ $classroom->name }} | 
            <strong>Étudiants:</strong> {{ $students->count() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>

<!-- Courses Section -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="bi bi-book"></i> Étape 3: Sélectionnez un Cours
                </h5>
            </div>
            <div class="card-body">
                @if($courses->isEmpty())
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Aucun cours assigné à cette classe pour cette année.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Cours</th>
                                    <th>Code</th>
                                    <th>Sessions</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courses as $course)
                                    @php
                                        $sessionCount = \App\Models\ClassSession::where('course_id', $course->id)
                                            ->where('classroom_id', $classroom->id)
                                            ->count();
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $course->name }}</strong>
                                            @if($course->description)
                                                <br>
                                                <small class="text-muted">{{ $course->description }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $course->code ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $sessionCount }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('attendance.view-course', ['courseId' => $course->id, 'year_id' => $year->id, 'classroom_id' => $classroom->id]) }}" 
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-people"></i> Présences
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Students Sidebar -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-people"></i> Étudiants ({{ $students->count() }})
                </h5>
            </div>
            <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                @if($students->isEmpty())
                    <p class="text-muted">Aucun étudiant dans cette classe</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($students as $student)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        <i class="bi bi-person-circle text-primary"></i>
                                        {{ $student->first_name }} {{ $student->last_name }}
                                    </h6>
                                </div>
                                <p class="mb-1">
                                    <small class="text-muted">{{ $student->user->email ?? 'N/A' }}</small>
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
