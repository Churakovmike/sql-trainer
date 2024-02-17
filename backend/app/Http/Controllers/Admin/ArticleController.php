<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\ArticleStatuses;
use App\Services\Admin\ArticleService;
use App\Shared\Session\SessionKeys;
use App\Shared\Urls\UrlGenerator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

final readonly class ArticleController extends AdminController
{
    public function __construct(private ArticleService $articleService)
    {
    }

    public function index(): Renderable
    {
        return view('admin.articles.index', [
            'articles' => $this->articleService->getAllWithPaginator(),
        ]);
    }

    public function show(int $id): Renderable|RedirectResponse
    {
        $article = $this->articleService->getById($id);
        if (is_null($article)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Статья с id: $id не найдена");

            return redirect()->back();
        }

        return view('admin.articles.show', [
            'article' => $article,
        ]);
    }

    public function update(int $id, Request $request): Renderable|RedirectResponse
    {
        $article = $this->articleService->getById($id);
        if (is_null($article)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Статья с id: $id не найдена");

            return redirect()->back();
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:512', 'min:10'],
            'chpu' => ['filled', 'string', 'min:10', 'max:255', 'unique:articles'],
            'description' => ['required', 'string', 'min: 10', 'max:2048'],
            'content' => ['required', 'string', 'min:10', 'max:4096'],
        ]);

        try {
            DB::beginTransaction();
            $article = new Article();
            $article->title = $validated['title'];
            $article->chpu = $validated['chpu']; //генерим уникальный чпу
            $article->description = $validated['description'];
            $article->content = $validated['content'];
            $article->status = ArticleStatuses::DRAFT;
            $article->user_id = Auth::user()->getAuthIdentifier();
            $article->save();

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            Session::put(SessionKeys::ERROR_MESSAGE->value, 'Ошибка при обновлении: ' . $exception->getMessage());
        }

        Session::put(SessionKeys::SUCCESS_MESSAGE->value, 'Задание успешно обновлено');

        return view('admin.articles.show', [
            'article' => $article,
            'postData' => Session::getOldInput(),
        ]);
    }

    public function store(Request $request): Renderable|RedirectResponse
    {
        $article = null;

        if ($request->isMethod('post')) {
//            try {
                $validated = $request->validate([
                    'title' => ['required', 'string', 'max:512', 'min:10'],
                    'chpu' => ['filled', 'string', 'min:10', 'max:255', 'unique:articles'],
                    'description' => ['required', 'string', 'min: 10', 'max:2048'],
                    'content' => ['required', 'string', 'min:10', 'max:20000'],
                ]);
//            } catch (\Throwable $exception) {
//                dd($exception);
//            }

            try {
                DB::beginTransaction();
                $article = new Article();
                $article->title = $validated['title'];
                $article->chpu = $validated['chpu']; //генерим уникальный чпу
                $article->description = $validated['description'];
                $article->content = $validated['content'];
                $article->status = ArticleStatuses::DRAFT;
                $article->user_id = Auth::user()->getAuthIdentifier();
                $article->save();
                DB::commit();
            } catch (\Throwable $exception) {
                DB::rollBack();
                Session::put(SessionKeys::ERROR_MESSAGE->value, 'Ошибка при создании: ' . $exception->getMessage());
            }

            Session::put(SessionKeys::SUCCESS_MESSAGE->value, "Статья '$article->title' успешно создана");

            return redirect()->to(UrlGenerator::generateAdminUrl("articles/$article->id"));
        }

        return view('admin.articles.show', [
            'articles' => $article,
            'postData' => Session::getOldInput(),
        ]);
    }

    public function publish(int $id): RedirectResponse
    {
        $article = $this->articleService->getById($id);
        if (is_null($article)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, 'Статья для публикации не найдена');

            return redirect()->back();
        }

        $article->status = ArticleStatuses::PUBLISHED;
        $article->save();

        Session::put(SessionKeys::SUCCESS_MESSAGE->value, "Статья '$article->title' успешно опубликована");

        return redirect()->back();
    }
}
