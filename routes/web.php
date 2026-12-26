<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/proyectos/{slug}', 'welcome')->where('slug', '[a-z0-9-]+');
