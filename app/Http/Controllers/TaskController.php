<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    public function index(Request $request): Response
    {
        $tasks = $request->user()->tasks()
            ->with('categories')
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->through(fn (Task $task): array => $this->taskData($task));

        return Inertia::render('tasks/Index', ['tasks' => $tasks]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('tasks/Create', ['categories' => $this->categoryOptions($request->user())]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $task = $request->user()->tasks()->create($request->safe()->except('categories'));
            $task->categories()->sync($request->validated('categories', []));
        });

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

    public function edit(Request $request, Task $task): Response
    {
        Gate::authorize('update', $task);

        return Inertia::render('tasks/Edit', [
            'task' => $this->taskData($task),
            'categories' => $this->categoryOptions($request->user()),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $task->fill($request->safe()->except(['status', 'categories']));
        $task->status = $request->enum('status', TaskStatus::class);
        $task->completed_at = $task->status === TaskStatus::Completed
            ? $task->completed_at ?? now()
            : null;

        DB::transaction(function () use ($request, $task): void {
            $task->save();
            $task->categories()->sync($request->validated('categories', []));
        });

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
     * @return array{id: int, title: string, description: string|null, status: string, priority: string, due_date: string|null, categories: array<int, array<string, mixed>>}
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
            'categories' => $task->categories
                ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
                ->map(fn (Category $category): array => $category->only(['id', 'name']))
                ->values()
                ->all(),
        ];
    }

    /**
     * @return Collection<int, Category>
     */
    private function categoryOptions(User $user): Collection
    {
        return $user->categories()->orderBy('name')->get(['id', 'name']);
    }
}
