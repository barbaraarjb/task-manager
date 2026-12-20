<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tarefas expirando hoje</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f5; font-family: Arial, Helvetica, sans-serif; color: #18181b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 8px;">
                    <tr>
                        <td style="padding: 32px;">
                            <h1 style="margin: 0 0 16px; font-size: 20px;">Tarefas expirando hoje</h1>

                            <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.5;">
                                Olá, {{ $userWithExpiringTasks->name }}! {{ $userWithExpiringTasks->tasks->count() === 1 ? 'Você tem 1 tarefa que vence hoje.' : "Você tem {$userWithExpiringTasks->tasks->count()} tarefas que vencem hoje." }}
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                @foreach ($userWithExpiringTasks->tasks as $task)
                                    <tr>
                                        <td style="padding: 12px 0; border-top: 1px solid #e4e4e7; font-size: 14px;">
                                            <a href="{{ route('tasks.show', $task) }}" style="color: #18181b; font-weight: bold;">{{ $task->title }}</a>
                                            <div style="margin-top: 4px; color: #71717a; font-size: 12px;">
                                                Vence em {{ $task->due_date->format('d/m/Y') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            <p style="margin: 24px 0 0; color: #71717a; font-size: 12px;">{{ config('app.name') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
