@extends('layouts.app')
@section('title', 'Công việc')
@section('content')
<h2 class="text-3xl font-bold">Công việc</h2>
<p class="mt-2 text-slate-500">Quản lý và theo dõi các nhiệm vụ của bạn.</p>
<div class="mt-6 rounded-xl border bg-white p-6">
    <p>Danh sách công việc sẽ được tải từ <code>GET /api/tasks</code>.</p>
</div>
@endsection
