@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">{{ $course->name }}</h1>
            <p class="text-muted">
                <strong>Code:</strong> {{ $course->code }} | 
                <strong>Durée:</strong> {{ $course->duration_hours }}h |
                <strong>Étudiants:</strong> {{ $students->count() }}
            </p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('teacher.courses') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <a href="{{ route('teacher.attendance-report', $course->id) }}" class="btn btn-success">
                <i class="fas fa-chart-bar"></i> Rapport
            </a>
        </div>
    </div>

    <!-- Course Info -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5>Description</h5>
                    <p>{{ $course->description ?? 'Aucune description disponible' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sessions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sessions du Cours</h5>
                </div>
                <div class="card-body">
                    @if ($sessions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Heure</th>
                                        <th>Lieu</th>
                                        <th>Statut</th>
                                        <th>Présences Enregistrées</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sessions as $session)
                                    <tr>
                                        <td>{{ $session->session_date->format('d/m/Y') }}</td>
                                        <td>{{ $session->start_time }} - {{ $session->end_time }}</td>
                                        <td>{{ $session->location ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $session->status === 'completed' ? 'success' : 'warning' }}">
                                                {{ ucfirst($session->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $session->attendances->count() }} / {{ $students->count() }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                                                    data-bs-target="#attendanceModal{{ $session->id }}">
                                                <i class="fas fa-clipboard-check"></i> Présences
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Attendance Modal -->
                                    <div class="modal fade" id="attendanceModal{{ $session->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Présences - {{ $session->session_date->format('d/m/Y') }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form class="attendance-form" data-session-id="{{ $session->id }}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="table-responsive">
                                                            <table class="table">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th>Étudiant</th>
                                                                        <th>Statut</th>
                                                                        <th>Remarques</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($students as $student)
                                                                    @php
                                                                        $attendance = $session->attendances
                                                                            ->where('student_id', $student->id)
                                                                            ->first();
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                                                        <td>
                                                                            <select name="attendance[{{ $loop->index }}][status]" class="form-select form-select-sm">
                                                                                <option value="">-- Sélectionner --</option>
                                                                                <option value="present" {{ $attendance?->status === 'present' ? 'selected' : '' }}>Présent</option>
                                                                                <option value="absent" {{ $attendance?->status === 'absent' ? 'selected' : '' }}>Absent</option>
                                                                                <option value="late" {{ $attendance?->status === 'late' ? 'selected' : '' }}>Retard</option>
                                                                                <option value="excused" {{ $attendance?->status === 'excused' ? 'selected' : '' }}>Justifié</option>
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="attendance[{{ $loop->index }}][remarks]" class="form-control form-control-sm"
                                                                                   value="{{ $attendance?->remarks ?? '' }}" placeholder="Remarques...">
                                                                        </td>
                                                                    </tr>
                                                                    <input type="hidden" name="attendance[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Aucune session définie pour ce cours.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Students List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Liste des Étudiants ({{ $students->count() }})</h5>
                </div>
                <div class="card-body">
                    @if ($students->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Matricule</th>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($students as $student)
                                    <tr>
                                        <td><strong>{{ $student->registration_number }}</strong></td>
                                        <td>{{ $student->last_name }}</td>
                                        <td>{{ $student->first_name }}</td>
                                        <td>{{ $student->email }}</td>
                                        <td>{{ $student->phone }}</td>
                                        <td>
                                            <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'danger' }}">
                                                {{ ucfirst($student->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Aucun étudiant inscrit à ce cours.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.attendance-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const sessionId = form.dataset.sessionId;
        const formData = new FormData(form);
        const attendance = [];

        for (let i = 0; i < formData.getAll('attendance[0][student_id]').length; i++) {
            const studentId = formData.get(`attendance[${i}][student_id]`);
            const status = formData.get(`attendance[${i}][status]`);
            const remarks = formData.get(`attendance[${i}][remarks]`);

            if (status) {
                attendance.push({ student_id: studentId, status, remarks });
            }
        }

        try {
            const response = await fetch(`{{ url('teacher/sessions') }}/${sessionId}/attendance`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ attendance })
            });

            const data = await response.json();
            if (data.success) {
                alert('Présences enregistrées avec succès!');
                form.closest('.modal').querySelector('.btn-close').click();
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'enregistrement');
        }
    });
});
</script>
@endsection
