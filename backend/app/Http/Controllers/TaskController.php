<?php

namespace App\Http\Controllers;

use App\Services\Tasks\TaskService;
use App\Services\Tasks\TaskSolutionService;
use App\Services\Users\UserTasksService;
use Illuminate\Support\Facades\Auth;

final readonly class TaskController
{
    public function __construct(
        private TaskService $taskService,
        private TaskSolutionService $taskSolutionService,
        private UserTasksService $userTasksService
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
//        $stmt = "show tables;";

        $userSolution = $this->taskSolutionService->getSolution($task, $stmt);
        $solution = $this->taskSolutionService->getSolution($task, $task->tasksMaterial->solution);

        //@todo:проверить на массивах большой вложенности, разной сортировке ключей
        if ($userSolution === $solution) {
            $diff = $this->taskSolutionService->getSolutionsDiff($userSolution, $solution);

            $this->userTasksService->addSuccessfulSolution($userId, $task->id);
            return response()->json();
        }

        return response()->json([
            'userSolution' => $userSolution,
            'solution' => $solution,
        ]);
    }
}
