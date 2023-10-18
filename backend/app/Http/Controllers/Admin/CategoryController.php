<?php

namespace App\Http\Controllers\Admin;

use App\Services\Admin\CategoryService;
use Illuminate\Contracts\Support\Renderable;

class CategoryController extends AdminController
{
    public function __construct(private CategoryService $categoryService)
    {
    }

    public function index(): Renderable
    {
        return view('admin.categories.index', [
            'categories' => $this->categoryService->getAllWithPaginator(),
        ]);
    }

    public function show(int $id): Renderable
    {
        return view('admin.categories.show');
    }

    public function update(int $id): Renderable
    {
        return view('admin.categories.show');
    }
}
