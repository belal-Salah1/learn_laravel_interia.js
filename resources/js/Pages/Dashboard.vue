<template>
    <Head title="Dashboard"></Head>
    <div class="flex items-center gap-4">
        <img
            class="w-16 h-16 rounded-full object-cover border-4 border-white shadow-md ring-2 ring-slate-200"
            :src="
                $page.props.auth.user?.avatar
                    ? '/storage/' + $page.props.auth.user.avatar
                    : '/storage/avatars/default.png'
            "
            :alt="$page.props.auth.user.name"
        />
        <h1 class="text-3xl font-bold text-slate-900">
            Welcome back, {{ $page.props.auth.user?.name }}
        </h1>
    </div>
</template>
<script setup></script>
