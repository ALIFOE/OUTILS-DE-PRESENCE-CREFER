@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer l'Année Académique</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('academic-years.update', $academicYear->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nom de l'Année</label>
                <input type="text" id="name" name="name" value="{{ old('name', $academicYear->name) }}" placeholder="Ex: 2024-2025" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Statut</label>
                <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="pending" {{ old('status', $academicYear->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="active" {{ old('status', $academicYear->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="closed" {{ old('status', $academicYear->status) == 'closed' ? 'selected' : '' }}>Fermée</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="start_date" class="block text-gray-700 text-sm font-bold mb-2">Date de Début</label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $academicYear->start_date) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label for="end_date" class="block text-gray-700 text-sm font-bold mb-2">Date de Fin</label>
                <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $academicYear->end_date) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('academic-years.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
