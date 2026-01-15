<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

// Page d'accueil
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Page Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Envoi du formulaire Contact
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
