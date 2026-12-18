<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProducteController;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
    Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])->name('productes.plataforma');

    Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');
    Route::get('/categories/categoria/{categoria:nom}', [CategoriaController::class, 'perCategoria'])->name('categories.categoria');

    // ...i la resta de rutes de productes i categories

});
