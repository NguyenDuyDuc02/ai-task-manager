@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="mx-auto max-w-6xl">
    <h2 class="text-3xl font-bold">Dashboard</h2>
    <p class="mt-2 text-slate-500">Tổng quan công việc cá nhân của bạn.</p>
    <div id="dashboard-stats" class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach (['Tổng công việc', 'Chưa bắt đầu', 'Đang thực hiện', 'Hoàn thành'] as $label)
            <div class="rounded-xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-semibold">—</p>
            </div>
        @endforeach
    </div>
    <a class="mt-8 inline-block rounded-lg bg-blue-600 px-5 py-3 font-medium text-white" href="{{ route('agent.index') }}">Lập kế hoạch với AI</a>
</div>
@endsection
