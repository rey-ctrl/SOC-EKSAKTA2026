<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
});

Route::get('/about-soc', function () {
    return view('pages.soc');
})->name('about.soc');

Route::get('/development', function () {
    return view('unused.development');
})->name('development');