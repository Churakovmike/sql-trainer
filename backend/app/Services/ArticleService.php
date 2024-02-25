<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleStatuses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleService
{
    public function getAllWithPaginator(): LengthAwarePaginator
    {
        return Article::query()
            ->where('status', ArticleStatuses::PUBLISHED)
            ->with('user')
            ->orderBy('id', 'desc')
            ->paginate(10);
    }

    public function getById(int $id): Article|Model|null
    {
        return Article::query()
            ->where('status', ArticleStatuses::PUBLISHED)
            ->where('id', $id)
            ->first();
    }

    public function getBySlug(string $slug): Article|Model|null
    {
        return Article::query()
            ->where('status', ArticleStatuses::PUBLISHED)
            ->where('chpu', $slug)
            ->first();
    }

    public function increaseViewsCount(Article $article): void
    {
        $article->views_count++;
        $article->save();
    }
}
