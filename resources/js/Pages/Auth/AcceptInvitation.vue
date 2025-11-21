<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    invitation: Object,
});

const form = useForm({
    token: props.invitation.token,
});

const accept = () => {
    form.post(route('invitations.accept', props.invitation.token));
};
</script>

<template>
    <GuestLayout>
        <Head title="Accept Invitation" />

        <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-lg">
            <p class="text-sm text-slate-500">Workspace invite</p>
            <h1 class="text-3xl font-semibold text-slate-900 mt-2">Join {{ invitation.workspace.name }}</h1>
            <p class="text-sm text-slate-500 mt-2">
                {{ invitation.email }} has been invited. Please log in with this email to proceed.
            </p>

            <div class="mt-6 space-y-3">
                <Link
                    v-if="$page.props.auth.user"
                    as="button"
                    method="post"
                    :href="route('invitations.accept', invitation.token)"
                    class="w-full rounded-xl bg-slate-900 py-2 text-sm font-semibold text-white text-center"
                >
                    Accept invitation
                </Link>
                <div v-else class="space-y-2">
                    <p class="text-sm text-slate-500">
                        To accept the invitation you need to log in as <strong>{{ invitation.email }}</strong>.
                    </p>
                    <div class="flex gap-2">
                        <Link
                            :href="route('login')"
                            class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-center text-sm font-semibold text-slate-700"
                        >
                            Log in
                        </Link>
                        <Link
                            :href="route('register')"
                            class="flex-1 rounded-xl bg-slate-900 px-3 py-2 text-center text-sm font-semibold text-white"
                        >
                            Register
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

