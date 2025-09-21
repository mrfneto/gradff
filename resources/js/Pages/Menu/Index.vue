<script setup>
import Breadcrumb from '@/Components/Breadcrumb.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Edit, Trash } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps({
    menus: Object,
    filters: Object,
});

const search = ref(props.filters.search ?? '');
const confirmationDelete = ref(null);
let debounceTimer = null;

const confirmationDeleteMenu = () => {
    if (!confirmationDelete.value) return;

    router.delete(route('menus.destroy', confirmationDelete.value), {
        preserveScroll: true,
        onFinish: () => closeModal(),
    });
};

const closeModal = () => {
    confirmationDelete.value = null;
};

watch(search, (newValue) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        router.get(
            route('menus.index'),
            { search: newValue },
            { preserveState: true, replace: true },
        );
    }, 500);
});
</script>

<template>
    <Head title="Menus" />

    <AuthenticatedLayout>
        <template #header>
            <Breadcrumb :links="[{ label: 'Menus', href: 'menus.index' }]" />
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <!-- Table Header -->
                    <div
                        class="flex flex-col items-center justify-between space-y-3 p-4 md:flex-row md:space-x-4 md:space-y-0"
                    >
                        <div class="w-full md:w-1/2 lg:w-1/3">
                            <TextInput
                                type="text"
                                placeholder="Pesquisar"
                                class="w-full"
                                v-model="search"
                            />
                        </div>

                        <Link :href="route('menus.create')">
                            <PrimaryButton
                                class="w-full justify-center md:w-auto"
                            >
                                Cadastrar
                            </PrimaryButton>
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <!-- Table List-->
                        <table
                            class="w-full text-left text-sm text-gray-500 dark:text-gray-400"
                        >
                            <thead
                                class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400"
                            >
                                <tr>
                                    <th scope="col" class="px-4 py-3">
                                        Título
                                    </th>
                                    <th scope="col" class="px-4 py-3">Slut</th>
                                    <th scope="col" class="px-4 py-3">Order</th>
                                    <th scope="col" class="px-4 py-3">
                                        Status
                                    </th>

                                    <th scope="col" class="px-4 py-3">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr
                                    class="border-b dark:border-gray-700"
                                    v-for="menu in menus.data"
                                    :key="menu.id"
                                >
                                    <th
                                        scope="row"
                                        class="whitespace-nowrap px-4 py-3 font-medium text-gray-900 dark:text-white"
                                    >
                                        {{ menu.title }}
                                    </th>
                                    <td class="px-4 py-3">{{ menu.slug }}</td>
                                    <td class="px-4 py-3">{{ menu.order }}</td>
                                    <td class="px-4 py-3">
                                        {{
                                            menu.active
                                                ? 'Publicado'
                                                : 'Rascunho'
                                        }}
                                    </td>
                                    <td
                                        class="flex justify-end space-x-2 px-4 py-3"
                                    >
                                        <Link
                                            :href="route('menus.edit', menu.id)"
                                        >
                                            <SecondaryButton
                                                size="sm"
                                                variant="outline"
                                            >
                                                <Edit
                                                    class="size-4 hover:text-green-600"
                                                />
                                            </SecondaryButton>
                                        </Link>
                                        <SecondaryButton
                                            size="sm"
                                            variant="outline"
                                            @click="
                                                confirmationDelete = menu.id
                                            "
                                        >
                                            <Trash
                                                class="size-4 hover:text-red-600"
                                            />
                                        </SecondaryButton>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <nav
                            class="flex flex-col items-start justify-between space-y-3 p-4 md:flex-row md:items-center md:space-y-0"
                            aria-label="Table navigation"
                        >
                            <span
                                class="text-sm font-normal text-gray-500 dark:text-gray-400"
                            >
                                Página
                                <span
                                    class="font-semibold text-gray-900 dark:text-white"
                                    >{{ menus.current_page }} de
                                    {{ menus.last_page }}</span
                                >
                            </span>
                            <ul class="inline-flex items-stretch space-x-2">
                                <Link
                                    v-if="menus.prev_page_url"
                                    :href="menus.prev_page_url"
                                    preserve-scroll
                                >
                                    <SecondaryButton size="sm" variant="outline"
                                        >Anterior</SecondaryButton
                                    >
                                </Link>
                                <Link
                                    v-if="menus.next_page_url"
                                    :href="menus.next_page_url"
                                    preserve-scroll
                                >
                                    <SecondaryButton size="sm" variant="outline"
                                        >Próxima</SecondaryButton
                                    >
                                </Link>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirm Delete -->
        <Modal :show="confirmationDelete !== null" @close="closeModal">
            <div class="p-6">
                <header>
                    <h2
                        class="text-lg font-medium text-gray-900 dark:text-gray-100"
                    >
                        Tem certeza que deseja excluir este menu?
                    </h2>

                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Esta ação não pode ser desfeita. O menu será removido
                        permanentemente.
                    </p>
                </header>

                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeModal"
                        >Cancelar</SecondaryButton
                    >

                    <DangerButton class="ms-3" @click="confirmationDeleteMenu">
                        Excluir
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
