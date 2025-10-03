@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Epreuves</h1>
        <a href="{{ route('admin.epreuves.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Nouvelle épreuve</a>
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
    @endif

    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Matière</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Année</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tél.</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($epreuves as $epreuve)
                    <tr>
                        <td class="px-4 py-2">{{ $epreuve->title }}</td>
                        <td class="px-4 py-2">{{ $epreuve->matiere }}</td>
                        <td class="px-4 py-2">{{ $epreuve->niveau }}</td>
                        <td class="px-4 py-2">{{ $epreuve->annee }}</td>
                        <td class="px-4 py-2">{{ $epreuve->downloads }}</td>
                        <td class="px-4 py-2 text-right space-x-2">
                            <a href="{{ route('admin.epreuves.edit', $epreuve) }}" class="text-blue-600">Modifier</a>
                            <form action="{{ route('admin.epreuves.destroy', $epreuve) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-2" colspan="6">Aucune épreuve.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $epreuves->links() }}</div>
</div>
@endsection
