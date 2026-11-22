<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { store } from '@/actions/Modules/General/Http/Controllers/Auth/TwoFactorChallengeController';
import AuthShell from '@/components/AuthShell.vue';
import { useTranslations } from '@/composables/useTranslations';
import { brand } from '@/lib/brand';

const page = usePage();
const context = computed(
    () =>
        (page.props.tenant as { name: string } | null)?.name ??
        brand.workspaceName,
);

/** Recovery codes replace the app code when the phone isn't at hand. */
const usingRecoveryCode = ref(false);

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Verificación en dos pasos')" />

    <AuthShell
        title="Verificación en dos pasos"
        :description="
            usingRecoveryCode
                ? 'Ingresa uno de tus códigos de recuperación.'
                : 'Ingresa el código de 6 dígitos de tu app de autenticación.'
        "
        :context="context"
        variant="tenant"
    >
        <Form
            v-bind="store.form()"
            reset-on-error
            #default="{ errors, processing }"
            class="space-y-4"
        >
            <div v-if="!usingRecoveryCode">
                <label for="code" class="form-label">{{ t('Código') }}</label>
                <input
                    id="code"
                    name="code"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    required
                    autofocus
                    class="form-control w-full tracking-widest"
                />
                <p v-if="errors.code" class="form-error">
                    {{ errors.code }}
                </p>
            </div>

            <div v-else>
                <label for="recovery_code" class="form-label">
                    {{ t('Código de recuperación') }}
                </label>
                <input
                    id="recovery_code"
                    name="recovery_code"
                    autocomplete="one-time-code"
                    required
                    autofocus
                    class="form-control w-full"
                />
                <p v-if="errors.recovery_code" class="form-error">
                    {{ errors.recovery_code }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="processing"
                class="w-full rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-primary-700 disabled:opacity-50"
            >
                {{ t(processing ? 'Verificando…' : 'Continuar') }}
            </button>
        </Form>

        <button
            type="button"
            class="mt-4 w-full text-center text-sm font-medium text-ink-600 hover:text-ink-950 dark:text-ink-400 dark:hover:text-white"
            @click="usingRecoveryCode = !usingRecoveryCode"
        >
            {{
                t(
                    usingRecoveryCode
                        ? 'Usar el código de la app'
                        : 'Usar un código de recuperación',
                )
            }}
        </button>
    </AuthShell>
</template>
