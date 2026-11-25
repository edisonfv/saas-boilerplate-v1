<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import { useTranslations } from '@/composables/useTranslations';

const { locale, locales, updateLocale } = useLocale();
const { t } = useTranslations();

const names: Record<string, string> = {
    es: 'Español',
    en: 'English',
};
</script>

<template>
    <div
        v-if="locales.length > 1"
        class="inline-flex items-center gap-0.5 rounded-lg border border-ink-200 bg-ink-50 p-0.5 dark:border-ink-800 dark:bg-ink-800/50"
        role="group"
        :aria-label="t('Idioma')"
    >
        <button
            v-for="option in locales"
            :key="option"
            type="button"
            :title="names[option] ?? option"
            :aria-pressed="locale === option"
            :class="[
                'flex h-7 min-w-7 items-center justify-center rounded-md px-1.5 text-xs font-semibold uppercase transition-colors',
                locale === option
                    ? 'bg-white text-ink-900 shadow-sm dark:bg-ink-700 dark:text-white'
                    : 'text-ink-500 hover:text-ink-900 dark:text-ink-400 dark:hover:text-white',
            ]"
            @click="updateLocale(option)"
        >
            {{ option }}
        </button>
    </div>
</template>
