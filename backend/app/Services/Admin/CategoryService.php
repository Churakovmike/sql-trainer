<?php

namespace App\Services\Admin;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class CategoryService
{
    public function getAllWithPaginator(): LengthAwarePaginator
    {
        return Category::query()
            ->orderBy('id', 'desc')
            ->paginate();
    }

    public function getById(int $id): Category|Model|null
    {
        return Category::query()
            ->where('id', $id)
            ->first();
    }

    public function getForSelect(): array
    {
        $categories = Category::query()
            ->select('id', 'name')
            ->get()
            ->toArray();

        return array_map(fn($category) => ['value' => $category['id'], 'name' => $category['name']], $categories);
    }
}
