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
        //заменить на array_udiff($this->userSolution, $this->solution, 'callbackfunction'); чтобы подсветить где что не так в запросе
        return $solution;
    }
}
