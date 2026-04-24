<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ComplaintController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Toutes les routes sécurisées (nécessitent une connexion)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- CORRECTION ICI ---
    // On utilise 'plaintes' pour l'URL, mais on garde 'complaints' pour les noms de routes internes
    // Le 'parameters' permet d'éviter que Laravel n'utilise {plainte} au lieu de {complaint} dans le contrôleur
    Route::resource('plaintes', ComplaintController::class)
        ->names('complaints')
        ->parameters(['plaintes' => 'complaint']);
    
    // Gestion du Profil Utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Espace spécifique à l'Administrateur
Route::middleware(['auth', 'role:Administrateur'])->group(function () { 
    Route::get('/admin', function () { 
        return 'Espace Admin'; 
    }); 
    Route::middleware(['auth', 'role:Commissaire'])->group(function () {
    Route::resource('complaints', ComplaintController::class)->except(['index', 'show', 'create', 'store']);
});
});

require __DIR__.'/auth.php';