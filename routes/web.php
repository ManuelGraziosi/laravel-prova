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
