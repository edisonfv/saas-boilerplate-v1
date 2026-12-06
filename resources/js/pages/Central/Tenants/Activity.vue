<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Card from '@/components/Card.vue';
import AuditTable from '@/components/central/AuditTable.vue';
import type { AuditEntry } from '@/components/central/AuditTable.vue';
import TenantHeader from '@/components/central/TenantHeader.vue';
import type { TenantHeaderData } from '@/components/central/TenantHeader.vue';
import Pagination from '@/components/Pagination.vue';
import type { PaginationLink } from '@/components/Pagination.vue';
import CentralLayout from '@/layouts/CentralLayout.vue';
import { ui } from '@/lib/ui';
import central from '@/routes/central';

defineProps<{
    header: TenantHeaderData;
    entries: {
        data: AuditEntry[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
}>();
</script>

<template>
    <Head :title="`Actividad: ${header.company_name ?? header.id}`" />

    <CentralLayout :title="`Tenant: ${header.id}`">
        <div class="space-y-4">
            <TenantHeader :tenant="header" active="activity" />

            <Card title="Actividad del tenant">
                <div class="mb-3 flex justify-end">
                    <Link
                        :href="
                            central.audit.index({
                                query: { 'filter[tenant]': header.id },
                            }).url
                        "
                        :class="[ui.link, 'text-sm']"
                    >
                        Ver en auditoría
                    </Link>
                </div>

                <AuditTable :entries="entries.data" />

                <Pagination
                    class="mt-4"
                    :links="entries.links"
                    :from="entries.from"
                    :to="entries.to"
                    :total="entries.total"
                />
            </Card>
        </div>
    </CentralLayout>
</template>
