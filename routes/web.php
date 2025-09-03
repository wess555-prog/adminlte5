<?php

use Illuminate\Support\Facades\Route;

// Rediriger la page d'accueil vers le login
Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
