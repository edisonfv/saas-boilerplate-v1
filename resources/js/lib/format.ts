/**
 * Date formatting for server timestamps (ISO strings), in the platform's
 * default locale. Returns an em dash for empty values.
 */
export function formatDateTime(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return new Intl.DateTimeFormat('es-EC', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(value));
}

export function formatDate(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return new Intl.DateTimeFormat('es-EC', { dateStyle: 'medium' }).format(
        new Date(value),
    );
}
