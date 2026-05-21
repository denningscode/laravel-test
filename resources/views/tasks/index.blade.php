@extends('layouts.app', [
    'title' => 'Tasks | Mini Tasks',
    'heading' => 'Tasks',
    'subheading' => 'Create, update, and remove tasks with a minimal production-test-friendly UI.',
])

@section('content')
    <section class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">All Tasks</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $tasks->count() }} total task{{ $tasks->count() === 1 ? '' : 's' }}</p>
                </div>
            </div>

            @if ($tasks->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center">
                    <p class="text-lg font-medium text-slate-700">No tasks yet.</p>
                    <p class="mt-2 text-sm text-slate-500">Create your first task from the panel on the right.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($tasks as $task)
                        <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-base font-semibold {{ $task['is_completed'] ? 'text-slate-400 line-through' : 'text-slate-900' }}">
                                    {{ $task['title'] }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Created {{ \Illuminate\Support\Carbon::parse($task['created_at'])->diffForHumans() }}
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <form method="POST" action="{{ route('tasks.toggle', $task['id']) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $task['is_completed'] ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}"
                                    >
                                        {{ $task['is_completed'] ? 'Mark Pending' : 'Mark Complete' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('tasks.destroy', $task['id']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full bg-rose-100 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-200">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="rounded-3xl bg-slate-900 p-6 text-white shadow-xl">
            <h2 class="text-xl font-semibold">New Task</h2>
            <p class="mt-2 text-sm text-slate-300">Add a task with a short and clear title. Tasks are stored in the session only.</p>

            <form method="POST" action="{{ route('tasks.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-slate-200">Task title</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title') }}"
                        placeholder="Prepare deployment checklist"
                        maxlength="255"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none ring-0 placeholder:text-slate-400 focus:border-cyan-300"
                    >
                </div>

                <button type="submit" class="w-full rounded-2xl bg-cyan-300 px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-cyan-200">
                    Create Task
                </button>
            </form>
        </aside>
    </section>
@endsection
