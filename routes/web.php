<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('argh');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/service', function () {
    return view('service');
});

Route::get('/contact', [ContactController::class, 'index']); 
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
