<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        return Task::query()
            ->where('user_id', $request->user()->id)
            ->when($request->date, fn ($q, $date) => $q->whereDate('due_at', $date))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(20);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated() + ['user_id' => $request->user()->id]);

        return response()->json(['data' => $task], 201);
    }

    public function show(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 404);
        return response()->json(['data' => $task->load('events')]);
    }

    public function update(StoreTaskRequest $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 404);
        $old = $task->toArray();
        $task->update($request->validated());
        $task->events()->create([
            'event_type' => 'updated',
            'old_data' => $old,
            'new_data' => $task->fresh()->toArray(),
        ]);

        return response()->json(['data' => $task->fresh()]);
    }

    public function destroy(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 404);
        $task->delete();

        return response()->json(['success' => true]);
    }

    public function complete(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 404);
        $old = $task->toArray();
        $task->update(['status' => 'done']);
        $task->events()->create([
            'event_type' => 'completed',
            'old_data' => $old,
            'new_data' => $task->fresh()->toArray(),
        ]);

        return response()->json(['data' => $task->fresh()]);
    }
}
