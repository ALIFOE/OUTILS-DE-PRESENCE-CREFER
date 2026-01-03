@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer l'Inscription</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile-academic-years.update', $profileAcademicYear->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="student_id" class="block text-gray-700 text-sm font-bold mb-2">Profil/Étudiant</label>
                <select id="student_id" name="student_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('student_id') border-red-500 @enderror" required>
                    <option value="">Sélectionner</option>
                    @forelse ($profiles as $profile)
                        <option value="{{ $profile->id }}" {{ old('student_id', $profileAcademicYear->student_id) == $profile->id ? 'selected' : '' }}>{{ $profile->first_name }} {{ $profile->last_name }}</option>
                    @empty
                    @endforelse
                </select>
                @error('student_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="academic_year_id" class="block text-gray-700 text-sm font-bold mb-2">Année Académique</label>
                <select id="academic_year_id" name="academic_year_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('academic_year_id') border-red-500 @enderror" required>
                    <option value="">Sélectionner</option>
                    @forelse ($academicYears as $year)
                        <option value="{{ $year->id }}" {{ old('academic_year_id', $profileAcademicYear->academic_year_id) == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                    @empty
                    @endforelse
                </select>
                @error('academic_year_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="cycle_id" class="block text-gray-700 text-sm font-bold mb-2">Cycle</label>
                <select id="cycle_id" name="cycle_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="">Sélectionner</option>
                    @forelse ($cycles as $cycle)
                        <option value="{{ $cycle->id }}" {{ old('cycle_id', $profileAcademicYear->cycle_id) == $cycle->id ? 'selected' : '' }}>{{ $cycle->name }}</option>
                    @empty
                    @endforelse
                </select>
            </div>

            <div class="mb-6">
                <label for="class_id" class="block text-gray-700 text-sm font-bold mb-2">Salle de Classe</label>
                <select id="class_id" name="class_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="">Sélectionner</option>
                    @forelse ($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" {{ old('class_id', $profileAcademicYear->class_id) == $classroom->id ? 'selected' : '' }}>{{ $classroom->name }}</option>
                    @empty
                    @endforelse
                </select>
            </div>

            <div class="mb-6">
                <label for="enrollmentStatus" class="block text-gray-700 text-sm font-bold mb-2">Statut d'Inscription</label>
                <select id="enrollmentStatus" name="enrollmentStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="pending" {{ old('enrollmentStatus', $profileAcademicYear->enrollmentStatus) == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="enrolled" {{ old('enrollmentStatus', $profileAcademicYear->enrollmentStatus) == 'enrolled' ? 'selected' : '' }}>Inscrit</option>
                    <option value="active" {{ old('enrollmentStatus', $profileAcademicYear->enrollmentStatus) == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="completed" {{ old('enrollmentStatus', $profileAcademicYear->enrollmentStatus) == 'completed' ? 'selected' : '' }}>Complété</option>
                </select>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('profile-academic-years.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
