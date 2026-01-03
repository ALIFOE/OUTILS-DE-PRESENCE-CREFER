@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Éditer les Paramètres</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('settings.update', $setting->id) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="landing_title" class="block text-gray-700 text-sm font-bold mb-2">Titre du Portail</label>
                <input type="text" id="landing_title" name="landing_title" value="{{ old('landing_title', $setting->landing_title[0] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label for="vision_title" class="block text-gray-700 text-sm font-bold mb-2">Titre de Vision</label>
                <input type="text" id="vision_title" name="vision_title" value="{{ old('vision_title', $setting->vision_title[0] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label for="vision_texts" class="block text-gray-700 text-sm font-bold mb-2">Texte de Vision</label>
                <textarea id="vision_texts" name="vision_texts" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('vision_texts', $setting->vision_texts[0] ?? '') }}</textarea>
            </div>

            <div class="mb-6">
                <label for="advantages_title" class="block text-gray-700 text-sm font-bold mb-2">Titre des Avantages</label>
                <input type="text" id="advantages_title" name="advantages_title" value="{{ old('advantages_title', $setting->advantages_title ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label for="tips_title" class="block text-gray-700 text-sm font-bold mb-2">Titre des Conseils</label>
                <input type="text" id="tips_title" name="tips_title" value="{{ old('tips_title', $setting->tips_title ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Mettre à Jour
                </button>
                <a href="{{ route('settings.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
