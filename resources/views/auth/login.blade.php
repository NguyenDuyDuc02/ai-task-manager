@extends('auth.app')
@section('title', 'Đăng nhập')
@section('content')
<div class="grid min-h-screen bg-[#f6f7fb] lg:grid-cols-[1.1fr_0.9fr]">
    {{-- Left Hero Panel --}}
    <div class="relative hidden overflow-hidden bg-gradient-to-br from-[#191730] via-[#25233d] to-[#302b58] p-12 text-white lg:flex lg:flex-col lg:justify-between">
        {{-- Ambient background glow & subtle grid --}}
        <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[#635bff]/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 right-0 h-96 w-96 rounded-full bg-[#8f88ff]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>

        {{-- Brand --}}
        <div class="relative z-10 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-[#635bff] text-white shadow-[0_10px_28px_rgba(99,91,255,.45)]">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M7 3.5h10A3.5 3.5 0 0 1 20.5 7v10a3.5 3.5 0 0 1-3.5 3.5H7A3.5 3.5 0 0 1 3.5 17V7A3.5 3.5 0 0 1 7 3.5Z" stroke="currentColor" stroke-width="1.8"/><path d="m8 12 2.4 2.4L16.5 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <span class="font-[Manrope] text-xl font-extrabold tracking-tight">TaskFlow</span>
                    <span class="ml-2 rounded-full border border-white/15 bg-white/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#cfcaff]">AI</span>
                </div>
            </div>
        </div>

        {{-- Main Copy + Glass Preview Card --}}
        <div class="relative z-10 my-auto max-w-xl py-10">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[.14em] text-[#cbc7ff] backdrop-blur-sm">
                <span class="h-1.5 w-1.5 rounded-full bg-[#4ade80]"></span>
                AI Task Manager
            </div>
            <h1 class="mt-5 font-[Manrope] text-[42px] font-extrabold leading-[1.15] tracking-tight">
                Biến mục tiêu thành hành động mỗi ngày.
            </h1>
            <p class="mt-4 max-w-lg text-[15px] leading-7 text-[#c7c4d8]">
                Lập kế hoạch thông minh, theo dõi tiến độ công việc và nhận gợi ý từ trợ lý AI trong một không gian làm việc tinh gọn.
            </p>

            {{-- Decorative workspace preview --}}
            <div class="mt-9 rounded-2xl border border-white/12 bg-white/[0.07] p-5 shadow-[0_24px_60px_rgba(0,0,0,0.28)] backdrop-blur-md">
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#ff7a59]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#fbbf24]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#4ade80]"></span>
                    </div>
                    <span class="text-[11px] font-semibold text-[#bcb8d6]">Không gian làm việc hôm nay</span>
                </div>
                <div class="mt-4 space-y-2.5">
                    <div class="flex items-center justify-between rounded-xl bg-white/[0.06] px-3.5 py-2.5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-6 w-6 place-items-center rounded-lg bg-[#4ade80]/20 text-[#4ade80]">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="text-[13px] font-medium text-white/90">Hoàn thiện kế hoạch sprint tuần</span>
                        </div>
                        <span class="rounded-full bg-[#4ade80]/15 px-2.5 py-0.5 text-[10px] font-bold text-[#86efac]">Hoàn thành</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-white/[0.06] px-3.5 py-2.5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-6 w-6 place-items-center rounded-lg bg-[#635bff]/30 text-[#c4c0ff]">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2"/><path d="M12 8v4l2.5 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            </span>
                            <span class="text-[13px] font-medium text-white/90">Tối ưu lộ trình học tập với Trợ lý AI</span>
                        </div>
                        <span class="rounded-full bg-[#635bff]/30 px-2.5 py-0.5 text-[10px] font-bold text-[#d5d2ff]">Đang làm</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="relative z-10 flex items-center justify-between text-[12px] text-[#9e9bb5]">
            <p>© {{ date('Y') }} TaskFlow</p>
            <div class="flex items-center gap-4">
                <span>Lập kế hoạch AI</span>
                <span>•</span>
                <span>Nhắc nhở tức thì</span>
            </div>
        </div>
    </div>

    {{-- Right Login Form Panel --}}
    <main class="flex items-center justify-center p-5 sm:p-10">
        <div class="w-full max-w-[430px]">
            {{-- Mobile Brand --}}
            <div class="mb-7 flex items-center justify-center gap-3 lg:hidden">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#635bff] text-white shadow-[0_8px_20px_rgba(99,91,255,.3)]">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M7 3.5h10A3.5 3.5 0 0 1 20.5 7v10a3.5 3.5 0 0 1-3.5 3.5H7A3.5 3.5 0 0 1 3.5 17V7A3.5 3.5 0 0 1 7 3.5Z" stroke="currentColor" stroke-width="1.8"/><path d="m8 12 2.4 2.4L16.5 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span class="font-[Manrope] text-xl font-extrabold tracking-tight text-[#1d2433]">TaskFlow</span>
            </div>

            <div class="rounded-2xl border border-[#e7eaf2] bg-white p-7 shadow-[0_20px_60px_rgba(29,36,51,0.06)] sm:p-9">
                <span class="inline-flex items-center rounded-full bg-[#f0efff] px-3 py-1 text-[11px] font-bold tracking-wide text-[#635bff]">CHÀO MỪNG TRỞ LẠI</span>
                <h1 class="mt-3 font-[Manrope] text-[28px] font-extrabold tracking-tight text-[#1d2433]">Đăng nhập</h1>
                <p class="mt-1.5 text-[13px] leading-relaxed text-[#7b8395]">Nhập thông tin tài khoản để truy cập không gian công việc của bạn.</p>

                @if ($errors->any())
                <div class="mt-5 flex items-start gap-2.5 rounded-xl border border-[#ffd5d1] bg-[#fff5f4] px-4 py-3 text-[12px] font-medium text-[#b85d55]">
                    <svg class="mt-0.5 shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v5M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
                @endif

                <form method="POST" action="{{ route('login.perform') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-[12px] font-bold text-[#4f566b]">Email</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#9aa0ae]">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                                autofocus
                                class="h-12 w-full rounded-xl border bg-[#fcfcfd] pl-10 pr-4 text-[14px] text-[#1d2433] outline-none transition placeholder:text-[#a6acba] focus:bg-white focus:ring-4 {{ $errors->has('email') ? 'border-[#e66c63] focus:border-[#e66c63] focus:ring-[#e66c63]/10' : 'border-[#dde0e7] focus:border-[#635bff] focus:ring-[#635bff]/12' }}"
                                placeholder="name@example.com"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-[12px] font-bold text-[#4f566b]">Mật khẩu</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#9aa0ae]">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"><rect x="4" y="10" width="16" height="10" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            </span>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="h-12 w-full rounded-xl border bg-[#fcfcfd] pl-10 pr-11 text-[14px] text-[#1d2433] outline-none transition placeholder:text-[#a6acba] focus:bg-white focus:ring-4 {{ $errors->has('password') ? 'border-[#e66c63] focus:border-[#e66c63] focus:ring-[#e66c63]/10' : 'border-[#dde0e7] focus:border-[#635bff] focus:ring-[#635bff]/12' }}"
                                placeholder="••••••••"
                            >
                            <button
                                type="button"
                                id="toggle-password"
                                aria-label="Hiện hoặc ẩn mật khẩu"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#9aa0ae] transition hover:text-[#4f566b]"
                            >
                                <svg id="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/></svg>
                                <svg id="eye-closed" class="hidden" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 3l18 18M10.6 10.6a2.5 2.5 0 0 0 3.5 3.5M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a16.8 16.8 0 0 1-3.3 4.3M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a10.4 10.4 0 0 0 4.8-1.1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-[12px] font-medium text-[#5e6679]">
                            <input name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }} class="h-4 w-4 rounded border-[#ccd1dc] accent-[#635bff]">
                            Duy trì đăng nhập
                        </label>
                    </div>

                    <button type="submit" class="mt-2 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#635bff] text-[13px] font-bold text-white shadow-[0_12px_26px_rgba(99,91,255,.28)] transition hover:bg-[#554df0] active:scale-[0.99]">
                        <span>Đăng nhập</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>

                <div class="mt-6 border-t border-[#eff1f4] pt-5 text-center text-[13px] text-[#7b8395]">
                    Chưa có tài khoản?
                    <a href="{{ route('register') }}" class="font-bold text-[#635bff] transition hover:text-[#4b43d6] hover:underline">Tạo tài khoản ngay</a>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    (() => {
        const input = document.getElementById('password');
        const toggle = document.getElementById('toggle-password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');
        if (!input || !toggle || !eyeOpen || !eyeClosed) return;

        toggle.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        });
    })();
</script>
@endsection
