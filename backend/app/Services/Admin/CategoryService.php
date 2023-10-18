<?php

namespace App\Services\Admin;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class CategoryService
{
    public function getAllWithPaginator(): LengthAwarePaginator
    {
        return Category::query()
            ->orderBy('id', 'desc')
            ->paginate();
    }
}
