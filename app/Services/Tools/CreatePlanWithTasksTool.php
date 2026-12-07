<?php

namespace App\Services\Tools;

use App\Models\Plan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CreatePlanWithTasksTool
{
    public function execute(array $arguments, int $userId): array
    {
        $validator = Validator::make($arguments, [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'tasks' => ['required', 'array', 'min:1', 'max:30'],
            'tasks.*.title' => ['required', 'string', 'max:255'],
            'tasks.*.description' => ['nullable', 'string'],
            'tasks.*.due_at' => ['required', 'date'],
            'tasks.*.priority' => ['required', 'in:low,medium,high'],
            'tasks.*.estimated_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $plan = Plan::create([
            'user_id' => $userId,
            'title' => $arguments['title'],
            'description' => $arguments['description'] ?? null,
            'start_date' => $arguments['start_date'],
            'end_date' => $arguments['end_date'],
            'status' => 'active',
        ]);

        foreach ($arguments['tasks'] as $task) {
            $plan->tasks()->create([
                'user_id' => $userId,
                'title' => $task['title'],
                'description' => $task['description'] ?? null,
                'due_at' => $task['due_at'],
                'priority' => $task['priority'],
                'estimated_minutes' => $task['estimated_minutes'],
                'status' => 'todo',
            ]);
        }

        return [
            'plan_id' => $plan->id,
            'created_count' => $plan->tasks()->count(),
        ];
    }
}
