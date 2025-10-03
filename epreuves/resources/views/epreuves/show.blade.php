@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-2">{{ $epreuve->title }}</h1>
    <p class="text-gray-600 text-sm">{{ $epreuve->matiere }} • {{ $epreuve->niveau }} • {{ $epreuve->annee }}</p>
    <p class="mt-4">{{ $epreuve->description }}</p>

    <a href="{{ route('epreuves.download', $epreuve) }}" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded">Télécharger</a>
</div>
@endsection
