<script setup>
import { computed } from "vue";

const props = defineProps({
    users: Object,
});

const getDate = (date) => {
    return new Date(date).toLocaleDateString("en-us", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};
</script>

<template>
    <Head :title="$page.component" />

    <div class="max-w-6xl mx-auto py-8 px-4">
        <div
            class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden"
        >
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th
                            class="px-6 py-4 text-sm font-semibold text-slate-700"
                        >
                            Avatar
                        </th>
                        <th
                            class="px-6 py-4 text-sm font-semibold text-slate-700"
                        >
                            Name
                        </th>
                        <th
                            class="px-6 py-4 text-sm font-semibold text-slate-700"
                        >
                            Email
                        </th>
                        <th
                            class="px-6 py-4 text-sm font-semibold text-slate-700"
                        >
                            Registration Date
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr
                        v-for="user in users.data"
                        :key="user.id"
                        class="hover:bg-slate-50 transition-colors"
                    >
                        <td class="px-6 py-4">
                            <img
                                :src="
                                    user.avatar
                                        ? '/storage/' + user.avatar
                                        : '/storage/avatars/default.png'
                                "
                                class="w-10 h-10 rounded-full object-cover border border-slate-200"
                                :alt="user.name"
                            />
                        </td>
                        <td
                            class="px-6 py-4 text-sm font-medium text-slate-900"
                        >
                            {{ user.name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ user.email }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ getDate(user.created_at) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-8 flex justify-between items-center">
            <p class="text-slate-600 text-sm">
                Showing {{ users.from }} to {{ users.to }} of
                {{ users.total }} results
            </p>
            <div class="flex items-center gap-1">
                <template v-for="link in users.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        class="px-4 py-2 text-sm rounded-lg border border-slate-200 transition-all duration-200 hover:bg-white hover:shadow-md hover:border-blue-400"
                        :class="{
                            'bg-blue-600 text-white border-blue-600 hover:bg-blue-700 hover:border-blue-700 font-bold shadow-sm ring-2 ring-blue-100':
                                link.active,
                            'bg-white text-slate-600': !link.active,
                        }"
                    />
                    <span
                        v-else
                        v-html="link.label"
                        class="px-4 py-2 text-sm rounded-lg border border-slate-100 text-slate-300 bg-slate-50 cursor-not-allowed"
                    />
                </template>
            </div>
        </div>
    </div>
</template>
