<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EpreuveController;
use App\Http\Controllers\Admin\EpreuveController as AdminEpreuveController;
use App\Http\Controllers\FavoriteController;

Route::get('/', [EpreuveController::class, 'index'])->name('home');
Route::resource('epreuves', EpreuveController::class)->only(['index', 'show']);
Route::get('epreuves/{epreuve}/download', [EpreuveController::class, 'download'])->name('epreuves.download');
Route::post('epreuves/{epreuve}/favorite', [FavoriteController::class, 'toggle'])->middleware('auth')->name('epreuves.favorite');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('epreuves', AdminEpreuveController::class);
});

require __DIR__.'/auth.php';

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
