<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/authors', AuthorController::class);
Route::resource('/libros', LibroController::class);