import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * The UI language. The choice is a plain "locale" cookie read by
 * App\Http\Middleware\SetLocale; a full reload then brings the page,
 * the <html lang> and the server-rendered messages in the new language.
 */
export function useLocale() {
    const page = usePage();

    const locale = computed(() => page.props.locale);
    const locales = computed(() => page.props.locales ?? []);

    function updateLocale(value: string): void {
        if (typeof document === 'undefined' || value === locale.value) {
            return;
        }

        document.cookie = `locale=${value};path=/;max-age=${365 * 24 * 60 * 60};SameSite=Lax`;
        window.location.reload();
    }

    return { locale, locales, updateLocale };
}
