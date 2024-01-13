<?php

namespace App\Http\Controllers\v2;

use App\Services\Tasks\TaskService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends \App\Http\Controllers\TaskController
{
    public function view(int $id, Request $request, TaskService $taskService): Renderable|RedirectResponse
    {
        $task = $taskService->getById($id);

        if (is_null($task)) {
            return redirect()->back();
        }

        return view('v2.tasks.view', [
            'task' => $task,
        ]);
    }
}
