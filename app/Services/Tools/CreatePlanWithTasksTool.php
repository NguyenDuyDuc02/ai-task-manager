<?php

namespace App\Services\Tools;

use App\Models\Plan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CreatePlanWithTasksTool
{
    public function execute(array $arguments, int $userId): array
    {
        $arguments = $this->normalizeArguments($arguments);

        $validator = Validator::make($arguments, [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'tasks' => ['required', 'array', 'min:1', 'max:30'],
            'tasks.*.title' => ['required', 'string', 'max:255'],
            'tasks.*.description' => ['nullable', 'string'],
            'tasks.*.instructions' => ['nullable', 'string', 'max:5000'],
            'tasks.*.example' => ['nullable', 'string', 'max:5000'],
            'tasks.*.image_url' => ['nullable', 'url', 'max:2048'],
            'tasks.*.video_url' => ['nullable', 'url', 'max:2048'],
            'tasks.*.resources' => ['nullable', 'array', 'max:20'],
            'tasks.*.due_at' => ['required', 'date'],
            'tasks.*.priority' => ['required', 'in:low,medium,high'],
            'tasks.*.estimated_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $description = trim((string) ($arguments['description'] ?? ''));
        if (!empty($arguments['trending_ideas']) && is_array($arguments['trending_ideas'])) {
            $trendLines = collect($arguments['trending_ideas'])
                ->filter(fn ($idea) => is_array($idea) && !empty($idea['title']))
                ->map(function (array $idea) {
                    $platform = !empty($idea['platform']) ? "[{$idea['platform']}] " : '';
                    $hook = !empty($idea['hook']) ? " — Hook: {$idea['hook']}" : '';

                    return "• {$platform}{$idea['title']}{$hook}";
                })
                ->implode("\n");

            if ($trendLines !== '') {
                $description = ($description !== '' ? $description."\n\n" : '')."Ý tưởng xu hướng:\n".$trendLines;
            }
        }

        $plan = Plan::create([
            'user_id' => $userId,
            'title' => $arguments['title'],
            'description' => $description !== '' ? $description : null,
            'start_date' => $arguments['start_date'],
            'end_date' => $arguments['end_date'],
            'status' => 'active',
        ]);

        foreach ($arguments['tasks'] as $task) {
            $plan->tasks()->create([
                'user_id' => $userId,
                'title' => $task['title'],
                'description' => $task['description'] ?? null,
                'instructions' => $task['instructions'] ?? null,
                'example' => $task['example'] ?? null,
                'image_url' => $task['image_url'] ?: null,
                'video_url' => $task['video_url'] ?: null,
                'resources' => $task['resources'] ?? null,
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

    private function normalizeArguments(array $arguments): array
    {
        $startDate = !empty($arguments['start_date']) && strtotime((string) $arguments['start_date']) !== false
            ? date('Y-m-d', strtotime((string) $arguments['start_date']))
            : now()->toDateString();

        $endDate = !empty($arguments['end_date']) && strtotime((string) $arguments['end_date']) !== false
            ? date('Y-m-d', strtotime((string) $arguments['end_date']))
            : date('Y-m-d', strtotime($startDate.' +7 days'));

        if ($endDate < $startDate) {
            $endDate = $startDate;
        }

        $arguments['start_date'] = $startDate;
        $arguments['end_date'] = $endDate;

        $tasks = is_array($arguments['tasks'] ?? null) ? $arguments['tasks'] : [];
        $arguments['tasks'] = array_map(function ($task) use ($startDate) {
            if (!is_array($task)) {
                return $task;
            }

            if (is_array($task['instructions'] ?? null)) {
                $task['instructions'] = implode("\n", array_map('strval', $task['instructions']));
            }

            if (is_array($task['example'] ?? null)) {
                $task['example'] = json_encode($task['example'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            foreach (['image_url', 'video_url'] as $urlField) {
                $val = trim((string) ($task[$urlField] ?? ''));
                $task[$urlField] = filter_var($val, FILTER_VALIDATE_URL) ? $val : null;
            }

            $priority = strtolower(trim((string) ($task['priority'] ?? 'medium')));
            $task['priority'] = in_array($priority, ['low', 'medium', 'high'], true) ? $priority : 'medium';

            $minutes = (int) ($task['estimated_minutes'] ?? 60);
            $task['estimated_minutes'] = max(1, min(1440, $minutes));

            if (empty($task['due_at']) || strtotime((string) $task['due_at']) === false) {
                $task['due_at'] = $startDate.'T09:00:00';
            }

            return $task;
        }, $tasks);

        return $arguments;
    }
}
