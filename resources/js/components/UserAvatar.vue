<script setup lang="ts">
import { computed } from 'vue';

/**
 * A user's profile photo (App\Models\Image), or their initials on a
 * coloured tile when they haven't uploaded one. Size and colour come from
 * the caller's classes (e.g. `size-9 bg-primary-600`).
 */
const props = defineProps<{
    name: string;
    src?: string | null;
}>();

const initials = computed(() =>
    props.name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join(''),
);
</script>

<template>
    <span
        class="flex shrink-0 items-center justify-center overflow-hidden rounded-lg text-xs font-bold text-white"
    >
        <img v-if="src" :src="src" :alt="name" class="size-full object-cover" />
        <template v-else>{{ initials }}</template>
    </span>
</template>
