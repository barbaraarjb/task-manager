<?php

use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('redirects guests to login', function () {
    $this->get(route('tasks.index'))->assertRedirect(route('login'));
});

it('lists only the authenticated user tasks, newest first', function () {
    $user = User::factory()->create();
    $older = Task::factory()->for($user)->create(['created_at' => now()->subDay()]);
    $newer = Task::factory()->for($user)->create(['due_date' => '2027-01-15']);
    Task::factory()->create();

    $this->actingAs($user)
        ->get(route('tasks.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('tasks/Index')
            ->has('tasks.data', 2)
            ->where('tasks.data.0.id', $newer->id)
            ->where('tasks.data.0.due_date', '2027-01-15')
            ->where('tasks.data.1.id', $older->id)
            ->missing('tasks.data.0.user_id'));
});

it('shows 15 tasks per page', function () {
    $user = User::factory()->create();
    Task::factory()->count(16)->for($user)->create();

    $this->actingAs($user)
        ->get(route('tasks.index', ['page' => 2]))
        ->assertInertia(fn (Assert $page) => $page
            ->has('tasks.data', 1)
            ->where('tasks.last_page', 2));
});
