<?php

namespace App\Services\Tasks;

use App\Models\Task;
use App\Models\User;
use App\Models\UsersTask;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getAllWithPaginationWithUser(null|int $userId): LengthAwarePaginator
    {
        $query = Task::query()
            ->orderBy('tasks.id', 'DESC');

        if (!is_null($userId)) {
            $query->with('usersTask', function (HasMany $query) use ($userId) {
                $query->where('user_id', $userId);
            });
        }

        return $query->paginate(10);
    }

    public function getById(int $id): ?Task
    {
        return Task::query()
            ->where('id', $id)
            ->first();
    }

    public function getByUser(User $user): LengthAwarePaginator
    {
        $userTasks = $user->usersTasks()->orderBy('id', 'desc')->limit(10);

        return Task::query()
            ->whereIn('id', $userTasks->pluck('task_id')->toArray())
            ->with('usersTask')
            ->paginate(10);
    }
}
