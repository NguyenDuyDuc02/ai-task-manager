@extends('layouts.app')
@section('title', 'Công việc')
@section('content')
<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-[12px] font-semibold text-[#9aa0ae]">Quản lý nhiệm vụ</p>
        <h1 class="font-[Manrope] text-[28px] font-extrabold tracking-tight">Công việc</h1>
    </div>
    <button id="open-task-modal"
        class="flex h-11 items-center justify-center gap-2 rounded-lg bg-[#635bff] px-5 text-[13px] font-bold text-white shadow-[0_8px_20px_rgba(99,91,255,.16)]"><span
            class="text-lg">+</span> Thêm công việc</button>
</div>

<div class="mb-5 flex flex-col gap-3 rounded-xl border border-[#eceef3] bg-white p-3 sm:flex-row">
    <div class="relative flex-1"><svg class="absolute left-3 top-1/2 -translate-y-1/2 text-[#a0a6b3]" width="17"
            height="17" viewBox="0 0 24 24" fill="none">
            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
            <path d="m20 20-4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
        </svg><input id="task-search"
            class="h-10 w-full rounded-lg border-0 bg-[#f7f8fa] pl-10 pr-3 text-[13px] outline-none"
            placeholder="Tìm công việc..."></div>
    <select id="task-status-filter"
        class="h-10 rounded-lg border-0 bg-[#f7f8fa] px-3 text-[12px] font-bold text-[#697184] outline-none">
        <option value="">Tất cả trạng thái</option>
        <option value="todo">Chưa bắt đầu</option>
        <option value="in_progress">Đang thực hiện</option>
        <option value="done">Hoàn thành</option>
    </select>
</div>

<div id="task-page-list" class="space-y-3">
    <div class="rounded-xl border border-[#eceef3] bg-white p-10 text-center text-[13px] text-[#9aa0ae]">Đang tải công
        việc...</div>
</div>

<div id="task-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#171828]/35 p-4 backdrop-blur-sm">
    <form id="task-form" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-center justify-between">
            <h2 class="font-[Manrope] text-lg font-extrabold">Thêm công việc mới</h2><button type="button"
                id="close-task-modal"
                class="grid h-9 w-9 place-items-center rounded-lg text-[#9298a7] hover:bg-[#f3f4f6]">×</button>
        </div>
        <label class="mt-6 block text-[12px] font-bold text-[#697184]">Tên công việc</label><input name="title" required
            class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[14px] outline-none focus:border-[#635bff]"
            placeholder="Ví dụ: Hoàn thành báo cáo tuần">
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><label class="text-[12px] font-bold text-[#697184]">Ưu tiên</label><select name="priority"
                    class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] bg-white px-3 text-[14px]">
                    <option value="medium">Trung bình</option>
                    <option value="high">Cao</option>
                    <option value="low">Thấp</option>
                </select></div>
            <div><label class="text-[12px] font-bold text-[#697184]">Hạn hoàn thành</label><input name="due_at"
                    type="datetime-local" class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px]">
            </div>
        </div>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><label class="text-[12px] font-bold text-[#697184]">Hình ảnh minh hoạ (URL)</label><input
                    name="image_url" type="url"
                    class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px]"
                    placeholder="https://..."></div>
            <div><label class="text-[12px] font-bold text-[#697184]">Video minh hoạ (URL)</label><input name="video_url"
                    type="url" class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px]"
                    placeholder="YouTube hoặc video URL"></div>
        </div>
        <label class="mt-4 block text-[12px] font-bold text-[#697184]">Hướng dẫn thực hiện</label><textarea
            name="instructions" rows="3"
            class="mt-2 w-full rounded-lg border border-[#dde0e7] p-3 text-[13px] outline-none focus:border-[#635bff]"
            placeholder="Các bước chi tiết cần làm..."></textarea>
        <label class="mt-4 block text-[12px] font-bold text-[#697184]">Ví dụ minh hoạ</label><textarea name="example"
            rows="3"
            class="mt-2 w-full rounded-lg border border-[#dde0e7] p-3 text-[13px] outline-none focus:border-[#635bff]"
            placeholder="Ví dụ thực tế, đoạn code hoặc tình huống mẫu..."></textarea>
        <div class="mt-6 flex justify-end gap-3"><button type="button" id="cancel-task-modal"
                class="h-10 rounded-lg px-4 text-[13px] font-bold text-[#697184]">Huỷ</button><button type="submit"
                class="h-10 rounded-lg bg-[#635bff] px-5 text-[13px] font-bold text-white">Tạo công việc</button></div>
    </form>
