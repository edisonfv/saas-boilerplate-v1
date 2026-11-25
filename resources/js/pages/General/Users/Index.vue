<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    destroy,
    resendInvitation,
} from '@/actions/Modules/General/Http/Controllers/UserController';
import Badge from '@/components/Badge.vue';
import Card from '@/components/Card.vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import type { PaginationLink } from '@/components/Pagination.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import { useListingFilters } from '@/composables/useListingFilters';
import { useTranslations } from '@/composables/useTranslations';
import GeneralLayout from '@/layouts/GeneralLayout.vue';
import { ui } from '@/lib/ui';
import tenant from '@/routes/tenant';

interface UserRow {
    id: string;
    name: string;
    email: string;
    avatar: string | null;
    roles: string[];
    invitation_pending: boolean;
    is_self: boolean;
}

const props = defineProps<{
    users: {
        data: UserRow[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    stats: {
        total: number;
        owners: number;
    };
    seats: { used: number; limit: number | null };
    can: {
        create: boolean;
        update: boolean;
        delete: boolean;
    };
}>();

const confirmDelete = (name: string) =>
    window.confirm(
        t('¿Eliminar a :name de este espacio de trabajo?', { name }),
    );

const { search, toggleSort, sortIndicator } = useListingFilters(
    tenant.users.index().url,
    ['users'],
);

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Usuarios')" />

    <GeneralLayout title="Usuarios">
        <div class="space-y-5">
            <PageHeader eyebrow="Control de acceso" title="Usuarios">
                <p class="mt-1 text-sm text-ink-600 dark:text-ink-400">
                    {{
                        t(':total usuarios, :owners con rol owner.', {
                            total: stats.total,
                            owners: stats.owners,
                        })
                    }}
                    <template v-if="seats.limit !== null">{{
                        t('Tu plan admite :limit.', { limit: seats.limit })
                    }}</template>
                </p>
                <template v-if="can.create" #actions>
                    <Link
                        :href="tenant.users.create().url"
                        :class="ui.buttonPrimary"
                    >
                        {{ t('Invitar usuario') }}
                    </Link>
                </template>
            </PageHeader>

            <Card>
                <div class="mb-4 flex justify-end">
                    <input
                        v-model="search"
                        type="search"
                        :placeholder="t('Buscar por nombre...')"
                        class="form-control w-full sm:w-64"
                    />
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead>
                            <tr
                                class="border-y border-ink-200 bg-ink-50 text-xs font-semibold text-ink-500 uppercase dark:border-ink-800 dark:bg-ink-950/50 dark:text-ink-400"
                            >
                                <th class="px-4 py-3">
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1"
                                        @click="toggleSort('name')"
                                    >
                                        {{ t('Nombre') }}
                                        <span v-if="sortIndicator('name')">{{
                                            sortIndicator('name') === 'asc'
                                                ? '↑'
                                                : '↓'
                                        }}</span>
                                    </button>
                                </th>
                                <th class="px-4 py-3">
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1"
                                        @click="toggleSort('email')"
                                    >
                                        {{ t('Email') }}
                                        <span v-if="sortIndicator('email')">{{
                                            sortIndicator('email') === 'asc'
                                                ? '↑'
                                                : '↓'
                                        }}</span>
                                    </button>
                                </th>
                                <th class="px-4 py-3">{{ t('Roles') }}</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-ink-100 dark:divide-ink-800"
                        >
                            <tr v-for="user in props.users.data" :key="user.id">
                                <td
                                    class="px-4 py-4 font-medium text-ink-900 dark:text-white"
                                >
                                    <span class="flex items-center gap-3">
                                        <UserAvatar
                                            :name="user.name"
                                            :src="user.avatar"
                                            class="size-8 bg-primary-600"
                                        />
                                        {{ user.name }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-4 text-ink-700 dark:text-ink-300"
                                >
                                    {{ user.email }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        <Badge
                                            v-for="role in user.roles"
                                            :key="role"
                                            tone="blue"
                                            >{{ role }}</Badge
                                        >
                                        <span
                                            v-if="user.roles.length === 0"
                                            class="text-ink-400"
                                            >{{ t('Sin rol') }}</span
                                        >
                                        <Badge
                                            v-if="user.invitation_pending"
                                            tone="amber"
                                            >{{
                                                t('Invitación pendiente')
                                            }}</Badge
                                        >
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div
                                        class="flex items-center justify-end gap-3"
                                    >
                                        <Form
                                            v-if="
                                                can.create &&
                                                user.invitation_pending
                                            "
                                            v-bind="
                                                resendInvitation.form(user.id)
                                            "
                                            #default="{ processing }"
                                        >
                                            <button
                                                type="submit"
                                                :disabled="processing"
                                                class="text-ink-500 hover:text-ink-900 disabled:opacity-50 dark:text-ink-400 dark:hover:text-white"
                                            >
                                                {{ t('Reenviar invitación') }}
                                            </button>
                                        </Form>
                                        <Link
                                            v-if="can.update"
                                            :href="
                                                tenant.users.edit(user.id).url
                                            "
                                            class="text-ink-500 hover:text-ink-900 dark:text-ink-400 dark:hover:text-white"
                                        >
                                            {{ t('Editar') }}
                                        </Link>
                                        <Form
                                            v-if="can.delete && !user.is_self"
                                            v-bind="destroy.form(user.id)"
                                            :on-before="
                                                () => confirmDelete(user.name)
                                            "
                                            #default="{ processing }"
                                        >
                                            <button
                                                type="submit"
                                                :disabled="processing"
                                                class="text-red-600 hover:text-red-800 disabled:opacity-50 dark:text-red-400"
                                            >
                                                {{ t('Eliminar') }}
                                            </button>
                                        </Form>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="props.users.data.length === 0">
                                <td
                                    colspan="4"
                                    class="px-4 py-10 text-center text-sm text-ink-500 dark:text-ink-400"
                                >
                                    {{
                                        t(
                                            'No hay usuarios que coincidan con la búsqueda.',
                                        )
                                    }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination
                    class="mt-4"
                    :links="props.users.links"
                    :from="props.users.from"
                    :to="props.users.to"
                    :total="props.users.total"
                />
            </Card>
        </div>
    </GeneralLayout>
</template>
