<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Provider adapter placeholder.
 * Implement the selected provider's official tool/function-calling request format here.
 * Keep provider-specific JSON mapping out of AgentService.
 */
class AIProvider
{
    public function proposePlan(string $message, array $context): array
    {
        $provider = config('services.ai.provider');
        $apiKey = config('services.ai.api_key');

        if (!$apiKey) {
            return [
                'message' => 'AI API key is missing. Configure AI_API_KEY in .env.',
                'proposal' => [],
            ];
        }

        // This starter intentionally does not guess provider-specific response schemas.
        // Add Gemini or OpenAI tool-calling HTTP request/response mapping here.
        throw new RuntimeException("AI provider adapter not implemented for: {$provider}");
    }
}
