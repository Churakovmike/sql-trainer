<?php

namespace App\Http\Controllers\v2;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(readonly ArticleService $articleService)
    {
    }

    public function index(Request $request)
    {
        return view('v2.articles.index', [
            'articles' => $this->articleService->getAllWithPaginator(),
        ]);
    }

    public function view(int $id)
    {
        $article = $this->articleService->getById($id);
        if (is_null($article)) {
            abort(404);
        }

        $this->articleService->increaseViewsCount($article);

        return view('v2.articles.view', [
            'article' => $article,
        ]);
    }
}
