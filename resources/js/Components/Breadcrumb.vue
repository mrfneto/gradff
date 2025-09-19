<script setup>
import { Link } from '@inertiajs/vue3';
import { ChevronRight, Home } from 'lucide-vue-next';

defineProps({
    links: {
        type: Array,
        required: true,
        // formato esperado: [{ label: 'Início', href: 'home' }, { label: 'Menus', href: 'menus.index' }]
    },
});
</script>

<template>
    <nav class="flex" aria-label="Breadcrumb">
        <ol
            class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse"
        >
            <li
                v-for="(link, index) in links"
                :key="index"
                class="inline-flex items-center"
            >
                <!-- Se não for o último link = clicável -->
                <template v-if="index < links.length - 1">
                    <Link
                        :href="route(link.href)"
                        class="inline-flex items-center text-base font-medium text-gray-600 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white"
                    >
                        <span>{{ link.label }}</span>
                    </Link>
                    <ChevronRight class="mx-2 h-4 w-4 text-gray-400" />
                </template>

                <!-- Último item = página atual -->
                <template v-else>
                    <span
                        class="inline-flex items-center text-base font-semibold text-gray-800 dark:text-gray-200"
                        aria-current="page"
                    >
                        {{ link.label }}
                    </span>
                </template>
            </li>
        </ol>
    </nav>
</template>
