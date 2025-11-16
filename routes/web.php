<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/login', [Authentication::class, 'index'])->name('login');
