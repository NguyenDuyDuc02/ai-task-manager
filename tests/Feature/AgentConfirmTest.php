<?php

namespace Tests\Feature;

use App\Models\AgentConversation;
use App\Models\User;
use App\Services\AI\AIProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AgentConfirmTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_confirm_proposed_plan_and_tasks_are_created(): void
    {
        $user = User::factory()->create();

        // Local fallback (no API key) generates a proposal
        config(['services.ai.api_key' => null]);

        $chatResponse = $this->actingAs($user)->postJson('/api/agent/chat', [
            'message' => 'Lập kế hoạch học Laravel trong 7 ngày',
        ])->assertOk();

        $conversationId = $chatResponse->json('conversation_id');
        $this->assertNotNull($conversationId);

        $confirmResponse = $this->actingAs($user)->postJson('/api/agent/confirm', [
            'conversation_id' => $conversationId,
            'approved' => true,
        ])->assertOk();

        $confirmResponse->assertJson([
            'success' => true,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('plans', [
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
        ]);
    }

    public function test_confirm_normalizes_messy_ai_fields(): void
    {
        $user = User::factory()->create();

        $conversation = AgentConversation::create([
            'user_id' => $user->id,
            'title' => 'Messy AI Proposal',
            'context' => [
                'pending_proposal' => [
                    'title' => 'Kế hoạch test',
                    'description' => 'Mô tả',
                    'start_date' => '2026-12-10',
                    'end_date' => '2026-12-09', // before start_date
                    'tasks' => [[
                        'title' => 'Bước 1',
                        'instructions' => ['1. Làm A', '2. Làm B'],
                        'image_url' => 'none',
                        'video_url' => 'N/A',
                        'priority' => 'HIGH',
                        'estimated_minutes' => 5000,
                        'due_at' => 'invalid-date',
                    ]],
                ],
            ],
        ]);

        $this->actingAs($user)->postJson('/api/agent/confirm', [
            'conversation_id' => $conversation->id,
            'approved' => true,
        ])->assertOk()->assertJson([
            'success' => true,
            'status' => 'completed',
            'result' => ['created_count' => 1],
        ]);

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Bước 1',
            'priority' => 'high',
            'estimated_minutes' => 1440,
            'image_url' => null,
            'video_url' => null,
        ]);
    }

    public function test_confirm_persists_multiple_images_and_trending_ideas(): void
    {
        $user = User::factory()->create();

        $conversation = AgentConversation::create([
            'user_id' => $user->id,
            'title' => 'Trends & Multi-images',
            'context' => [
                'pending_proposal' => [
                    'title' => 'Chiến dịch nội dung TikTok',
                    'description' => 'Kế hoạch tăng trưởng kênh',
                    'start_date' => '2026-12-10',
                    'end_date' => '2026-12-17',
                    'trending_ideas' => [[
                        'title' => 'POV 1 ngày làm việc',
                        'platform' => 'TikTok',
                        'hook' => '3 giây đầu gây tò mò',
                    ]],
                    'tasks' => [[
                        'title' => 'Quay clip mẫu',
                        'images' => [
                            'https://image.pollinations.ai/prompt/studio%201?width=800&height=500&nologo=true',
                            'https://image.pollinations.ai/prompt/studio%202?width=800&height=500&nologo=true',
                        ],
                        'priority' => 'high',
                        'estimated_minutes' => 90,
                        'due_at' => '2026-12-11T09:00:00',
                    ]],
                ],
            ],
        ]);

        $this->actingAs($user)->postJson('/api/agent/confirm', [
            'conversation_id' => $conversation->id,
            'approved' => true,
        ])->assertOk();

        $plan = \App\Models\Plan::where('user_id', $user->id)->latest('id')->first();
        $this->assertStringContainsString('POV 1 ngày làm việc', (string) $plan->description);

        $task = $plan->tasks()->first();
        $this->assertNull($task->image_url);
        $this->assertNull($task->resources);
    }

    public function test_available_models_discovers_latest_gemini_models_from_api_key(): void
    {
        Cache::flush();
        config([
            'services.ai.provider' => 'gemini',
            'services.ai.api_key' => 'AIzaFakeTestKey123',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models*' => Http::response([
                'models' => [
                    [
                        'name' => 'models/gemini-2.5-pro',
                        'displayName' => 'Gemini 2.5 Pro',
                        'supportedGenerationMethods' => ['generateContent'],
                    ],
                    [
                        'name' => 'models/gemini-3.0-flash',
                        'displayName' => 'Gemini 3.0 Flash',
                        'supportedGenerationMethods' => ['generateContent'],
                    ],
                    [
                        'name' => 'models/text-embedding-004',
                        'displayName' => 'Text Embedding 004',
                        'supportedGenerationMethods' => ['embedContent'],
                    ],
                ],
            ], 200),
        ]);

        $models = app(AIProvider::class)->availableModels();

        $this->assertArrayHasKey('gemini-3.0-flash', $models);
        $this->assertArrayHasKey('gemini-2.5-pro', $models);
        $this->assertArrayNotHasKey('text-embedding-004', $models);

        $user = User::factory()->create();
        $apiResponse = $this->actingAs($user)
            ->getJson('/api/agent/models')
            ->assertOk();

        $this->assertSame('Gemini 3.0 Flash', $apiResponse->json('models')['gemini-3.0-flash'] ?? null);
    }

    public function test_propose_plan_strips_images_and_instructions_from_ai_tasks(): void
    {
        Cache::flush();
        config([
            'services.ai.provider' => 'gemini',
            'services.ai.api_key' => 'AIzaFakeTestKey123',
            'services.ai.model' => 'gemini-2.5-flash',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'mode' => 'plan',
                                'message' => 'Kế hoạch quay video cà phê',
                                'proposal' => [
                                    'title' => 'Content Cà Phê',
                                    'description' => 'Kế hoạch 7 ngày',
                                    'start_date' => '2026-12-10',
                                    'end_date' => '2026-12-17',
                                    'tasks' => [[
                                        'title' => 'Quay cảnh pha latte art',
                                        'description' => 'Chuẩn bị góc quay và ánh sáng',
                                        'instructions' => '1. Làm A\n2. Làm B',
                                        'image_url' => 'https://example.com/a.jpg',
                                        'images' => ['https://example.com/b.jpg'],
                                        'priority' => 'high',
                                        'estimated_minutes' => 60,
                                        'due_at' => '2026-12-11T09:00:00',
                                    ]],
                                ],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $result = app(AIProvider::class)->proposePlan('Lập kế hoạch content cà phê', [], 'gemini-2.5-flash');

        $task = $result['proposal']['tasks'][0];
        $this->assertArrayNotHasKey('instructions', $task);
        $this->assertArrayNotHasKey('image_url', $task);
        $this->assertArrayNotHasKey('images', $task);
        $this->assertSame('Quay cảnh pha latte art', $task['title']);
    }

    public function test_agent_supports_natural_web_chat_without_forcing_plan_proposal(): void
    {
        $user = User::factory()->create();
        config(['services.ai.api_key' => null]);

        $response = $this->actingAs($user)->postJson('/api/agent/chat', [
            'message' => 'Xin chào, gợi ý giúp mình vài câu hook hay',
        ])->assertOk();

        $response->assertJson([
            'success' => true,
            'status' => 'replied',
            'proposal' => null,
        ]);
    }

    public function test_freeform_chat_uses_google_search_without_json_mode_and_falls_back_on_400(): void
    {
        Cache::flush();
        config([
            'services.ai.provider' => 'gemini',
            'services.ai.api_key' => 'AIzaFakeTestKey123',
            'services.ai.model' => 'gemini-2.5-flash',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models*' => Http::sequence()
                ->push(['error' => ['message' => 'Search grounding unsupported']], 400)
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => "**Xu hướng TikTok nổi bật**\n\n- POV 1 ngày làm việc\n- Review chân thực",
                            ]],
                        ],
                    ]],
                ], 200),
        ]);

        $result = app(AIProvider::class)->proposePlan('Trend TikTok tuần này là gì?', [], 'gemini-2.5-flash');

        $this->assertNull($result['proposal']);
        $this->assertStringContainsString('Xu hướng TikTok nổi bật', $result['message']);

        Http::assertSentCount(2);
    }
}
