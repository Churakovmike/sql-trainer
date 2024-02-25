<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository
{
    public function getTaskById(int $id): Task|null
    {
        return Task::query()
            ->where('id', $id)
            ->with([
                'taskState',
            ])
            ->first();
    }
}
