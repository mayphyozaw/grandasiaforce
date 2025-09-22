<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;



Route::get('/', [WelcomeController::class,'index'])->name('welcome');
Route::get('about', [AboutController::class, 'company'])->name('about.company');

Route::resource('contact',ContactController::class);