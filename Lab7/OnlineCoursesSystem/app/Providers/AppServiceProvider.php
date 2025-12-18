<?php

namespace App\Providers;

use App\Repositories\CourseRepository\CourseRepository;
use App\Repositories\CourseRepository\CourseRepositoryInterface;
use App\Repositories\FeedbackRepository\FeedbackRepository;
use App\Repositories\FeedbackRepository\FeedbackRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Observers\FeedbackObserver;
use App\Models\Feedback;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {


        $this->app->bind(
            CourseRepositoryInterface::class,
            CourseRepository::class
        );

        $this->app->bind(
            FeedbackRepositoryInterface::class,
            FeedbackRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Feedback::observe(FeedbackObserver::class);
    }
}
