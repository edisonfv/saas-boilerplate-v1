<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { destroy } from '@/actions/Modules/General/Http/Controllers/Auth/AuthenticatedSessionController';
import { store } from '@/actions/Modules/General/Http/Controllers/Auth/EmailVerificationNotificationController';
import AuthShell from '@/components/AuthShell.vue';
import { useTranslations } from '@/composables/useTranslations';
import { brand } from '@/lib/brand';

defineProps<{
    status?: string | null;
}>();

const page = usePage();
const context = computed(
    () =>
        (page.props.tenant as { name: string } | null)?.name ??
        brand.workspaceName,
);

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Verificar email')" />

    <AuthShell
        title="Verifica tu correo"
        description="Antes de continuar, abre el enlace de verificación que enviamos a tu correo."
        :context="context"
        variant="tenant"
    >
        <p
            v-if="status === 'verification-link-sent'"
            class="mb-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300"
        >
            {{ t('Te enviamos un nuevo enlace de verificación.') }}
        </p>

        <Form v-bind="store.form()" #default="{ processing }">
            <button
                type="submit"
                :disabled="processing"
                class="w-full rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-primary-700 disabled:opacity-50"
            >
                {{ t(processing ? 'Enviando…' : 'Reenviar enlace') }}
            </button>
        </Form>

        <Link
            :href="destroy().url"
            method="post"
            as="button"
            class="mt-4 w-full rounded-lg px-4 py-2 text-center text-sm font-medium text-ink-600 hover:bg-ink-100 hover:text-ink-950 dark:text-ink-400 dark:hover:bg-ink-800 dark:hover:text-white"
        >
            {{ t('Salir') }}
        </Link>
    </AuthShell>
</template>
