<script setup lang="ts">
import { parseDate } from '@internationalized/date';
import { DateFieldInput, DateFieldRoot } from 'reka-ui';

const props = defineProps<{
    id: string;
    name: string;
    /** ISO date (yyyy-mm-dd) */
    defaultValue?: string | null;
}>();

const initialDate = props.defaultValue
    ? parseDate(props.defaultValue)
    : undefined;
</script>

<template>
    <!-- The native date input follows the browser language, so the pt-BR format is set here. -->
    <DateFieldRoot
        :id="id"
        v-slot="{ segments }"
        :name="name"
        :default-value="initialDate"
        locale="pt-BR"
        class="flex h-9 w-full items-center rounded-md border border-input bg-transparent px-3 text-base shadow-xs focus-within:border-ring focus-within:ring-[3px] focus-within:ring-ring/50 md:text-sm dark:bg-input/30"
    >
        <template
            v-for="(segment, index) in segments"
            :key="`${segment.part}-${index}`"
        >
            <DateFieldInput
                :part="segment.part"
                class="rounded-sm px-0.5 tabular-nums outline-none focus:bg-accent data-[placeholder]:text-muted-foreground"
            >
                {{ segment.value }}
            </DateFieldInput>
        </template>
    </DateFieldRoot>
</template>
