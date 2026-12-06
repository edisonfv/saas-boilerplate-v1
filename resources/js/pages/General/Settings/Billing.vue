<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import {
    cancel,
    store,
    withdraw,
} from '@/actions/Modules/General/Http/Controllers/Settings/BillingController';
import Badge from '@/components/Badge.vue';
import Card from '@/components/Card.vue';
import { useTranslations } from '@/composables/useTranslations';
import GeneralLayout from '@/layouts/GeneralLayout.vue';
import { formatDate } from '@/lib/format';
import { subscriptionStatusTone } from '@/lib/status';
import { ui } from '@/lib/ui';

interface Subscription {
    plan_name: string;
    billing_period_label: string;
    price: string | null;
    currency: string | null;
    status: string;
    status_label: string;
    current_period_end: string | null;
}

interface ActiveAddon {
    id: string;
    name: string;
    unit_price: string | null;
    currency: string | null;
    ends_at: string | null;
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
    status: string;
    status_label: string;
    note: string | null;
    created_at: string;
}

defineProps<{
    subscription: Subscription | null;
    addons: ActiveAddon[];
    availableAddons: AddonOption[];
    purchases: Purchase[];
    can: { manage: boolean };
}>();

const { t } = useTranslations();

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
    <Head :title="t('Suscripción')" />

    <GeneralLayout title="Suscripción">
        <div class="max-w-4xl space-y-5">
            <Card title="Plan actual">
                <dl
                    v-if="subscription"
                    class="grid gap-4 text-sm sm:grid-cols-4"
                >
                    <div>
                        <dt class="text-ink-500 dark:text-ink-400">
                            {{ t('Plan') }}
                        </dt>
                        <dd class="font-semibold">
                            {{ subscription.plan_name }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-ink-500 dark:text-ink-400">
                            {{ t('Precio') }}
                        </dt>
                        <dd class="font-semibold">
                            {{ subscription.price }}
                            {{ subscription.currency }} /
                            {{ t(subscription.billing_period_label) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-ink-500 dark:text-ink-400">
                            {{ t('Estado') }}
                        </dt>
                        <dd>
                            <Badge
                                :tone="
                                    subscriptionStatusTone(subscription.status)
                                "
                            >
                                {{ t(subscription.status_label) }}
                            </Badge>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-ink-500 dark:text-ink-400">
                            {{ t('Próxima renovación') }}
                        </dt>
                        <dd class="font-semibold">
                            {{ formatDate(subscription.current_period_end) }}
                        </dd>
                    </div>
                </dl>
                <p v-else class="text-sm text-ink-400">
                    {{ t('Tu espacio no tiene una suscripción activa.') }}
                </p>
            </Card>

            <Card v-if="subscription" title="Add-ons contratados">
                <ul
                    v-if="addons.length > 0"
                    class="divide-y divide-ink-100 dark:divide-ink-800"
                >
                    <li
                        v-for="addon in addons"
                        :key="addon.id"
                        class="flex flex-col gap-2 py-3 text-sm sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div>
                            <p class="font-semibold">{{ addon.name }}</p>
                            <p class="text-ink-500 dark:text-ink-400">
                                {{ addon.unit_price }} {{ addon.currency }}
                                <template v-if="addon.ends_at">
                                    ·
                                    {{
                                        t('Cancelado, activo hasta :date', {
                                            date: formatDate(addon.ends_at),
                                        })
                                    }}
                                </template>
                            </p>
                        </div>
                        <Form
                            v-if="can.manage && !addon.ends_at"
                            v-bind="cancel.form(addon.id)"
                            #default="{ processing }"
                        >
                            <button
                                type="submit"
                                :disabled="processing"
                                :class="[ui.buttonDanger, 'h-9']"
                            >
                                {{ t('Cancelar al fin del periodo') }}
                            </button>
                        </Form>
                    </li>
                </ul>
                <p v-else class="text-sm text-ink-400">
                    {{ t('No tienes add-ons contratados.') }}
                </p>
            </Card>

            <Card
                v-if="subscription && can.manage && availableAddons.length > 0"
                title="Agregar un add-on"
            >
                <Form
                    v-bind="store.form()"
                    #default="{ errors, processing }"
                    class="space-y-3"
                >
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <label for="module_id" class="sr-only">
                            {{ t('Add-on') }}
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
                            :class="ui.buttonPrimary"
                        >
                            {{ t('Solicitar') }}
                        </button>
                    </div>
                    <p v-if="errors.module_id" :class="ui.error">
                        {{ errors.module_id }}
                    </p>
                    <p :class="ui.help">
                        {{
                            t(
                                'El add-on se activa cuando confirmemos el pago. Se cobra con el mismo ciclo de tu plan.',
                            )
                        }}
                    </p>
                </Form>
            </Card>

            <Card v-if="purchases.length > 0" title="Solicitudes de add-ons">
                <ul class="divide-y divide-ink-100 dark:divide-ink-800">
                    <li
                        v-for="purchase in purchases"
                        :key="purchase.id"
                        class="flex flex-col gap-2 py-3 text-sm sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold">
                                    {{ purchase.module_name }}
                                </span>
                                <Badge :tone="purchaseTone(purchase.status)">
                                    {{ t(purchase.status_label) }}
                                </Badge>
                            </div>
                            <p class="text-ink-500 dark:text-ink-400">
                                {{ purchase.unit_price }}
                                {{ purchase.currency }} ·
                                {{ formatDate(purchase.created_at) }}
                            </p>
                            <p
                                v-if="purchase.note"
                                class="text-ink-500 italic dark:text-ink-400"
                            >
                                {{ purchase.note }}
                            </p>
                        </div>
                        <Form
                            v-if="can.manage && purchase.status === 'Pending'"
                            v-bind="withdraw.form(purchase.id)"
                            #default="{ processing }"
                        >
                            <button
                                type="submit"
                                :disabled="processing"
                                :class="[ui.buttonSecondary, 'h-9']"
                            >
                                {{ t('Retirar solicitud') }}
                            </button>
                        </Form>
                    </li>
                </ul>
            </Card>
        </div>
    </GeneralLayout>
</template>
