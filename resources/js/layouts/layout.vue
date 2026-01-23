<script setup>
import { ref, watch } from "vue";
import { usePage } from "@inertiajs/vue3";

const page = usePage();
const show = ref(false);

watch(
    () => page.props.flash.message,
    (newMessage) => {
        if (newMessage) {
            show.value = true;
            setTimeout(() => {
                show.value = false;
            }, 2000);
        }
    },
    { immediate: true },
);
</script>

<template>
    <Head>
        <meta
            head-key="description"
            name="viewport"
            content="this is the default content"
        />
    </Head>
    <div class="">
        <!-- Flash Message Pop-up -->
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="transform scale-95 opacity-0 -translate-y-4"
            enter-to-class="transform scale-100 opacity-100 translate-y-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="transform scale-100 opacity-100"
            leave-to-class="transform scale-95 opacity-0"
        >
            <div
                v-if="show && $page.props.flash.message"
                class="fixed top-24 left-1/2 -translate-x-1/2 z-50 bg-slate-800 text-white px-6 py-3 rounded-xl shadow-2xl border border-slate-700 flex items-center gap-3"
            >
                <div class="bg-green-500 rounded-full p-1">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </div>
                <span class="font-medium">{{ $page.props.flash.message }}</span>
            </div>
        </Transition>

        <header>
            <nav
                class="flex justify-between items-center flex-row bg-gray-200 p-4"
            >
                <div
                    class="flex items-center gap-3"
                    v-if="$page.props.auth.user"
                >
                    <div class="relative group">
                        <img
                            class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm ring-2 ring-slate-300 transition-all hover:ring-blue-400"
                            :src="
                                $page.props.auth.user?.avatar
                                    ? '/storage/' + $page.props.auth.user.avatar
                                    : '/storage/avatars/default.png'
                            "
                            :alt="$page.props.auth.user.name"
                        />
                    </div>
                    <h1 class="text-xl font-semibold text-slate-800">
                        {{ $page.props.auth.user.name }}
                    </h1>
                </div>
                <div class="flex items-center space-x-3">
                    <Link
                        :href="route('home')"
                        class="px-3 py-2 rounded-md transition-colors"
                        :class="
                            $page.component === 'Home'
                                ? 'bg-slate-300 text-slate-800'
                                : 'text-slate-600 hover:text-slate-900'
                        "
                        >Home</Link
                    >

                    <!-- Guest -->
                    <template v-if="!$page.props.auth.user">
                        <Link
                            :href="route('register')"
                            class="px-3 py-2 rounded-md transition-colors"
                            :class="
                                $page.component === 'Auth/Register'
                                    ? 'bg-slate-300 text-slate-800'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            >Register</Link
                        >
                        <Link
                            :href="route('login')"
                            class="px-3 py-2 rounded-md transition-colors"
                            :class="
                                $page.component === 'Auth/Login'
                                    ? 'bg-slate-300 text-slate-800'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            >Login</Link
                        >
                    </template>

                    <!-- Auth -->
                    <template v-else>
                        <Link
                            :href="route('dashboard')"
                            class="px-3 py-2 rounded-md transition-colors"
                            :class="
                                $page.component === 'Dashboard'
                                    ? 'bg-slate-300 text-slate-800'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            >Dashboard</Link
                        >
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            type="button"
                            class="px-3 py-2 rounded-md transition-colors text-slate-600 hover:text-slate-900"
                            >Logout</Link
                        >
                    </template>
                </div>
            </nav>
        </header>

        <main class="pt-4">
            <slot />
        </main>
    </div>
</template>
