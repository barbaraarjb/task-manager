<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import type { Category } from '@/types';

defineProps<{
    category: Category;
}>();
</script>

<template>
    <Badge variant="outline" class="max-w-full">
        <span class="truncate">{{ category.name }}</span>
    </Badge>
</template>
