@extends('layouts.app')

@section('content')
<div class="container-fluid mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">
                <a href="{{ route('attendance.view-courses', ['year_id' => $year->id, 'classroom_id' => $classroom->id]) }}" 
                   class="btn btn-outline-secondary btn-sm me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Présences - {{ $course->name }}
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
                <strong>Cours:</strong> {{ $course->name }} | 
                <strong>Étudiants:</strong> {{ $students->count() }}
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Sessions -->
    @if($sessions->isNotEmpty())
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-check"></i>
                            Sessions Récentes
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($sessions->take(5) as $session)
                                <div class="col-md-3 mb-2">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body">
                                            <p class="mb-0">
                                                <strong>{{ $session->session_date->format('d/m/Y') }}</strong>
                                            </p>
                                            <small class="text-muted">
                                                {{ $session->session_date->format('H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Attendance Recording Form -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-check"></i>
                        Étape 4: Enregistrer les Présences
                    </h5>
                </div>
                <div class="card-body">
                    @if($students->isEmpty())
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Aucun étudiant dans cette classe.
                        </div>
                    @else
                        <form action="{{ route('attendance.record', ['courseId' => $course->id]) }}" method="POST">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <strong>Date de la Session</strong>
                                    </label>
                                    <input type="date" name="session_date" class="form-control @error('session_date') is-invalid @enderror" 
                                           value="{{ today()->format('Y-m-d') }}" required>
                                    @error('session_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <input type="hidden" name="year_id" value="{{ $year->id }}">
                            <input type="hidden" name="classroom_id" value="{{ $classroom->id }}">

                            <!-- Students Attendance Table -->
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 30%;">Étudiant</th>
                                            <th style="width: 30%;">Email</th>
                                            <th style="width: 25%;">Téléphone</th>
                                            <th style="width: 15%;" class="text-center">Présent</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($students as $student)
                                            @php
                                                $lastAttendance = $attendanceRecords->get($student->id)?->first();
                                                $isPresent = $lastAttendance?->is_student ?? false;
                                            @endphp
                                            <tr>
                                                <td>
                                                    <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                                                </td>
                                                <td>{{ $student->user->email ?? 'N/A' }}</td>
                                                <td>{{ $student->phone ?? '-' }}</td>
                                                <td class="text-center">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="attendance[{{ $student->id }}]" 
                                                               value="1"
                                                               {{ $isPresent ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Quick Actions -->
                            <div class="mb-3">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="checkAll()">
                                    <i class="fas fa-check-double"></i>
                                    Tous Présents
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="uncheckAll()">
                                    <i class="fas fa-times"></i>
                                    Tous Absents
                                </button>
                            </div>

                            <!-- Submit Button -->
                            <div class="mt-4">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i>
                                    Enregistrer les Présences
                                </button>
                                <a href="{{ route('attendance.view-courses', ['year_id' => $year->id, 'classroom_id' => $classroom->id]) }}" 
                                   class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i>
                                    Annuler
                                </a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Statistics -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar"></i>
                        Statistiques de Présence
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $presentCount = $attendanceRecords->filter(function($records) {
                            return $records->first()?->is_student;
                        })->count();
                        $totalCount = $students->count();
                        $attendanceRate = $totalCount > 0 ? round(($presentCount / $totalCount) * 100, 2) : 0;
                    @endphp

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 bg-light text-center">
                                <div class="card-body">
                                    <h4 class="text-success">{{ $presentCount }}</h4>
                                    <p class="mb-0">Étudiants Présents</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-light text-center">
                                <div class="card-body">
                                    <h4 class="text-danger">{{ $totalCount - $presentCount }}</h4>
                                    <p class="mb-0">Étudiants Absents</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-light text-center">
                                <div class="card-body">
                                    <h4 class="text-info">{{ $attendanceRate }}%</h4>
                                    <p class="mb-0">Taux de Présence</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function checkAll() {
        document.querySelectorAll('input[name^="attendance"]').forEach(checkbox => {
            checkbox.checked = true;
        });
    }

    function uncheckAll() {
        document.querySelectorAll('input[name^="attendance"]').forEach(checkbox => {
            checkbox.checked = false;
        });
    }
</script>

<style>
    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
</style>
@endsection
