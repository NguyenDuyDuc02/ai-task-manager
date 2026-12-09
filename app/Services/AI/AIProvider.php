<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Provider adapter placeholder.
 * Implement the selected provider's official tool/function-calling request format here.
 * Keep provider-specific JSON mapping out of AgentService.
 */
class AIProvider
{
    private const FALLBACK_MODELS = [
        'gemini-2.5-pro' => 'Gemini 2.5 Pro',
        'gemini-2.5-flash' => 'Gemini 2.5 Flash',
        'gemini-2.5-flash-lite' => 'Gemini 2.5 Flash-Lite',
        'gemini-2.0-flash' => 'Gemini 2.0 Flash',
        'gemini-2.0-flash-lite' => 'Gemini 2.0 Flash-Lite',
        'gemini-3.5-flash-lite' => 'Gemini 3.5 Flash Lite',
    ];

    /**
     * @return array<string, string>
     */
    public function availableModels(): array
    {
        $provider = config('services.ai.provider');
        $apiKey = trim((string) config('services.ai.api_key', ''));

        if ($provider !== 'gemini' || $apiKey === '') {
            return self::FALLBACK_MODELS;
        }

        $cacheKey = 'gemini_models_'.sha1($apiKey);
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(8)
                ->acceptJson()
                ->get('https://generativelanguage.googleapis.com/v1beta/models', [
                    'key' => $apiKey,
                    'pageSize' => 100,
                ]);

            if (!$response->successful()) {
                return self::FALLBACK_MODELS;
            }

            $models = [];
            foreach ($response->json('models', []) as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $methods = $item['supportedGenerationMethods'] ?? [];
                if (!is_array($methods) || !in_array('generateContent', $methods, true)) {
                    continue;
                }

                $id = preg_replace('/^models\//', '', (string) ($item['name'] ?? ''));
                if ($id === '' || !str_starts_with($id, 'gemini-')) {
                    continue;
                }

                if (preg_match('/(embedding|tts|imagen|veo|aqa|robotics|image-generation)/i', $id)) {
                    continue;
                }

                $models[$id] = (string) ($item['displayName'] ?: $id);
            }

            if (empty($models)) {
                return self::FALLBACK_MODELS;
            }

            uksort($models, fn (string $a, string $b) => strnatcasecmp($b, $a));
            Cache::put($cacheKey, $models, now()->addMinutes(30));

            return $models;
        } catch (\Throwable) {
            return self::FALLBACK_MODELS;
        }
    }

    public function proposePlan(string $message, array $context, ?string $selectedModel = null): array
    {
        $provider = config('services.ai.provider');
        $apiKey = config('services.ai.api_key');

        $wantsPlan = $this->wantsPlanProposal($message);

        if (!$apiKey) {
            if (!$wantsPlan) {
                return [
                    'message' => "Chào bạn! Mình là trợ lý AI của **TaskFlow**.\n\nBạn có thể trò chuyện tự nhiên với mình như trên web để:\n- Hỏi đáp, brainstorm ý tưởng nội dung & bắt trend mạng xã hội\n- Viết kịch bản, caption, hoặc phân tích vấn đề\n- Nhờ mình **lập kế hoạch** và tự động tạo danh sách công việc khi bạn cần.\n\nBạn đang muốn trao đổi về chủ đề gì hôm nay?",
                    'proposal' => null,
                ];
            }

            $start = now()->startOfDay();
            $goal = mb_substr(trim($message), 0, 255) ?: 'Kế hoạch công việc mới';

            return [
                'message' => 'Tôi đã phân rã mục tiêu thành 4 công việc kèm các ý tưởng xu hướng mạng xã hội. Hãy xem xét trước khi xác nhận.',
                'proposal' => [
                    'title' => mb_substr($goal, 0, 120),
                    'description' => 'Kế hoạch được tạo tự động dựa trên mục tiêu: '.$goal,
                    'start_date' => $start->toDateString(),
                    'end_date' => $start->copy()->addDays(7)->toDateString(),
                    'trending_ideas' => [
                        [
                            'title' => 'Behind the scenes / Quá trình thực hiện thực tế',
                            'platform' => 'TikTok',
                            'hook' => '3 giây đầu: "Đừng làm theo cách cũ nữa, đây là cách mình tối ưu..."',
                            'format' => 'Mini Vlog / POV',
                            'angle' => 'Chia sẻ góc nhìn chân thực, bài học rút ra và kêu gọi bình luận.',
                            'hashtags' => ['#xuhuong', '#productivity', '#chiasekinhnghiem'],
                        ],
                        [
                            'title' => 'Checklist 3 bước nhanh gọn dễ áp dụng ngay',
                            'platform' => 'Reels',
                            'hook' => '"Lưu ngay 3 bước này nếu bạn đang bắt đầu..."',
                            'format' => 'Carousel / Text on Video',
                            'angle' => 'Trình bày trực quan, nhịp nhanh, dễ lưu và chia sẻ.',
                            'hashtags' => ['#meohay', '#reelsvn', '#checklist'],
                        ],
                    ],
                    'tasks' => [
                        ['title' => 'Xác định phạm vi và kết quả mong muốn', 'description' => 'Chốt mục tiêu cụ thể, tiêu chí hoàn thành và các nguồn lực cần thiết.', 'due_at' => $start->copy()->addDay()->toIso8601String(), 'priority' => 'high', 'estimated_minutes' => 60],
                        ['title' => 'Chuẩn bị tài liệu và công cụ', 'description' => 'Tổng hợp tài liệu tham khảo, công cụ và thông tin cần cho mục tiêu.', 'due_at' => $start->copy()->addDays(2)->toIso8601String(), 'priority' => 'medium', 'estimated_minutes' => 90],
                        ['title' => 'Thực hiện giai đoạn chính', 'description' => 'Tập trung hoàn thành các bước quan trọng nhất theo thứ tự ưu tiên.', 'due_at' => $start->copy()->addDays(5)->toIso8601String(), 'priority' => 'high', 'estimated_minutes' => 180],
                        ['title' => 'Rà soát và hoàn thiện', 'description' => 'Kiểm tra kết quả, sửa lỗi còn tồn tại và chuẩn bị tổng kết.', 'due_at' => $start->copy()->addDays(7)->toIso8601String(), 'priority' => 'medium', 'estimated_minutes' => 90],
                    ],
                ],
            ];
        }

        if ($provider !== 'gemini') {
            throw new RuntimeException("AI provider chưa được hỗ trợ: {$provider}");
        }

        $allowedModels = array_keys($this->availableModels());
        $defaultModel = (string) config('services.ai.model', $allowedModels[0] ?? 'gemini-2.5-flash');
        $model = $selectedModel && in_array($selectedModel, $allowedModels, true)
            ? $selectedModel
            : $defaultModel;

        if (!in_array($model, $allowedModels, true)) {
            $model = $allowedModels[0] ?? 'gemini-2.5-flash';
        }

        $contents = $this->buildGeminiContents($message, $context);
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
            .rawurlencode($model).':generateContent?key='.rawurlencode((string) $apiKey);

        if (!$wantsPlan) {
            return $this->sendFreeformChat($url, $contents, $context);
        }

        $response = Http::timeout(60)
            ->acceptJson()
            ->post($url, [
                'systemInstruction' => [
                    'parts' => [['text' => $this->buildPlanSystemInstruction($context)]],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.75,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (!$response->successful()) {
            $error = $response->json('error.message')
                ?? $response->json('message')
                ?? 'Gemini không thể xử lý yêu cầu.';
            throw new RuntimeException("Gemini: {$error}");
        }

        $text = collect($response->json('candidates.0.content.parts', []))
            ->pluck('text')
            ->filter()
            ->implode("\n");

        $text = trim($text);
        $text = preg_replace('/^```(?:json)?\s*/i', '', $text) ?? $text;
        $text = preg_replace('/\s*```$/', '', $text) ?? $text;
        $data = json_decode($text, true);

        if (!is_array($data) || !isset($data['message'])) {
            throw new RuntimeException('Gemini trả dữ liệu không đúng định dạng.');
        }

        $proposal = isset($data['proposal']) && is_array($data['proposal']) && !empty($data['proposal']['tasks'])
            ? $this->stripDisallowedTaskFields($data['proposal'])
            : null;

        return [
            'message' => (string) $data['message'],
            'proposal' => $proposal,
        ];
    }

    private function buildGeminiContents(string $message, array $context): array
    {
        $contents = [];
        $history = $context['recent_messages'] ?? [];

        if (is_array($history)) {
            foreach ($history as $item) {
                $text = trim((string) ($item['content'] ?? ''));
                if ($text === '') {
                    continue;
                }
                $role = ($item['role'] ?? 'user') === 'assistant' ? 'model' : 'user';
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => $text]],
                ];
            }
        }

        $last = end($contents);
        if (!$last || $last['role'] !== 'user' || $last['parts'][0]['text'] !== trim($message)) {
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => trim($message)]],
            ];
        }

        return $contents;
    }

    private function wantsPlanProposal(string $message): bool
    {
        $trimmed = mb_strtolower(trim($message));

        return (bool) preg_match(
            '/(lập kế hoạch|tạo kế hoạch|kế hoạch|lộ trình|lịch trình|tạo task|danh sách công việc|chia nhỏ|phân rã|\bplan\b|\broadmap\b|\bschedule\b)/u',
            $trimmed
        );
    }

    private function sendFreeformChat(string $url, array $contents, array $context): array
    {
        $basePayload = [
            'systemInstruction' => [
                'parts' => [['text' => $this->buildChatSystemInstruction($context)]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.8,
            ],
        ];

        $response = Http::timeout(60)
            ->acceptJson()
            ->post($url, $basePayload + [
                'tools' => [
                    ['google_search' => new \stdClass()],
                ],
            ]);

        // Fallback gracefully if the selected model does not support google_search grounding
        if (!$response->successful() && $response->status() === 400) {
            $response = Http::timeout(60)
                ->acceptJson()
                ->post($url, $basePayload);
        }

        if (!$response->successful()) {
            $error = $response->json('error.message')
                ?? $response->json('message')
                ?? 'Gemini không thể xử lý yêu cầu.';
            throw new RuntimeException("Gemini: {$error}");
        }

        $text = collect($response->json('candidates.0.content.parts', []))
            ->pluck('text')
            ->filter()
            ->implode("\n");

        $text = trim($text);
        if ($text === '') {
            throw new RuntimeException('Gemini không trả về nội dung phản hồi.');
        }

        return [
            'message' => $text,
            'proposal' => null,
        ];
    }

    private function buildChatSystemInstruction(array $context): string
    {
        $activeTasks = json_encode($context['active_tasks'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return "Bạn là trợ lý AI thân thiện, thông minh, trả lời tự nhiên và đầy đủ bằng tiếng Việt giống như Gemini trên web.\n"
            ."Hôm nay: ".now()->toIso8601String()."\n"
            ."Nếu người dùng hỏi về công việc đang có trong TaskFlow, bạn có thể tham khảo danh sách sau: {$activeTasks}\n"
            ."Hãy trả lời trực tiếp, rõ ràng, dùng Markdown tự nhiên (tiêu đề, in đậm, danh sách...) khi cần. Không cần trả về JSON.";
    }

    private function buildPlanSystemInstruction(array $context): string
    {
        $activeTasks = json_encode($context['active_tasks'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return "Bạn là trợ lý lập kế hoạch công việc bằng tiếng Việt của TaskFlow.\n"
            ."Hôm nay: ".now()->toIso8601String()."\n"
            ."Công việc hiện tại của người dùng (JSON): {$activeTasks}\n\n"
            ."Hãy phân rã yêu cầu thành một kế hoạch thực tế. CHỈ trả về đúng 1 JSON hợp lệ, không bọc markdown:\n"
            ."- Trong proposal.trending_ideas: 3-5 ý tưởng xu hướng mạng xã hội (TikTok, Reels, YouTube Shorts, Threads, Facebook) nếu phù hợp với chủ đề, gồm title, platform, hook, format, angle, hashtags.\n"
            ."- Trong proposal.tasks: 4-7 công việc ngắn gọn với title, description, due_at (YYYY-MM-DDTHH:mm:ss), priority (low|medium|high), estimated_minutes (số phút). KHÔNG trả về hình ảnh, URL ảnh/video hay trường hướng dẫn (instructions).\n"
            .'Schema JSON: {"mode":"plan","message":"string","proposal":{"title":"string","description":"string","start_date":"YYYY-MM-DD","end_date":"YYYY-MM-DD","trending_ideas":[{"title":"string","platform":"string","hook":"string","format":"string","angle":"string","hashtags":["#tag"]}],"tasks":[{"title":"string","description":"string","due_at":"YYYY-MM-DDTHH:mm:ss","priority":"low|medium|high","estimated_minutes":number}]}}';
    }

    private function stripDisallowedTaskFields(array $proposal): array
    {
        if (!isset($proposal['tasks']) || !is_array($proposal['tasks'])) {
            return $proposal;
        }

        $proposal['tasks'] = array_map(function ($task) {
            if (!is_array($task)) {
                return $task;
            }

            unset(
                $task['instructions'],
                $task['image_url'],
                $task['images'],
                $task['video_url'],
                $task['image_queries'],
                $task['image_prompts'],
            );

            return $task;
        }, $proposal['tasks']);

        return $proposal;
    }
}
