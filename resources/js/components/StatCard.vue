<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import { useTranslations } from '@/composables/useTranslations';
import type { IconName } from '@/types/icon';

/**
 * One KPI cell of a `StatGrid`: label with a small icon, the figure, and
 * an optional one-line helper. `tone` tints the icon to flag a figure
 * that is good news or needs attention.
 */
withDefaults(
    defineProps<{
        label: string;
        value: string | number;
        icon: IconName;
        helper?: string;
        tone?: 'neutral' | 'success' | 'warning' | 'danger';
    }>(),
    {
        helper: undefined,
        tone: 'neutral',
    },
);

const { t } = useTranslations();

const toneClasses: Record<string, string> = {
    neutral:
        'bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300',
    success:
        'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300',
    warning:
        'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300',
    danger: 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-300',
};
</script>

<template>
    <div class="min-w-0 px-4 py-3">
        <div class="flex items-center justify-between gap-2">
            <p
                class="truncate text-xs font-medium text-ink-500 dark:text-ink-400"
            >
                {{ t(label) }}
            </p>
            <span
                :class="[
                    'flex size-6 shrink-0 items-center justify-center rounded-md',
                    toneClasses[tone],
                ]"
            >
                <Icon :name="icon" class="size-3.5" />
            </span>
        </div>
        <p
            class="mt-1 text-2xl leading-8 font-bold tracking-tight text-ink-950 tabular-nums dark:text-white"
        >
            {{ value }}
        </p>
        <p
            v-if="helper"
            class="truncate text-xs text-ink-400 dark:text-ink-500"
        >
            {{ t(helper) }}
        </p>
    </div>
</template>
