<?php

namespace App\Providers;

use App\Services\ViewComposers\ArticleWidget;
use App\Services\ViewComposers\UserTaskRating;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('v2.components.user-task-rating', UserTaskRating::class);
        View::composer('v2.components.article-preview', ArticleWidget::class);
    }
}
