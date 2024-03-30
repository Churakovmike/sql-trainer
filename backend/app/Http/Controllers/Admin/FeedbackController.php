<?php

namespace App\Http\Controllers\Admin;

use App\Services\Admin\FeedbackService;
use App\Shared\Session\SessionKeys;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

readonly class FeedbackController extends AdminController
{
    public function __construct(private FeedbackService $feedbackService)
    {
    }

    public function index(): Renderable
    {
        return view('admin.feedback.index', [
            'feedbacks' => $this->feedbackService->getAllWithPaginator(),
        ]);
    }

    public function show(int $id): Renderable|RedirectResponse
    {
        $category = $this->feedbackService->getById($id);
        if (is_null($category)) {
            Session::put(SessionKeys::ERROR_MESSAGE->value, "Фидбэк с id: $id не найден");

            return redirect()->back();
        }

        return view('admin.feedback.show', [
            'feedback' => $category,
        ]);
    }
}
