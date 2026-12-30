<?php

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SessionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/proyectos/{slug}', 'welcome')->where('slug', '[a-z0-9-]+');

// Panel privado. No se enlaza desde la web, pero lo que lo protege es la contraseña.
Route::view('/admin', 'welcome', [], 200, ['X-Robots-Tag' => 'noindex, nofollow']);

Route::prefix('admin/api')->group(function () {
    Route::get('/session', [SessionController::class, 'show']);
    Route::post('/session', [SessionController::class, 'store'])->middleware('throttle:5,1');

    Route::middleware('auth')->group(function () {
        Route::delete('/session', [SessionController::class, 'destroy']);

        Route::get('/projects', [ProjectController::class, 'index']);
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::put('/projects/{project:slug}', [ProjectController::class, 'update']);
        Route::delete('/projects/{project:slug}', [ProjectController::class, 'destroy']);
        Route::put('/project-order', [ProjectController::class, 'reorder']);
        Route::post('/images', [ProjectController::class, 'image']);

        Route::get('/home', [HomeController::class, 'show']);
        Route::put('/home', [HomeController::class, 'update']);
        Route::post('/cv', [HomeController::class, 'cv']);

        Route::get('/messages', [MessageController::class, 'index']);
        Route::delete('/messages/{message}', [MessageController::class, 'destroy']);
    });
});
