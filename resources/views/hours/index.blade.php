@extends('layouts.admin')
@section('title', 'Créneaux Horaires')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Gestion des Créneaux Horaires</h1>
    </div>
    <div class="col-md-6 text-end">
        @can('create', App\Models\Hour::class)
            <a href="{{ route('hours.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouveau Créneau</a>
        @endcan
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($hours->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Aucun créneau trouvé. <a href="{{ route('hours.create') }}" class="alert-link">Créer le premier</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Créneau Horaire</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($hours as $hour)
                    <tr>
                        <td>{{ $hour->time_slot }}</td>
                        <td>
                            @can('view', $hour)
                                <a href="{{ route('hours.show', $hour->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                            @endcan
                            @can('update', $hour)
                                <a href="{{ route('hours.edit', $hour->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                            @endcan
                            @can('delete', $hour)
                                <form method="POST" action="{{ route('hours.destroy', $hour->id) }}" class="d-inline">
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