</div>

<div id="task-detail-modal" class="fixed inset-0 z-50 hidden justify-end bg-[#171828]/0 opacity-0 backdrop-blur-0 transition-all duration-300 ease-out">
    <article id="task-detail-panel" class="h-full w-full max-w-[860px] translate-x-full overflow-y-auto bg-white shadow-[-20px_0_50px_rgba(36,39,54,.16)] transition-transform duration-300 ease-out">
        <div
            class="sticky top-0 z-20 flex items-center justify-between border-b border-[#eff1f4] bg-white/95 px-5 py-4 backdrop-blur md:px-7">
            <div class="min-w-0 pr-4">
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#9aa0ae]">Chi tiết công việc</p>
                <h2 id="detail-title" class="mt-1 truncate font-[Manrope] text-lg font-extrabold">—</h2>
            </div>
            <button type="button" id="close-detail-modal"
                class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-[#eceef3] text-lg text-[#9298a7] hover:bg-[#f3f4f6]"
                aria-label="Đóng">×</button>
        </div>

        <div class="p-5 md:p-7">
            <div class="rounded-2xl border border-[#eceef3] bg-[#fafaff] p-5">
                <div id="detail-meta" class="mb-4 flex flex-wrap gap-2"></div>
                <p id="detail-description" class="text-[14px] leading-7 text-[#697184]"></p>
            </div>

            <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1.35fr)_minmax(240px,.65fr)]">
                <section class="overflow-hidden rounded-2xl border border-[#eceef3]">
                    <div class="flex h-14 items-center justify-between border-b border-[#eff1f4] px-5">
                        <h3 class="font-[Manrope] text-[14px] font-extrabold">Hướng dẫn thực hiện</h3>
                        <span id="detail-step-count"
                            class="rounded-md bg-[#f0efff] px-2 py-1 text-[10px] font-bold text-[#635bff]"></span>
                    </div>
                    <div id="detail-instructions" class="divide-y divide-[#f0f1f4]"></div>
                </section>

                <aside class="space-y-5">
                    <section id="detail-media-section" class="overflow-hidden rounded-2xl border border-[#eceef3]">
                        <div class="border-b border-[#eff1f4] px-4 py-3">
                            <h3 class="text-[12px] font-extrabold">Hình ảnh & video</h3>
                        </div>
                        <div id="detail-media" class="space-y-3 p-3"></div>
                    </section>
                    <section id="detail-resources-section"
                        class="hidden overflow-hidden rounded-2xl border border-[#eceef3]">
                        <div class="border-b border-[#eff1f4] px-4 py-3">
                            <h3 class="text-[12px] font-extrabold">Tài nguyên gợi ý</h3>
                        </div>
                        <div id="detail-resources" class="grid gap-2 p-3"></div>
                    </section>
                </aside>
            </div>

            <section class="mt-5 overflow-hidden rounded-2xl border border-[#eceef3]">
                <div class="flex h-14 items-center border-b border-[#eff1f4] px-5">
                    <h3 class="font-[Manrope] text-[14px] font-extrabold">Ví dụ minh hoạ</h3>
                </div>
                <pre id="detail-example"
                    class="overflow-x-auto whitespace-pre-wrap bg-[#25233d] p-5 font-[DM_Sans] text-[13px] leading-7 text-[#f2f1ff]"></pre>
            </section>

            <div class="mt-5 flex justify-end gap-2 border-t border-[#eff1f4] pt-5">
                <button type="button" id="detail-complete-task"
                    class="h-10 rounded-lg bg-[#635bff] px-5 text-[12px] font-bold text-white">Hoàn thành công
                    việc</button>
            </div>
        </div>
    </article>
</div>
@endsection