<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/prodotti', function () {
    return view('prodotti');
});

Route::get('/carrello', function () {
    return view('carrello');
});

Route::get('/preferiti', function () {
    return view('preferiti');
});

Route::get('/profilo', function () {
    return view('profilo');
});
