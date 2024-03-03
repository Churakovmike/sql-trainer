<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\User;
use App\Models\UsersTask;
use App\Services\Users\UserTaskStatuses;
use Illuminate\Console\Command;

/**
 * для отладки
 */
class TestCommand extends Command
{
    protected $signature = 'testfunc';

    public function handle(): void
    {
        return;
        $users = User::query()->get();
        $tasks = Task::query()->get();

        foreach ($users as $user) {
            $count = random_int(0, $tasks->count());
            $incr = 0;
            foreach ($tasks as $task) {
                if ($incr > $count) {
                    continue;
                }
                $userTask = UsersTask::query()
                    ->where('user_id', $user->id)
                    ->where('task_id', $task->id)
                    ->first();

                if (!is_null($userTask)) {
                    $incr++;
                    continue;
                }

                $userTask = new UsersTask();
                $userTask->user_id = $user->id;
                $userTask->task_id = $task->id;
                $userTask->status = UserTaskStatuses::SUCCESSFUL_SOLUTION;
                $userTask->save();
                $incr++;
            }
        }
    }
}
