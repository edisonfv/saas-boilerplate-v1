<script setup lang="ts">
import { useTranslations } from '@/composables/useTranslations';

/**
 * Compact page heading shared by every index/detail/form screen: the
 * title and a one-line description on the left, the page actions on the
 * right. The top bar already shows the section breadcrumb, so the
 * optional eyebrow is only for record identifiers (e.g. a ticket code),
 * rendered as a small muted prefix. Extra content under the title
 * (badges, an email…) goes in the default slot.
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
            <h2
                class="flex min-w-0 items-baseline gap-2 text-lg leading-7 font-bold tracking-tight text-ink-950 dark:text-white"
            >
                <span
                    v-if="eyebrow"
                    class="shrink-0 text-sm font-semibold text-ink-400 tabular-nums dark:text-ink-500"
                >
                    {{ t(eyebrow) }}
                </span>
                <span class="truncate">{{ t(title) }}</span>
            </h2>
            <p
                v-if="description"
                class="max-w-3xl text-sm text-ink-500 md:truncate dark:text-ink-400"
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
