import { usePage } from '@inertiajs/vue3';

export type Replacements = Record<string, string | number>;

/**
 * Laravel-style string translation for the Vue side, without an extra
 * package: Spanish is the source language, so the key *is* the Spanish text
 * and `lang/{locale}.json` (shared as the "translations" prop by
 * HandleInertiaRequests) maps it to other languages. Missing keys fall back
 * to the key itself, so untranslated text still shows in Spanish.
 *
 *     const { t } = useTranslations();
 *     t('Hola, :name', { name: user.name });
 */
export function translate(
    translations: Record<string, string> | undefined,
    key: string,
    replacements: Replacements = {},
): string {
    let line = translations?.[key] ?? key;

    for (const [name, value] of Object.entries(replacements)) {
        line = line.replaceAll(`:${name}`, String(value));
    }

    return line;
}

export function useTranslations() {
    const page = usePage();

    const t = (key: string, replacements?: Replacements): string =>
        translate(page.props.translations, key, replacements);

    return { t };
}
