<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import {
    destroy,
    update,
} from '@/actions/Modules/Central/Http/Controllers/TenantController';
import Card from '@/components/Card.vue';
import TenantHeader from '@/components/central/TenantHeader.vue';
import type { TenantHeaderData } from '@/components/central/TenantHeader.vue';
import FormActions from '@/components/FormActions.vue';
import Icon from '@/components/Icon.vue';
import CentralLayout from '@/layouts/CentralLayout.vue';
import { ui } from '@/lib/ui';
import central from '@/routes/central';

interface EditableTenant {
    id: string;
    company_name: string | null;
    legal_name: string | null;
    tax_identifier: string | null;
    country_code: string | null;
    timezone: string;
    primary_contact_name: string | null;
    primary_contact_email: string | null;
}

const props = defineProps<{
    header: TenantHeaderData;
    tenant: EditableTenant;
    can: { delete: boolean };
}>();

const fields: {
    name: keyof EditableTenant;
    label: string;
    type?: string;
    required?: boolean;
    maxlength?: number;
}[] = [
    { name: 'company_name', label: 'Empresa', required: true },
    { name: 'legal_name', label: 'Razón social' },
    { name: 'tax_identifier', label: 'Identificación fiscal' },
    { name: 'country_code', label: 'País', required: true, maxlength: 2 },
    { name: 'timezone', label: 'Zona horaria', required: true },
    { name: 'primary_contact_name', label: 'Contacto principal' },
    {
        name: 'primary_contact_email',
        label: 'Email de contacto',
        type: 'email',
    },
];

const confirmation = ref('');
</script>

<template>
    <Head :title="`Editar tenant: ${props.tenant.id}`" />

    <CentralLayout :title="`Editar tenant: ${props.tenant.id}`">
        <div class="space-y-4">
            <TenantHeader :tenant="header" active="summary" />

            <Form
                autocomplete="off"
                v-bind="update.form(tenant.id)"
                #default="{ errors, processing, isDirty }"
                class="space-y-6"
            >
                <Card title="Datos de la empresa">
                    <div
                        class="grid max-w-4xl grid-cols-1 gap-4 md:grid-cols-2"
                    >
                        <div v-for="field in fields" :key="field.name">
                            <label :for="field.name" :class="ui.label">
                                {{ field.label }}
                            </label>
                            <input
                                :id="field.name"
                                :type="field.type ?? 'text'"
                                :name="field.name"
                                :required="field.required"
                                :maxlength="field.maxlength"
                                :value="tenant[field.name] ?? ''"
                                :class="[
                                    ui.input,
                                    field.name === 'country_code'
                                        ? 'uppercase'
                                        : '',
                                ]"
                            />
                            <p v-if="errors[field.name]" :class="ui.error">
                                {{ errors[field.name] }}
                            </p>
                        </div>
                    </div>
                    <p :class="[ui.help, 'mt-4']">
                        El identificador ({{ tenant.id }}) define el subdominio
                        y la base de datos, por eso no se puede cambiar.
                    </p>
                </Card>

                <FormActions
                    :processing="processing"
                    :is-dirty="isDirty"
                    submit-label="Guardar cambios"
                    :cancel-href="central.tenants.show(tenant.id).url"
                />
            </Form>

            <Card v-if="can.delete" title="Eliminar tenant">
                <p class="max-w-2xl text-sm text-ink-600 dark:text-ink-300">
                    Se eliminan el tenant, su dominio, su suscripción y su base
                    de datos con todos sus datos. Esta acción no se puede
                    deshacer. Escribe
                    <strong class="font-mono">{{ tenant.id }}</strong>
                    para confirmar.
                </p>
                <Form
                    v-bind="destroy.form(tenant.id)"
                    #default="{ errors, processing }"
                    class="mt-4 flex max-w-xl flex-col gap-2 sm:flex-row sm:items-start"
                >
                    <div class="flex-1">
                        <label for="confirmation" class="sr-only">
                            Identificador del tenant
                        </label>
                        <input
                            id="confirmation"
                            v-model="confirmation"
                            name="confirmation"
                            autocomplete="off"
                            :placeholder="tenant.id"
                            :class="ui.input"
                        />
                        <p v-if="errors.confirmation" :class="ui.error">
                            {{ errors.confirmation }}
                        </p>
                    </div>
                    <button
                        type="submit"
                        :disabled="processing || confirmation !== tenant.id"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-red-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <Icon name="x-circle" class="size-4.5" />
                        Eliminar definitivamente
                    </button>
                </Form>
            </Card>
        </div>
    </CentralLayout>
</template>
