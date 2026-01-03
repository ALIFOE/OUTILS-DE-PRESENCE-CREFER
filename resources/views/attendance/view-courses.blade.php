@extends('layouts.app')

@section('content')
<div class="container-fluid mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">
                <a href="{{ route('attendance.select-year') }}" class="btn btn-outline-secondary btn-sm me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Cours - {{ $classroom->name }}
            </h1>
        </div>
    </div>

    <!-- Breadcrumb Info -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle"></i>
                <strong>Année:</strong> {{ $year->name }} | 
                <strong>Filière:</strong> {{ $classroom->name }} | 
                <strong>Étudiants:</strong> {{ $students->count() }}
            </div>
        </div>
    </div>

    <!-- Courses Section -->
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-book"></i>
                        Étape 3: Sélectionnez un Cours
                    </h5>
                </div>
                <div class="card-body">
                    @if($courses->isEmpty())
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Aucun cours assigné à cette classe pour cette année.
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
                                                    <i class="fas fa-users"></i>
                                                    Présences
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
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-users"></i>
                        Étudiants ({{ $students->count() }})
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
                                            <i class="fas fa-user-circle text-primary"></i>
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
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
</style>
@endsection
