<?php

namespace App\Repositories;

use App\Models\UsersTask;

class UserTasksRepository
{
    public function getByUserIdAndTaskId(int $userId, int $taskId): ?UsersTask
    {
        return UsersTask::query()
            ->where('user_id', $userId)
            ->where('task_id', $taskId)
            ->first();
    }
}
