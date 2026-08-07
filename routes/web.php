<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::livewire('/setup/location', 'pages::auth.location')
    ->middleware('auth')
    ->name('location.setup');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::feed.dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
