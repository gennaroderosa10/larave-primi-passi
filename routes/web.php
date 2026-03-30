<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name("home");

Route::get('/prodotti', function () {
    return view('prodotti');
})->name("prodotti");

Route::get('/carrello', function () {
    return view('carrello');
})->name("carrello");

Route::get('/preferiti', function () {
    return view('preferiti');
})->name("preferiti");

Route::get('/profilo', function () {
    return view('profilo');
})->name("profilo");
