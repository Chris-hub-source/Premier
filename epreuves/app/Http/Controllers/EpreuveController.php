<?php

namespace App\Http\Controllers;

use App\Models\Epreuve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EpreuveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Epreuve::query()->where('is_public', true);
        if ($search = request('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('matiere', 'like', "%{$search}%")
                  ->orWhere('filiere', 'like', "%{$search}%")
                  ->orWhere('niveau', 'like', "%{$search}%");
            });
        }
        if ($matiere = request('matiere')) {
            $query->where('matiere', $matiere);
        }
        if ($filiere = request('filiere')) {
            $query->where('filiere', $filiere);
        }
        if ($niveau = request('niveau')) {
            $query->where('niveau', $niveau);
        }
        if ($annee = request('annee')) {
            $query->where('annee', $annee);
        }

        $epreuves = $query->latest()->paginate(20)->withQueryString();
        return view('epreuves.index', compact('epreuves'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Epreuve $epreuve)
    {
        abort_unless($epreuve->is_public || (auth()->check() && (auth()->user()->is_admin || $epreuve->user_id === auth()->id())), 403);
        return view('epreuves.show', compact('epreuve'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Epreuve $epreuve)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Epreuve $epreuve)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function download(Epreuve $epreuve)
    {
        abort_unless($epreuve->is_public || (auth()->check() && (auth()->user()->is_admin || $epreuve->user_id === auth()->id())), 403);
        $epreuve->increment('downloads');
        return Storage::disk('public')->download($epreuve->file_path, $epreuve->title.'.'.pathinfo($epreuve->file_path, PATHINFO_EXTENSION));
    }
}
