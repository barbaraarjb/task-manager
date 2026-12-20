<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first() ?? User::factory()->create();

        $categories = collect(['Trabalho', 'Pessoal', 'Estudos'])
            ->map(fn (string $name): Category => $user->categories()->firstOrCreate(['name' => $name]));

        Task::factory()
            ->count(10)
            ->for($user)
            ->create()
            ->each(fn (Task $task) => $task->categories()->attach($categories->random()));
    }
}
