<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function summary(Request $request)
    {
        $tasks = Task::query()->where('user_id', $request->user()->id);

        return response()->json([
            'total' => (clone $tasks)->count(),
            'todo' => (clone $tasks)->where('status', 'todo')->count(),
            'in_progress' => (clone $tasks)->where('status', 'in_progress')->count(),
            'done' => (clone $tasks)->where('status', 'done')->count(),
            'overdue' => (clone $tasks)->whereNotNull('due_at')
                ->where('due_at', '<', Carbon::now())
                ->where('status', '!=', 'done')->count(),
        ]);
    }
}
