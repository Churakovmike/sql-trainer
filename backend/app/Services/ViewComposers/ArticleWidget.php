<?php

namespace App\Services\ViewComposers;

use App\Models\Article;
use App\Models\ArticleStatuses;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ArticleWidget
{
    public function compose(View $view): void
    {
        $excludedIds = [];
        $viewData = $view->getData();
        $currentArticle = $viewData['article'] ?? null;
        if (!is_null($currentArticle)) {
            $excludedIds[] = $currentArticle->id;
        }

        $cacheKey = count($excludedIds) > 0 ? "random-article-{$excludedIds[0]}" : 'random-articles';

        $article = Cache::remember($cacheKey, 300, function () use ($excludedIds) {
            $lastArticles = Article::query()
                ->where('status', ArticleStatuses::PUBLISHED)
                ->whereNotIn('id', $excludedIds)
                ->orderBy('id', 'desc')
                ->limit(10)
                ->get();

            $lastArticles->shuffle(0xFFFFFF);

            return $lastArticles->first();
        });

        $view->with('randomArticle', $article);
    }
}
