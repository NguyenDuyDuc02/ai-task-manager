<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgentConversation;

class ConversationController extends Controller
{
    public function index()
    {
        return AgentConversation::withCount('messages')->latest()->paginate(20);
    }

    public function show(AgentConversation $conversation)
    {
        return $conversation->load('messages');
    }
}
