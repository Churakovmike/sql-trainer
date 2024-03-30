<?php

namespace App\Http\Controllers\v2;

use App\Http\Controllers\Controller;
use App\Services\FeedbackService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FeedbackController extends Controller
{
    public function __construct(private readonly FeedbackService $feedbackService)
    {
    }

    public function index(): Renderable
    {
        return view('v2.feedback.index');
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make(
                [
                    'feedback_title' => $request->input('feedback_title'),
                    'feedback' => $request->input('feedback'),
                    'email' => $request->input('email'),
                ],
                [
                    'feedback_title' => ['required', 'string', 'min:1', 'max:256'],
                    'feedback' => ['required', 'string', 'min:1', 'max:2048'],
                    'email' => ['email', 'nullable'],
                ]
            );

            if (!$validator->fails()) {
                $this->feedbackService->send(
                    $request->input('feedback_title'),
                    $request->input('feedback'),
                    $request->input('email'),
                    Auth::check() ? Auth::user()->getAuthIdentifier() : 0
                );
            }
        } catch (\Throwable $exception) {
            Log::info('ошибка при отправке фидбэка:' .  $exception->getMessage());
        }

        return view('v2.feedback.index', [
            'message' => 'Ваше сообщение успешно отправлено!',
        ]);
    }
}
