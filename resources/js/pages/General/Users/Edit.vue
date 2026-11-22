<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { update } from '@/actions/Modules/General/Http/Controllers/UserController';
import Card from '@/components/Card.vue';
import FormActions from '@/components/FormActions.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useTranslations } from '@/composables/useTranslations';
import GeneralLayout from '@/layouts/GeneralLayout.vue';
import tenant from '@/routes/tenant';

const props = defineProps<{
    user: {
        id: string;
        name: string;
        email: string;
    };
    roles: { id: string; name: string }[];
    assigned_role_ids: string[];
}>();

const { t } = useTranslations();
</script>

<template>
    <Head :title="`Editar ${props.user.name}`" />

    <GeneralLayout :title="`Editar ${props.user.name}`">
        <div class="space-y-5">
            <Link
                :href="tenant.users.index().url"
                class="inline-flex items-center gap-2 text-sm font-medium text-ink-500 hover:text-ink-900 dark:text-ink-400 dark:hover:text-white"
            >
                {{ t('Volver a usuarios') }}
            </Link>

            <PageHeader eyebrow="Control de acceso" :title="props.user.name">
                <p class="mt-1 text-sm text-ink-500 dark:text-ink-400">
                    {{ props.user.email }}
                </p>
            </PageHeader>

            <Form
                autocomplete="off"
                :action="update(props.user.id).url"
                method="patch"
                #default="{ errors, processing, isDirty }"
                class="space-y-6"
            >
                <Card title="Roles asignados">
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
                                :checked="
                                    props.assigned_role_ids.includes(role.id)
                                "
                                class="form-check"
                            />
                            {{ role.name }}
                        </label>
                    </div>
                    <p v-if="errors.roles" class="mt-3 text-sm text-red-600">
                        {{ errors.roles }}
                    </p>
                </Card>

                <FormActions
                    :processing="processing"
                    :is-dirty="isDirty"
                    submit-label="Guardar cambios"
                    processing-label="Guardando…"
                    :cancel-href="tenant.users.index().url"
                    hint="Los permisos cambian al guardar; el último owner no puede perder su rol."
                />
            </Form>
        </div>
    </GeneralLayout>
</template>
