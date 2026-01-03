@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer l'Événement Étudiant</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('student-events.update', $studentEvent->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="student_id" class="block text-gray-700 text-sm font-bold mb-2">Étudiant</label>
                <select id="student_id" name="student_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('student_id') border-red-500 @enderror" required>
                    <option value="">Sélectionner</option>
                    @forelse ($profiles as $profile)
                        <option value="{{ $profile->id }}" {{ old('student_id', $studentEvent->student_id) == $profile->id ? 'selected' : '' }}>{{ $profile->first_name }} {{ $profile->last_name }}</option>
                    @empty
                    @endforelse
                </select>
                @error('student_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Titre</label>
                <input type="text" id="title" name="title" value="{{ old('title', $studentEvent->title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('title') border-red-500 @enderror" required>
                @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                <input type="date" id="date" name="date" value="{{ old('date', $studentEvent->date->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('date') border-red-500 @enderror" required>
                @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="type" class="block text-gray-700 text-sm font-bold mb-2">Type d'Événement</label>
                <select id="type" name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="academic" {{ old('type', $studentEvent->type) == 'academic' ? 'selected' : '' }}>Académique</option>
                    <option value="sports" {{ old('type', $studentEvent->type) == 'sports' ? 'selected' : '' }}>Sports</option>
                    <option value="cultural" {{ old('type', $studentEvent->type) == 'cultural' ? 'selected' : '' }}>Culturel</option>
                    <option value="social" {{ old('type', $studentEvent->type) == 'social' ? 'selected' : '' }}>Social</option>
                    <option value="other" {{ old('type', $studentEvent->type) == 'other' ? 'selected' : '' }}>Autre</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="location" class="block text-gray-700 text-sm font-bold mb-2">Lieu</label>
                <input type="text" id="location" name="location" value="{{ old('location', $studentEvent->location) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Statut</label>
                <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="pending" {{ old('status', $studentEvent->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="ongoing" {{ old('status', $studentEvent->status) == 'ongoing' ? 'selected' : '' }}>En cours</option>
                    <option value="completed" {{ old('status', $studentEvent->status) == 'completed' ? 'selected' : '' }}>Complété</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('description', $studentEvent->description) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('student-events.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
