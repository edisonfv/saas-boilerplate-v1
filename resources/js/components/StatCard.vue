<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import { useTranslations } from '@/composables/useTranslations';
import type { IconName } from '@/types/icon';

defineProps<{
    label: string;
    value: string | number;
    icon: IconName;
    helper?: string;
}>();

const { t } = useTranslations();
</script>

<template>
    <div class="surface flex items-center gap-3 px-4 py-3">
        <div
            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300"
        >
            <Icon :name="icon" />
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-ink-500 dark:text-ink-400">
                {{ t(label) }}
            </p>
            <p
                class="text-xl leading-7 font-extrabold tracking-tight text-ink-950 tabular-nums dark:text-white"
            >
                {{ value }}
            </p>
            <p
                v-if="helper"
                class="truncate text-xs text-ink-500 dark:text-ink-400"
            >
                {{ t(helper) }}
            </p>
        </div>
    </div>
</template>
