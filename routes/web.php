<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CVController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;



Route::get('/', [WelcomeController::class,'index'])->name('welcome');
Route::get('about', [AboutController::class, 'company'])->name('about.company');

Route::resource('activities',ActivitiesController::class);
Route::resource('cv',CVController::class);
Route::resource('contact',ContactController::class);