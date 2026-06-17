<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/contatti', [PublicController::class, 'contact'])->name('contact');

Route::post('/contatti/invia', [PublicController::class, 'submit'])->name('contact.submit');
