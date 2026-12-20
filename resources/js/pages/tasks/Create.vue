<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import Heading from '@/components/Heading.vue';
import TaskFormFields from '@/components/TaskFormFields.vue';
import { Button } from '@/components/ui/button';
import { create } from '@/routes/tasks';
import type { Category } from '@/types';

defineProps<{
    categories: Category[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Nova tarefa',
                href: create(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Nova tarefa" />

    <div class="max-w-xl space-y-6 p-4">
        <Heading
            title="Nova tarefa"
            description="Preencha os dados da sua tarefa"
        />

        <Form
            v-bind="TaskController.store.form()"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <TaskFormFields :categories="categories" :errors="errors" />

            <Button :disabled="processing">Criar tarefa</Button>
        </Form>
    </div>
</template>
