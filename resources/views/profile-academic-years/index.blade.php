@extends('layouts.admin')
@section('title', 'Inscriptions')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Inscriptions</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\ProfileAcademicYear::class)
            <a href="{{ route('profile-academic-years.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouvelle Inscription</a>
        @endcan
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($profileAcademicYears->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucune inscription trouvée. <a href="{{ route('profile-academic-years.create') }}" class="alert-link">Créer la première</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Profil</th>
                    <th>Année</th>
                    <th>Cycle</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($profileAcademicYears as $registration)
                    <tr>
                        <td>{{ $registration->profile->first_name ?? 'N/A' }} {{ $registration->profile->last_name ?? 'N/A' }}</td>
                        <td>{{ $registration->academicYear->name ?? 'N/A' }}</td>
                        <td>{{ $registration->cycle->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-info">
                                {{ $registration->enrollmentStatus }}
                            </span>
                        </td>
                        <td>
                            @can('view', $registration)
                                <a href="{{ route('profile-academic-years.show', $registration->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                            @endcan
                            @can('update', $registration)
                                <a href="{{ route('profile-academic-years.edit', $registration->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                            @endcan
                            @can('delete', $registration)
                                <form method="POST" action="{{ route('profile-academic-years.destroy', $registration->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')"><i class="bi bi-trash"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
