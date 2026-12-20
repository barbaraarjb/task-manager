<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import CategoryBadge from '@/components/CategoryBadge.vue';
import CompleteTaskButton from '@/components/CompleteTaskButton.vue';
import DeleteTaskButton from '@/components/DeleteTaskButton.vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { formatDate, priorityLabels, statusLabels } from '@/lib/task';
import { create, edit, index, show } from '@/routes/tasks';
import type { Task } from '@/types';

defineProps<{
    tasks: {
        data: Task[];
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Tarefas',
                href: index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Tarefas" />

    <div class="space-y-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading title="Tarefas" description="Suas tarefas cadastradas" />
            <Button as-child>
                <Link :href="create()">Nova tarefa</Link>
            </Button>
        </div>

        <p v-if="!tasks.data.length" class="text-sm text-muted-foreground">
            Nenhuma tarefa por aqui.
        </p>

        <ul v-else class="divide-y rounded-lg border">
            <li
                v-for="task in tasks.data"
                :key="task.id"
                class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="min-w-0 space-y-1">
                    <p class="font-medium break-words">
                        <Link :href="show(task.id)" class="hover:underline">
                            {{ task.title }}
                        </Link>
                    </p>
                    <div
                        v-if="task.categories.length"
                        class="flex flex-wrap gap-1"
                    >
                        <CategoryBadge
                            v-for="category in task.categories"
                            :key="category.id"
                            :category="category"
                        />
                    </div>
                    <p
                        v-if="task.description"
                        class="line-clamp-2 text-sm break-words text-muted-foreground"
                    >
                        {{ task.description }}
                    </p>
                    <p
                        v-if="task.due_date"
                        class="text-xs text-muted-foreground"
                    >
                        Vence em {{ formatDate(task.due_date) }}
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    <Badge variant="secondary">
                        {{ statusLabels[task.status] }}
                    </Badge>
                    <Badge variant="outline">
                        Prioridade {{ priorityLabels[task.priority] }}
                    </Badge>
                    <CompleteTaskButton
                        v-if="task.status !== 'completed'"
                        :task="task"
                    />
                    <Button variant="ghost" size="sm" as-child>
                        <Link :href="edit(task.id)">Editar</Link>
                    </Button>
                    <DeleteTaskButton :task="task" />
                </div>
            </li>
        </ul>

        <nav
            v-if="tasks.last_page > 1"
            class="flex items-center justify-between gap-4"
            aria-label="Paginação"
        >
            <Button v-if="tasks.prev_page_url" variant="outline" as-child>
                <Link :href="tasks.prev_page_url">Anterior</Link>
            </Button>
            <Button v-else variant="outline" disabled>Anterior</Button>

            <span class="text-sm text-muted-foreground">
                Página {{ tasks.current_page }} de {{ tasks.last_page }}
            </span>

            <Button v-if="tasks.next_page_url" variant="outline" as-child>
                <Link :href="tasks.next_page_url">Próxima</Link>
            </Button>
            <Button v-else variant="outline" disabled>Próxima</Button>
        </nav>
    </div>
</template>
