<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import relativeTime from 'dayjs/plugin/relativeTime';
import { computed, ref } from 'vue';
import { PencilSquareIcon, TrashIcon } from '@heroicons/vue/24/outline';

dayjs.extend(relativeTime);

const props = defineProps({
    board: Object,
    views: Array,
    fields: Array,
    folders: Array,
    items: Array,
    filters: Object,
});

const activeView = ref(props.filters?.view ?? props.board.default_view_type ?? 'table');
const statuses = computed(() => props.board.settings?.statuses ?? ['Backlog', 'In Progress', 'Review', 'Done']);
const statusGroups = computed(() => {
    const grouped = {};
    statuses.value.forEach((status) => (grouped[status] = []));
    props.items.forEach((item) => {
        if (!grouped[item.status]) grouped[item.status] = [];
        grouped[item.status].push(item);
    });
    return grouped;
});

const form = useForm({
    title: '',
    description: '',
    status: statuses.value[0],
    priority: 'medium',
    due_date: '',
    assignee_id: '', // <- new field
});

const editingItemId = ref(null); // Track if editing

const assignees = computed(() => props.board.users ?? []);


// Delete function
const deleteItem = (id) => {
    form.delete(route('items.destroy', id), {
        preserveScroll: true,
    });
};

// Create new item
const createItem = () => {
    form.post(route('boards.items.store', props.board.slug), {
        preserveScroll: true,
        onSuccess: () => form.reset('title', 'description', 'status', 'priority', 'due_date'),
    });
};

// Load item into Quick Add form for editing
const editItem = (item) => {
    editingItemId.value = item.id;
    form.title = item.title;
    form.description = item.description || '';
    form.status = item.status;
    form.priority = item.priority;
    form.due_date = item.due_date || '';
    form.assignee_id = item.assignee?.id || ''; // <- add this
};

// Save item (update or create)
const saveItem = () => {
    if (editingItemId.value) {
        form.patch(route('items.update', editingItemId.value), {
            preserveScroll: true,
            onSuccess: () => {
                editingItemId.value = null;
                form.reset('title', 'description', 'status', 'priority', 'due_date', 'assignee_id');
            }
        });
    } else {
        createItem();
    }
};

// Cancel editing
const cancelEdit = () => {
    editingItemId.value = null;
    form.reset('title', 'description', 'status', 'priority', 'due_date');
};
</script>

<template>
    <AuthenticatedLayout>

        <Head :title="board.name" />

        <div class="space-y-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500">
                        <Link :href="route('workspaces.show', board.workspace.slug)" class="hover:text-slate-700">
                        {{ board.workspace.name }}
                        </Link>
                        <span>/</span>
                        <span>{{ board.name }}</span>
                    </div>
                    <h1 class="text-3xl font-semibold text-slate-900 flex items-center gap-3">
                        <span class="text-2xl">{{ board.icon ?? '🗂' }}</span>
                        {{ board.name }}
                    </h1>
                </div>
                <div class="flex items-center gap-2">
                    <button v-for="view in ['table', 'kanban']" :key="view" @click="activeView = view" :class="[
                        'rounded-xl border px-3 py-2 text-sm font-semibold capitalize',
                        activeView === view
                            ? 'border-slate-900 bg-slate-900 text-white'
                            : 'border-slate-200 text-slate-600',
                    ]">
                        {{ view }}
                    </button>
                </div>
            </div>

            <!-- Quick Add / Edit Form -->
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">{{ editingItemId ? 'Edit Item' : 'Quick add' }}</h2>
                <form @submit.prevent="saveItem" class="grid gap-4 md:grid-cols-4">
                    <input v-model="form.title" type="text" placeholder="Task title"
                        class="md:col-span-2 rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none" />

                    <select v-model="form.status"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none">
                        <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                    </select>

                    <select v-model="form.priority"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>

                    <input v-model="form.due_date" type="date"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none" />

                    <select v-model="form.assignee_id"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none">
                        <option value="">Unassigned</option>
                        <option v-for="user in assignees" :key="user.id" :value="user.id">
                            {{ user.name }}
                        </option>
                    </select>


                    <div class="md:col-span-4">
                        <textarea v-model="form.description" rows="2" placeholder="Optional description"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none" />
                    </div>

                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit" class="rounded-xl bg-slate-900 py-2 text-sm font-semibold text-white"
                            style="width: 25%;">
                            {{ editingItemId ? 'Update item' : 'Add item' }}
                        </button>
                        <button v-if="editingItemId" type="button" @click="cancelEdit"
                            class="rounded-xl border border-gray-300 py-2 text-sm font-semibold text-gray-700"
                            style="width: 25%;">
                            Cancel
                        </button>
                    </div>
                </form>
            </section>

            <!-- Table View -->
            <section v-if="activeView === 'table'" class=" rounded-3xl border border-slate-200 bg-white p-0 shadow-sm">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-xs font-semibold uppercase text-slate-500">
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Priority</th>
                            <th class="px-4 py-3">Due</th>
                            <th class="px-4 py-3">Assignee</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <tr v-for="item in items" :key="item.id" class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ item.title }}</p>
                                <p class="text-xs text-slate-500">Created {{ dayjs(item.created_at).fromNow() }}
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                    {{ item.status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 capitalize">{{ item.priority }}</td>
                            <td class="px-4 py-3">
                                {{ item.due_date ? dayjs(item.due_date).format('MMM D') : '—' }}
                            </td>
                            <td class="px-4 py-3">
                                {{ item.assignee?.name ?? 'Unassigned' }}
                            </td>
                            <td class="px-4 py-3 flex items-center gap-2">
                                <button @click="editItem(item)" class="text-blue-600 hover:text-blue-800 p-1 rounded">
                                    <PencilSquareIcon class="w-5 h-5" />
                                </button>
                                <button @click="deleteItem(item.id)" class="text-red-600 hover:text-red-800 p-1 rounded">
                                    <TrashIcon class="w-5 h-5" />
                                </button>
                            </td>

                        </tr>
                    </tbody>
                </table>
                <p v-if="!items.length" class="p-4 text-sm text-slate-500">No items yet.</p>
            </section>

            <!-- Kanban View -->
            <section v-else class="grid gap-4 lg:grid-cols-4">
                <div v-for="status in statuses" :key="status"
                    class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-sm font-semibold text-slate-900">{{ status }}</p>
                        <span class="text-xs text-slate-500">
                            {{ statusGroups[status] ? statusGroups[status].length : 0 }}
                        </span>
                    </div>
                    <div class="space-y-3">
                        <article v-for="item in statusGroups[status]" :key="item.id"
                            class="rounded-2xl border border-slate-100 bg-white/70 p-3 text-sm">
                            <p class="font-semibold text-slate-900">{{ item.title }}</p>
                            <p class="text-xs text-slate-500">
                                {{ item.due_date ? dayjs(item.due_date).format('MMM D') : 'No due date' }}
                            </p>
                        </article>
                        <p v-if="!(statusGroups[status] && statusGroups[status].length)" class="text-xs text-slate-400">
                            No cards.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
