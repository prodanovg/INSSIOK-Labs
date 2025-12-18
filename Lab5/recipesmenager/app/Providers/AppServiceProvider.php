<?php

namespace App\Providers;

use App\Repositories\CategoryRepository;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\RecipeRepository;
use App\Repositories\RecipeRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Observers\CategoryObserver;
use App\Observers\RecipeObserver;
use App\Models\Category;
use App\Models\Recipe;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->singleton(RecipeRepositoryInterface::class, RecipeRepository::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Category::observe(CategoryObserver::class);
        Recipe::observe(RecipeObserver::class);
    }
}
