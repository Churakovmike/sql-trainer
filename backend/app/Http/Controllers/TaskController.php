<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tasks\CheckSolutionRequest;
use App\Http\Resources\Tasks\TaskSolutionsDiff;
use App\Services\Tasks\TaskService;
use App\Services\Tasks\TaskSolutionService;
use App\Services\Users\UserTasksService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function __construct(
        private readonly TaskService $taskService,
        private readonly TaskSolutionService $taskSolutionService,
        private readonly UserTasksService $userTasksService
    ) {
    }

    public function tasks(Request $request, TaskService $taskService): Renderable
    {
        $userId = $this->getAuthUserId();

        return view('v2.task-list', [
            'tasks' => $taskService->getAllWithPaginationWithUser($userId),
        ]);
    }

    public function showTask(int $id, Request $request, TaskService $taskService): Renderable|RedirectResponse
    {
        $task = $taskService->getById($id);

        if (is_null($task)) {
            return redirect()->back();
        }

        return view('v2.tasks.view', [
            'task' => $task,
        ]);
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
        $userId = $this->getAuthUserId();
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
            $this->userTasksService->addSuccessfulSolution($userId, $task);
            $this->taskService->addCompletion($task);

            return response()->json(new TaskSolutionsDiff($userSolution, $solution));
        }

        $this->userTasksService->addTaskSolutionTry($userId, $task);
        $this->taskService->addAttempts($task);

        return response()->json(new TaskSolutionsDiff($userSolution, $solution), 400);
    }
}
