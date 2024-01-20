<?php

namespace App\Services\Admin;

use App\Models\Article;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleService
{
    public function getAllWithPaginator(): LengthAwarePaginator
    {
        return Article::query()
            ->with('user')
            ->orderBy('id', 'desc')
            ->paginate();
    }

    public function getById(int $id): Article|Model|null
    {
        return Article::query()
            ->where('id', $id)
            ->first();
    }
}
