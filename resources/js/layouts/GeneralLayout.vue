<script setup lang="ts">
import { Form, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { destroy } from '@/actions/Modules/General/Http/Controllers/Auth/AuthenticatedSessionController';
import { leave } from '@/actions/Modules/General/Http/Controllers/Auth/ImpersonationController';
import AppShell from '@/components/AppShell.vue';
import { useTranslations } from '@/composables/useTranslations';
import { brand } from '@/lib/brand';
import tenant from '@/routes/tenant';
import type { NavigationSection } from '@/types/navigation';

defineProps<{
    title: string;
}>();

const page = usePage();

/** Tenant workspaces show the customer's company, not the platform name. */
const caption = computed(
    () =>
        (page.props.tenant as { name: string } | null)?.name ??
        brand.workspaceName,
);

/** Set while central staff act as this user (see ImpersonationController). */
const impersonation = computed(
    () => page.props.impersonation as { by: string | null } | null,
);

const sections: NavigationSection[] = [
    {
        label: 'Inicio',
        items: [
            { name: 'Dashboard', href: tenant.dashboard().url, icon: 'grid' },
        ],
    },
    {
        label: 'Ventas',
        items: [
            {
                name: 'Firmas electrónicas',
                href: tenant.signatures.requests.index().url,
                icon: 'key',
                permission: 'tenant.signature-requests.view',
                module: 'signatures',
            },
            {
                name: 'Enlaces prepagados',
                href: tenant.signatures.invitations.index().url,
                icon: 'currency',
                permission: 'tenant.signature-requests.payments',
                module: 'signatures',
            },
            {
                name: 'Liquidación',
                href: tenant.signatures.settlement.index().url,
                icon: 'chart',
                permission: 'tenant.signature-requests.settlement',
                module: 'signatures',
            },
            {
                name: 'Sitio web',
                href: tenant.signatures.storefront.edit().url,
                icon: 'globe',
                permission: 'tenant.signature-storefront.update',
                module: 'signatures',
            },
        ],
    },
    {
        label: 'Administración',
        items: [
            {
                name: 'Usuarios',
                href: tenant.users.index().url,
                icon: 'users',
                permission: 'tenant.users.view',
            },
            {
                name: 'Roles',
                href: tenant.roles.index().url,
                icon: 'shield',
                permission: 'tenant.roles.view',
            },
        ],
    },
    {
        label: 'Ayuda',
        items: [
            {
                name: 'Soporte',
                href: tenant.support.tickets.index().url,
                icon: 'chat',
                permission: 'tenant.support-tickets.view',
                module: 'support',
            },
        ],
    },
];

const { t } = useTranslations();
</script>

<template>
    <AppShell
        :title="title"
        variant="tenant"
        :sections="sections"
        :home-href="tenant.dashboard().url"
        :logout-href="destroy().url"
        :profile-href="tenant.profile.edit().url"
        :caption="caption"
        user-fallback="Usuario"
    >
        <template #header-actions>
            <slot name="header-actions" />
        </template>

        <div
            v-if="impersonation"
            role="status"
            class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/10 dark:text-amber-100"
        >
            <p>
                {{
                    impersonation.by
                        ? t(
                              'Estás navegando como este usuario (sesión iniciada por :name).',
                              { name: impersonation.by },
                          )
                        : t('Estás navegando como este usuario.')
                }}
            </p>
            <Form v-bind="leave.form()" #default="{ processing }">
                <button
                    type="submit"
                    :disabled="processing"
                    class="font-semibold underline underline-offset-2 disabled:opacity-50"
                >
                    {{ t('Volver a la consola central') }}
                </button>
            </Form>
        </div>

        <slot />
    </AppShell>
</template>
