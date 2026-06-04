<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;

Route::get('/', [DashboardController::class, 'index']);

Route::resource('categories', CategoryController::class);