<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import DateInput from '@/components/DateInput.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { create } from '@/routes/tasks';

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

const dateInputKey = ref(0);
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
            reset-on-success
            @success="dateInputKey++"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="title">Título</Label>
                <Input
                    id="title"
                    name="title"
                    required
                    maxlength="255"
                    placeholder="O que precisa ser feito?"
                />
                <InputError :message="errors.title" />
            </div>

            <div class="grid gap-2">
                <Label for="description">Descrição</Label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="5000"
                    class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm dark:bg-input/30"
                    placeholder="Detalhes (opcional)"
                />
                <InputError :message="errors.description" />
            </div>

            <div class="grid gap-2">
                <Label for="priority">Prioridade</Label>
                <Select name="priority" default-value="medium">
                    <SelectTrigger id="priority" class="w-full">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="low">Baixa</SelectItem>
                        <SelectItem value="medium">Média</SelectItem>
                        <SelectItem value="high">Alta</SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="errors.priority" />
            </div>

            <div class="grid gap-2">
                <Label for="due_date">Data de vencimento</Label>
                <DateInput id="due_date" :key="dateInputKey" name="due_date" />
                <InputError :message="errors.due_date" />
            </div>

            <Button :disabled="processing">Criar tarefa</Button>
        </Form>
    </div>
</template>
