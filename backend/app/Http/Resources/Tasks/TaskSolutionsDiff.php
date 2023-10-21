<?php

namespace App\Http\Resources\Tasks;

class TaskSolutionsDiff implements \JsonSerializable
{
    private array $userSolution;
    private array $solution;

    public function __construct(array &$userSolution, array &$solution)
    {
        $this->userSolution = $userSolution;
        $this->solution = $solution;
    }

    public function jsonSerialize(): array
    {
        return [
            'userSolution' => $this->transformToTableView($this->userSolution),
            'solution' => $this->transformToTableView($this->solution),
        ];
    }

    private function transformToTableView(array $solution): array
    {
        return $solution;
    }
}
