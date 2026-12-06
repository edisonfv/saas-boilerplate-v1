<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Badge from '@/components/Badge.vue';
import { formatDateTime } from '@/lib/format';
import central from '@/routes/central';

/** Shape of Modules\Central\Http\Controllers\AuditLogController::present(). */
export interface AuditEntry {
    id: string;
    event: string;
    event_label: string;
    actor_name: string;
    actor_kind: string;
    tenant_id: string | null;
    subject: string | null;
    properties: Record<string, unknown>;
    ip_address: string | null;
    created_at: string;
}

defineProps<{
    entries: AuditEntry[];
    showTenant?: boolean;
}>();

function eventTone(event: string): 'red' | 'amber' | 'green' | 'blue' {
    if (/Deleted|Suspended|Rejected|Cancelled|Disabled/.test(event)) {
        return 'red';
    }

    if (/Impersonation|Roles|Role/.test(event)) {
        return 'amber';
    }

    if (/Created|Approved|Enabled|Reactivated|Renewed/.test(event)) {
        return 'green';
    }

    return 'blue';
}

function describe(value: unknown): string {
    if (Array.isArray(value)) {
        return value.length > 0 ? value.join(', ') : '—';
    }

    if (value === null || value === undefined || value === '') {
        return '—';
    }

    return String(value);
}
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead>
                <tr
                    class="border-y border-ink-200 bg-ink-50 text-xs font-semibold text-ink-500 uppercase dark:border-ink-800 dark:bg-ink-950/50 dark:text-ink-400"
                >
                    <th class="px-4 py-3">Fecha</th>
                    <th class="px-4 py-3">Evento</th>
                    <th class="px-4 py-3">Quién</th>
                    <th v-if="showTenant" class="px-4 py-3">Tenant</th>
                    <th class="px-4 py-3">Detalle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100 dark:divide-ink-800">
                <tr v-for="entry in entries" :key="entry.id" class="align-top">
                    <td
                        class="px-4 py-3 whitespace-nowrap text-ink-700 dark:text-ink-300"
                    >
                        {{ formatDateTime(entry.created_at) }}
                    </td>
                    <td class="px-4 py-3">
                        <Badge :tone="eventTone(entry.event)">{{
                            entry.event_label
                        }}</Badge>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-ink-950 dark:text-white">
                            {{ entry.actor_name }}
                        </p>
                        <p class="text-xs text-ink-500 dark:text-ink-400">
                            {{ entry.actor_kind
                            }}{{
                                entry.ip_address ? ` · ${entry.ip_address}` : ''
                            }}
                        </p>
                    </td>
                    <td v-if="showTenant" class="px-4 py-3">
                        <Link
                            v-if="entry.tenant_id"
                            :href="central.tenants.show(entry.tenant_id).url"
                            class="font-medium text-primary-700 hover:underline dark:text-primary-300"
                        >
                            {{ entry.tenant_id }}
                        </Link>
                        <span v-else class="text-ink-400">—</span>
                    </td>
                    <td class="px-4 py-3">
                        <dl
                            v-if="Object.keys(entry.properties).length > 0"
                            class="space-y-0.5 text-xs"
                        >
                            <div
                                v-for="(value, key) in entry.properties"
                                :key="key"
                                class="flex gap-1.5"
                            >
                                <dt class="text-ink-500 dark:text-ink-400">
                                    {{ key }}:
                                </dt>
                                <dd class="text-ink-800 dark:text-ink-200">
                                    {{ describe(value) }}
                                </dd>
                            </div>
                        </dl>
                        <span v-else class="text-ink-400">—</span>
                    </td>
                </tr>
                <tr v-if="entries.length === 0">
                    <td
                        :colspan="showTenant ? 5 : 4"
                        class="px-4 py-10 text-center text-ink-400"
                    >
                        No hay actividad registrada.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
