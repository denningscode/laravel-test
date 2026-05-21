@extends('layouts.app', [
    'title' => 'Mini Tasks',
    'heading' => $appName,
    'subheading' => 'A minimal Laravel Blade application built for simple task tracking and quick verification.',
])

@section('content')
    <section class="grid gap-4 md:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-600">Application</p>
            <dl class="mt-4 space-y-4">
                <div>
                    <dt class="text-sm text-slate-500">App Name</dt>
                    <dd class="text-lg font-semibold text-slate-900">{{ $appName }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Environment</dt>
                    <dd class="text-lg font-semibold text-slate-900">{{ $environment }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-600">Runtime</p>
            <dl class="mt-4 space-y-4">
                <div>
                    <dt class="text-sm text-slate-500">Laravel Version</dt>
                    <dd class="text-lg font-semibold text-slate-900">{{ $laravelVersion }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">PHP Version</dt>
                    <dd class="text-lg font-semibold text-slate-900">{{ $phpVersion }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Current Server Time</dt>
                    <dd class="text-lg font-semibold text-slate-900">{{ $serverTime }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="mt-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Task Management</h2>
                <p class="mt-2 text-sm text-slate-600">
                    View tasks, add new ones, toggle completion, and delete entries from a simple Blade interface with no database required.
                </p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('tasks.index') }}" class="rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Open Tasks
                </a>
                <a href="{{ route('health') }}" class="rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-900">
                    Health Check
                </a>
            </div>
        </div>
    </section>
@endsection
