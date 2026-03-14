<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('splash');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::get('/verification', function () {
    return view('verification');
})->name('verification');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/restaurant', function () {
    return view('restaurant');
})->name('restaurant');

Route::get('/tables', function () {
    return view('tables');
})->name('tables');

Route::get('/menu', function () {
    return view('menu');
})->name('menu');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');

