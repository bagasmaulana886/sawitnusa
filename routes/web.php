<?php

use App\Http\Controllers\EstateController;
use Illuminate\Support\Facades\Route;

Route::view('/login', 'access')->middleware('guest')->name('login');
Route::view('/register', 'access')->middleware('guest')->name('register');
Route::middleware(['guest', 'throttle:10,1'])->group(function () {
    Route::post('/login', [EstateController::class, 'login']);
    Route::post('/register', [EstateController::class, 'register']);
});
Route::middleware('auth')->controller(EstateController::class)->group(function () {
    Route::get('/', 'home');
    Route::post('/logout', 'logout');
    Route::post('/harvests', 'record');
    Route::post('/tasks', 'task');
    Route::post('/tasks/{id}', 'toggle')->whereNumber('id');
    Route::post('/invite', 'renew');
});