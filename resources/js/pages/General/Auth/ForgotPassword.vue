<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { store } from '@/actions/Modules/General/Http/Controllers/Auth/PasswordResetLinkController';
import AuthShell from '@/components/AuthShell.vue';
import { useTranslations } from '@/composables/useTranslations';
import { brand } from '@/lib/brand';
import tenant from '@/routes/tenant';

const page = usePage();
const context = computed(
    () =>
        (page.props.tenant as { name: string } | null)?.name ??
        brand.workspaceName,
);

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Recuperar contraseña')" />

    <AuthShell
        title="Recuperar contraseña"
        description="Ingresa tu email y te enviaremos un enlace para restablecer el acceso."
        :context="context"
        variant="tenant"
    >
        <Form
            v-bind="store.form()"
            #default="{ errors, processing, recentlySuccessful }"
            class="space-y-4"
        >
            <div>
                <label for="email" class="form-label">{{ t('Email') }}</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    required
                    autofocus
                    autocomplete="username"
                    class="form-control w-full"
                />
                <p v-if="errors.email" class="form-error">
                    {{ errors.email }}
                </p>
            </div>

            <p
                v-if="recentlySuccessful"
                class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300"
            >
                {{
                    t(
                        'Si el email pertenece a un usuario, recibirás el enlace en unos minutos.',
                    )
                }}
            </p>

            <button
                type="submit"
                :disabled="processing"
                class="w-full rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-primary-700 disabled:opacity-50"
            >
                {{ t(processing ? 'Enviando…' : 'Enviar enlace') }}
            </button>
        </Form>

        <p class="mt-6 text-center text-sm">
            <Link
                :href="tenant.login().url"
                class="font-medium text-ink-700 hover:text-ink-950 dark:text-ink-300 dark:hover:text-white"
            >
                {{ t('Volver a iniciar sesión') }}
            </Link>
        </p>
    </AuthShell>
</template>
