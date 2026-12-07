<?php

namespace App\Services\Agent;

use App\Services\Tools\CreatePlanWithTasksTool;
use InvalidArgumentException;

class ToolRegistry
{
    public function __construct(
        private CreatePlanWithTasksTool $createPlanWithTasks,
    ) {}

    public function execute(string $name, array $arguments, int $userId): array
    {
        return match ($name) {
            'create_plan_with_tasks' => $this->createPlanWithTasks->execute($arguments, $userId),
            default => throw new InvalidArgumentException("Unknown tool: {$name}"),
        };
    }
}
