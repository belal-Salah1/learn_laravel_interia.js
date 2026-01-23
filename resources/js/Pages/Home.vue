<script setup>
import paginationLinks from "../components/paginationLinks.vue";
import { ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
// import { throttle } from "lodash";
import { debounce } from "lodash";

const props = defineProps({
    users: Object,
    searchTerm: String,
});

const search = ref(props.searchTerm);
watch(
    search,
    debounce(
        (searchValue) =>
            router.get(
                "/",
                { search: searchValue },
                { preserveState: true, preserveScroll: true },
            ),
        300,
    ),
);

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
        <div class="flex justify-end mb-4">
            <div class="w-1/4">
                <input
                    type="text"
                    placeholder="Search..."
                    v-model="search"
                    class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-200"
                />
            </div>
        </div>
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
        <div>
            <paginationLinks :paginator="users" />
        </div>
    </div>
</template>
