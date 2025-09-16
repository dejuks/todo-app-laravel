<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('tasks', TaskController::class);
Route::get('dashboard', [TaskController::class,'dashboard'])->name('dashboard');
Route::resource('users', UserController::class);
Route::resource('roles',RoleController::class);
