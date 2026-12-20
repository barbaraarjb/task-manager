<?php

use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the task details', function () {
    $this->freezeSecond();
    $task = Task::factory()->create(['due_date' => '2027-01-15']);

    $this->actingAs($task->user)
        ->get(route('tasks.show', $task))
        ->assertInertia(fn (Assert $page) => $page
            ->component('tasks/Show')
            ->where('task.id', $task->id)
            ->where('task.title', $task->title)
            ->where('task.due_date', '2027-01-15')
            ->where('task.created_at', now()->toIso8601String())
            ->where('task.completed_at', null));
});

it('returns 404 for a task of another user', function () {
    $task = Task::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('tasks.show', $task))
        ->assertNotFound();
});

it('redirects guests to login', function () {
    $task = Task::factory()->create();

    $this->get(route('tasks.show', $task))->assertRedirect(route('login'));
});
