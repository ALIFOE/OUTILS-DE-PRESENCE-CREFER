@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Stages</h1>
        @can('create', App\Models\Internship::class)
            <a href="{{ route('internships.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                + Nouveau Stage
            </a>
        @endcan
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    @if ($internships->isEmpty())
        <div class="text-center py-8">
            <p class="text-gray-500 text-lg">Aucun stage trouvé. <a href="{{ route('internships.create') }}" class="text-blue-500 hover:underline">Créer le premier</a></p>
        </div>
    @else
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entreprise</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Début</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($internships as $internship)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $internship->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $internship->company }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $internship->startDate }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $internship->endDate }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $internship->duration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @can('view', $internship)
                                    <a href="{{ route('internships.show', $internship->id) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @endcan
                                @can('update', $internship)
                                    <a href="{{ route('internships.edit', $internship->id) }}" class="ml-3 text-yellow-600 hover:text-yellow-900">Éditer</a>
                                @endcan
                                @can('delete', $internship)
                                    <form method="POST" action="{{ route('internships.destroy', $internship->id) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                                    </form>
                                @endcan
                            </td>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
