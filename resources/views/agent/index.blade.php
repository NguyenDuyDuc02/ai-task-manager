@extends('layouts.app')
@section('title', 'AI Assistant')
@section('content')
<div class="mx-auto max-w-4xl">
    <h2 class="text-3xl font-bold">AI Planner</h2>
    <p class="mt-2 text-slate-500">Mô tả mục tiêu, AI sẽ đề xuất kế hoạch và các nhiệm vụ.</p>
    <form id="agent-form" class="mt-8 rounded-xl border bg-white p-6">
        <label class="mb-2 block font-medium" for="message">Bạn muốn hoàn thành điều gì?</label>
        <textarea id="message" name="message" rows="4" required class="w-full rounded-lg border p-3" placeholder="Ví dụ: Lập kế hoạch học Laravel trong 7 ngày, mỗi ngày 2 tiếng..."></textarea>
        <button class="mt-4 rounded-lg bg-blue-600 px-5 py-3 font-medium text-white" type="submit">Tạo kế hoạch</button>
    </form>
    <pre id="agent-output" class="mt-6 min-h-24 overflow-auto rounded-xl bg-slate-900 p-5 text-sm text-green-300"></pre>
</div>
@endsection
