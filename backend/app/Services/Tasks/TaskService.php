<?php

namespace App\Services\Tasks;

use App\Models\Task;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getAllWithPaginationWithUser(int $userId): LengthAwarePaginator
    {
        return Task::query()
            ->orderBy('tasks.id', 'DESC')
			->with('usersTask', function (HasMany $query) use ($userId) {
				$query->where('user_id', $userId);
			})
            ->paginate();
    }

    public function getById(int $id): ?Task
    {
        return Task::query()
            ->where('id', $id)
            ->first();
    }
}
