<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::livewire('/post/create', 'pages::post.create')
    ->middleware('auth')
    -> name('post.create');

require __DIR__.'/auth.php';
