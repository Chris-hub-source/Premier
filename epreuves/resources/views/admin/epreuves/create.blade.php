@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Nouvelle épreuve</h1>
    <form action="{{ route('admin.epreuves.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Titre</label>
            <input name="title" value="{{ old('title') }}" class="border w-full p-2 rounded" required>
            @error('title')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Description</label>
            <textarea name="description" class="border w-full p-2 rounded">{{ old('description') }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Matière</label>
                <input name="matiere" value="{{ old('matiere') }}" class="border w-full p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Filière</label>
                <input name="filiere" value="{{ old('filiere') }}" class="border w-full p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Niveau</label>
                <input name="niveau" value="{{ old('niveau') }}" class="border w-full p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Année</label>
                <input type="number" name="annee" value="{{ old('annee') }}" class="border w-full p-2 rounded">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Fichier (pdf, doc, docx, zip)</label>
            <input type="file" name="file" class="border w-full p-2 rounded" required>
            @error('file')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center space-x-2">
            <input type="checkbox" name="is_public" value="1" checked>
            <span>Public</span>
        </div>
        <div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Créer</button>
            <a href="{{ route('admin.epreuves.index') }}" class="ml-2">Annuler</a>
        </div>
    </form>
</div>
@endsection
