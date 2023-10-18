<?php

namespace App\Services\Admin;

use App\Models\Task;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getAllWithPaginator(): LengthAwarePaginator
    {
        return Task::query()
            ->with(['tasksMaterial'])
            ->orderBy('id', 'desc')
            ->paginate();
    }

    public function getById(int $id): Task|Model|null
    {
        return Task::query()
            ->where('id', $id)
            ->with(['tasksMaterial'])
            ->first();
    }
}
