<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Services\Admin\CategoryService;
use App\Shared\Session\SessionKeys;
use App\Shared\Urls\UrlGenerator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

final readonly class CategoryController extends AdminController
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

    public function show(int $id): Renderable|RedirectResponse
    {
        $category = $this->categoryService->getById($id);
        if (is_null($category)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Категория с id: $id не найдена");

            return redirect()->back();
        }

        return view('admin.categories.show', [
            'category' => $category,
        ]);
    }

    public function update(int $id, Request $request): Renderable|RedirectResponse
    {
        $category = $this->categoryService->getById($id);
        if (is_null($category)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Категория с id: $id не найдена");

            return redirect()->back();
        }

        $validated = $request->validate([
            'categoryName' => ['required', 'string', 'max:30'],
            'uniqId' => ['required', 'string', 'min:5', 'max:64'],
        ]);

        $category->name = $validated['categoryName'] ?? $category->name;
        $category->uniqId = $validated['uniqId'] ?? $category->uniqId;
        $category->save();

        Session::put(SessionKeys::SUCCESS_MESSAGE->value, 'Категория успешно обновлена');

        return view('admin.categories.show', [
            'category' => $category,
        ]);
    }

    public function store(Request $request): Renderable|RedirectResponse
    {
        $category = null;

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'categoryName' => ['required', 'string', 'max:30'],
                'uniqId' => ['required', 'string', 'min:5', 'max:64'],
            ]);

            $category = new Category();
            $category->name = $validated['categoryName'];
            $category->uniqId = $validated['uniqId'];
            $category->save();

            Session::put(SessionKeys::SUCCESS_MESSAGE->value, "Категория '$category->name' успешно создана");

            return redirect()->to(UrlGenerator::generateAdminUrl("categories/$category->id"));
        }

        return view('admin.categories.show', [
            'category' => $category,
        ]);
    }
}
