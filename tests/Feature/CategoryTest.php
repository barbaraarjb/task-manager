<?php

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('lists only the categories of the authenticated user, ordered by name', function () {
    $user = User::factory()->create();
    Category::factory()->for($user)->create(['name' => 'Work']);
    Category::factory()->for($user)->create(['name' => 'Home']);
    Category::factory()->create();

    $this->actingAs($user)
        ->get(route('categories.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('categories/Index')
            ->has('categories', 2)
            ->where('categories.0.name', 'Home')
            ->where('categories.1.name', 'Work'));
});

it('creates a category owned by the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('categories.store'), ['name' => 'Work'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('categories.index'));

    $category = Category::sole();

    expect($category->user_id)->toBe($user->id)
        ->and($category->name)->toBe('Work');
});

it('rejects invalid input', function (array $input, string $field) {
    $existing = Category::factory()->create(['name' => 'Work']);

    $this->actingAs($existing->user)
        ->post(route('categories.store'), ['name' => 'Home', ...$input])
        ->assertSessionHasErrors($field);

    $this->assertDatabaseCount('categories', 1);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'long name' => [['name' => str_repeat('a', 51)], 'name'],
    'repeated name' => [['name' => 'Work'], 'name'],
]);

it('accepts a name already used by another user', function () {
    Category::factory()->create(['name' => 'Work']);

    $this->actingAs(User::factory()->create())
        ->post(route('categories.store'), ['name' => 'Work'])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseCount('categories', 2);
});

it('deletes a category without deleting its tasks', function () {
    $category = Category::factory()->create();
    $task = Task::factory()->for($category->user)->create();
    $task->categories()->attach($category);

    $this->actingAs($category->user)
        ->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'));

    $this->assertModelMissing($category);
    $this->assertModelExists($task);
    $this->assertDatabaseCount('category_task', 0);
});

it('returns 404 for a category of another user and leaves it unchanged', function () {
    $category = Category::factory()->create(['name' => 'Work']);
    $this->actingAs(User::factory()->create());

    $this->delete(route('categories.destroy', $category))->assertNotFound();

    $this->assertModelExists($category);
});

it('redirects guests to login', function () {
    $this->post(route('categories.store'), ['name' => 'Work'])
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('categories', 0);
});
