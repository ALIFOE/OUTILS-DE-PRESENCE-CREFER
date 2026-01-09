@extends('layouts.admin')

@section('title', $classroom->name)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>{{ $classroom->name }}</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('classrooms.edit', $classroom->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Éditer
        </a>
        <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

        <div class="bg-white rounded-lg shadow p-8">
            <div>
                <p class="text-gray-600 text-sm uppercase font-semibold">Description</p>
                <p class="text-gray-800 text-lg mt-1">{{ $classroom->description ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Créée le</p>
                <p class="text-gray-800 text-lg mt-1">{{ $classroom->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Dernière Modification</p>
                <p class="text-gray-800 text-lg mt-1">{{ $classroom->updated_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('classrooms.destroy', $classroom->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette salle ?');">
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
