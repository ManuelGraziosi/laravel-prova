<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $name = 'Manuel';
    $data = 'Test Backend Laravel';

    return view('home', [
        'name' => $name,
        'data' => $data
    ]);
});

Route::get('/about-us', function () {
    return view('about-us
    ');
})->name('about-us');

Route::get('/list', function () {
    return view('list
    ');
})->name('list');
