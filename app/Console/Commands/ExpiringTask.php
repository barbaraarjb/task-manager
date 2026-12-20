<?php

namespace App\Console\Commands;

use App\Enums\TaskStatus;
use App\Mail\ExpiringTask as ExpiringTaskMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Mail;

#[Signature('app:expiring-task')]
#[Description('Command description')]
class ExpiringTask extends Command
{
    public function handle(): void
    {
        $this->notifyUsers($this->getUsersWithExpiringTasks());
    }

    /**
     * @param  Collection<int, User>  $usersWithExpiringTasks
     */
    private function notifyUsers(Collection $usersWithExpiringTasks): void
    {
        foreach ($usersWithExpiringTasks as $userWithExpiringTasks) {
            Mail::to($userWithExpiringTasks->email)->send(new ExpiringTaskMail($userWithExpiringTasks));
        }
    }

    /**
     * @return Collection<int, User>
     */
    private function getUsersWithExpiringTasks(): Collection
    {
        return User::query()
            ->select(['id', 'name', 'email'])
            ->withWhereHas('tasks', function ($task) {
                $task->select('id', 'user_id', 'title', 'status', 'due_date')
                    ->whereDate('due_date', Carbon::now())
                    ->where('status', '!=', TaskStatus::Completed);
            })->get();
    }
}
