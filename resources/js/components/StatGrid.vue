<script setup lang="ts">
/**
 * KPI strip: one raised surface split into cells by hairline dividers, so
 * a row of `StatCard`s reads as a single compact summary instead of a row
 * of separate boxes. Pass the column classes from the page (e.g.
 * `sm:grid-cols-3`). Each cell draws its right/bottom hairline as a box
 * shadow; the ones on the outer edge are clipped, so any column count or
 * an incomplete last row still looks clean.
 */
defineOptions({ inheritAttrs: false });
</script>

<template>
    <div class="surface overflow-hidden">
        <div
            v-bind="$attrs"
            class="grid *:shadow-[1px_0_0_0_var(--color-ink-200),0_1px_0_0_var(--color-ink-200)] dark:*:shadow-[1px_0_0_0_var(--color-ink-800),0_1px_0_0_var(--color-ink-800)]"
        >
            <slot />
        </div>
    </div>
</template>
