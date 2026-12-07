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
            ->when($request->date, fn ($q, $date) => $q->whereDate('due_at', $date))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(20);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated() + ['user_id' => 1]);

        return response()->json(['data' => $task], 201);
    }

    public function show(Task $task)
    {
        return response()->json(['data' => $task->load('events')]);
    }

    public function update(StoreTaskRequest $request, Task $task)
    {
        $old = $task->toArray();
        $task->update($request->validated());
        $task->events()->create([
            'event_type' => 'updated',
            'old_data' => $old,
            'new_data' => $task->fresh()->toArray(),
        ]);

        return response()->json(['data' => $task->fresh()]);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(['success' => true]);
    }

    public function complete(Task $task)
    {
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
