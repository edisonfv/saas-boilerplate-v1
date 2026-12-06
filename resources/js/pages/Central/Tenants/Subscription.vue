<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import {
    approve,
    cancel,
    reject,
    store as grantAddon,
} from '@/actions/Modules/Central/Http/Controllers/TenantAddonController';
import {
    cancelChange,
    changePlan,
} from '@/actions/Modules/Central/Http/Controllers/TenantSubscriptionController';
import Badge from '@/components/Badge.vue';
import Card from '@/components/Card.vue';
import TenantHeader from '@/components/central/TenantHeader.vue';
import type { TenantHeaderData } from '@/components/central/TenantHeader.vue';
import CentralLayout from '@/layouts/CentralLayout.vue';
import { formatDate, formatDateTime } from '@/lib/format';
import { subscriptionStatusTone } from '@/lib/status';
import { ui } from '@/lib/ui';

interface Subscription {
    plan_id: string;
    plan_name: string;
    billing_period: string;
    billing_period_label: string;
    price: string | null;
    currency: string | null;
    status: string;
    status_label: string;
    current_period_start: string | null;
    current_period_end: string | null;
}

interface PendingChange {
    id: string;
    to_plan_name: string | null;
    type: string;
    type_label: string;
    effective_at: string;
}

interface PlanOption {
    id: string;
    name: string;
    price: string;
    currency: string;
    type: string;
    type_label: string;
}

interface ModuleRow {
    id: string;
    module_name: string | null;
    source: string;
    source_label: string;
    unit_price: string | null;
    currency: string | null;
    starts_at: string;
    ends_at: string | null;
    cancellable: boolean;
}

interface AddonOption {
    id: string;
    name: string;
    price: string | null;
    currency: string | null;
}

interface Purchase {
    id: string;
    module_name: string | null;
    unit_price: string;
    currency: string;
    billing_period_label: string;
    status: string;
    status_label: string;
    requested_by_name: string | null;
    decided_by_name: string | null;
    decided_at: string | null;
    note: string | null;
    created_at: string;
}

defineProps<{
    header: TenantHeaderData;
    can: { manage: boolean };
    subscription: Subscription | null;
    pendingChange: PendingChange | null;
    plans: PlanOption[];
    modules: ModuleRow[];
    availableAddons: AddonOption[];
    purchases: Purchase[];
}>();

function purchaseTone(status: string): 'amber' | 'green' | 'red' | 'gray' {
    return (
        (
            {
                Pending: 'amber',
                Approved: 'green',
                Rejected: 'red',
            } as const
        )[status as 'Pending' | 'Approved' | 'Rejected'] ?? 'gray'
    );
}
</script>

