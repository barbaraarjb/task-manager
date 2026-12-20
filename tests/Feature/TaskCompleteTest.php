<?php

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;

it('completes the task and returns to the same page', function () {
    $this->freezeSecond();
    $task = Task::factory()->create();
    $page = route('tasks.index', ['page' => 2]);

    $this->actingAs($task->user)
        ->from($page)
        ->patch(route('tasks.complete', $task))
        ->assertRedirect($page);

    $task->refresh();

    expect($task->status)->toBe(TaskStatus::Completed)
        ->and($task->completed_at->equalTo(now()))->toBeTrue();
});

it('keeps the first completion time when completed again', function () {
    $this->freezeSecond();
    $task = Task::factory()->create();
    $this->actingAs($task->user);
    $completedAt = now();

    $this->patch(route('tasks.complete', $task));
    $this->travel(1)->days();
    $this->patch(route('tasks.complete', $task));

    expect($task->refresh()->completed_at->equalTo($completedAt))->toBeTrue();
});

it('returns 404 for a task of another user and leaves it unchanged', function () {
    $task = Task::factory()->create();

    $this->actingAs(User::factory()->create())
        ->patch(route('tasks.complete', $task))
        ->assertNotFound();

    expect($task->refresh()->completed_at)->toBeNull();
});

it('redirects guests to login', function () {
    $task = Task::factory()->create();

    $this->patch(route('tasks.complete', $task))
        ->assertRedirect(route('login'));

    expect($task->refresh()->completed_at)->toBeNull();
});
