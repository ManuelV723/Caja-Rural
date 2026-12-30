<?php

use App\Livewire\LoginForm;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/acceso', LoginForm::class)->name('login');

Route::get('/panel', function () {
    return auth()->user()->role === UserRole::SOCIO
        ? redirect()->route('socio.dashboard')
        : redirect()->route('administracion.dashboard');
})->middleware('auth')->name('dashboard');

Route::view('/administracion', 'dashboard.administration')
    ->middleware(['auth', 'role:gerente,tesorero'])
    ->name('administracion.dashboard');

Route::view('/mi-espacio', 'dashboard.member')
    ->middleware(['auth', 'role:socio'])
    ->name('socio.dashboard');

Route::post('/salir', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');
