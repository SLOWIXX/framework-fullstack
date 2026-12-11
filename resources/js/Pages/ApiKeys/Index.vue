<template>
    <AppLayout title="Clés API">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Clés API
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-xl sm:rounded-lg p-6">
                    <div class="mb-6">
                        <Link
                            :href="route('api-keys.create')"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                        >
                            Créer une clé
                        </Link>
                    </div>
                    <div
                        v-for="apiKey in apiKeys"
                        :key="apiKey.uuid"
                        class="mb-4"
                    >
                        <p class="font-bold">{{ apiKey.name }}</p>
                        <p
                            v-if="newKey && newKey.uuid === apiKey.uuid"
                            class="mt-2 p-2 bg-green-100 rounded text-sm break-all"
                        >
                            {{ newKey.key }}
                        </p>
                        <p class="mt-2">
                            <Link
                                :href="route('api-keys.edit', { api_key: apiKey.uuid })"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                            >
                                Modifier
                            </Link>
                            <Link
                                :href="route('api-keys.destroy', { api_key: apiKey.uuid })"
                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                as="button"
                                method="delete"
                                preserve-scroll
                            >
                                Supprimer
                            </Link>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
    import AppLayout from '@/Layouts/AppLayout.vue';

    export default {
        name: 'Index',
        props: {
            apiKeys: Array,
            newKey: Object,
        },
        components: {
            AppLayout,
        },
    }
</script>
