<script setup>
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CircleCheck, TriangleAlert, X } from 'lucide-vue-next';

const show = ref(true);
const page = usePage();

watch(
    () => page.props.flash,
    () => {
        show.value = true;
    },
    { deep: true },
);
</script>

<template>
    <div
        class="w-full rounded-md bg-green-500 text-white"
        v-if="$page.props.flash.success && show"
    >
        <div
            class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4"
        >
            <div class="flex">
                <CircleCheck class="h-6 w-6" />

                <p class="mx-3">{{ $page.props.flash.success }}</p>
            </div>

            <button
                @click="show = false"
                class="transform rounded-md p-1 transition-colors duration-200 hover:bg-gray-600 hover:bg-opacity-25 focus:outline-none"
            >
                <X class="h-5 w-5" />
            </button>
        </div>
    </div>
    <div
        class="w-full rounded-md bg-red-500 text-white"
        v-if="$page.props.flash.error && show"
    >
        <div
            class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4"
        >
            <div class="flex">
                <TriangleAlert class="h-6 w-6" />

                <p class="mx-3">{{ $page.props.flash.error }}</p>
            </div>

            <button
                @click="show = false"
                class="transform rounded-md p-1 transition-colors duration-200 hover:bg-gray-600 hover:bg-opacity-25 focus:outline-none"
            >
                <X class="h-5 w-5" />
            </button>
        </div>
    </div>
</template>
