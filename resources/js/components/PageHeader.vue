<script setup lang="ts">
import { useTranslations } from '@/composables/useTranslations';

/**
 * Compact page heading shared by every index/detail/form screen: an
 * optional eyebrow, the title and a one-line description on the left,
 * the page actions on the right. Extra content under the title (badges,
 * an email…) goes in the default slot.
 */
withDefaults(
    defineProps<{
        title: string;
        eyebrow?: string;
        description?: string;
    }>(),
    {
        eyebrow: undefined,
        description: undefined,
    },
);

const { t } = useTranslations();
</script>

<template>
    <header
        class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between"
    >
        <div class="min-w-0">
            <p
                v-if="eyebrow"
                class="eyebrow text-primary-600 dark:text-primary-400"
            >
                {{ t(eyebrow) }}
            </p>
            <h2
                class="text-xl font-extrabold tracking-tight text-ink-950 dark:text-white"
                :class="eyebrow && 'mt-1'"
            >
                {{ t(title) }}
            </h2>
            <p
                v-if="description"
                class="mt-1 max-w-3xl text-sm text-ink-600 dark:text-ink-400"
            >
                {{ t(description) }}
            </p>
            <slot />
        </div>
        <div
            v-if="$slots.actions"
            class="flex shrink-0 flex-wrap items-center gap-2"
        >
            <slot name="actions" />
        </div>
    </header>
</template>
