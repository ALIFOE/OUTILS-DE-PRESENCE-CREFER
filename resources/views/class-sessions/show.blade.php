@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">{{ $classSession->course->name ?? 'Séance' }}</h1>
            <div class="space-x-2">
                <a href="{{ route('class-sessions.edit', $classSession->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Éditer</a>
                <a href="{{ route('class-sessions.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">Retour</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Cours</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $classSession->course->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $classSession->date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Heure</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $classSession->hour->time_slot ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Salle de Classe</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $classSession->classroom->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Statut</p>
                    <p class="text-gray-800 text-lg mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if ($classSession->status === 'completed') bg-green-100 text-green-800
                            @elseif ($classSession->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            {{ $classSession->status }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Durée</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $classSession->duration ?? 'Non définie' }} minutes</p>
                </div>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Description</p>
                <p class="text-gray-800 text-lg mt-1">{{ $classSession->description ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Créée le</p>
                <p class="text-gray-800 text-lg mt-1">{{ $classSession->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('class-sessions.destroy', $classSession->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette séance ?');">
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
