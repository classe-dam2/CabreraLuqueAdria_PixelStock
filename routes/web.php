<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProducteController;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])->name('productes.plataforma');
