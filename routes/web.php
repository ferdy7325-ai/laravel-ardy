<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

//Cara Pertama
Route::get('/', function () {
    return view('welcome');
});

Route::get('/salam', function () {
    return "selamat datang di web laravel brigif";
});

Route::get('/hello', function () {
    return view('hello'); 
});

//Cara Kedua
Route::get('/kabar', function () { //kabar: url
    return view('kondisi'); //resources/views/kondisi.blade.php
});

Route::get('/salam', function () {
    return "selamat datang di web laravel brigif";
});

Route::get('/hello', function () {
    return view('hello');
});

Route::get('/Kalkulator', function () { //kalkulator: url
    return view('kalulator'); //resources/views/kalulator.blade.php
});

//Cara Ketiga butuh Contoller
Route::get('/dashboard',[DashboardController::class, 'index']); //dashboard: url
