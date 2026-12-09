<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        $userId = $request->user()->id;

        $overdue = Task::query()
            ->where('user_id', $userId)
            ->where('status', '!=', 'done')
            ->whereNotNull('due_at')
            ->where('due_at', '<', $now)
            ->latest('due_at')
            ->limit(5)
            ->get()
            ->map(fn (Task $task) => [
                'id' => 'overdue-'.$task->id,
                'task_id' => $task->id,
                'type' => 'overdue',
                'title' => 'Công việc đã quá hạn',
                'message' => $task->title,
                'time' => $task->due_at->diffForHumans(),
                'created_at' => $task->due_at->toIso8601String(),
                'sort_at' => $task->updated_at?->toIso8601String() ?? $task->due_at->toIso8601String(),
            ]);

        $dueSoon = Task::query()
            ->where('user_id', $userId)
            ->where('status', '!=', 'done')
            ->whereNotNull('due_at')
            ->whereBetween('due_at', [$now, $now->copy()->addHours(24)])
            ->orderBy('due_at')
            ->limit(5)
            ->get()
            ->map(fn (Task $task) => [
                'id' => 'due-'.$task->id,
                'task_id' => $task->id,
                'type' => 'due_soon',
                'title' => 'Sắp đến hạn',
                'message' => $task->title,
                'time' => $task->due_at->diffForHumans(),
                'created_at' => $task->due_at->toIso8601String(),
                'sort_at' => $task->updated_at?->toIso8601String() ?? $task->due_at->toIso8601String(),
            ]);

        $recent = Task::query()
            ->where('user_id', $userId)
            ->where('created_at', '>=', $now->copy()->subMinutes(15))
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Task $task) => [
                'id' => 'created-'.$task->id,
                'task_id' => $task->id,
                'type' => 'created',
                'title' => 'Công việc mới',
                'message' => $task->title,
                'time' => $task->created_at->diffForHumans(),
                'created_at' => $task->created_at->toIso8601String(),
                'sort_at' => $task->updated_at?->toIso8601String() ?? $task->created_at->toIso8601String(),
            ]);

        $notifications = $overdue
            ->concat($dueSoon)
            ->concat($recent)
            ->unique('id')
            ->sortByDesc(fn (array $notification) => $notification['sort_at'])
            ->values();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $notifications->count(),
            'server_time' => $now->toIso8601String(),
        ]);
    }
}
