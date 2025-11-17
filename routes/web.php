<?php

use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login.post',[Authentication::class, 'login'])->name('login.post');
Route::post('/logout.post', [Authentication::class, 'logout'])->name('logout');

Route::get('/dashboard', [Dashboard::class, 'index'])->name('dashboard');
