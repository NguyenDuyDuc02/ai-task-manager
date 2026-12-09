@extends('auth.app')
@section('title', 'Tạo tài khoản')
@section('content')
<div class="grid min-h-screen lg:grid-cols-[1fr_480px]">
    <div class="hidden overflow-hidden bg-[#25233d] p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="flex items-center gap-3"><span class="grid h-11 w-11 place-items-center rounded-xl bg-[#635bff]">✓</span><span class="font-[Manrope] text-xl font-extrabold">TaskFlow</span></div>
        <div class="max-w-xl"><p class="text-[12px] font-bold uppercase tracking-[.18em] text-[#aaa6d8]">Bắt đầu ngay</p><h1 class="mt-4 font-[Manrope] text-[44px] font-extrabold leading-[1.15]">Nơi mọi kế hoạch trở thành kết quả.</h1><p class="mt-5 max-w-lg text-[15px] leading-7 text-[#c7c4d8]">Tạo tài khoản để lưu công việc, kế hoạch AI và tiến độ cá nhân của bạn.</p></div>
        <p class="text-[12px] text-[#9e9bb5]">© {{ date('Y') }} TaskFlow</p>
    </div>
    <main class="flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-[390px]">
            <div class="mb-8 lg:hidden"><span class="font-[Manrope] text-xl font-extrabold">TaskFlow</span></div>
            <p class="text-[12px] font-bold text-[#635bff]">TẠO KHÔNG GIAN RIÊNG</p>
            <h1 class="mt-2 font-[Manrope] text-[30px] font-extrabold">Đăng ký</h1>
            <p class="mt-2 text-[13px] text-[#9298a7]">Hoàn tất vài thông tin để bắt đầu sử dụng TaskFlow.</p>

            @if ($errors->any())
            <div class="mt-5 rounded-xl border border-[#ffd5d1] bg-[#fff5f4] px-4 py-3 text-[12px] text-[#b85d55]">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.perform') }}" class="mt-7 space-y-4">
                @csrf
                <div><label for="name" class="text-[12px] font-bold text-[#697184]">Họ và tên</label><input id="name" name="name" value="{{ old('name') }}" required autofocus class="mt-2 h-12 w-full rounded-xl border border-[#dde0e7] bg-white px-4 text-[14px] outline-none focus:border-[#635bff] focus:ring-4 focus:ring-[#635bff]/10" placeholder="Nguyễn Văn A"></div>
                <div><label for="email" class="text-[12px] font-bold text-[#697184]">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 h-12 w-full rounded-xl border border-[#dde0e7] bg-white px-4 text-[14px] outline-none focus:border-[#635bff] focus:ring-4 focus:ring-[#635bff]/10" placeholder="name@example.com"></div>
                <div><label for="password" class="text-[12px] font-bold text-[#697184]">Mật khẩu</label><input id="password" name="password" type="password" required class="mt-2 h-12 w-full rounded-xl border border-[#dde0e7] bg-white px-4 text-[14px] outline-none focus:border-[#635bff] focus:ring-4 focus:ring-[#635bff]/10" placeholder="Tối thiểu 8 ký tự"></div>
                <div><label for="password_confirmation" class="text-[12px] font-bold text-[#697184]">Xác nhận mật khẩu</label><input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 h-12 w-full rounded-xl border border-[#dde0e7] bg-white px-4 text-[14px] outline-none focus:border-[#635bff] focus:ring-4 focus:ring-[#635bff]/10" placeholder="Nhập lại mật khẩu"></div>
                <button type="submit" class="h-12 w-full rounded-xl bg-[#635bff] text-[13px] font-bold text-white shadow-[0_10px_24px_rgba(99,91,255,.20)] transition hover:bg-[#554df0]">Tạo tài khoản</button>
            </form>
            <p class="mt-6 text-center text-[12px] text-[#9298a7]">Đã có tài khoản? <a href="{{ route('login') }}" class="font-bold text-[#635bff]">Đăng nhập</a></p>
        </div>
    </main>
</div>
@endsection
