<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgentConversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        return AgentConversation::where('user_id', $request->user()->id)
            ->withCount('messages')
            ->latest()
            ->paginate(20);
    }

    public function show(Request $request, AgentConversation $conversation)
    {
        abort_unless($conversation->user_id === $request->user()->id, 404);

        return $conversation->load([
            'messages' => fn ($query) => $query->oldest(),
        ]);
    }

    public function destroy(Request $request, AgentConversation $conversation)
    {
        abort_unless($conversation->user_id === $request->user()->id, 404);

        $conversation->messages()->delete();
        $conversation->delete();

        return response()->json(['success' => true]);
    }

    public function destroyAll(Request $request)
    {
        $conversations = AgentConversation::where('user_id', $request->user()->id)->get();

        foreach ($conversations as $conversation) {
            $conversation->messages()->delete();
            $conversation->delete();
        }

        return response()->json(['success' => true, 'deleted_count' => $conversations->count()]);
    }
}
