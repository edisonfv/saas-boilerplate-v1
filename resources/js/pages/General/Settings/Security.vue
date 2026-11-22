<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import {
    confirm,
    disable,
    enable,
    regenerateRecoveryCodes,
} from '@/actions/Modules/General/Http/Controllers/Settings/SecurityController';
import Badge from '@/components/Badge.vue';
import Card from '@/components/Card.vue';
import { useTranslations } from '@/composables/useTranslations';
import GeneralLayout from '@/layouts/GeneralLayout.vue';

defineProps<{
    twoFactor: {
        enabled: boolean;
        pending: boolean;
        qrCodeSvg: string | null;
        setupKey: string | null;
        recoveryCodes: string[];
    };
}>();

const primaryButton =
    'inline-flex h-10 items-center justify-center rounded-lg bg-primary-600 px-4 text-sm font-medium text-white transition hover:bg-primary-700 disabled:opacity-50';
const secondaryButton =
    'inline-flex h-10 items-center justify-center rounded-lg border border-ink-300 px-4 text-sm font-medium text-ink-700 transition hover:bg-ink-50 disabled:opacity-50 dark:border-ink-700 dark:text-ink-200 dark:hover:bg-ink-800';

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Seguridad')" />

    <GeneralLayout title="Seguridad">
        <div class="max-w-3xl space-y-6">
            <Card title="Verificación en dos pasos">
                <div class="space-y-5 text-sm text-ink-600 dark:text-ink-300">
                    <div class="flex items-center justify-between gap-4">
                        <p>
                            {{
                                t(
                                    'Además de tu contraseña, pediremos un código de tu app de autenticación (Google Authenticator, Authy, 1Password…) al iniciar sesión.',
                                )
                            }}
                        </p>
                        <Badge :tone="twoFactor.enabled ? 'green' : 'gray'">
                            {{ t(twoFactor.enabled ? 'Activa' : 'Inactiva') }}
                        </Badge>
                    </div>

                    <!-- Not started -->
                    <Form
                        v-if="!twoFactor.enabled && !twoFactor.pending"
                        v-bind="enable.form()"
                        #default="{ processing }"
                    >
                        <button
                            type="submit"
                            :disabled="processing"
                            :class="primaryButton"
                        >
                            {{ t('Activar verificación en dos pasos') }}
                        </button>
                    </Form>

                    <!-- Secret generated, waiting for the first code -->
                    <div v-if="twoFactor.pending" class="space-y-4">
                        <p>
                            {{
                                t(
                                    'Escanea este código QR con tu app de autenticación y escribe el código que muestra para terminar.',
                                )
                            }}
                        </p>
                        <div
                            class="inline-block rounded-lg bg-white p-3"
                            v-html="twoFactor.qrCodeSvg"
                        />
                        <p>
                            {{
                                t('¿No puedes escanearlo? Ingresa esta clave:')
                            }}
                            <code
                                class="rounded bg-ink-100 px-1.5 py-0.5 font-mono text-ink-900 dark:bg-ink-800 dark:text-white"
                                >{{ twoFactor.setupKey }}</code
                            >
                        </p>

                        <Form
                            v-bind="confirm.form()"
                            reset-on-error
                            class="flex flex-wrap items-start gap-3"
                            #default="{ errors, processing }"
                        >
                            <div>
                                <label for="code" class="sr-only">{{
                                    t('Código')
                                }}</label>
                                <input
                                    id="code"
                                    name="code"
                                    inputmode="numeric"
                                    autocomplete="one-time-code"
                                    placeholder="123456"
                                    required
                                    class="form-control h-10 w-40 tracking-widest"
                                />
                                <p v-if="errors.code" class="form-error">
                                    {{ errors.code }}
                                </p>
                            </div>
                            <button
                                type="submit"
                                :disabled="processing"
                                :class="primaryButton"
                            >
                                {{ t('Confirmar') }}
                            </button>
                        </Form>

                        <Form v-bind="disable.form()" #default="{ processing }">
                            <button
                                type="submit"
                                :disabled="processing"
                                class="text-sm font-medium text-ink-500 underline-offset-2 hover:underline"
                            >
                                {{ t('Cancelar') }}
                            </button>
                        </Form>
                    </div>

                    <!-- Active -->
                    <div v-if="twoFactor.enabled" class="space-y-4">
                        <div>
                            <p class="font-medium text-ink-900 dark:text-white">
                                {{ t('Códigos de recuperación') }}
                            </p>
                            <p class="mt-1">
                                {{
                                    t(
                                        'Guárdalos en un lugar seguro: cada uno sirve una sola vez para entrar si pierdes tu teléfono.',
                                    )
                                }}
                            </p>
                            <ul
                                class="mt-3 grid grid-cols-2 gap-2 rounded-lg bg-ink-50 p-4 font-mono text-ink-900 dark:bg-ink-800 dark:text-white"
                            >
                                <li
                                    v-for="code in twoFactor.recoveryCodes"
                                    :key="code"
                                >
                                    {{ code }}
                                </li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <Form
                                v-bind="regenerateRecoveryCodes.form()"
                                #default="{ processing }"
                            >
                                <button
                                    type="submit"
                                    :disabled="processing"
                                    :class="secondaryButton"
                                >
                                    {{ t('Generar códigos nuevos') }}
                                </button>
                            </Form>
                            <Form
                                v-bind="disable.form()"
                                #default="{ processing }"
                            >
                                <button
                                    type="submit"
                                    :disabled="processing"
                                    :class="secondaryButton"
                                >
                                    {{ t('Desactivar') }}
                                </button>
                            </Form>
                        </div>
                    </div>
                </div>
            </Card>
        </div>
    </GeneralLayout>
</template>
