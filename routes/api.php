<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/projects', [PortfolioController::class, 'index']);
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show']);
Route::post('/contact', [PortfolioController::class, 'contact'])->middleware('throttle:5,1');
