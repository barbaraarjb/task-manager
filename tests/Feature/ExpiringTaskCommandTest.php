<?php

use App\Enums\TaskStatus;
use App\Mail\ExpiringTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Mail::fake();
    $this->travelTo('2026-03-10 12:00:00');
});

it('emails each user only their own tasks due today', function () {
    [$ana, $bia] = User::factory()->count(2)->create();
    $pending = Task::factory()->for($ana)->create(['due_date' => today()]);
    $inProgress = Task::factory()->for($ana)->create(['due_date' => today(), 'status' => TaskStatus::InProgress]);
    $biaTask = Task::factory()->for($bia)->create(['due_date' => today()]);

    $this->artisan('app:expiring-task')->assertSuccessful();

    Mail::assertSentCount(2);
    Mail::assertSent(ExpiringTask::class, fn (ExpiringTask $mail) => $mail->hasTo($ana->email)
        && $mail->userWithExpiringTasks->tasks->pluck('id')->sort()->values()->all() === [$pending->id, $inProgress->id]);
    Mail::assertSent(ExpiringTask::class, fn (ExpiringTask $mail) => $mail->hasTo($bia->email)
        && $mail->userWithExpiringTasks->tasks->modelKeys() === [$biaTask->id]);
});

it('sends nothing when the task does not expire today or is completed', function (array $attributes) {
    Task::factory()->create($attributes);

    $this->artisan('app:expiring-task')->assertSuccessful();

    Mail::assertNothingOutgoing();
})->with([
    'due yesterday' => [['due_date' => '2026-03-09']],
    'due tomorrow' => [['due_date' => '2026-03-11']],
    'without due date' => [['due_date' => null]],
    'completed' => [['due_date' => '2026-03-10', 'status' => TaskStatus::Completed]],
]);

it('lists the expiring task in the email', function () {
    $task = Task::factory()->create(['title' => 'Enviar relatório', 'due_date' => today()]);

    $this->artisan('app:expiring-task')->assertSuccessful();

    Mail::assertSent(ExpiringTask::class, function (ExpiringTask $mail) use ($task) {
        $mail->assertSeeInHtml('Enviar relatório')
            ->assertSeeInHtml(route('tasks.show', $task))
            ->assertSeeInHtml('10/03/2026');

        return true;
    });
});
