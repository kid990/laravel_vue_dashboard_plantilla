<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('permisos', function () {
    return Inertia::render('Permisos');
})->middleware(['auth', 'verified'])->name('permisos');

Route::get('usuarios', function () {
    return Inertia::render('Usuarios');
})->middleware(['auth', 'verified'])->name('usuarios');

Route::get('losas', function () {
    return Inertia::render('Losas');
})->middleware(['auth', 'verified'])->name('losas');

Route::get('configuraciones', function () {
    return Inertia::render('Configuraciones');
})->middleware(['auth', 'verified'])->name('configuraciones');

require __DIR__.'/settings.php';
