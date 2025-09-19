<script setup>
import PrimaryButton from './PrimaryButton.vue';

defineProps({
    title: { type: String, required: true },
    description: { type: String, required: false },
    buttonLabel: { type: String, required: true },
    loading: Boolean,
    success: Boolean,
});

const emit = defineEmits(['submitted']);

const onSubmit = () => {
    emit('submitted');
};
</script>
<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ title }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ description }}
            </p>
        </header>

        <form @submit.prevent="onSubmit" class="mt-6 space-y-6">
            <div class="py-4">
                <slot />
            </div>
            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="loading">{{
                    buttonLabel
                }}</PrimaryButton>
            </div>
        </form>
    </section>
</template>
