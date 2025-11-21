<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    workspace: Object,
    members: Array,
    invitations: Array,
});

const inviteForm = useForm({
    email: '',
    role: 'member',
});

const invite = () => {
    inviteForm.post(route('workspaces.members.store', props.workspace.slug), {
        preserveScroll: true,
        onSuccess: () => inviteForm.reset('email'),
    });
};

const roleForm = useForm({
    role: 'member',
});

const removalForm = useForm({});

const updateRole = (member, role) => {
    roleForm.role = role;
    roleForm.patch(route('workspaces.members.update', [props.workspace.slug, member.id]), {
        preserveScroll: true,
    });
};

const removeMember = (member) => {
    if (!confirm(`Remove ${member.name}?`)) return;
    removalForm.delete(route('workspaces.members.destroy', [props.workspace.slug, member.id]), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Members" />

        <div class="space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Workspace members</p>
                    <h1 class="text-3xl font-semibold text-slate-900">{{ workspace.name }}</h1>
                </div>
                <Link
                    :href="route('workspaces.show', workspace.slug)"
                    class="text-sm font-semibold text-slate-600"
                >
                    ← Back
                </Link>
            </div>

            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Invite member</h2>
                <form @submit.prevent="invite" class="mt-4 grid gap-4 md:grid-cols-3">
                    <input
                        v-model="inviteForm.email"
                        type="email"
                        placeholder="Email"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                    />
                    <select
                        v-model="inviteForm.role"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none"
                    >
                        <option value="admin">Admin</option>
                        <option value="member">Member</option>
                        <option value="viewer">Viewer</option>
                    </select>
                    <button
                        type="submit"
                        class="rounded-xl bg-slate-900 py-2 text-sm font-semibold text-white"
                    >
                        Send invite
                    </button>
                </form>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Active members</h2>
                <div class="divide-y divide-slate-100">
                    <div
                        v-for="member in members"
                        :key="member.id"
                        class="flex flex-wrap items-center justify-between gap-3 py-3"
                    >
                        <div>
                            <p class="font-medium text-slate-900">{{ member.name }}</p>
                            <p class="text-xs text-slate-500">{{ member.email }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <select
                                :value="member.role"
                                @change="updateRole(member, $event.target.value)"
                                class="rounded-xl border border-slate-200 px-3 py-1.5 text-sm"
                            >
                                <option value="admin">Admin</option>
                                <option value="member">Member</option>
                                <option value="viewer">Viewer</option>
                            </select>
                            <button
                                type="button"
                                class="text-xs font-semibold text-rose-500"
                                @click="removeMember(member)"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-3xl border border-dashed border-slate-200 bg-white/70 p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Invitations</h2>
                <div class="space-y-3">
                    <div
                        v-for="invite in invitations"
                        :key="invite.id"
                        class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-2"
                    >
                        <div>
                            <p class="font-medium text-slate-900">{{ invite.email }}</p>
                            <p class="text-xs text-slate-500">Role: {{ invite.role }}</p>
                        </div>
                        <span class="text-xs uppercase text-slate-500">{{ invite.status }}</span>
                    </div>
                    <p v-if="!invitations.length" class="text-sm text-slate-500">No pending invites.</p>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>

