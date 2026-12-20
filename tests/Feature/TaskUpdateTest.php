<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function taskPayload(array $overrides = []): array
{
    return [
        'title' => 'Buy bread',
        'description' => '',
        'priority' => 'low',
        'status' => 'in_progress',
        'due_date' => '2027-02-01',
        ...$overrides,
    ];
}

it('renders the edit page with the saved values', function () {
    $task = Task::factory()->create(['due_date' => '2027-01-15']);

    $this->actingAs($task->user)
        ->get(route('tasks.edit', $task))
        ->assertInertia(fn (Assert $page) => $page
            ->component('tasks/Edit')
            ->where('task.id', $task->id)
            ->where('task.due_date', '2027-01-15'));
});

it('updates the task', function () {
    $task = Task::factory()->create(['description' => 'Old']);

    $this->actingAs($task->user)
        ->put(route('tasks.update', $task), taskPayload())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('tasks.index'));

    $task->refresh();

    expect($task->title)->toBe('Buy bread')
        ->and($task->description)->toBeNull()
        ->and($task->priority)->toBe(TaskPriority::Low)
        ->and($task->status)->toBe(TaskStatus::InProgress)
        ->and($task->due_date->toDateString())->toBe('2027-02-01');
});

it('keeps the completion time while completed and clears it when reopened', function () {
    $this->freezeSecond();
    $task = Task::factory()->create();
    $this->actingAs($task->user);
    $completedAt = now();

    $this->put(route('tasks.update', $task), taskPayload(['status' => 'completed']));
    $this->travel(1)->days();
    $this->put(route('tasks.update', $task), taskPayload(['status' => 'completed']));

    expect($task->refresh()->completed_at->equalTo($completedAt))->toBeTrue();

    $this->put(route('tasks.update', $task), taskPayload(['status' => 'pending']));

    expect($task->refresh()->completed_at)->toBeNull();
});

it('returns 404 for a task of another user and leaves it unchanged', function () {
    $task = Task::factory()->create(['title' => 'Original']);
    $this->actingAs(User::factory()->create());

    $this->get(route('tasks.edit', $task))->assertNotFound();
    $this->put(route('tasks.update', $task), taskPayload())->assertNotFound();

    expect($task->refresh()->title)->toBe('Original');
});

it('redirects guests to login', function () {
    $task = Task::factory()->create(['title' => 'Original']);

    $this->put(route('tasks.update', $task), taskPayload())->assertRedirect(route('login'));

    expect($task->refresh()->title)->toBe('Original');
});

it('rejects invalid input', function (array $input, string $field) {
    $task = Task::factory()->create(['title' => 'Original']);

    $this->actingAs($task->user)
        ->put(route('tasks.update', $task), taskPayload($input))
        ->assertSessionHasErrors($field);

    expect($task->refresh()->title)->toBe('Original');
})->with([
    'missing title' => [['title' => ''], 'title'],
    'unknown status' => [['status' => 'archived'], 'status'],
]);
