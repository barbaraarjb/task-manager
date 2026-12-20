<?php

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function categorizedTaskPayload(array $overrides = []): array
{
    return [
        'title' => 'Buy bread',
        'priority' => 'low',
        'status' => 'pending',
        ...$overrides,
    ];
}

it('creates a task with several categories', function () {
    $user = User::factory()->create();
    $categories = Category::factory()->count(2)->for($user)->create();

    $this->actingAs($user)
        ->post(route('tasks.store'), categorizedTaskPayload(['categories' => $categories->modelKeys()]))
        ->assertSessionHasNoErrors();

    expect(Task::sole()->categories->modelKeys())->toEqualCanonicalizing($categories->modelKeys());
});

it('replaces the categories on update and removes all when none is sent', function () {
    $task = Task::factory()->create();
    [$old, $new] = Category::factory()->count(2)->for($task->user)->create();
    $task->categories()->attach($old);
    $this->actingAs($task->user);

    $this->put(route('tasks.update', $task), categorizedTaskPayload(['categories' => [$new->id]]))
        ->assertSessionHasNoErrors();

    expect($task->categories()->pluck('id')->all())->toBe([$new->id]);

    $this->put(route('tasks.update', $task), categorizedTaskPayload())->assertSessionHasNoErrors();

    expect($task->categories()->count())->toBe(0);
});

it('rejects a category of another user', function () {
    $task = Task::factory()->create(['title' => 'Original']);
    $foreign = Category::factory()->create();
    $payload = categorizedTaskPayload(['categories' => [$foreign->id]]);
    $this->actingAs($task->user);

    $this->post(route('tasks.store'), $payload)->assertSessionHasErrors('categories.0');
    $this->put(route('tasks.update', $task), $payload)->assertSessionHasErrors('categories.0');

    expect($task->refresh()->title)->toBe('Original');
    $this->assertDatabaseCount('tasks', 1);
    $this->assertDatabaseCount('category_task', 0);
});

it('sends the task categories and the options of the user to the pages', function () {
    $task = Task::factory()->create();
    $category = Category::factory()->for($task->user)->create(['name' => 'Work']);
    Category::factory()->create();
    $task->categories()->attach($category);
    $this->actingAs($task->user);
    $expected = ['id' => $category->id, 'name' => 'Work'];

    $this->get(route('tasks.index'))
        ->assertInertia(fn (Assert $page) => $page->where('tasks.data.0.categories', [$expected]));
    $this->get(route('tasks.show', $task))
        ->assertInertia(fn (Assert $page) => $page->where('task.categories', [$expected]));
    $this->get(route('tasks.create'))
        ->assertInertia(fn (Assert $page) => $page->where('categories', [$expected]));
    $this->get(route('tasks.edit', $task))
        ->assertInertia(fn (Assert $page) => $page
            ->where('categories', [$expected])
            ->where('task.categories', [$expected]));
});
