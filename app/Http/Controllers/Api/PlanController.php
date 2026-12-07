<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;

class PlanController extends Controller
{
    public function index()
    {
        return Plan::withCount('tasks')->latest()->paginate(20);
    }

    public function show(Plan $plan)
    {
        return $plan->load('tasks');
    }
}
