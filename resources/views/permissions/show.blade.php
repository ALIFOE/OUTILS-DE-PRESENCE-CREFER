@extends('layouts.admin')

@section('title', $permission->title)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>{{ $permission->title }}</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Éditer
        </a>
        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Début</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $permission->start_date ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Fin</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $permission->end_date ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Nombre de Jours</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $permission->number_of_days ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Active</p>
                    <p class="text-gray-800 text-lg mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $permission->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $permission->is_active ? 'Oui' : 'Non' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="mt-8 border-t pt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Description</p>
                <p class="text-gray-800 mt-1">{{ $permission->description ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Observations</p>
                <p class="text-gray-800 mt-1">{{ $permission->observations ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('permissions.destroy', $permission->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette permission ?');">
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
