<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Mini Tasks') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="mx-auto flex min-h-screen max-w-5xl flex-col px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 rounded-3xl bg-slate-900 px-6 py-6 text-white shadow-xl sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('home') }}" class="text-sm font-medium uppercase tracking-[0.3em] text-cyan-300">
                    Mini Tasks
                </a>
                <h1 class="mt-3 text-3xl font-bold sm:text-4xl">{{ $heading ?? 'Mini Tasks' }}</h1>
                @isset($subheading)
                    <p class="mt-2 max-w-2xl text-sm text-slate-300 sm:text-base">{{ $subheading }}</p>
                @endisset
            </div>

            <nav class="flex gap-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="rounded-full border border-white/20 px-4 py-2 transition hover:bg-white/10">Home</a>
                <a href="{{ route('tasks.index') }}" class="rounded-full border border-cyan-300 bg-cyan-300 px-4 py-2 text-slate-900 transition hover:bg-cyan-200">Tasks</a>
            </nav>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                <p class="font-semibold">There was a problem with your request.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <main class="flex-1">
            @yield('content')
        </main>
    </div>
</body>
</html>
