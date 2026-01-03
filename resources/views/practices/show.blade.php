@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">{{ $practice->name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('practices.edit', $practice->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Éditer</a>
                <a href="{{ route('practices.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">Retour</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Type</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $practice->practiceType ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Statut</p>
                    <p class="text-gray-800 text-lg mt-1"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $practice->practiceStatus }}</span></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $practice->date ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Lieu</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $practice->practiceLocation ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Début</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $practice->start_date ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Fin</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $practice->end_date ?? 'Non définie' }}</p>
                </div>
            </div>

            <div class="mt-8 border-t pt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Description</p>
                <p class="text-gray-800 mt-1">{{ $practice->description ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Notes</p>
                <p class="text-gray-800 mt-1">{{ $practice->notes ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('practices.destroy', $practice->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette pratique ?');">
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
