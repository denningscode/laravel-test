<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        return view('tasks.index', [
            'tasks' => collect($request->session()->get('tasks', []))
                ->sortByDesc('created_at')
                ->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $task = [
            'id' => (string) Str::uuid(),
            'title' => $validated['title'],
            'is_completed' => false,
            'created_at' => now()->toIso8601String(),
        ];

        $tasks = $request->session()->get('tasks', []);
        $tasks[] = $task;
        $request->session()->put('tasks', $tasks);

        Log::info('Task created.', [
            'task_id' => $task['id'],
            'title' => $task['title'],
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function toggle(Request $request, string $task): RedirectResponse
    {
        $tasks = collect($request->session()->get('tasks', []))
            ->map(function (array $item) use ($task) {
                if ($item['id'] === $task) {
                    $item['is_completed'] = ! $item['is_completed'];
                }

                return $item;
            })
            ->all();

        $request->session()->put('tasks', $tasks);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task status updated successfully.');
    }

    public function destroy(Request $request, string $task): RedirectResponse
    {
        $tasks = collect($request->session()->get('tasks', []))
            ->reject(fn (array $item): bool => $item['id'] === $task)
            ->values()
            ->all();

        $request->session()->put('tasks', $tasks);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
