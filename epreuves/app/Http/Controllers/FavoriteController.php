<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Epreuve;

class FavoriteController extends Controller
{
    public function toggle(Epreuve $epreuve)
    {
        $user = request()->user();
        if ($user->favoriteEpreuves()->where('epreuve_id', $epreuve->id)->exists()) {
            $user->favoriteEpreuves()->detach($epreuve->id);
            return back()->with('status', 'Retiré des favoris');
        }
        $user->favoriteEpreuves()->attach($epreuve->id);
        return back()->with('status', 'Ajouté aux favoris');
    }
}
