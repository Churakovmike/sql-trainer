<?php

namespace App\Services\Tasks;

use App\Models\Task;
use App\Repositories\SamplesRepository;

class TaskSolutionService
{
    private SamplesRepository $repository;

    public function __construct(SamplesRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getSolution(Task $task, string $statement): array
    {
        return $this->repository->execute($task->tasksMaterial->sample_schema_name, $statement);
    }
}
