<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::post('/api/registro','App\Http\Controllers\UserController@register');
Route::post('/api/acceso','App\Http\Controllers\UserController@login');
Route::resource('/api/carros', 'App\Http\Controllers\CarController');


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
 