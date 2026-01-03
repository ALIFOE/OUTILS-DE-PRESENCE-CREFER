@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Paramètres</h1>
        @if (!$settings->first())
            <a href="{{ route('settings.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                + Nouveau Paramètre
            </a>
        @endif
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    @if ($settings->isEmpty())
        <div class="text-center py-8">
            <p class="text-gray-500 text-lg">Aucun paramètre trouvé. <a href="{{ route('settings.create') }}" class="text-blue-500 hover:underline">Créer le premier</a></p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8">
            @foreach ($settings as $setting)
                <div class="mb-8 pb-8 border-b">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">{{ $setting->id }}</h2>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <p class="text-gray-600 text-sm uppercase font-semibold">Titre du Portail</p>
                            <p class="text-gray-800">{{ $setting->landing_title[0] ?? 'Non défini' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm uppercase font-semibold">Titre de Vision</p>
                            <p class="text-gray-800">{{ $setting->vision_title[0] ?? 'Non défini' }}</p>
                        </div>
                    </div>
                    <div class="mt-4 space-x-2">
                        <a href="{{ route('settings.edit', $setting->id) }}" class="text-yellow-600 hover:text-yellow-900">Éditer</a>
                        <form method="POST" action="{{ route('settings.destroy', $setting->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
