<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    workspace: Object,
    boards: Array,
    members: Array,
});

const form = useForm({
    name: '',
    description: '',
    color: '#0ea5e9',
    icon: '🗂',
    default_view_type: 'table',
});

const submit = () => {
    form.post(route('workspaces.boards.store', props.workspace.slug), {
        preserveScroll: true,
        onSuccess: () => form.reset('name', 'description'),
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="workspace.name" />

        <div class="space-y-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-slate-500">Workspace</p>
                    <h1 class="text-3xl font-semibold text-slate-900">{{ workspace.name }}</h1>
                    <p class="text-sm text-slate-500 max-w-2xl">{{ workspace.description }}</p>
                </div>
                <Link
                    :href="route('workspaces.members.index', workspace.slug)"
                    class="inline-flex items-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-white"
                >
                    Manage members
                </Link>
            </div>

            <section class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Create board</h2>
                        <p class="text-sm text-slate-500">Boards inherit workspace permissions.</p>
                    </div>
                </div>
                <form @submit.prevent="submit" class="grid gap-4 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs uppercase text-slate-500 mb-1">Name</label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                        />
                    </div>
                    <div>
                        <label class="block text-xs uppercase text-slate-500 mb-1">Icon</label>
                        <input
                            v-model="form.icon"
                            type="text"
                            maxlength="4"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                        />
                    </div>
                    <div>
                        <label class="block text-xs uppercase text-slate-500 mb-1">View</label>
                        <select
                            v-model="form.default_view_type"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                        >
                            <option value="table">Table</option>
                            <option value="kanban">Kanban</option>
                            <option value="list">List</option>
                            <option value="calendar">Calendar</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs uppercase text-slate-500 mb-1">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                        />
                    </div>
                    <div class="flex items-end">
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-slate-900 py-2 text-sm font-semibold text-white"
                        >
                            Create board
                        </button>
                    </div>
                </form>
            </section>

            <div class="grid gap-5 lg:grid-cols-3">
                <Link
                    v-for="board in boards"
                    :key="board.id"
                    :href="route('boards.show', board.slug)"
                    class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm hover:border-slate-200"
                >
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs uppercase text-slate-500">Board</p>
                            <h3 class="text-xl font-semibold text-slate-900">{{ board.name }}</h3>
                            <p class="text-sm text-slate-500">{{ board.description }}</p>
                        </div>
                        <span class="text-3xl">{{ board.icon ?? '🗂' }}</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
                        <span>{{ board.items_count }} items</span>
                        <span>Default: {{ board.default_view_type }}</span>
                    </div>
                </Link>
                <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm">
                    <p class="text-xs uppercase text-slate-500 mb-2">Members ({{ members.length }})</p>
                    <div class="space-y-2 max-h-72 overflow-y-auto">
                        <div
                            v-for="member in members"
                            :key="member.id"
                            class="flex items-center justify-between rounded-2xl border border-slate-100 px-3 py-2"
                        >
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ member.name }}</p>
                                <p class="text-xs text-slate-500">{{ member.email }}</p>
                            </div>
                            <span class="text-xs uppercase text-slate-500">{{ member.role }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

