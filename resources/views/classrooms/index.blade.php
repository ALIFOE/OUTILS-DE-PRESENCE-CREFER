@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Salles de Classe</h1>
        @can('create', App\Models\Classroom::class)
            <a href="{{ route('classrooms.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                + Nouvelle Salle
            </a>
        @endcan
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    @if ($classrooms->isEmpty())
        <div class="text-center py-8">
            <p class="text-gray-500 text-lg">Aucune salle trouvée. <a href="{{ route('classrooms.create') }}" class="text-blue-500 hover:underline">Créer la première</a></p>
        </div>
    @else
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($classrooms as $classroom)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $classroom->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($classroom->description, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @can('view', $classroom)
                                    <a href="{{ route('classrooms.show', $classroom->id) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @endcan
                                @can('update', $classroom)
                                    <a href="{{ route('classrooms.edit', $classroom->id) }}" class="ml-3 text-yellow-600 hover:text-yellow-900">Éditer</a>
                                @endcan
                                @can('delete', $classroom)
                                    <form method="POST" action="{{ route('classrooms.destroy', $classroom->id) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
