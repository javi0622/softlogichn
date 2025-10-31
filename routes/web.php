<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LanguageController;

Route::get('/', function () {
    return view('pages.home');
});
Route::get('/servicios', function () {
    return view('pages.services');
});
Route::get('/portafolio', function () {
    return view('pages.portfolio');
});
Route::get('/nosotros', function () {
    return view('pages.about');
});
Route::get('/contacto', function () {
    return view('pages.contact');
});

Route::post('/send-email', [ContactController::class, 'send'])->name('send.email');

Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');
