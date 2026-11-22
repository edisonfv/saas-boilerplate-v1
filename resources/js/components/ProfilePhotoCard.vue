<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Card from '@/components/Card.vue';
import Icon from '@/components/Icon.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import { useTranslations } from '@/composables/useTranslations';
import { ui } from '@/lib/ui';

/**
 * Upload / replace / remove the signed-in user's profile photo. Shared by
 * the central staff profile and the tenant user's profile; the caller
 * passes its own photo routes. The photo is sent as soon as it's picked.
 */
const props = defineProps<{
    name: string;
    src?: string | null;
    updateUrl: string;
    destroyUrl: string;
}>();

const { t } = useTranslations();

const fileInput = ref<HTMLInputElement | null>(null);
const form = useForm<{ photo: File | null }>({ photo: null });
const isRemoving = ref(false);

function upload(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (!file) {
        return;
    }

    form.photo = file;
    form.post(props.updateUrl, {
        preserveScroll: true,
        onFinish: () => {
            form.reset();

            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
}

function remove(): void {
    router.delete(props.destroyUrl, {
        preserveScroll: true,
        onStart: () => (isRemoving.value = true),
        onFinish: () => (isRemoving.value = false),
    });
}
</script>

<template>
    <Card title="Foto de perfil">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <UserAvatar
                :name="name"
                :src="src"
                class="size-20 rounded-2xl bg-primary-600 text-xl shadow-md ring-4 ring-white dark:ring-ink-900"
            />
            <div class="min-w-0 space-y-2">
                <div class="flex flex-wrap gap-2">
                    <label
                        :class="[
                            ui.buttonSecondary,
                            'cursor-pointer',
                            form.processing && 'pointer-events-none opacity-50',
                        ]"
                    >
                        <Icon name="camera" class="size-4.5" />
                        {{
                            form.processing
                                ? t('Subiendo…')
                                : src
                                  ? t('Cambiar foto')
                                  : t('Subir foto')
                        }}
                        <input
                            ref="fileInput"
                            type="file"
                            name="photo"
                            accept="image/jpeg,image/png,image/webp"
                            class="sr-only"
                            @change="upload"
                        />
                    </label>
                    <button
                        v-if="src"
                        type="button"
                        :disabled="isRemoving"
                        :class="ui.buttonDanger"
                        @click="remove"
                    >
                        {{ t('Quitar') }}
                    </button>
                </div>
                <p class="form-hint mt-0">
                    {{ t('JPG, PNG o WebP de hasta 2 MB, mínimo 64×64 px.') }}
                </p>
                <p v-if="form.errors.photo" class="form-error mt-0">
                    {{ form.errors.photo }}
                </p>
            </div>
        </div>
    </Card>
</template>
