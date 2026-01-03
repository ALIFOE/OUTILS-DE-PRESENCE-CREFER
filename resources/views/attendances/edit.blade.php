@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer la Présence</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('attendances.update', $attendance->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="target_id" class="block text-gray-700 text-sm font-bold mb-2">Étudiant</label>
                    <select id="target_id" name="target_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('target_id') border-red-500 @enderror" required>
                        <option value="">Sélectionner</option>
                        @forelse ($profiles as $profile)
                            <option value="{{ $profile->id }}" {{ old('target_id', $attendance->target_id) == $profile->id ? 'selected' : '' }}>{{ $profile->first_name }} {{ $profile->last_name }}</option>
                        @empty
                        @endforelse
                    </select>
                    @error('target_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('date') border-red-500 @enderror" required>
                    @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="course_id" class="block text-gray-700 text-sm font-bold mb-2">Cours</label>
                    <select id="course_id" name="course_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        @forelse ($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id', $attendance->course_id) == $course->id ? 'selected' : '' }}>{{ $course->name ?? 'N/A' }}</option>
                        @empty
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="practice_id" class="block text-gray-700 text-sm font-bold mb-2">Pratique</label>
                    <select id="practice_id" name="practice_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        @forelse ($practices as $practice)
                            <option value="{{ $practice->id }}" {{ old('practice_id', $attendance->practice_id) == $practice->id ? 'selected' : '' }}>{{ $practice->name ?? 'N/A' }}</option>
                        @empty
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="hour_id" class="block text-gray-700 text-sm font-bold mb-2">Heure</label>
                    <select id="hour_id" name="hour_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        @forelse ($hours as $hour)
                            <option value="{{ $hour->id }}" {{ old('hour_id', $attendance->hour_id) == $hour->id ? 'selected' : '' }}>{{ $hour->time_slot ?? 'N/A' }}</option>
                        @empty
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Statut</label>
                    <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                        <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>Présent</option>
                        <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>Absent</option>
                        <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>Retard</option>
                        <option value="justified" {{ old('status', $attendance->status) == 'justified' ? 'selected' : '' }}>Justifié</option>
                    </select>
                </div>
            </div>

            <div class="mt-6">
                <label for="observations" class="block text-gray-700 text-sm font-bold mb-2">Observations</label>
                <textarea id="observations" name="observations" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('observations', $attendance->observations) }}</textarea>
            </div>

            <div class="mt-8 flex gap-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('attendances.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
