<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    update,
    updatePassword,
} from '@/actions/Modules/General/Http/Controllers/Settings/ProfileController';
import {
    destroy as destroyPhoto,
    update as updatePhoto,
} from '@/actions/Modules/General/Http/Controllers/Settings/ProfilePhotoController';
import Badge from '@/components/Badge.vue';
import Card from '@/components/Card.vue';
import ProfilePhotoCard from '@/components/ProfilePhotoCard.vue';
import { useTranslations } from '@/composables/useTranslations';
import GeneralLayout from '@/layouts/GeneralLayout.vue';
import tenant from '@/routes/tenant';

defineProps<{
    profile: {
        name: string;
        email: string;
        roles: string[];
        two_factor_enabled: boolean;
        photo: string | null;
    };
}>();

const primaryButton =
    'inline-flex h-10 items-center justify-center rounded-lg bg-primary-600 px-4 text-sm font-medium text-white transition hover:bg-primary-700 disabled:opacity-50';

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Mi perfil')" />

    <GeneralLayout title="Mi perfil">
        <div class="max-w-3xl space-y-6">
            <ProfilePhotoCard
                :name="profile.name"
                :src="profile.photo"
                :update-url="updatePhoto().url"
                :destroy-url="destroyPhoto().url"
            />

            <Card title="Datos personales">
                <Form
                    v-bind="update.form()"
                    class="space-y-4"
                    #default="{ errors, processing }"
                >
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="form-label">{{
                                t('Nombre')
                            }}</label>
                            <input
                                id="name"
                                name="name"
                                :value="profile.name"
                                required
                                autocomplete="name"
                                class="form-control w-full"
                            />
                            <p v-if="errors.name" class="form-error">
                                {{ errors.name }}
                            </p>
                        </div>
                        <div>
                            <label for="email" class="form-label">{{
                                t('Email')
                            }}</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                :value="profile.email"
                                required
                                autocomplete="username"
                                class="form-control w-full"
                            />
                            <p v-if="errors.email" class="form-error">
                                {{ errors.email }}
                            </p>
                        </div>
                    </div>
                    <p class="text-xs text-ink-500 dark:text-ink-400">
                        {{
                            t(
                                'Si cambias el email te enviaremos un enlace para verificarlo antes de seguir.',
                            )
                        }}
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-ink-500 dark:text-ink-400">{{
                            t('Roles:')
                        }}</span>
                        <Badge
                            v-for="role in profile.roles"
                            :key="role"
                            tone="blue"
                            >{{ role }}</Badge
                        >
                        <span
                            v-if="profile.roles.length === 0"
                            class="text-sm text-ink-400"
                            >{{ t('Sin rol') }}</span
                        >
                    </div>
                    <button
                        type="submit"
                        :disabled="processing"
                        :class="primaryButton"
                    >
                        {{ t('Guardar') }}
                    </button>
                </Form>
            </Card>

            <Card title="Contraseña">
                <Form
                    v-bind="updatePassword.form()"
                    reset-on-success
                    :reset-on-error="['password', 'password_confirmation']"
                    class="space-y-4"
                    #default="{ errors, processing }"
                >
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="current_password" class="form-label">
                                {{ t('Contraseña actual') }}
                            </label>
                            <input
                                id="current_password"
                                type="password"
                                name="current_password"
                                required
                                autocomplete="current-password"
                                class="form-control w-full"
                            />
                            <p
                                v-if="errors.current_password"
                                class="form-error"
                            >
                                {{ errors.current_password }}
                            </p>
                        </div>
                        <div>
                            <label for="password" class="form-label">
                                {{ t('Nueva contraseña') }}
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="form-control w-full"
                            />
                            <p v-if="errors.password" class="form-error">
                                {{ errors.password }}
                            </p>
                        </div>
                        <div>
                            <label
                                for="password_confirmation"
                                class="form-label"
                            >
                                {{ t('Confirmar') }}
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
                    </div>
                    <button
                        type="submit"
                        :disabled="processing"
                        :class="primaryButton"
                    >
                        {{ t('Cambiar contraseña') }}
                    </button>
                </Form>
            </Card>

            <Card title="Seguridad">
                <div
                    class="flex flex-wrap items-center justify-between gap-4 text-sm text-ink-600 dark:text-ink-300"
                >
                    <p>
                        {{ t('Verificación en dos pasos:') }}
                        <Badge
                            :tone="
                                profile.two_factor_enabled ? 'green' : 'gray'
                            "
                        >
                            {{
                                t(
                                    profile.two_factor_enabled
                                        ? 'Activa'
                                        : 'Inactiva',
                                )
                            }}
                        </Badge>
                    </p>
                    <Link
                        :href="tenant.security.edit().url"
                        class="font-medium text-primary-700 hover:text-primary-800 dark:text-primary-300"
                    >
                        {{ t('Administrar') }}
                    </Link>
                </div>
            </Card>
        </div>
    </GeneralLayout>
</template>
