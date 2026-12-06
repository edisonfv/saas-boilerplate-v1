import { createInertiaApp } from '@inertiajs/vue3';
import { brand } from '@/lib/brand';

const appName = brand.wordmark.join('');

createInertiaApp({
    // Public pages may pass complete titles ("Page | Company"): they must
    // not carry the platform's name. Everything else gets the "· platform"
    // suffix.
    title: (title) =>
        title
            ? title.includes(' | ')
                ? title
                : `${title} · ${appName}`
            : appName,
    progress: {
        color: '#2F80ED',
    },
});
