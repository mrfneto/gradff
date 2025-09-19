<script setup>
import Breadcrumb from '@/Components/Breadcrumb.vue';
import Checkbox from '@/Components/Checkbox.vue';
import FormSection from '@/Components/FormSection.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    menu: { type: Object, default: null },
});

const form = useForm({
    title: props.menu?.title ?? '',
    slug: props.menu?.slug ?? '',
    order: props.menu?.order ?? 0,
    active: props.menu?.active ?? true,
});

const onSubmit = () => {
    if (props.menu) {
        form.put(route('menus.update', props.menu.id));
    } else {
        form.post(route('menus.store'));
    }
};
</script>

<template>
    <Head title="Menus" />

    <AuthenticatedLayout>
        <template #header>
            <Breadcrumb
                :links="[
                    { label: 'Menus', href: 'menus.index' },
                    {
                        label: props.menu ? 'Atualizar' : 'Cadastrar',
                        href: '#',
                    },
                ]"
            />
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white p-4 shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <FormSection
                        class="max-w-xl"
                        @submitted="onSubmit"
                        :loading="form.processing"
                        :success="form.recentlySuccessful"
                        title="Gerenciamento de Menu"
                        :description="`${props.menu ? 'Atualize' : 'Cadastre'} os dados do menu para refletir corretamente no sistema.`"
                        :button-label="menu ? 'Atualizar' : 'Cadastrar'"
                    >
                        <div>
                            <InputLabel for="title" value="Título" />

                            <TextInput
                                id="title"
                                v-model="form.title"
                                type="text"
                                class="mt-1 block w-full"
                            />

                            <InputError
                                :message="form.errors.title"
                                class="mt-2"
                            />
                        </div>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <InputLabel for="order" value="Ordem" />

                                <TextInput
                                    id="order"
                                    v-model="form.order"
                                    type="number"
                                    class="mt-1 block w-full"
                                />

                                <InputError
                                    :message="form.errors.order"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-8 block">
                                <label class="flex items-center sm:float-right">
                                    <Checkbox
                                        name="remember"
                                        v-model:checked="form.active"
                                    />
                                    <span
                                        class="ms-2 text-sm text-gray-600 dark:text-gray-400"
                                        >Exibir menu ao público</span
                                    >
                                </label>
                            </div>
                        </div>
                    </FormSection>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
