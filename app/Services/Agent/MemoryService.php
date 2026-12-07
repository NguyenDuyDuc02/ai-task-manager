<?php

namespace App\Services\Agent;

use App\Models\AgentConversation;
use App\Models\Task;

class MemoryService
{
    public function build(AgentConversation $conversation, int $userId): array
    {
        return [
            'recent_messages' => $conversation->messages()
                ->latest()->take(12)->get()->reverse()
                ->map(fn ($message) => [
                    'role' => $message->role,
                    'content' => $message->content,
                ])->values()->all(),
            'active_tasks' => Task::where('user_id', $userId)
                ->whereIn('status', ['todo', 'in_progress'])
                ->orderBy('due_at')->limit(20)->get()
                ->toArray(),
        ];
    }
}
