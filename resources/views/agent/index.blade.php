@extends('layouts.app')
@section('title', 'Trợ lý AI')
@section('content')
<div class="w-full">
    <div class="mb-6"><p class="mb-1 text-[12px] font-semibold text-[#9aa0ae]">Hỗ trợ lập kế hoạch</p><h1 class="font-[Manrope] text-[28px] font-extrabold tracking-tight">Trợ lý AI</h1></div>

    <div class="grid min-h-[620px] overflow-hidden rounded-2xl border border-[#e7e9ef] bg-white lg:grid-cols-[240px_minmax(0,1fr)]">
        <aside class="hidden border-r border-[#eceef3] bg-[#fafafd] p-4 lg:block">
            <button id="new-chat" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg border border-[#e2e4eb] bg-white text-[12px] font-bold text-[#555d70] shadow-sm"><span class="text-lg">＋</span> Cuộc trò chuyện mới</button>
            <div class="mt-6 flex items-center justify-between px-2">
                <p class="text-[10px] font-bold uppercase tracking-[.14em] text-[#a8adba]">Gần đây</p>
                <button id="clear-conversations" class="text-[10px] font-bold text-[#df6a62] hover:text-[#c94f47]">Xoá tất cả</button>
            </div>
            <div id="conversation-list" class="mt-3 max-h-[460px] space-y-1 overflow-y-auto text-[12px] text-[#777f91]"><div class="px-3 py-2.5 text-[11px] text-[#a1a6b2]">Đang tải lịch sử...</div></div>
        </aside>

        <div class="flex min-h-[620px] flex-col">
            <div id="chat-messages" class="flex-1 space-y-5 p-5 md:p-8">
                <div class="flex gap-3">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#635bff] text-white"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="m12 3 1.5 5.5L19 10l-5.5 1.5L12 17l-1.5-5.5L5 10l5.5-1.5L12 3Z" fill="currentColor"/></svg></div>
                    <div class="max-w-[620px] rounded-2xl rounded-tl-md bg-[#f5f5fa] px-5 py-4"><p class="text-[13px] leading-6 text-[#50576a]">Xin chào! Bạn có thể trò chuyện tự nhiên với tôi về ý tưởng, nội dung bắt trend, viết kịch bản — hoặc nhờ tôi lập kế hoạch và tạo danh sách công việc khi bạn cần.</p></div>
                </div>
            </div>

            <div class="border-t border-[#eff1f4] p-4 md:p-5">
                <form id="agent-form" class="relative rounded-xl border border-[#dde0e7] bg-white p-2 shadow-[0_8px_30px_rgba(36,39,54,.06)] focus-within:border-[#9d98ff]">
                    <textarea id="message" name="message" rows="2" required class="block w-full resize-none px-3 py-2 text-[13px] leading-6 outline-none" placeholder="Nhập tin nhắn hoặc yêu cầu lập kế hoạch... (Enter để gửi, Shift+Enter xuống dòng)"></textarea>
                    <div class="flex items-center justify-between gap-3 px-2 pb-1">
                        <div class="flex min-w-0 items-center gap-2">
                            @inject('aiProvider', 'App\Services\AI\AIProvider')
                            @php
                                $availableModels = $aiProvider->availableModels();
                                $defaultModel = config('services.ai.model');
                                if (!array_key_exists($defaultModel, $availableModels)) {
                                    $defaultModel = array_key_first($availableModels);
                                }
                            @endphp
                            <select id="ai-model" name="model" class="h-8 max-w-[230px] rounded-lg border border-[#e2e4eb] bg-[#f7f8fa] px-2 text-[11px] font-bold text-[#697184] outline-none">
                                @foreach ($availableModels as $modelId => $modelLabel)
                                    <option value="{{ $modelId }}" @selected($defaultModel === $modelId)>{{ $modelLabel }}</option>
                                @endforeach
                            </select>
                            <span class="hidden text-[10px] text-[#a4a9b5] md:inline">Hãy kiểm tra trước khi xác nhận.</span>
                        </div>
                        <button type="submit" class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#635bff] text-white shadow-[0_6px_16px_rgba(99,91,255,.22)]" aria-label="Gửi">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
