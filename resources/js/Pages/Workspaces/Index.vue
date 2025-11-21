<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    workspaces: Array,
});

const form = useForm({
    name: '',
    description: '',
    color: '#2563eb',
    timezone: 'UTC',
});

const submit = () => {
    form.post(route('workspaces.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset('name', 'description'),
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Workspaces" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Multi-team overview</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Workspaces</h1>
                </div>
            </div>

            <div class="grid gap-5 lg:grid-cols-3">
                <div
                    class="rounded-3xl border border-dashed border-slate-300 bg-white p-6 shadow-sm"
                >
                    <p class="text-sm font-semibold text-slate-900">Create workspace</p>
                    <p class="text-xs text-slate-500 mb-4">Spin up a new hub for any team.</p>
                    <form @submit.prevent="submit" class="space-y-3">
                        <div>
                            <label class="block text-xs uppercase text-slate-500 mb-1">Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label class="block text-xs uppercase text-slate-500 mb-1">Description</label>
                            <textarea
                                v-model="form.description"
                                rows="2"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                            />
                        </div>
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="block text-xs uppercase text-slate-500 mb-1">Color</label>
                                <input
                                    v-model="form.color"
                                    type="color"
                                    class="h-10 w-full rounded-xl border border-slate-200"
                                />
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs uppercase text-slate-500 mb-1">Timezone</label>
                                <input
                                    v-model="form.timezone"
                                    type="text"
                                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                                />
                            </div>
                        </div>
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-slate-900 py-2 text-sm font-semibold text-white"
                        >
                            Create workspace
                        </button>
                    </form>
                </div>

                <div
                    v-for="workspace in workspaces"
                    :key="workspace.id"
                    class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm"
                >
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs uppercase text-slate-500">Workspace</p>
                            <h2 class="text-xl font-semibold text-slate-900">{{ workspace.name }}</h2>
                            <p class="text-sm text-slate-500">{{ workspace.description }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl text-lg" :style="{ backgroundColor: workspace.color ?? '#e0f2fe' }">
                            🗂
                        </span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
                        <span>{{ workspace.boards_count ?? 0 }} boards</span>
                        <Link
                            :href="route('workspaces.show', workspace.slug)"
                            class="text-sm font-semibold text-slate-700 hover:text-slate-900"
                        >
                            Open →
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

