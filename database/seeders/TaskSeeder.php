<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::factory()
            ->count(10)
            ->for(User::query()->first() ?? User::factory()->create())
            ->create();
    }
}
