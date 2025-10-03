@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Télécharger des épreuves</h1>

    <form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Recherche..." class="border p-2 rounded">
        <input type="text" name="matiere" value="{{ request('matiere') }}" placeholder="Matière" class="border p-2 rounded">
        <input type="text" name="filiere" value="{{ request('filiere') }}" placeholder="Filière" class="border p-2 rounded">
        <input type="text" name="niveau" value="{{ request('niveau') }}" placeholder="Niveau" class="border p-2 rounded">
        <input type="number" name="annee" value="{{ request('annee') }}" placeholder="Année" class="border p-2 rounded">
        <button class="bg-blue-600 text-white px-4 py-2 rounded md:col-span-5">Rechercher</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @forelse($epreuves as $epreuve)
            <div class="border rounded p-4 bg-white shadow">
                <h2 class="font-semibold text-lg">{{ $epreuve->title }}</h2>
                <p class="text-sm text-gray-600">{{ $epreuve->matiere }} • {{ $epreuve->niveau }} • {{ $epreuve->annee }}</p>
                <p class="mt-2 text-sm">{{ Str::limit($epreuve->description, 120) }}</p>
                <div class="mt-3 flex items-center justify-between text-sm">
                    <a href="{{ route('epreuves.download', $epreuve) }}" class="text-blue-600">Télécharger</a>
                    <div class="flex items-center gap-3">
                        <span>{{ number_format($epreuve->downloads) }} téléchargements</span>
                        @auth
                        <form method="POST" action="{{ route('epreuves.favorite', $epreuve) }}">
                            @csrf
                            <button class="text-pink-600">❤ Favori</button>
                        </form>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <p>Aucune épreuve trouvée.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $epreuves->links() }}</div>
</div>
@endsection
