<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Task;
use App\Models\TasksMaterial;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncTasks extends Command
{
    protected $signature = 'tasks:sync';

    public function handle(): void
    {
        $this->sync();
    }

    private function sync(): void
    {
        $this->validateTasks();
        $bar = $this->output->createProgressBar(count(config('tasks.base-tasks') + config('tasks.hospital-tasks')));
        $bar->start();
        foreach ($this->getTasksConfig() as $taskConfig) {
            foreach (config($taskConfig) as $task) {
                try {
                    DB::beginTransaction();
                    $this->syncTask($task);
                    $bar->advance();
                    DB::commit();
                } catch (\Throwable $exception) {
                    DB::rollBack();
                    $this->error($exception);
                }
            }
        }

        $this->info("\nsync completed");
        $bar->finish();
    }

    private function syncTask(array $baseTask): void
    {
        $task = $this->getTask($baseTask['uniqId']);
        if (is_null($task)) {
            $task = new Task();
            $task->uniqId = $baseTask['uniqId'];
        }

        $task->name = $baseTask['name'];
        $task->description = $baseTask['description'];
        $task->complexity = $baseTask['complexity'];
        $task->type = $baseTask['type'];
        $task->vip = $baseTask['vip'];
        $task->category_id = $this->getCategoryId($baseTask['categoryUniqId']);
        $task->save();

        $taskMaterial = $task->tasksMaterial ?? new TasksMaterial();
        $taskMaterial->task_id = $task->id;
        $taskMaterial->solution = $baseTask['solution'];
        $taskMaterial->sample_schema_name = $baseTask['sample_schema_name'];
        $taskMaterial->content = $baseTask['content'];
        $taskMaterial->save();
    }

    private function getCategoryId(string $categoryUniqId): int
    {
        /** @var Category $category */
        $category = Category::query()
            ->where('uniqId', $categoryUniqId)
            ->first();

        if (!is_null($category)) {
            return $category->id;
        }

        $category = new Category();
        $category->name = config("tasks.categories.$categoryUniqId.name");
        $category->uniqId = config("tasks.categories.$categoryUniqId.uniqId");
        $category->save();
        $category->refresh();

        return $category->id;
    }

    private function getTask(string $uniqId): ?Task
    {
        return Task::query()
            ->where('uniqId', $uniqId)
            ->first();
    }

    private function validateTasks(): void
    {
        $tasks = config('tasks.base-tasks');

        //проверяем уникальные uniqId задания чтобы одним заданием не перетереть другое по контенту и решению
        $uniqIds = array_column($tasks, 'uniqId');
        $replicants = array_diff_assoc($uniqIds, array_unique($uniqIds));
        if (count($replicants) > 0) {
            foreach ($replicants as $replicant) {
                $this->error('найден дубль uniqId при синке задания ' . $replicant);
            }

            throw new \Exception('синк заданий приостановлен');
        }
        $this->info('дубликатов uniqId среди заданий не нашли!');
    }

    private function getTasksConfig(): array
    {
        return [
            'tasks.base-tasks',
            'tasks.hospital-tasks',
        ];
    }
}
