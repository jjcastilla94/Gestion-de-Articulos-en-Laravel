<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HolaController;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', [HolaController::class, 'index']);

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

Route::get('/dashboard', function () {
    return redirect()->route('articles.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');

    Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');

    Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

// Ruta temporal para borrar todos los artículos (ELIMINAR EN PRODUCCIÓN)
Route::get('/delete-all-articles', function() {
    $count = \App\Models\Article::count();
    \App\Models\Article::truncate();
    return redirect()->route('articles.index')->with('success', "Se han borrado {$count} artículos exitosamente.");
})->name('articles.delete-all');

require __DIR__.'/auth.php';
