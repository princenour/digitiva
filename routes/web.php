<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

// Lot 3 : routes publiques (accueil, services, portfolio, blog, academy, équipe, contact).
Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
