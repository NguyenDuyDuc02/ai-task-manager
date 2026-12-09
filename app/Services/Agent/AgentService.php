<?php

namespace App\Services\Agent;

use App\Models\AgentConversation;
use App\Models\AgentMessage;
use App\Services\AI\AIProvider;
use Illuminate\Support\Facades\DB;

class AgentService
{
    public function __construct(
        private AIProvider $ai,
        private MemoryService $memory,
        private ToolRegistry $tools,
    ) {}

    public function chat(array $input, int $userId): array
    {
        $conversation = isset($input['conversation_id'])
            ? AgentConversation::where('user_id', $userId)->findOrFail($input['conversation_id'])
            : AgentConversation::create([
                'user_id' => $userId,
                'title' => mb_substr($input['message'], 0, 80),
                'context' => [],
            ]);

        AgentMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $input['message'],
        ]);

        $context = $this->memory->build($conversation, $userId);
        $result = $this->ai->proposePlan($input['message'], $context, $input['model'] ?? null);

        $hasProposal = is_array($result['proposal'] ?? null) && !empty($result['proposal']['tasks']);

        AgentMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $result['message'] ?? 'Đã xử lý yêu cầu.',
            'tool_calls' => $hasProposal ? $result['proposal'] : null,
        ]);

        // Keep proposed write operations pending only when the assistant proposed a plan.
        $conversation->update([
            'context' => $hasProposal
                ? array_merge($conversation->context ?? [], ['pending_proposal' => $result['proposal']])
                : [],
        ]);

        return [
            'success' => true,
            'conversation_id' => $conversation->id,
            'status' => $hasProposal ? 'awaiting_confirmation' : 'replied',
            'message' => $result['message'] ?? '',
            'proposal' => $hasProposal ? $result['proposal'] : null,
        ];
    }

    public function confirm(array $input, int $userId): array
    {
        $conversation = AgentConversation::where('user_id', $userId)
            ->findOrFail($input['conversation_id']);

        if (!$input['approved']) {
            $conversation->update(['context' => []]);
            return ['success' => true, 'status' => 'rejected'];
        }

        $proposal = $conversation->context['pending_proposal'] ?? null;
        abort_unless(is_array($proposal), 422, 'No pending proposal found.');

        $result = DB::transaction(function () use ($proposal, $userId) {
            return $this->tools->execute('create_plan_with_tasks', $proposal, $userId);
        });

        $conversation->update(['context' => []]);

        return ['success' => true, 'status' => 'completed', 'result' => $result];
    }
}
