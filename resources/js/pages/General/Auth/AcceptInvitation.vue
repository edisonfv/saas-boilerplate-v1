<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { store } from '@/actions/Modules/General/Http/Controllers/Auth/InvitationController';
import AuthShell from '@/components/AuthShell.vue';
import { useTranslations } from '@/composables/useTranslations';
import { brand } from '@/lib/brand';

defineProps<{
    email: string;
    token: string;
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
    <Head :title="t('Aceptar invitación')" />

    <AuthShell
        title="Crea tu contraseña"
        description="Te invitaron a este espacio de trabajo. Elige una contraseña para entrar."
        :context="context"
        variant="tenant"
    >
        <Form
            v-bind="store.form()"
            :reset-on-success="['password', 'password_confirmation']"
            #default="{ errors, processing }"
            class="space-y-4"
        >
            <input type="hidden" name="token" :value="token" />

            <div>
                <label for="email" class="form-label">{{ t('Email') }}</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    :value="email"
                    readonly
                    required
                    autocomplete="username"
                    class="form-control w-full"
                />
                <p v-if="errors.email" class="form-error">
                    {{ errors.email }}
                </p>
            </div>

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
                    autocomplete="new-password"
                    class="form-control w-full"
                />
                <p v-if="errors.password" class="form-error">
                    {{ errors.password }}
                </p>
            </div>

            <div>
                <label for="password_confirmation" class="form-label">
                    {{ t('Confirmar contraseña') }}
                </label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="form-control w-full"
                />
            </div>

            <button
                type="submit"
                :disabled="processing"
                class="w-full rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-primary-700 disabled:opacity-50"
            >
                {{ t(processing ? 'Guardando…' : 'Crear contraseña y entrar') }}
            </button>
        </Form>
    </AuthShell>
</template>
