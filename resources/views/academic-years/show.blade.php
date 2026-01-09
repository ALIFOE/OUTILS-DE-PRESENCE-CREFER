@extends('layouts.admin')

@section('title', $academicYear->name)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>{{ $academicYear->name }}</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('academic-years.edit', $academicYear->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Éditer
        </a>
        <a href="{{ route('academic-years.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Statut</p>
                    <p class="text-gray-800 text-lg mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $academicYear->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $academicYear->status }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Début</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $academicYear->start_date ?? 'Non définie' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 mt-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Fin</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $academicYear->end_date ?? 'Non définie' }}</p>
                </div>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Créée le</p>
                <p class="text-gray-800 text-lg mt-1">{{ $academicYear->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Dernière Modification</p>
                <p class="text-gray-800 text-lg mt-1">{{ $academicYear->updated_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('academic-years.destroy', $academicYear->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette année académique ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
