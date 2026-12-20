<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import CategoryController from '@/actions/App/Http/Controllers/CategoryController';
import CategoryBadge from '@/components/CategoryBadge.vue';
import DeleteCategoryButton from '@/components/DeleteCategoryButton.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index } from '@/routes/categories';
import type { Category } from '@/types';

defineProps<{
    categories: Category[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Categorias',
                href: index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Categorias" />

    <div class="max-w-xl space-y-6 p-4">
        <Heading
            title="Categorias"
            description="Organize suas tarefas por categoria"
        />

        <Form
            v-bind="CategoryController.store.form()"
            :options="{ preserveScroll: true }"
            reset-on-success
            class="space-y-4 rounded-lg border p-4"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="name">Nome</Label>
                <Input
                    id="name"
                    name="name"
                    required
                    maxlength="50"
                    placeholder="Ex.: Trabalho"
                />
                <InputError :message="errors.name" />
            </div>

            <Button :disabled="processing">Criar categoria</Button>
        </Form>

        <p v-if="!categories.length" class="text-sm text-muted-foreground">
            Nenhuma categoria por aqui.
        </p>

        <ul v-else class="divide-y rounded-lg border">
            <li
                v-for="category in categories"
                :key="category.id"
                class="flex items-center justify-between gap-4 p-4"
            >
                <div class="min-w-0">
                    <CategoryBadge :category="category" />
                </div>
                <DeleteCategoryButton :category="category" />
            </li>
        </ul>
    </div>
</template>
