<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import Heading from '@/components/Heading.vue';
import TaskFormFields from '@/components/TaskFormFields.vue';
import { Button } from '@/components/ui/button';
import { index } from '@/routes/tasks';
import type { Category, Task } from '@/types';

defineProps<{
    task: Task;
    categories: Category[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Tarefas',
                href: index(),
            },
            {
                title: 'Editar tarefa',
                href: index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Editar tarefa" />

    <div class="max-w-xl space-y-6 p-4">
        <Heading
            title="Editar tarefa"
            description="Altere os dados da tarefa"
        />

        <Form
            v-bind="TaskController.update.form(task.id)"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <TaskFormFields
                :task="task"
                :categories="categories"
                :errors="errors"
            />

            <div class="flex gap-2">
                <Button :disabled="processing">Salvar</Button>
                <Button variant="secondary" as-child>
                    <Link :href="index()">Cancelar</Link>
                </Button>
            </div>
        </Form>
    </div>
</template>