<template>
    <Head :title="`Suscripción: ${header.company_name ?? header.id}`" />

    <CentralLayout :title="`Tenant: ${header.id}`">
        <div class="space-y-4">
            <TenantHeader :tenant="header" active="subscription" />

            <p
                v-if="!subscription"
                class="surface px-5 py-4 text-sm text-ink-500 dark:text-ink-400"
            >
                Este tenant no tiene ninguna suscripción todavía.
            </p>

            <template v-else>
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    <Card title="Plan actual">
                        <dl class="space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-500 dark:text-ink-400">
                                    Plan
                                </dt>
                                <dd class="font-medium">
                                    {{ subscription.plan_name }}
                                </dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-500 dark:text-ink-400">
                                    Periodo
                                </dt>
                                <dd class="font-medium">
                                    {{ subscription.billing_period_label }}
                                </dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-500 dark:text-ink-400">
                                    Precio
                                </dt>
                                <dd class="font-medium">
                                    {{ subscription.price }}
                                    {{ subscription.currency }}
                                </dd>
                            </div>
                            <div
                                class="flex items-center justify-between gap-4"
                            >
                                <dt class="text-ink-500 dark:text-ink-400">
                                    Estado
                                </dt>
                                <dd>
                                    <Badge
                                        :tone="
                                            subscriptionStatusTone(
                                                subscription.status,
                                            )
                                        "
                                    >
                                        {{ subscription.status_label }}
                                    </Badge>
                                </dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-500 dark:text-ink-400">
                                    Periodo actual
                                </dt>
                                <dd class="text-right font-medium">
                                    {{
                                        formatDate(
                                            subscription.current_period_start,
                                        )
                                    }}
                                    –
                                    {{
                                        formatDate(
                                            subscription.current_period_end,
                                        )
                                    }}
                                </dd>
                            </div>
                        </dl>
                    </Card>

                    <Card title="Cambiar de plan" class="lg:col-span-2">
                        <div
                            v-if="pendingChange"
                            class="flex flex-col gap-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200"
                        >
                            <p>
                                {{ pendingChange.type_label }} programado a
                                <strong>{{
                                    pendingChange.to_plan_name
                                }}</strong>
                                el {{ formatDate(pendingChange.effective_at) }}.
                            </p>
                            <Form
                                v-if="can.manage"
                                v-bind="
                                    cancelChange.form({
                                        tenant: header.id,
                                        subscriptionChange: pendingChange.id,
                                    })
                                "
                                #default="{ processing }"
                            >
                                <button
                                    type="submit"
                                    :disabled="processing"
                                    :class="ui.buttonSecondary"
                                >
                                    Cancelar cambio
                                </button>
                            </Form>
                        </div>

                        <Form
                            v-else-if="can.manage && plans.length > 0"
                            v-bind="changePlan.form(header.id)"
                            #default="{ errors, processing }"
                            class="space-y-3"
                        >
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <label for="plan_id" class="sr-only">
                                    Nuevo plan
                                </label>
                                <select
                                    id="plan_id"
                                    name="plan_id"
                                    required
                                    :class="[ui.input, 'sm:max-w-md']"
                                >
                                    <option
                                        v-for="plan in plans"
                                        :key="plan.id"
                                        :value="plan.id"
                                    >
                                        {{ plan.name }} — {{ plan.price }}
                                        {{ plan.currency }} ({{
                                            plan.type_label
                                        }})
                                    </option>
                                </select>
                                <button
                                    type="submit"
                                    :disabled="processing"
                                    :class="ui.buttonPrimary"
                                >
                                    Cambiar plan
                                </button>
                            </div>
                            <p v-if="errors.plan_id" :class="ui.error">
                                {{ errors.plan_id }}
                            </p>
                            <p :class="ui.help">
                                Un plan más caro se aplica de inmediato
                                (confirma antes que el pago se recibió). Uno más
                                barato se programa para el fin del periodo
                                pagado.
                            </p>
                        </Form>
                        <p v-else class="text-sm text-ink-400">
                            No hay otros planes con precio para este periodo.
                        </p>
                    </Card>
                </div>

                <Card title="Módulos activos">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr
                                    class="text-left text-xs text-ink-500 uppercase dark:text-ink-400"
                                >
                                    <th class="py-2 pr-4 font-semibold">
                                        Módulo
                                    </th>
                                    <th class="py-2 pr-4 font-semibold">
                                        Origen
                                    </th>
                                    <th class="py-2 pr-4 font-semibold">
                                        Precio
                                    </th>
                                    <th class="py-2 pr-4 font-semibold">
                                        Desde
                                    </th>
                                    <th class="py-2 pr-4 font-semibold">
                                        Hasta
                                    </th>
                                    <th class="py-2" />
                                </tr>
                            </thead>
                            <tbody
                                class="divide-y divide-ink-100 dark:divide-ink-800"
                            >
                                <tr v-for="row in modules" :key="row.id">
                                    <td class="py-2 pr-4 font-medium">
                                        {{ row.module_name }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        <Badge
                                            :tone="
                                                row.source === 'Addon'
                                                    ? 'blue'
                                                    : 'gray'
                                            "
                                        >
                                            {{ row.source_label }}
                                        </Badge>
                                    </td>
                                    <td class="py-2 pr-4">
                                        <template v-if="row.unit_price">
                                            {{ row.unit_price }}
                                            {{ row.currency }}
                                        </template>
                                        <span v-else class="text-ink-400">
                                            —
                                        </span>
                                    </td>
                                    <td class="py-2 pr-4">
                                        {{ formatDate(row.starts_at) }}
                                    </td>
                                    <td class="py-2 pr-4">
                                        {{
                                            row.ends_at
                                                ? formatDate(row.ends_at)
                                                : '—'
                                        }}
                                    </td>
                                    <td class="py-2 text-right">
                                        <Form
                                            v-if="can.manage && row.cancellable"
                                            v-bind="
                                                cancel.form({
                                                    tenant: header.id,
                                                    subscriptionModule: row.id,
                                                })
                                            "
                                            #default="{ processing }"
                                        >
                                            <button
                                                type="submit"
                                                :disabled="processing"
                                                :class="[
                                                    ui.buttonDanger,
                                                    'h-8 px-2',
                                                ]"
                                            >
                                                Cancelar al fin del periodo
                                            </button>
                                        </Form>
                                    </td>
                                </tr>
                                <tr v-if="modules.length === 0">
                                    <td
                                        colspan="6"
                                        class="py-3 text-center text-ink-400"
                                    >
                                        Sin módulos activos.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <Form
                        v-if="can.manage && availableAddons.length > 0"
                        v-bind="grantAddon.form(header.id)"
                        #default="{ errors, processing }"
                        class="mt-4 border-t border-ink-100 pt-4 dark:border-ink-800"
                    >
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <label for="module_id" class="sr-only">
                                Add-on
                            </label>
                            <select
                                id="module_id"
                                name="module_id"
                                required
                                :class="[ui.input, 'sm:max-w-md']"
                            >
                                <option
                                    v-for="addon in availableAddons"
                                    :key="addon.id"
                                    :value="addon.id"
                                >
                                    {{ addon.name }} — {{ addon.price }}
                                    {{ addon.currency }}
                                </option>
                            </select>
                            <button
                                type="submit"
                                :disabled="processing"
                                :class="ui.buttonSecondary"
                            >
                                Agregar add-on (pagado)
                            </button>
                        </div>
                        <p v-if="errors.module_id" :class="ui.error">
                            {{ errors.module_id }}
                        </p>
                    </Form>
                </Card>

                <Card title="Solicitudes de add-ons">
                    <ul
                        v-if="purchases.length > 0"
                        class="divide-y divide-ink-100 dark:divide-ink-800"
                    >
                        <li
                            v-for="purchase in purchases"
                            :key="purchase.id"
                            class="flex flex-col gap-3 py-3 md:flex-row md:items-center md:justify-between"
                        >
                            <div class="min-w-0 text-sm">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold">
                                        {{ purchase.module_name }}
                                    </span>
                                    <Badge
                                        :tone="purchaseTone(purchase.status)"
                                    >
                                        {{ purchase.status_label }}
                                    </Badge>
                                </div>
                                <p class="text-ink-500 dark:text-ink-400">
                                    {{ purchase.unit_price }}
                                    {{ purchase.currency }} /
                                    {{ purchase.billing_period_label }} ·
                                    solicitado por
                                    {{ purchase.requested_by_name ?? '—' }}
                                    el {{ formatDateTime(purchase.created_at) }}
                                    <template v-if="purchase.decided_by_name">
                                        · resuelto por
                                        {{ purchase.decided_by_name }}
                                    </template>
                                </p>
                                <p
                                    v-if="purchase.note"
                                    class="text-ink-500 italic dark:text-ink-400"
                                >
                                    {{ purchase.note }}
                                </p>
                            </div>

                            <div
                                v-if="
                                    can.manage && purchase.status === 'Pending'
                                "
                                class="flex flex-wrap items-start gap-2"
                            >
                                <Form
                                    v-bind="
                                        approve.form({
                                            tenant: header.id,
                                            addonPurchase: purchase.id,
                                        })
                                    "
                                    #default="{ errors, processing }"
                                >
                                    <button
                                        type="submit"
                                        :disabled="processing"
                                        :class="[ui.buttonPrimary, 'h-9']"
                                    >
                                        Pago recibido: activar
                                    </button>
                                    <p v-if="errors.purchase" :class="ui.error">
                                        {{ errors.purchase }}
                                    </p>
                                </Form>
                                <Form
                                    v-bind="
                                        reject.form({
                                            tenant: header.id,
                                            addonPurchase: purchase.id,
                                        })
                                    "
                                    #default="{ processing }"
                                    class="flex gap-2"
                                >
                                    <input
                                        name="note"
                                        maxlength="500"
                                        placeholder="Motivo (opcional)"
                                        aria-label="Motivo del rechazo"
                                        :class="[ui.input, 'h-9 w-44']"
                                    />
                                    <button
                                        type="submit"
                                        :disabled="processing"
                                        :class="[ui.buttonDanger, 'h-9']"
                                    >
                                        Rechazar
                                    </button>
                                </Form>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="text-sm text-ink-400">
                        El tenant no ha solicitado add-ons.
                    </p>
                </Card>
            </template>
        </div>
    </CentralLayout>
</template>
