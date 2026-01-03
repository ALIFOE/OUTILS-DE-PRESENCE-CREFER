@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer le Profil</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profiles.update', $profile->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="first_name" class="block text-gray-700 text-sm font-bold mb-2">Prénom</label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $profile->first_name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('first_name') border-red-500 @enderror">
                    @error('first_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="last_name" class="block text-gray-700 text-sm font-bold mb-2">Nom</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $profile->last_name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('last_name') border-red-500 @enderror">
                    @error('last_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror">
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Téléphone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="sex" class="block text-gray-700 text-sm font-bold mb-2">Sexe</label>
                    <select id="sex" name="sex" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <option value="M" {{ old('sex', $profile->sex) == 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ old('sex', $profile->sex) == 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>
                </div>

                <div>
                    <label for="dob" class="block text-gray-700 text-sm font-bold mb-2">Date de Naissance</label>
                    <input type="date" id="dob" name="dob" value="{{ old('dob', $profile->dob) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="pob" class="block text-gray-700 text-sm font-bold mb-2">Lieu de Naissance</label>
                    <input type="text" id="pob" name="pob" value="{{ old('pob', $profile->pob) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="nationality" class="block text-gray-700 text-sm font-bold mb-2">Nationalité</label>
                    <input type="text" id="nationality" name="nationality" value="{{ old('nationality', $profile->nationality) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="user_type" class="block text-gray-700 text-sm font-bold mb-2">Type d'Utilisateur</label>
                    <select id="user_type" name="user_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="student" {{ old('user_type', $profile->user_type) == 'student' ? 'selected' : '' }}>Étudiant</option>
                        <option value="teacher" {{ old('user_type', $profile->user_type) == 'teacher' ? 'selected' : '' }}>Enseignant</option>
                        <option value="admin" {{ old('user_type', $profile->user_type) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                    </select>
                </div>

                <div>
                    <label for="cycle_id" class="block text-gray-700 text-sm font-bold mb-2">Cycle</label>
                    <select id="cycle_id" name="cycle_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        @forelse ($cycles as $cycle)
                            <option value="{{ $cycle->id }}" {{ old('cycle_id', $profile->cycle_id) == $cycle->id ? 'selected' : '' }}>{{ $cycle->name }}</option>
                        @empty
                        @endforelse
                    </select>
                </div>

                <div>
                    <label for="classroom_id" class="block text-gray-700 text-sm font-bold mb-2">Salle de Classe</label>
                    <select id="classroom_id" name="classroom_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        @forelse ($classrooms as $classroom)
                            <option value="{{ $classroom->id }}" {{ old('classroom_id', $profile->classroom_id) == $classroom->id ? 'selected' : '' }}>{{ $classroom->name }}</option>
                        @empty
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 mt-6">
                <div>
                    <label for="prefecture" class="block text-gray-700 text-sm font-bold mb-2">Préfecture</label>
                    <input type="text" id="prefecture" name="prefecture" value="{{ old('prefecture', $profile->prefecture) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="last_degree" class="block text-gray-700 text-sm font-bold mb-2">Dernier Diplôme</label>
                    <input type="text" id="last_degree" name="last_degree" value="{{ old('last_degree', $profile->last_degree) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label for="degree_date" class="block text-gray-700 text-sm font-bold mb-2">Date du Diplôme</label>
                    <input type="date" id="degree_date" name="degree_date" value="{{ old('degree_date', $profile->degree_date) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('profiles.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
