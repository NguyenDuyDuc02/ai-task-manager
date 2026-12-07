@extends('layouts.app')
@section('title', 'Kế hoạch')
@section('content')
<h2 class="text-3xl font-bold">Kế hoạch</h2>
<p class="mt-2 text-slate-500">Các kế hoạch do bạn tạo hoặc AI đề xuất.</p>
<div class="mt-6 rounded-xl border bg-white p-6">
    <p>Danh sách kế hoạch sẽ được tải từ <code>GET /api/plans</code>.</p>
</div>
@endsection
