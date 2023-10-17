<?php

namespace App\Http\Controllers;

use App\Services\Tasks\TaskService;

final readonly class TaskController
{
    public function __construct(private TaskService $taskService)
    {
    }

    public function index()
    {
        return response()->json($this->taskService->getAllWithPagination()->toArray());
    }

    public function show(int $id)
    {
        $task = $this->taskService->getById($id);

        abort_if(is_null($task), 404);

        return response()->json($task);
    }
}
