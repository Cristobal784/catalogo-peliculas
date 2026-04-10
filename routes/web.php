<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeliculaController;

// 1. Ruta principal: Listado de películas
Route::get('/', [PeliculaController::class, 'index'])->name('peliculas.index');

// 2. Ruta para mostrar el formulario de agregar película
Route::get('/peliculas/crear', [PeliculaController::class, 'create'])->name('peliculas.create');

// 3. Ruta para procesar y guardar la película nueva
Route::post('/peliculas', [PeliculaController::class, 'store'])->name('peliculas.store');

// 4. Ruta para ver el detalle de una sola película
Route::get('/peliculas/{id}', [PeliculaController::class, 'show'])->name('peliculas.show');