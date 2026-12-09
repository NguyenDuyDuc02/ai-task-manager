@extends('layouts.app')
@section('title', 'Hồ sơ cá nhân')
@section('content')
<div class="mx-auto max-w-[900px]">
    <div class="mb-7"><p class="mb-1 text-[12px] font-semibold text-[#9aa0ae]">Tài khoản</p><h1 class="font-[Manrope] text-[28px] font-extrabold">Hồ sơ cá nhân</h1></div>

    @if (session('success'))
    <div class="mb-5 rounded-xl border border-[#cdebdc] bg-[#f1faf6] px-4 py-3 text-[12px] font-bold text-[#397d62]">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="mb-5 rounded-xl border border-[#ffd5d1] bg-[#fff5f4] px-4 py-3 text-[12px] text-[#b85d55]">{{ $errors->first() }}</div>
    @endif

    <div class="grid gap-5 lg:grid-cols-[220px_minmax(0,1fr)]">
        <aside class="h-fit rounded-2xl border border-[#eceef3] bg-white p-5 text-center">
            @php $initial = mb_substr(trim($user->name), 0, 1); @endphp
            <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-[#ffd9c7] font-[Manrope] text-[26px] font-extrabold text-[#9a5133]">{{ mb_strtoupper($initial) }}</div>
            <p class="mt-4 font-[Manrope] text-[15px] font-extrabold">{{ $user->name }}</p>
            <p class="mt-1 truncate text-[11px] text-[#9298a7]">{{ $user->email }}</p>
            @if ($user->created_at)
            <p class="mt-3 text-[11px] text-[#9aa0ae]">Tham gia từ {{ $user->created_at->format('d/m/Y') }}</p>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-5 border-t border-[#eff1f4] pt-4">
                @csrf
                <button type="submit" class="h-9 w-full rounded-lg border border-[#ffd5d1] bg-[#fff5f4] text-[12px] font-bold text-[#b85d55] transition hover:bg-[#ffeae8]">Đăng xuất</button>
            </form>
        </aside>

        <form method="POST" action="{{ route('profile.update') }}" class="rounded-2xl border border-[#eceef3] bg-white p-5 md:p-6">
            @csrf
            @method('PATCH')
            <h2 class="font-[Manrope] text-[15px] font-extrabold">Thông tin tài khoản</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><label class="text-[12px] font-bold text-[#697184]">Họ và tên</label><input name="name" value="{{ old('name', $user->name) }}" required class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px] outline-none focus:border-[#635bff]"></div>
                <div><label class="text-[12px] font-bold text-[#697184]">Email</label><input name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px] outline-none focus:border-[#635bff]"></div>
            </div>

            <h2 class="mt-7 border-t border-[#eff1f4] pt-6 font-[Manrope] text-[15px] font-extrabold">Đổi mật khẩu</h2>
            <p class="mt-1 text-[11px] text-[#9298a7]">Để trống nếu bạn không muốn thay đổi mật khẩu.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><label for="current_password" class="text-[12px] font-bold text-[#697184]">Mật khẩu hiện tại</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px] outline-none focus:border-[#635bff]" placeholder="Nhập mật khẩu hiện tại khi đổi mật khẩu"></div>
                <div><label for="password" class="text-[12px] font-bold text-[#697184]">Mật khẩu mới</label><input id="password" name="password" type="password" autocomplete="new-password" class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px] outline-none focus:border-[#635bff]" placeholder="Tối thiểu 8 ký tự"></div>
                <div><label for="password_confirmation" class="text-[12px] font-bold text-[#697184]">Xác nhận mật khẩu</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="mt-2 h-11 w-full rounded-lg border border-[#dde0e7] px-3 text-[13px] outline-none focus:border-[#635bff]" placeholder="Nhập lại mật khẩu mới"></div>
            </div>
            <div class="mt-6 flex justify-end"><button type="submit" class="h-10 rounded-lg bg-[#635bff] px-5 text-[12px] font-bold text-white">Lưu thay đổi</button></div>
        </form>
    </div>
</div>
@endsection
