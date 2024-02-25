<?php

namespace App\Http\Controllers\v2;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(readonly ArticleService $articleService)
    {
    }

    public function index(Request $request): Renderable
    {
        return view('v2.articles.index', [
            'articles' => $this->articleService->getAllWithPaginator(),
        ]);
    }

    public function view(string $slug): Renderable
    {
        $article = $this->articleService->getBySlug($slug);
        if (is_null($article)) {
            abort(404);
        }

        $this->articleService->increaseViewsCount($article);

        return view('v2.articles.view', [
            'article' => $article,
        ]);
    }
}
