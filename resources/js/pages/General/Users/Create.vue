<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { store } from '@/actions/Modules/General/Http/Controllers/UserController';
import Card from '@/components/Card.vue';
import FormActions from '@/components/FormActions.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useTranslations } from '@/composables/useTranslations';
import GeneralLayout from '@/layouts/GeneralLayout.vue';
import tenant from '@/routes/tenant';

const props = defineProps<{
    roles: { id: string; name: string }[];
    seats: { used: number; limit: number | null };
}>();

const isFull = computed(
    () => props.seats.limit !== null && props.seats.used >= props.seats.limit,
);

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Invitar usuario')" />

    <GeneralLayout title="Invitar usuario">
        <div class="max-w-3xl space-y-5">
            <Link
                :href="tenant.users.index().url"
                class="inline-flex items-center gap-2 text-sm font-medium text-ink-500 hover:text-ink-900 dark:text-ink-400 dark:hover:text-white"
            >
                {{ t('Volver a usuarios') }}
            </Link>

            <PageHeader eyebrow="Control de acceso" title="Invitar usuario">
                <p class="mt-1 text-sm text-ink-600 dark:text-ink-400">
                    {{ t('Recibirá un correo para crear su contraseña.') }}
                    <template v-if="seats.limit !== null">
                        {{
                            t('Usuarios: :used de :limit.', {
                                used: seats.used,
                                limit: seats.limit,
                            })
                        }}
                    </template>
                </p>
            </PageHeader>

            <p
                v-if="isFull"
                class="rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:bg-amber-500/10 dark:text-amber-200"
            >
                {{
                    t(
                        'Tu plan ya no admite más usuarios. Elimina uno o mejora tu plan para invitar a alguien más.',
                    )
                }}
            </p>

            <Form
                v-bind="store.form()"
                autocomplete="off"
                #default="{ errors, processing, isDirty }"
                class="space-y-6"
            >
                <Card title="Datos">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="form-label">{{
                                t('Nombre')
                            }}</label>
                            <input
                                id="name"
                                name="name"
                                required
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
                                required
                                class="form-control w-full"
                            />
                            <p v-if="errors.email" class="form-error">
                                {{ errors.email }}
                            </p>
                        </div>
                    </div>
                </Card>

                <Card title="Roles">
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                        <label
                            v-for="role in roles"
                            :key="role.id"
                            class="flex items-center gap-2 text-sm text-ink-700 dark:text-ink-300"
                        >
                            <input
                                type="checkbox"
                                name="roles[]"
                                :value="role.id"
                                class="form-check"
                            />
                            {{ role.name }}
                        </label>
                    </div>
                    <p v-if="errors.roles" class="form-error">
                        {{ errors.roles }}
                    </p>
                </Card>

                <FormActions
                    :processing="processing"
                    :is-dirty="isDirty && !isFull"
                    submit-label="Enviar invitación"
                    processing-label="Enviando…"
                    :cancel-href="tenant.users.index().url"
                    hint="El usuario entra con los roles marcados en cuanto crea su contraseña desde el correo."
                />
            </Form>
        </div>
    </GeneralLayout>
</template>
