@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer la Pratique</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('practices.update', $practice->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nom de la Pratique</label>
                <input type="text" id="name" name="name" value="{{ old('name', $practice->name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $practice->date) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="start_date" class="block text-gray-700 text-sm font-bold mb-2">Date de Début</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $practice->start_date) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="end_date" class="block text-gray-700 text-sm font-bold mb-2">Date de Fin</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $practice->end_date) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="practiceType" class="block text-gray-700 text-sm font-bold mb-2">Type de Pratique</label>
                    <input type="text" id="practiceType" name="practiceType" value="{{ old('practiceType', $practice->practiceType) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="practiceStatus" class="block text-gray-700 text-sm font-bold mb-2">Statut</label>
                    <select id="practiceStatus" name="practiceStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <option value="pending" {{ old('practiceStatus', $practice->practiceStatus) == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="in_progress" {{ old('practiceStatus', $practice->practiceStatus) == 'in_progress' ? 'selected' : '' }}>En cours</option>
                        <option value="completed" {{ old('practiceStatus', $practice->practiceStatus) == 'completed' ? 'selected' : '' }}>Complétée</option>
                    </select>
                </div>

                <div>
                    <label for="practiceLocation" class="block text-gray-700 text-sm font-bold mb-2">Lieu</label>
                    <input type="text" id="practiceLocation" name="practiceLocation" value="{{ old('practiceLocation', $practice->practiceLocation) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 mt-6">
                <div>
                    <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('description', $practice->description) }}</textarea>
                </div>

                <div>
                    <label for="notes" class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                    <textarea id="notes" name="notes" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('notes', $practice->notes) }}</textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('practices.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
