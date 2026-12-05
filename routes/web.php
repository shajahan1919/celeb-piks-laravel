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

Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/tags/{tag}', [CategoryController::class, 'tag'])->name('tags.show');
Route::get('/{category}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/{category}/{slug}', [CategoryController::class, 'resolve'])->name('posts.show');
// Same two-segment path, dispatched by resolve; use posts.show for URL generation.
Route::get('/{category}/{subcategory}/{slug}', [PostController::class, 'nested'])->name('posts.nested');
