@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">{{ $profile->first_name }} {{ $profile->last_name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('profiles.edit', $profile->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Éditer</a>
                <a href="{{ route('profiles.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">Retour</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Email</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->email ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Téléphone</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->phone ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Type</p>
                    <p class="text-gray-800 text-lg mt-1"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $profile->user_type }}</span></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Sexe</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->sex ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date de Naissance</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->dob ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Lieu de Naissance</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->pob ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Nationalité</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->nationality ?? 'Non définie' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Préfecture</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->prefecture ?? 'Non définie' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 mt-8 border-t pt-8">
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Dernier Diplôme</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->last_degree ?? 'Non défini' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm uppercase font-semibold">Date du Diplôme</p>
                    <p class="text-gray-800 text-lg mt-1">{{ $profile->degree_date ?? 'Non définie' }}</p>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t">
                <form method="POST" action="{{ route('profiles.destroy', $profile->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce profil ?');">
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
