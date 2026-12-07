<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AI Task Manager')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen md:flex">
        <aside class="w-full bg-slate-900 p-6 text-white md:min-h-screen md:w-64">
            <h1 class="text-xl font-bold">AI Task Manager</h1>
            <nav class="mt-8 flex gap-4 md:flex-col">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('tasks.index') }}">Công việc</a>
                <a href="{{ route('plans.index') }}">Kế hoạch</a>
                <a href="{{ route('agent.index') }}">AI Assistant</a>
            </nav>
        </aside>
        <main class="flex-1 p-6 md:p-10">@yield('content')</main>
    </div>
</body>
</html>
