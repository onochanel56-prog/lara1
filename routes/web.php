<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('abount', function () {
    return "<h1>abount</h1>";
});
Route::get('blog', function () {
    return view('blog');
});
