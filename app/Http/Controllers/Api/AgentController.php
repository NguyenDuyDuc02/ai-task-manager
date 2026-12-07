<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Agent\AgentService;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function chat(Request $request, AgentService $agent)
    {
        $data = $request->validate([
            'conversation_id' => ['nullable', 'integer', 'exists:agent_conversations,id'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        return response()->json($agent->chat($data, 1));
    }

    public function confirm(Request $request, AgentService $agent)
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:agent_conversations,id'],
            'approved' => ['required', 'boolean'],
        ]);

        return response()->json($agent->confirm($data, 1));
    }
}
