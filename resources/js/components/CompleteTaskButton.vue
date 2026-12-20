<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import { Button } from '@/components/ui/button';
import type { Task } from '@/types';

defineProps<{
    task: Task;
}>();
</script>

<template>
    <Form
        v-bind="TaskController.complete.form(task.id)"
        :options="{ preserveScroll: true }"
        v-slot="{ processing }"
    >
        <Button type="submit" variant="ghost" size="sm" :disabled="processing">
            Concluir
        </Button>
    </Form>
</template>
