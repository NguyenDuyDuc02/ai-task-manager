<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AI Task Manager')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $authUser = auth()->user();
    $nameParts = preg_split('/\s+/u', trim($authUser?->name ?? 'U')) ?: ['U'];
    $userInitials = mb_strtoupper(
        count($nameParts) >= 2
            ? mb_substr($nameParts[0], 0, 1).mb_substr($nameParts[count($nameParts) - 1], 0, 1)
            : mb_substr($nameParts[0], 0, 1)
    );
@endphp
<body class="min-h-screen bg-[#f4f5f7] font-[DM_Sans] text-[#1d2433]">
    <div id="mobile-sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-[#1d2433]/40 lg:hidden"></div>
    <div class="min-h-screen lg:flex">
        <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-[248px] flex-col border-r border-[#e8eaef] bg-white lg:flex">
            <a href="{{ route('dashboard') }}" class="flex h-20 items-center gap-3 px-7">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#635bff] text-white shadow-[0_8px_24px_rgba(99,91,255,.28)]">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M7 3.5h10A3.5 3.5 0 0 1 20.5 7v10a3.5 3.5 0 0 1-3.5 3.5H7A3.5 3.5 0 0 1 3.5 17V7A3.5 3.5 0 0 1 7 3.5Z" stroke="currentColor" stroke-width="1.8"/><path d="m8 12 2.4 2.4L16.5 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span class="font-[Manrope] text-[17px] font-extrabold tracking-tight">TaskFlow</span>
            </a>

            <nav class="mt-5 space-y-1 px-4">
                @php
                    $navItems = [
                        'dashboard' => ['Tổng quan', 'M4 5h16M4 12h16M4 19h16'],
                        'tasks.page' => ['Công việc', 'M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11'],
                        'plans.page' => ['Kế hoạch', 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z'],
                        'agent.index' => ['Trợ lý AI', 'M12 8V4H8M5 8h14a3 3 0 0 1 3 3v6a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-6a3 3 0 0 1 3-3Zm4 7h.01M15 15h.01'],
                    ];
                @endphp
                @foreach ($navItems as $routeName => $item)
                    @php $active = request()->routeIs($routeName); @endphp
                    <a href="{{ route($routeName) }}" class="group flex h-11 items-center gap-3 rounded-lg px-3 text-[14px] font-medium transition {{ $active ? 'bg-[#f0efff] text-[#635bff]' : 'text-[#697184] hover:bg-[#f7f7fa] hover:text-[#252b3b]' }}">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="{{ $item[1] }}" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ $item[0] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto space-y-2 p-4">
                <a href="{{ route('profile') }}" class="block rounded-xl border p-3 transition {{ request()->routeIs('profile') ? 'border-[#d8d5ff] bg-[#f4f3ff]' : 'border-[#eceef3] bg-[#fafaff] hover:border-[#d8d5ff]' }}">
                    <div class="flex items-center gap-3">
                        <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#ffd9c7] text-sm font-bold text-[#9a5133]">{{ $userInitials }}</div>
                        <div class="min-w-0">
                            <p class="truncate text-[13px] font-bold">{{ $authUser?->name }}</p>
                            <p class="truncate text-[11px] text-[#9298a7]">{{ $authUser?->email }}</p>
                        </div>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-9 w-full items-center justify-center gap-2 rounded-lg border border-[#eceef3] bg-white text-[12px] font-semibold text-[#697184] transition hover:border-[#ffd5d1] hover:bg-[#fff5f4] hover:text-[#b85d55]">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Đăng xuất
                    </button>
                </form>
            </div>
        </aside>

        <div class="w-full lg:pl-[248px]">
            <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-[#e8eaef] bg-white/95 px-5 backdrop-blur md:px-8 lg:px-10">
                <div class="flex items-center gap-3">
                    <button id="mobile-menu-toggle" type="button" class="grid h-10 w-10 place-items-center rounded-lg border border-[#e7e9ef] lg:hidden" aria-label="Mở menu">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                    <div>
                        <p class="text-[12px] font-medium text-[#9aa0ae]">Không gian làm việc</p>
                        <p class="font-[Manrope] text-[15px] font-bold">Công việc của tôi</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="relative">
                        <button id="notification-bell" class="relative grid h-10 w-10 place-items-center rounded-lg text-[#777f91] hover:bg-[#f5f6f8]" aria-label="Thông báo" aria-expanded="false">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span id="notification-badge" class="absolute right-1.5 top-1.5 hidden min-w-4 rounded-full border-2 border-white bg-[#ff7a59] px-1 text-center text-[9px] font-bold leading-[14px] text-white"></span>
                        </button>
                        <div id="notification-panel" class="absolute right-0 top-12 hidden w-[340px] overflow-hidden rounded-2xl border border-[#e7e9ef] bg-white shadow-[0_18px_50px_rgba(36,39,54,.16)]">
                            <div class="flex items-center justify-between border-b border-[#eff1f4] px-4 py-3">
                                <div><p class="font-[Manrope] text-[14px] font-extrabold">Thông báo</p><p id="notification-status" class="mt-0.5 text-[10px] text-[#9aa0ae]">Đang cập nhật...</p></div>
                                <button id="notification-enable" class="rounded-lg bg-[#f0efff] px-3 py-2 text-[11px] font-bold text-[#635bff]">Bật nhắc nhở</button>
                            </div>
                            <div id="notification-list" class="max-h-[380px] overflow-y-auto"><div class="p-6 text-center text-[12px] text-[#9aa0ae]">Đang tải thông báo...</div></div>
                            <button id="notification-mark-read" class="h-11 w-full border-t border-[#eff1f4] text-[11px] font-bold text-[#635bff] hover:bg-[#fafaff]">Đánh dấu tất cả đã đọc</button>
                        </div>
                    </div>
                    <a href="{{ route('agent.index') }}" class="hidden h-10 items-center gap-2 rounded-lg bg-[#635bff] px-4 text-[13px] font-bold text-white shadow-[0_8px_20px_rgba(99,91,255,.18)] transition hover:bg-[#554df0] sm:flex">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none"><path d="m12 3 1.4 4.6L18 9l-4.6 1.4L12 15l-1.4-4.6L6 9l4.6-1.4L12 3Zm6 12 .7 2.3L21 18l-2.3.7L18 21l-.7-2.3L15 18l2.3-.7L18 15Z" fill="currentColor"/></svg>
                        Hỏi AI
                    </a>
                </div>
            </header>
            <main class="mx-auto max-w-[1500px] p-5 md:p-8 lg:p-10">@yield('content')</main>
        </div>
    </div>
    <script>
        (() => {
            const toggle = document.getElementById('mobile-menu-toggle');
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            if (!toggle || !sidebar || !backdrop) return;

            const closeMenu = () => {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex');
                backdrop.classList.add('hidden');
            };

            toggle.addEventListener('click', () => {
                const isHidden = sidebar.classList.contains('hidden');
                sidebar.classList.toggle('hidden', !isHidden);
                sidebar.classList.toggle('flex', isHidden);
                backdrop.classList.toggle('hidden', !isHidden);
            });

            backdrop.addEventListener('click', closeMenu);
        })();
    </script>
</body>
</html>
