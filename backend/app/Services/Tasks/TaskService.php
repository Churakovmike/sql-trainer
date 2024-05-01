<?php

namespace App\Services\Tasks;

use App\Models\Task;
use App\Models\TaskState;
use App\Models\User;
use App\Models\UsersTask;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getAllWithPaginationWithUser(null|int $userId): LengthAwarePaginator
    {
        $query = Task::query()
            ->with([
                'taskState',
                'category',
            ])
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

    public function addCompletion(Task $task, $completions = 1): void
    {
        if (!$task->taskState) {
            $task->taskState = $this->createTaskState($task);
        }

        $task->taskState->completion_count += $completions;
        $task->taskState->save();
    }

    public function addAttempts(Task $task, $attempts = 1): void
    {
        if (!$task->taskState) {
            $task->taskState = $this->createTaskState($task);
        }

        $task->taskState->attempts_count += $attempts;
        $task->taskState->save();
    }

    public function createTaskState(Task $task): TaskState|Model
    {
        //еще раз чекнем что точно связи нет
        $taskState = TaskState::query()->where('task_id', $task->id)->first();

        if (!is_null($taskState)) {
            return $taskState;
        }

        $taskState = new TaskState();
        $taskState->task_id = $task->id;
        $taskState->save();

        return $taskState;
    }
}
