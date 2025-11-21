<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import {
    Bars3Icon,
    BellIcon,
    ChevronDownIcon,
    Squares2X2Icon,
    UserCircleIcon,
} from '@heroicons/vue/24/outline';

const page = usePage();
const sidebarOpen = ref(false);

const workspace = computed(() => page.props.currentWorkspace);
const workspaces = computed(() => page.props.workspaceOptions ?? []);

const navigation = computed(() => [
    { label: 'Dashboard', route: route('dashboard'), active: route().current('dashboard') },
    { label: 'Workspaces', route: route('workspaces.index'), active: route().current('workspaces.*') },
]);
</script>

<template>
    <div class="min-h-screen bg-slate-950/2 text-gray-900 flex">
        <!-- Sidebar -->
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-30 bg-black/20 backdrop-blur-sm lg:hidden"
            @click="sidebarOpen = false"
        />
        <aside
            :class="[
                'bg-white border-r border-slate-200 w-72 px-5 py-6 flex-col shrink-0 transition-transform',
                sidebarOpen ? 'fixed inset-y-0 z-40 flex lg:static lg:flex' : 'hidden lg:flex',
            ]"
        >
            <div class="flex items-center justify-between mb-8">
                <Link :href="route('dashboard')" class="flex items-center gap-2">
                    <div class="h-10 w-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-semibold">
                        SI
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Project Management</p>
                        <p class="text-base font-semibold text-slate-900">Infinity Suite</p>
                    </div>
                </Link>
            </div>

            <div v-if="workspace" class="mb-6">
                <p class="text-xs uppercase text-slate-500 mb-2">Workspace</p>
                <Menu as="div" class="relative inline-block w-full">
                    <MenuButton
                        class="w-full flex items-center justify-between rounded-xl border border-slate-200 px-3 py-2 text-left hover:border-slate-300"
                    >
                        <span>
                            <span class="block text-sm font-semibold text-slate-900">{{ workspace.name }}</span>
                            <span class="block text-xs text-slate-500">Switch workspace</span>
                        </span>
                        <ChevronDownIcon class="h-4 w-4 text-slate-400" />
                    </MenuButton>
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95"
                    >
                        <MenuItems class="absolute mt-2 w-full origin-top-left rounded-lg bg-white shadow-lg ring-1 ring-black/5 focus:outline-none">
                            <div class="py-2">
                                <MenuItem
                                    v-for="option in workspaces"
                                    :key="option.id"
                                    v-slot="{ active }"
                                >
                                    <Link
                                        method="post"
                                        as="button"
                                        :href="route('workspaces.switch', option)"
                                        :class="[
                                            'w-full text-left px-4 py-2 text-sm flex items-center justify-between',
                                            active ? 'bg-slate-50' : '',
                                        ]"
                                    >
                                        <span>{{ option.name }}</span>
                                        <span
                                            v-if="option.id === workspace.id"
                                            class="text-xs text-emerald-500 font-semibold"
                                        >
                                            Active
                                        </span>
                                    </Link>
                                </MenuItem>
                            </div>
                        </MenuItems>
                    </transition>
                </Menu>
            </div>

            <nav class="space-y-1 text-sm font-medium text-slate-600">
                <Link
                    v-for="link in navigation"
                    :key="link.route"
                    :href="link.route"
                    :class="[
                        'flex items-center gap-2 rounded-lg px-3 py-2',
                        link.active ? 'bg-slate-900 text-white' : 'hover:bg-slate-100',
                    ]"
                >
                    <Squares2X2Icon class="h-4 w-4" />
                    {{ link.label }}
                </Link>
            </nav>

            <div class="mt-8 border-t border-dashed border-slate-200 pt-6 flex-1 overflow-y-auto">
                <p class="text-xs uppercase text-slate-500 mb-2">Boards</p>
                <div class="space-y-1">
                    <Link
                        v-for="board in workspace?.boards ?? []"
                        :key="board.id"
                        :href="route('boards.show', board)"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100"
                    >
                        <span class="text-base">{{ board.icon ?? '🗂' }}</span>
                        <span>{{ board.name }}</span>
                    </Link>
                </div>
            </div>

            <div class="mt-8 rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-900">Need help?</p>
                <p class="text-xs text-slate-500 mt-1">Visit the knowledge base or talk to support.</p>
                <Link
                    href="https://startinfinity.com/"
                    target="_blank"
                    class="mt-3 inline-flex items-center justify-center rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white"
                >
                    Open Docs
                </Link>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-h-screen bg-slate-50">
            <header class="h-16 border-b border-slate-200 bg-white flex items-center px-4 lg:px-8">
                <button class="lg:hidden mr-3" @click="sidebarOpen = !sidebarOpen">
                    <Bars3Icon class="h-6 w-6 text-slate-600" />
                </button>
                <div class="flex-1 flex items-center gap-3">
                    <div class="relative flex-1 max-w-md">
                        <input
                            type="search"
                            placeholder="Search tasks, people, docs..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-slate-400 focus:outline-none focus:ring-0"
                        />
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="relative rounded-full bg-slate-100 p-2 text-slate-500 hover:text-slate-700">
                        <BellIcon class="h-5 w-5" />
                    </button>
                    <Menu as="div" class="relative inline-block text-left">
                        <MenuButton class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5">
                            <img
                                v-if="$page.props.auth.user?.avatar_path"
                                :src="`/storage/${$page.props.auth.user.avatar_path}`"
                                class="h-8 w-8 rounded-full object-cover"
                            />
                            <UserCircleIcon v-else class="h-8 w-8 text-slate-400" />
                            <div class="text-left">
                                <p class="text-sm font-semibold text-slate-900">{{ $page.props.auth.user?.name }}</p>
                                <p class="text-xs text-slate-500">{{ $page.props.auth.user?.email }}</p>
                            </div>
                            <ChevronDownIcon class="h-4 w-4 text-slate-400" />
                        </MenuButton>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <MenuItems class="absolute right-0 mt-2 w-56 origin-top-right rounded-lg bg-white shadow-lg ring-1 ring-black/5 focus:outline-none">
                                <div class="py-2">
                                    <MenuItem v-slot="{ active }">
                                        <Link
                                            :href="route('profile.edit')"
                                            :class="['block px-4 py-2 text-sm', active ? 'bg-slate-50' : '']"
                                        >
                                            Profile
                                        </Link>
                                    </MenuItem>
                                    <MenuItem v-slot="{ active }">
                                        <Link
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                            :class="['w-full text-left px-4 py-2 text-sm', active ? 'bg-slate-50' : '']"
                                        >
                                            Log out
                                        </Link>
                                    </MenuItem>
                                </div>
                            </MenuItems>
                        </transition>
                    </Menu>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
