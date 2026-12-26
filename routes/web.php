<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;


Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profile', [AuthController::class, 'profile'])->name('profile')
            ->middleware('auth');
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
Route::get('user/export-excel', 
[UserController::class, 'exportExcel'])->name('user.exportExcel');
Route::get('user/export-member-card/{id}', 
[UserController::class, 'exportMemberCard'])
->name('user.exportMemberCard');
Route::get('user/chart', 
[UserController::class, 'showChart'])->name('user.showChart');


Route::get('/', function () {
    return view('welcome');
});
