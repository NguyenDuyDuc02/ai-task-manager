@extends('layouts.app')
@section('title', 'Kế hoạch')
@section('content')
<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div><p class="mb-1 text-[12px] font-semibold text-[#9aa0ae]">Định hướng dài hạn</p><h1 class="font-[Manrope] text-[28px] font-extrabold tracking-tight">Kế hoạch</h1></div>
    <a href="{{ route('agent.index') }}" class="flex h-11 items-center justify-center gap-2 rounded-lg bg-[#635bff] px-5 text-[13px] font-bold text-white shadow-[0_8px_20px_rgba(99,91,255,.16)]">✦ Tạo bằng AI</a>
</div>

<div id="plans-grid" class="grid gap-5 md:grid-cols-2 xl:grid-cols-3"><div class="col-span-full rounded-xl border border-[#eceef3] bg-white p-10 text-center text-[13px] text-[#9aa0ae]">Đang tải kế hoạch...</div></div>
@endsection
