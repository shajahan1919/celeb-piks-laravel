<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])
    ->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Search
|--------------------------------------------------------------------------
*/

Route::get('/search', [SearchController::class, 'index'])
    ->name('search');

/*
|--------------------------------------------------------------------------
| Category Pages
|--------------------------------------------------------------------------
*/

Route::get('/{category}', [CategoryController::class, 'show'])
    ->name('category.show');

/*
|--------------------------------------------------------------------------
| Post Pages
|--------------------------------------------------------------------------
*/

Route::get('/{category}/{slug}', [PostController::class, 'show'])
    ->name('posts.show');