<?php

use App\Models\Task;
use App\Models\User;

it('deletes only the chosen task', function () {
    $task = Task::factory()->create();
    $otherTask = Task::factory()->for($task->user)->create();

    $this->actingAs($task->user)
        ->delete(route('tasks.destroy', $task))
        ->assertRedirect(route('tasks.index'));

    $this->assertModelMissing($task);
    $this->assertModelExists($otherTask);
});

it('returns 404 for a task of another user and keeps it', function () {
    $task = Task::factory()->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('tasks.destroy', $task))
        ->assertNotFound();

    $this->assertModelExists($task);
});

it('redirects guests to login', function () {
    $task = Task::factory()->create();

    $this->delete(route('tasks.destroy', $task))
        ->assertRedirect(route('login'));

    $this->assertModelExists($task);
});
