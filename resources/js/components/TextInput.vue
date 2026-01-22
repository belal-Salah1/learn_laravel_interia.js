<script setup>
const model = defineModel();

defineProps({
    id: String,
    label: String,
    placeholderText: String,
    type: {
        type: String,
        default: "text",
    },
    message: String,
});
</script>

<template>
    <div class="flex flex-col">
        <label :for="id" class="self-start">{{ label }}:</label>
        <input
            :id="id"
            :type="type"
            class="border border-gray-300 rounded-md p-2"
            :class="{ 'ring-1 ring-red-500': message }"
            :placeholder="placeholderText"
            v-model="model"
        />
        <small class="text-left text-red-500" v-if="message">{{
            message
        }}</small>
    </div>
</template>
