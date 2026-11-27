<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/scholarships', function () {
    return view('scholarships');
});

Route::get('/scholarship-details', function () {
    return view('scholarship-details');
});
Route::get('/', function () {
    return view('home');
});