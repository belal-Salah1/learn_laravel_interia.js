<script setup>
defineProps({
    paginator: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div class="mt-8 flex justify-between items-center">
        <p class="text-slate-600 text-sm">
            Showing {{ paginator.from }} to {{ paginator.to }} of
            {{ paginator.total }} results
        </p>
        <div class="flex items-center gap-1">
            <component
                v-for="link in paginator.links"
                :key="link.label"
                :is="link.url ? 'Link' : 'span'"
                :href="link.url"
                v-html="link.label"
                class="px-4 py-2 text-sm rounded-lg border transition-all duration-200"
                :class="{
                    'bg-blue-600 text-white border-blue-600 hover:bg-blue-700 hover:border-blue-700 font-bold shadow-sm ring-2 ring-blue-100':
                        link.active,
                    'bg-white text-slate-600 border-slate-200 hover:bg-white hover:shadow-md hover:border-blue-400':
                        !link.active && link.url,
                    'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed':
                        !link.url,
                }"
            ></component>
        </div>
    </div>
</template>
