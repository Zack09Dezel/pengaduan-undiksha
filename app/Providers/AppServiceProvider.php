<?php

namespace App\Providers;

use App\Models\Complaint;
use App\Models\Comment;
use App\Observers\ComplaintObserver;
use App\Observers\CommentObserver;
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
        Complaint::observe(ComplaintObserver::class);
        Comment::observe(CommentObserver::class);
    }
}