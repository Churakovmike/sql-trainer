<?php

namespace App\Http\Controllers\v2;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Tasks\TaskService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __construct(private readonly TaskService $taskService)
    {
    }

    public function index(): Renderable
    {
        /** @var User $user */
        $user = Auth::user();

        return view('v2.profile.index', [
            'user' => $user,
            'tasks' => $this->taskService->getByUser($user),
        ]);
    }

    public function subscriptions(): Renderable
    {
        return view('v2.profile.subscriptions');
    }

    public function achievements(): Renderable
    {
        return view('v2.profile.achievements');
    }
}
