<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Epreuve;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class EpreuveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $epreuves = Epreuve::latest()->paginate(15);
            return view('admin.epreuves.index', compact('epreuves'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('admin.epreuves.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'matiere' => ['nullable', 'string', 'max:255'],
            'filiere' => ['nullable', 'string', 'max:255'],
            'niveau' => ['nullable', 'string', 'max:255'],
            'annee' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,zip', 'max:20480'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('epreuves', 'public');

        $epreuve = Epreuve::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'matiere' => $validated['matiere'] ?? null,
            'filiere' => $validated['filiere'] ?? null,
            'niveau' => $validated['niveau'] ?? null,
            'annee' => $validated['annee'] ?? null,
            'file_path' => $path,
            'file_size' => $uploadedFile->getSize(),
            'is_public' => (bool) ($validated['is_public'] ?? true),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.epreuves.index')->with('status', 'Epreuve créée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Epreuve $epreuve)
    {
        return view('admin.epreuves.show', compact('epreuve'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Epreuve $epreuve)
    {
        return view('admin.epreuves.edit', compact('epreuve'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Epreuve $epreuve)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'matiere' => ['nullable', 'string', 'max:255'],
            'filiere' => ['nullable', 'string', 'max:255'],
            'niveau' => ['nullable', 'string', 'max:255'],
            'annee' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:20480'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('file')) {
            // delete old file
            if ($epreuve->file_path && Storage::disk('public')->exists($epreuve->file_path)) {
                Storage::disk('public')->delete($epreuve->file_path);
            }
            $uploadedFile = $request->file('file');
            $path = $uploadedFile->store('epreuves', 'public');
            $epreuve->file_path = $path;
            $epreuve->file_size = $uploadedFile->getSize();
        }

        $epreuve->fill([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'matiere' => $validated['matiere'] ?? null,
            'filiere' => $validated['filiere'] ?? null,
            'niveau' => $validated['niveau'] ?? null,
            'annee' => $validated['annee'] ?? null,
            'is_public' => (bool) ($validated['is_public'] ?? true),
        ])->save();

        return redirect()->route('admin.epreuves.index')->with('status', 'Epreuve mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Epreuve $epreuve)
    {
        if ($epreuve->file_path && Storage::disk('public')->exists($epreuve->file_path)) {
            Storage::disk('public')->delete($epreuve->file_path);
        }
        $epreuve->delete();
        return redirect()->route('admin.epreuves.index')->with('status', 'Epreuve supprimée.');
    }
}
