<?php

namespace App\Http\Controllers;

use App\Services\Tasks\TaskService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
    }

    public function index(Request $request): Renderable
    {
        return view('home.index');
    }

    public function tasks(Request $request, TaskService $taskService): Renderable
    {
        return view('home.task-list', [
            'tasks' => $taskService->getAllWithPagination(),
        ]);
    }

    public function showTask(int $id, Request $request, TaskService $taskService): Renderable|RedirectResponse
    {
        $task = $taskService->getById($id);

        if (is_null($task)) {
            return redirect()->back();
        }

        return view('home.task', [
            'task' => $task,
        ]);
    }
}
