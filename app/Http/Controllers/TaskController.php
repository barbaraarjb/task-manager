<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    public function index(Request $request): Response
    {
        $tasks = $request->user()->tasks()
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->through(fn (Task $task): array => $this->taskData($task));

        return Inertia::render('tasks/Index', ['tasks' => $tasks]);
    }

    public function create(): Response
    {
        return Inertia::render('tasks/Create');
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $request->user()->tasks()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Task created.')]);

        return to_route('tasks.index');
    }

    public function show(Task $task): Response
    {
        Gate::authorize('view', $task);

        return Inertia::render('tasks/Show', ['task' => [
            ...$this->taskData($task),
            'created_at' => $task->created_at?->toIso8601String(),
            'completed_at' => $task->completed_at?->toIso8601String(),
        ]]);
    }

    public function edit(Task $task): Response
    {
        Gate::authorize('update', $task);

        return Inertia::render('tasks/Edit', ['task' => $this->taskData($task)]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $task->fill($request->safe()->except('status'));
        $task->status = $request->enum('status', TaskStatus::class);
        $task->completed_at = $task->status === TaskStatus::Completed
            ? $task->completed_at ?? now()
            : null;
        $task->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Task updated.')]);

        return to_route('tasks.index');
    }

    public function complete(Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $task->status = TaskStatus::Completed;
        $task->completed_at ??= now();
        $task->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Task completed.')]);

        return back();
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Task deleted.')]);

        return to_route('tasks.index');
    }

    /**
     * @return array{id: int, title: string, description: string|null, status: string, priority: string, due_date: string|null}
     */
    private function taskData(Task $task): array
    {
        return [
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status->value,
            'priority' => $task->priority->value,
            'due_date' => $task->due_date?->toDateString(),
        ];
    }
}
