<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        return Plan::where('user_id', $request->user()->id)
            ->withCount('tasks')
            ->latest()
            ->paginate(20);
    }

    public function show(Request $request, Plan $plan)
    {
        abort_unless($plan->user_id === $request->user()->id, 404);

        return $plan->load('tasks');
    }

    public function destroy(Request $request, Plan $plan)
    {
        abort_unless($plan->user_id === $request->user()->id, 404);

        $plan->tasks()->delete();
        $plan->delete();

        return response()->json(['success' => true]);
    }
}
