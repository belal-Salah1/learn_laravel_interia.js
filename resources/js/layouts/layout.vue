<script setup></script>

<template>
    <Head>
        <meta
            head-key="description"
            name="viewport"
            content="this is the default content"
        />
    </Head>
    <div class="">
        <header>
            <nav class="flex justify-between bg-gray-200 p-4">
                <h1 class="text-3x font-bold">
                    {{ $page.props.auth.user?.name ?? "Guest" }}
                </h1>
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
