@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Présence de {{ $attendance->profile->first_name ?? 'N/A' }} {{ $attendance->profile->last_name ?? 'N/A' }}</h1>
            <div class="space-x-2">
                <a href="{{ route('attendances.edit', $attendance->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Éditer</a>
                <a href="{{ route('attendances.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">Retour</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $attendance->date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Statut</p>
                    <p class="text-gray-800 text-lg mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if ($attendance->status === 'present') bg-green-100 text-green-800
                            @elseif ($attendance->status === 'absent') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ $attendance->status }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Heure</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $attendance->hour->time_slot ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Cours</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $attendance->course->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Pratique</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $attendance->practice->name ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Observations</p>
                <p class="text-gray-800 text-lg mt-1">{{ $attendance->observations ?? 'Non définie' }}</p>
            </div>

            <div class="mt-8">
                <p class="text-gray-600 text-sm uppercase font-semibold">Créée le</p>
                <p class="text-gray-800 text-lg mt-1">{{ $attendance->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('attendances.destroy', $attendance->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette présence ?');">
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
