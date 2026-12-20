<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import CategoryBadge from '@/components/CategoryBadge.vue';
import CompleteTaskButton from '@/components/CompleteTaskButton.vue';
import DeleteTaskButton from '@/components/DeleteTaskButton.vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    formatDate,
    formatDateTime,
    priorityLabels,
    statusLabels,
} from '@/lib/task';
import { edit, index } from '@/routes/tasks';
import type { Task } from '@/types';

defineProps<{
    task: Task & {
        created_at: string;
        completed_at: string | null;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Tarefas',
                href: index(),
            },
            {
                title: 'Detalhes da tarefa',
                href: index(),
            },
        ],
    },
});
</script>

<template>
    <Head :title="task.title" />

    <div class="max-w-xl space-y-6 p-4">
        <Heading title="Detalhes da tarefa" />

        <div class="space-y-4 rounded-lg border p-4">
            <h2 class="text-lg font-medium break-words">{{ task.title }}</h2>

            <div class="flex flex-wrap gap-2">
                <Badge variant="secondary">
                    {{ statusLabels[task.status] }}
                </Badge>
                <Badge variant="outline">
                    Prioridade {{ priorityLabels[task.priority] }}
                </Badge>
                <CategoryBadge
                    v-for="category in task.categories"
                    :key="category.id"
                    :category="category"
                />
            </div>

            <p class="text-sm break-words whitespace-pre-line">
                {{ task.description ?? 'Sem descrição.' }}
            </p>

            <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                <dt class="text-muted-foreground">Vencimento</dt>
                <dd>
                    {{
                        task.due_date ? formatDate(task.due_date) : 'Sem prazo'
                    }}
                </dd>
                <dt class="text-muted-foreground">Criada em</dt>
                <dd>{{ formatDateTime(task.created_at) }}</dd>
                <template v-if="task.completed_at">
                    <dt class="text-muted-foreground">Concluída em</dt>
                    <dd>{{ formatDateTime(task.completed_at) }}</dd>
                </template>
            </dl>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <Button variant="secondary" as-child>
                <Link :href="index()">Voltar</Link>
            </Button>
            <CompleteTaskButton
                v-if="task.status !== 'completed'"
                :task="task"
            />
            <Button variant="ghost" size="sm" as-child>
                <Link :href="edit(task.id)">Editar</Link>
            </Button>
            <DeleteTaskButton :task="task" />
        </div>
    </div>
</template>
