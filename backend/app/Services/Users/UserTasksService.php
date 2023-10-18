<?php

namespace App\Services\Users;

use App\Models\UsersTask;
use App\Repositories\UserTasksRepository;

class UserTasksService
{
    public function __construct(private readonly UserTasksRepository $repository)
    {
    }

    public function addSuccessfulSolution(int $userId, int $taskId): void
    {
        $userTask = $this->repository->getByUserIdAndTaskId($userId, $taskId);

        if (is_null($userTask)) {
            $userTask = new UsersTask();
            $userTask->user_id = $userId;
            $userTask->task_id = $taskId;
        }

        $userTask->status = UserTaskStatuses::SUCCESSFUL_SOLUTION;
        //$userTask->try_count++;
        $userTask->save();
    }

    //мб добавить подсчет статистики попыток?
    public function addTaskSolutionTry(int $userId, int $taskId): void
    {
    }
}
