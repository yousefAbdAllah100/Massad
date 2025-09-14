<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
   route::get('register',[AuthController::class,'registerform'])->name('register.form');
   route::post('register',[AuthController::class,'register'])->name('register');
   Route::get('login',[AuthController::class,'loginform'])->name('login.form');
   Route::post('login',[AuthController::class,'login'])->name('login');
});
Route::middleware('auth')->group(function(){
    Route::get('/dashboard', [CompanyController::class, 'index'])->name('dashboard');
    Route::resource('company',CompanyController::class);
   Route::post('logout',[AuthController::class,'logout'])->name('logout');

});
