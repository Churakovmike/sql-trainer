<?php

namespace App\Services\Tasks;

use App\Models\Task;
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
}
