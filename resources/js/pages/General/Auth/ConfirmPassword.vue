<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { store } from '@/actions/Modules/General/Http/Controllers/Auth/ConfirmablePasswordController';
import AuthShell from '@/components/AuthShell.vue';
import { useTranslations } from '@/composables/useTranslations';
import { brand } from '@/lib/brand';

const page = usePage();
const context = computed(
    () =>
        (page.props.tenant as { name: string } | null)?.name ??
        brand.workspaceName,
);

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Confirmar contraseña')" />

    <AuthShell
        title="Confirma tu contraseña"
        description="Es una sección protegida: ingresa tu contraseña para continuar."
        :context="context"
        variant="tenant"
    >
        <Form
            v-bind="store.form()"
            reset-on-error
            #default="{ errors, processing }"
            class="space-y-4"
        >
            <div>
                <label for="password" class="form-label">{{
                    t('Contraseña')
                }}</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autofocus
                    autocomplete="current-password"
                    class="form-control w-full"
                />
                <p v-if="errors.password" class="form-error">
                    {{ errors.password }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="processing"
                class="w-full rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-primary-700 disabled:opacity-50"
            >
                {{ t(processing ? 'Confirmando…' : 'Confirmar') }}
            </button>
        </Form>
    </AuthShell>
</template>
