<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the task creation page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('tasks.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('tasks/Create'));
});

it('redirects guests to login without creating a task', function () {
    $this->post(route('tasks.store'), ['title' => 'Buy milk', 'priority' => 'low'])
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('tasks', 0);
});

it('creates a pending task owned by the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($user)
        ->post(route('tasks.store'), [
            'title' => 'Buy milk',
            'description' => 'Two liters',
            'priority' => 'high',
            'due_date' => '2027-01-15',
            'user_id' => $otherUser->id,
            'status' => 'completed',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('tasks.create'));

    $task = Task::sole();

    expect($task->user_id)->toBe($user->id)
        ->and($task->title)->toBe('Buy milk')
        ->and($task->description)->toBe('Two liters')
        ->and($task->priority)->toBe(TaskPriority::High)
        ->and($task->status)->toBe(TaskStatus::Pending)
        ->and($task->due_date->toDateString())->toBe('2027-01-15');
});

it('rejects invalid input', function (array $input, string $field) {
    $this->actingAs(User::factory()->create())
        ->post(route('tasks.store'), ['title' => 'Buy milk', 'priority' => 'low', ...$input])
        ->assertSessionHasErrors($field);

    $this->assertDatabaseCount('tasks', 0);
})->with([
    'missing title' => [['title' => ''], 'title'],
    'title too long' => [['title' => str_repeat('a', 256)], 'title'],
    'description too long' => [['description' => str_repeat('a', 5001)], 'description'],
    'missing priority' => [['priority' => ''], 'priority'],
    'unknown priority' => [['priority' => 'urgent'], 'priority'],
    'malformed due date' => [['due_date' => '15/01/2027'], 'due_date'],
]);
