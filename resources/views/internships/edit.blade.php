@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer le Stage</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('internships.update', $internship->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Titre du Stage</label>
                <input type="text" id="title" name="title" value="{{ old('title', $internship->title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('title') border-red-500 @enderror" required>
                @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="company" class="block text-gray-700 text-sm font-bold mb-2">Entreprise</label>
                    <input type="text" id="company" name="company" value="{{ old('company', $internship->company) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('company') border-red-500 @enderror">
                    @error('company') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="place" class="block text-gray-700 text-sm font-bold mb-2">Lieu</label>
                    <input type="text" id="place" name="place" value="{{ old('place', $internship->place) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="startDate" class="block text-gray-700 text-sm font-bold mb-2">Date de Début</label>
                    <input type="date" id="startDate" name="startDate" value="{{ old('startDate', $internship->startDate) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="endDate" class="block text-gray-700 text-sm font-bold mb-2">Date de Fin</label>
                    <input type="date" id="endDate" name="endDate" value="{{ old('endDate', $internship->endDate) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="duration" class="block text-gray-700 text-sm font-bold mb-2">Durée</label>
                    <input type="text" id="duration" name="duration" value="{{ old('duration', $internship->duration) }}" placeholder="Ex: 3 mois" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 mt-6">
                <div>
                    <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('description', $internship->description) }}</textarea>
                </div>

                <div>
                    <label for="report" class="block text-gray-700 text-sm font-bold mb-2">Rapport</label>
                    <textarea id="report" name="report" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('report', $internship->report) }}</textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('internships.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
