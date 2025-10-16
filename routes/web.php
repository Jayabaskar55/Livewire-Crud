<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('livewire.about'); 
});

Route::get('/dashboard', function () {
    return view('livewire.dashboard'); 
});
