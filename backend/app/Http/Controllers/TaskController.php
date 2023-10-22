<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tasks\CheckSolutionRequest;
use App\Http\Resources\Tasks\TaskSolutionsDiff;
use App\Services\Tasks\TaskService;
use App\Services\Tasks\TaskSolutionService;
use App\Services\Users\UserTasksService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
        return response()->json($this->taskService->getAllWithPaginationWithUser(1)->toArray());
    }

    public function show(int $id)
    {
        $task = $this->taskService->getById($id);

        abort_if(is_null($task), 404);

        return response()->json($task);
    }

    public function checkSolution(int $id, CheckSolutionRequest $request)
    {
//        $userId = Auth::user()->getAuthIdentifier();
        $userId = 1;
        $task = $this->taskService->getById($id);

        abort_if(is_null($task), 404);

        try {
            $userSolution = $this->taskSolutionService->getSolution($task, $request->getSolution());
            $solution = $this->taskSolutionService->getSolution($task, $task->tasksMaterial->solution);
        } catch (\Exception $exception) {
            Log::error('ошибка при проверке задания', ['error' => $exception->getMessage(), 'line' => $exception->getLine(), 'trace' => $exception->getTrace()]);
            return response()->json(['message' => App::isLocal() ? $exception->getMessage() : 'error'], 422);
        } catch (\Throwable $exception) {
            Log::error('ошибка при проверке задания', ['error' => $exception->getMessage(), 'line' => $exception->getLine(), 'trace' => $exception->getTrace()]);
            return response()->json(['message' => App::isLocal() ? $exception->getMessage() : 'error'], 422);
        }

        $userSolutionCmp = md5(serialize($userSolution));
        $solutionCmp = md5(serialize($solution));
        if (strcmp($userSolutionCmp, $solutionCmp) === 0) {
            $this->userTasksService->addSuccessfulSolution($userId, $task->id);
            return response()->json();
        }

        $this->userTasksService->addTaskSolutionTry($userId, $task->id);

        return response()->json(new TaskSolutionsDiff($userSolution, $solution), 400);
    }
}
