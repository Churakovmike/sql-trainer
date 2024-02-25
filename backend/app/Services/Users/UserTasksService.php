<?php

namespace App\Services\Users;

use App\Models\Task;
use App\Models\TaskState;
use App\Models\UsersTask;
use App\Repositories\UserTasksRepository;

final readonly class UserTasksService
{
    public function __construct(private UserTasksRepository $repository)
    {
    }

    public function addSuccessfulSolution(int $userId, Task $task): void
    {
        $userTask = $this->repository->getByUserIdAndTaskId($userId, $task->id);

        if (is_null($userTask)) {
            $userTask = $this->newUserTask($userId, $task->id);
        }

        $userTask->status = UserTaskStatuses::SUCCESSFUL_SOLUTION;
        $userTask->attempts++;
        $userTask->save();
    }

    public function addTaskSolutionTry(int $userId, Task $task): void
    {
        $userTask = $this->repository->getByUserIdAndTaskId($userId, $task->id);

        if (is_null($userTask)) {
            $userTask = $this->newUserTask($userId, $task->id);
        }

        $userTask->attempts++;
        $userTask->save();
    }

    private function newUserTask(int $userId, int $taskId): UsersTask
    {
        $userTasks = new UsersTask();
        $userTasks->user_id = $userId;
        $userTasks->task_id = $taskId;
        $userTasks->attempts = 0;
        $userTasks->status = UserTaskStatuses::TRY_SOLUTION;
        $userTasks->save();

        return $userTasks;
    }
}
