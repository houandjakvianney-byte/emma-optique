
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

// Pages en cours de construction
Route::view('/catalogue', 'pages.coming-soon')
    ->name('catalog.index');

Route::view('/rendez-vous', 'pages.coming-soon')
    ->name('appointments.create');

Route::view('/connexion', 'pages.coming-soon')
    ->name('login');

Route::view('/inscription', 'pages.coming-soon')
    ->name('register');
