@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Gestion des Étudiants</h1>
        </div>
        <div class="col-md-6 text-end">
            @can('create', App\Models\Student::class)
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Ajouter un Étudiant
                </a>
            @endcan
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nom Complet</th>
                        <th>Matricule</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td><strong>{{ $student->full_name }}</strong></td>
                            <td>{{ $student->registration_number }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'danger' }}">
                                    {{ $student->status }}
                                </span>
                            </td>
                            <td>
                                @can('view', $student)
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">Voir</a>
                                @endcan
                                @can('update', $student)
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Éditer</a>
                                @endcan
                                @can('delete', $student)
                                    <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Aucun étudiant trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $students->links() }}
    </div>
</div>
@endsection
