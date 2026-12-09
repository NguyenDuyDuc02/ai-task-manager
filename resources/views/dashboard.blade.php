@extends('layouts.app')
@section('title', 'Tổng quan')
@section('content')
<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-[13px] font-semibold text-[#9aa0ae]">{{ now()->format('d/m/Y') }}</p>
        <h1 class="font-[Manrope] text-[28px] font-extrabold tracking-tight text-[#202637]">Xin chào, {{ auth()->user()->name }} 👋</h1>
    </div>
    <button id="open-task-modal" class="flex h-11 items-center justify-center gap-2 rounded-lg bg-[#635bff] px-5 text-[13px] font-bold text-white shadow-[0_8px_20px_rgba(99,91,255,.16)] transition hover:bg-[#554df0]">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Thêm công việc
    </button>
</div>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" id="dashboard-stats">
    @foreach ([['Tổng công việc','task','0','purple'],['Đang thực hiện','progress','0','orange'],['Hoàn thành','done','0','green'],['Quá hạn','overdue','0','red']] as $card)
    <article class="rounded-xl border border-[#eceef3] bg-white p-5">
        <div class="flex items-center justify-between">
            <p class="text-[13px] font-semibold text-[#858c9d]">{{ $card[0] }}</p>
            @if ($card[1] === 'task')
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#efefff] text-[#635bff]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            @elseif ($card[1] === 'progress')
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#fff4df] text-[#f59e42]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
            @elseif ($card[1] === 'done')
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#eaf8f1] text-[#43aa7a]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="m8 12 2.5 2.5L16 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            @else
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#fff0ef] text-[#e66c63]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 8v5M12 17h.01M10.3 3.8 2.7 17A2 2 0 0 0 4.4 20h15.2a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            @endif
        </div>
        <p class="mt-5 font-[Manrope] text-[30px] font-extrabold" data-stat="{{ $card[1] }}">{{ $card[2] }}</p>
        <p class="mt-1 text-[12px] text-[#a2a7b4]">{{ $card[1] === 'done' ? 'Nhiệm vụ đã hoàn tất' : ($card[1] === 'overdue' ? 'Cần xử lý sớm' : 'Cập nhật theo thời gian thực') }}</p>
    </article>
    @endforeach
</section>

<section class="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1.7fr)_minmax(300px,.75fr)]">
    <article class="overflow-hidden rounded-xl border border-[#eceef3] bg-white">
        <div class="flex h-16 items-center justify-between border-b border-[#eff1f4] px-5">
            <div>
                <h2 class="font-[Manrope] text-[15px] font-extrabold">Công việc gần đây</h2>
                <p class="mt-0.5 text-[11px] text-[#9aa0ae]">Các nhiệm vụ cần chú ý</p>
            </div>
            <a href="{{ route('tasks.page') }}" class="text-[12px] font-bold text-[#635bff]">Xem tất cả</a>
        </div>
        <div id="recent-task-list" class="divide-y divide-[#f0f1f4]"><div class="p-8 text-center text-[13px] text-[#9aa0ae]">Đang tải công việc...</div></div>
    </article>

    <article class="relative overflow-hidden rounded-xl bg-[#25233d] p-6 text-white">
        <div class="absolute -right-12 -top-12 h-40 w-40 rounded-full bg-[#635bff]/30 blur-2xl"></div>
        <div class="relative">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/10"><svg width="21" height="21" viewBox="0 0 24 24" fill="none"><path d="m12 3 1.5 5.5L19 10l-5.5 1.5L12 17l-1.5-5.5L5 10l5.5-1.5L12 3Zm7 13 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z" fill="currentColor"/></svg></span>
            <p class="mt-5 text-[11px] font-bold uppercase tracking-[.16em] text-[#aaa6d8]">AI Planner</p>
            <h2 class="mt-2 max-w-[260px] font-[Manrope] text-[20px] font-extrabold leading-[1.35]">Biến mục tiêu thành kế hoạch hành động</h2>
            <p class="mt-3 max-w-[290px] text-[13px] leading-6 text-[#c3c1d5]">Mô tả điều bạn muốn hoàn thành. AI sẽ đề xuất các bước, ưu tiên và thời hạn.</p>
            <a href="{{ route('agent.index') }}" class="mt-6 flex h-11 items-center justify-center gap-2 rounded-lg bg-white text-[13px] font-bold text-[#25233d] transition hover:bg-[#f1efff]">Tạo kế hoạch với AI <span>→</span></a>
        </div>
    </article>
</section>

<div id="task-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#171828]/35 p-4 backdrop-blur-sm">
    <form id="task-form" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-center justify-between"><h2 class="font-[Manrope] text-lg font-extrabold">Thêm công việc mới</h2><button type="button" id="close-task-modal" class="grid h-9 w-9 place-items-center rounded-lg text-[#9298a7] hover:bg-[#f3f4f6]">×</button></div>
        <label class="mt-6 block text-[12px] font-bold text-[#697184]">Tên công việc</label>
        <input name="title" required class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[14px] outline-none focus:border-[#635bff]" placeholder="Ví dụ: Hoàn thành báo cáo tuần">
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><label class="text-[12px] font-bold text-[#697184]">Ưu tiên</label><select name="priority" class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] bg-white px-3 text-[14px]"><option value="medium">Trung bình</option><option value="high">Cao</option><option value="low">Thấp</option></select></div>
            <div><label class="text-[12px] font-bold text-[#697184]">Hạn hoàn thành</label><input name="due_at" type="datetime-local" class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px]"></div>
        </div>
        <div class="mt-6 flex justify-end gap-3"><button type="button" id="cancel-task-modal" class="h-10 rounded-lg px-4 text-[13px] font-bold text-[#697184]">Huỷ</button><button type="submit" class="h-10 rounded-lg bg-[#635bff] px-5 text-[13px] font-bold text-white">Tạo công việc</button></div>
    </form>
</div>
@endsection
