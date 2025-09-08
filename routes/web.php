<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', [
        'name' => 'Muhammad Zidan Alhilali',
        'instagram' => '@m.alzdn',
        'telp' => '085702800279',
        'email' => 'zidanmgl443@gmail.com'
    ]);
});

Route::get('/post', [PostController::class, 'posts']);  

Route::get('/boom', [PostController::class, 'boomsport']);
