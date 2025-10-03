@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Modifier l'épreuve</h1>
    <form action="{{ route('admin.epreuves.update', $epreuve) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium">Titre</label>
            <input name="title" value="{{ old('title', $epreuve->title) }}" class="border w-full p-2 rounded" required>
            @error('title')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Description</label>
            <textarea name="description" class="border w-full p-2 rounded">{{ old('description', $epreuve->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Matière</label>
                <input name="matiere" value="{{ old('matiere', $epreuve->matiere) }}" class="border w-full p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Filière</label>
                <input name="filiere" value="{{ old('filiere', $epreuve->filiere) }}" class="border w-full p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Niveau</label>
                <input name="niveau" value="{{ old('niveau', $epreuve->niveau) }}" class="border w-full p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Année</label>
                <input type="number" name="annee" value="{{ old('annee', $epreuve->annee) }}" class="border w-full p-2 rounded">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Remplacer le fichier (optionnel)</label>
            <input type="file" name="file" class="border w-full p-2 rounded">
            @if($epreuve->file_path)
                <p class="text-sm text-gray-600 mt-1">Fichier actuel: {{ $epreuve->file_path }}</p>
            @endif
            @error('file')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center space-x-2">
            <input type="checkbox" name="is_public" value="1" {{ old('is_public', $epreuve->is_public) ? 'checked' : '' }}>
            <span>Public</span>
        </div>
        <div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer</button>
            <a href="{{ route('admin.epreuves.index') }}" class="ml-2">Annuler</a>
        </div>
    </form>
</div>
@endsection
