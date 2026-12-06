<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import Card from '@/components/Card.vue';
import AuditTable from '@/components/central/AuditTable.vue';
import type { AuditEntry } from '@/components/central/AuditTable.vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import type { PaginationLink } from '@/components/Pagination.vue';
import { useListingFilters } from '@/composables/useListingFilters';
import CentralLayout from '@/layouts/CentralLayout.vue';
import central from '@/routes/central';

const props = defineProps<{
    entries: {
        data: AuditEntry[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    events: Record<string, string>;
    tenants: string[];
}>();

// Read the active filters from the URL, so links such as a tenant's
// "Ver toda la actividad" open this page already filtered.
const query = new URL(usePage().url, 'http://localhost').searchParams;
const event = ref(query.get('filter[event]') ?? '');
const tenant = ref(query.get('filter[tenant]') ?? '');

const { search, reload } = useListingFilters(
    central.audit.index().url,
    ['entries'],
    { search: query.get('filter[search]') ?? '' },
    () => ({
        ...(event.value ? { 'filter[event]': event.value } : {}),
        ...(tenant.value ? { 'filter[tenant]': tenant.value } : {}),
    }),
);
</script>

<template>
    <Head title="Auditoría" />

    <CentralLayout title="Auditoría">
        <div class="space-y-4">
            <PageHeader
                title="Registro de auditoría"
                description="Quién hizo qué en la plataforma: staff, tenants, suscripciones y suplantaciones."
            />

            <Card>
                <div
                    class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-end"
                >
                    <select
                        v-model="event"
                        class="form-control w-full sm:w-56"
                        aria-label="Filtrar por evento"
                        @change="reload"
                    >
                        <option value="">Todos los eventos</option>
                        <option
                            v-for="(label, value) in events"
                            :key="value"
                            :value="value"
                        >
                            {{ label }}
                        </option>
                    </select>
                    <select
                        v-model="tenant"
                        class="form-control w-full sm:w-48"
                        aria-label="Filtrar por tenant"
                        @change="reload"
                    >
                        <option value="">Todos los tenants</option>
                        <option v-for="id in tenants" :key="id" :value="id">
                            {{ id }}
                        </option>
                    </select>
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Buscar por quién o IP..."
                        class="form-control w-full sm:w-64"
                    />
                </div>

                <AuditTable :entries="props.entries.data" show-tenant />

                <Pagination
                    class="mt-4"
                    :links="props.entries.links"
                    :from="props.entries.from"
                    :to="props.entries.to"
                    :total="props.entries.total"
                />
            </Card>
        </div>
    </CentralLayout>
</template>
