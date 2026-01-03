@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">{{ $internship->title }}</h1>
            <div class="space-x-2">
                <a href="{{ route('internships.edit', $internship->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Éditer</a>
                <a href="{{ route('internships.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">Retour</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Entreprise</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $internship->company ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Lieu</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $internship->place ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Début</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $internship->startDate ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Fin</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $internship->endDate ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Durée</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $internship->duration ?? 'Non définie' }}</p>
                </div>
            </div>

            <div class="mt-8 border-t pt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Description</p>
                <p class="text-gray-800 mt-1">{{ $internship->description ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Rapport</p>
                <p class="text-gray-800 mt-1">{{ $internship->report ?? 'Non défini' }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('internships.destroy', $internship->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?');">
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
