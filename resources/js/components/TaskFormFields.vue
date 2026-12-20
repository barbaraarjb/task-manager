<script setup lang="ts">
import DateInput from '@/components/DateInput.vue';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import type { Task } from '@/types';

defineProps<{
    errors: Record<string, string>;
    task?: Task;
}>();
</script>

<template>
    <div class="space-y-6">
        <div class="grid gap-2">
            <Label for="title">Título</Label>
            <Input
                id="title"
                :default-value="task?.title"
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
                :defaultValue.prop="task?.description ?? ''"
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
            <Select name="priority" :default-value="task?.priority ?? 'medium'">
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
            <DateInput
                id="due_date"
                name="due_date"
                :default-value="task?.due_date"
            />
            <InputError :message="errors.due_date" />
        </div>

        <div v-if="task" class="grid gap-2">
            <Label for="status">Status</Label>
            <Select name="status" :default-value="task.status">
                <SelectTrigger id="status" class="w-full">
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="pending">Pendente</SelectItem>
                    <SelectItem value="in_progress">Em andamento</SelectItem>
                    <SelectItem value="completed">Concluída</SelectItem>
                </SelectContent>
            </Select>
            <InputError :message="errors.status" />
        </div>
    </div>
</template>
