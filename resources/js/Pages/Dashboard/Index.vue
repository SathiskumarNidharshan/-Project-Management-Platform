<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import relativeTime from 'dayjs/plugin/relativeTime';
import { computed } from 'vue';

dayjs.extend(relativeTime);

const props = defineProps({
    workspace: Object,
    recentBoards: Array,
    myItems: Array,
    activity: Array,
    stats: Object,
});

const statCards = computed(() => [
    { label: 'Boards', value: props.stats?.boardCount ?? 0 },
    { label: 'Active items', value: props.stats?.activeItems ?? 0 },
    { label: 'Completed this week', value: props.stats?.completedThisWeek ?? 0 },
    { label: 'Overdue', value: props.stats?.overdue ?? 0 },
]);
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Dashboard" />

        <div class="space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Overview · {{ workspace?.name }}</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Welcome back 👋</h1>
                </div>
                <Link
                    v-if="workspace"
                    :href="route('workspaces.show', workspace.slug)"
                    class="inline-flex items-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-white"
                >
                    View workspace
                </Link>
            </div>

            <div class="grid gap-4 md:grid-cols-4">
                <div
                    v-for="card in statCards"
                    :key="card.label"
                    class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm"
                >
                    <p class="text-xs uppercase text-slate-500">{{ card.label }}</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ card.value }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-6">
                    <section class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900">My items</h2>
                                <p class="text-sm text-slate-500">Tasks assigned or created by you</p>
                            </div>
                            <Link
                                v-if="recentBoards?.length"
                                :href="route('boards.show', recentBoards[0].slug)"
                                class="text-sm font-semibold text-slate-600 hover:text-slate-900"
                            >
                                Open next board
                            </Link>
                        </div>
                        <div class="divide-y divide-slate-100">
                            <div
                                v-for="item in myItems"
                                :key="item.id"
                                class="py-3 flex items-center justify-between"
                            >
                                <div>
                                    <p class="font-medium text-slate-900">{{ item.title }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ item.board?.name }} • due {{ item.due_date ? dayjs(item.due_date).format('MMM D') : '—' }}
                                    </p>
                                </div>
                                <span
                                    :class="[
                                        'rounded-full px-3 py-1 text-xs font-semibold',
                                        item.status === 'Done'
                                            ? 'bg-emerald-100 text-emerald-700'
                                            : 'bg-slate-100 text-slate-600',
                                    ]"
                                >
                                    {{ item.status }}
                                </span>
                            </div>
                            <p v-if="!myItems?.length" class="text-sm text-slate-500">No active items yet.</p>
                        </div>
                    </section>

                    <section class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900">Live activity</h2>
                                <p class="text-sm text-slate-500">Latest changes across the workspace</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div
                                v-for="event in activity"
                                :key="event.id"
                                class="flex items-start gap-3"
                            >
                                <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                                    {{ event.user?.name?.substring(0, 1) ?? '?' }}
                                </div>
                                <div>
                                    <p class="text-sm text-slate-900">
                                        <span class="font-semibold">{{ event.user?.name ?? 'System' }}</span>
                                        {{ event.action.replace('.', ' ') }}
                                    </p>
                                    <p class="text-xs text-slate-500">{{ dayjs(event.created_at).fromNow() }}</p>
                                </div>
                            </div>
                            <p v-if="!activity?.length" class="text-sm text-slate-500">No activity captured yet.</p>
                        </div>
                    </section>
                </div>

                <div class="space-y-6">
                    <section class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold text-slate-900">Boards</h2>
                            <Link
                                :href="route('workspaces.show', workspace?.slug)"
                                class="text-sm font-semibold text-slate-600 hover:text-slate-900"
                            >
                                Manage
                            </Link>
                        </div>
                        <div class="space-y-3">
                            <Link
                                v-for="board in recentBoards"
                                :key="board.id"
                                :href="route('boards.show', board)"
                                class="flex items-center justify-between rounded-2xl border border-slate-100 px-3 py-2 hover:border-slate-200"
                            >
                                <div>
                                    <p class="font-medium text-slate-900">{{ board.name }}</p>
                                    <p class="text-xs text-slate-500">{{ board.items_count }} items</p>
                                </div>
                                <span class="text-xl">{{ board.icon ?? '🗂' }}</span>
                            </Link>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

