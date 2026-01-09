@extends('layouts.admin')

@section('title', $cycle->name)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>{{ $cycle->name }}</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('cycles.edit', $cycle->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Éditer
        </a>
        <a href="{{ route('cycles.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Début</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $cycle->start_date ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Fin</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $cycle->end_date ?? 'Non définie' }}</p>
                </div>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Description</p>
                <p class="text-gray-800 text-lg mt-1">{{ $cycle->description ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Créé le</p>
                <p class="text-gray-800 text-lg mt-1">{{ $cycle->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Dernier Modification</p>
                <p class="text-gray-800 text-lg mt-1">{{ $cycle->updated_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('cycles.destroy', $cycle->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cycle ?');">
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
