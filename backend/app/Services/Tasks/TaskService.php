<?php

namespace App\Services\Tasks;

use App\Models\Task;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getAllWithPagination(): LengthAwarePaginator
    {
        return Task::query()
            ->orderBy('id', 'DESC')
            ->paginate();
    }

    public function getById(int $id): ?Task
    {
        return Task::query()
            ->where('id', $id)
            ->first();
    }
}
