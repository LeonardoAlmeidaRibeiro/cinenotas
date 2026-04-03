<?php

use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/teste', function () {
    return view('teste');
});
Route::get('/genero', [GenreController::class, 'index'])->name('genres.index');
Route::post('/genero', [GenreController::class, 'store'])->name('genres.store');
Route::put('/genero/{id}', [GenreController::class, 'update'])->name('genres.update');
Route::delete('/genero/{id}', [GenreController::class, 'destroy'])->name('genres.destroy');
