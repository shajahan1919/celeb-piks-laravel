<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.frontend.header', function ($view) {

            $navigationCategories = Category::query()
                ->where('is_active', true)
                ->with([
                    'subcategories' => function ($query) {
                        $query
                            ->where('is_active', true)
                            ->orderBy('menu_order')
                            ->orderBy('name');
                    }
                ])
                ->orderBy('menu_order')
                ->orderBy('name')
                ->get();

            $view->with('navigationCategories', $navigationCategories);
        });
    }
}