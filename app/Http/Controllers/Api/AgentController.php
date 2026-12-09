<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Agent\AgentService;
use App\Services\AI\AIProvider;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgentController extends Controller
{
    public function models(AIProvider $ai)
    {
        return response()->json([
            'models' => $ai->availableModels(),
            'default' => config('services.ai.model'),
        ]);
    }

    public function chat(Request $request, AgentService $agent, AIProvider $ai)
    {
        $data = $request->validate([
            'conversation_id' => ['nullable', 'integer', 'exists:agent_conversations,id'],
            'message' => ['required', 'string', 'max:5000'],
            'model' => ['nullable', 'string', 'max:100', Rule::in(array_keys($ai->availableModels()))],
        ]);

        return response()->json($agent->chat($data, $request->user()->id));
    }

    public function confirm(Request $request, AgentService $agent)
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:agent_conversations,id'],
            'approved' => ['required', 'boolean'],
        ]);

        return response()->json($agent->confirm($data, $request->user()->id));
    }
}
