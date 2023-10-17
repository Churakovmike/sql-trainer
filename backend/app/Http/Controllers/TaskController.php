<?php

namespace App\Http\Controllers;

use App\Services\Tasks\TaskService;
use App\Services\Tasks\TaskSolutionService;
use Illuminate\Support\Facades\Auth;

final readonly class TaskController
{
    public function __construct(
        private TaskService $taskService,
        private TaskSolutionService $taskSolutionService,
    ) {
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

    public function checkSolution(int $id)
    {
//        $userId = Auth::user()->getAuthIdentifier();
        $userId = 1;
        $task = $this->taskService->getById($id);

        abort_if(is_null($task), 404);
        $stmt = "select * from products order by id desc limit 4;";

        $userSolution = $this->taskSolutionService->getSolution($task, $stmt);
        $solution = $this->taskSolutionService->getSolution($task, $task->tasksMaterial->solution);

        if ($userSolution === $solution) {

            //делаем запись о решенной задаче
            return response()->json();
        }

        return response()->json([
            'userSolution' => $userSolution,
            'solution' => $solution,
        ]);
    }
}
