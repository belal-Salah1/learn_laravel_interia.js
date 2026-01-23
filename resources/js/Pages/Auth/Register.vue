<script setup>
import TextInput from "../../components/TextInput.vue";
import { useForm } from "@inertiajs/vue3";

import { ref } from "vue";

const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null,
    avatar: null,
});

const preview = ref("/storage/avatars/default.png");

const submit = () => {
    form.post(route("register"), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => form.reset(...Object.keys(form.errors)),
    });
};

const changeAvatar = (value) => {
    const file = value.target.files[0];
    form.avatar = file;
    if (file) {
        preview.value = URL.createObjectURL(file);
    }
};
</script>

<template>
    <Head title="Register" />
    <div class="text-center my-4 text-2xl font-bold">
        <h1>Register a new account</h1>
    </div>
    <div>
        <form
            action=""
            @submit.prevent="submit"
            class="flex flex-col gap-4 text-center border-2 border-gray-300 rounded-md w-1/2 p-4 mx-auto"
        >
            <div class="flex flex-col items-center gap-4 mb-4">
                <div class="relative group">
                    <img
                        :src="preview"
                        class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md ring-2 ring-slate-200"
                        alt="Avatar Preview"
                    />
                    <label
                        for="avatar"
                        class="absolute inset-0 flex items-center justify-center bg-black/40 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer text-xs font-medium"
                    >
                        Change
                    </label>
                </div>

                <div class="flex flex-col items-center w-full">
                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        class="hidden"
                        @input="changeAvatar"
                    />

                    <small
                        v-if="form.errors.avatar"
                        class="text-red-500 mt-2"
                        >{{ form.errors.avatar }}</small
                    >
                </div>
            </div>

            <text-input
                id="name"
                label="Name"
                placeholderText="Enter your name"
                v-model="form.name"
                :type="text"
                :message="form.errors.name"
            ></text-input>
            <text-input
                id="email"
                label="Email"
                placeholderText="Enter your email"
                :type="email"
                v-model="form.email"
                :message="form.errors.email"
            ></text-input>
            <text-input
                id="password"
                label="Password"
                placeholderText="Enter your password"
                v-model="form.password"
                :message="form.errors.password"
            ></text-input>
            <text-input
                id="password_confirmation"
                label="Password Confirmation"
                placeholderText="Enter your password confirmation"
                v-model="form.password_confirmation"
                :message="form.errors.password_confirmation"
            ></text-input>
            <div class="text-left">
                <p>
                    Already have an account?
                    <Link class="text-blue-500 hover:underline">Login</Link>
                </p>
            </div>
            <button
                type="submit"
                class="text-white px-4 py-2 rounded-md"
                :class="
                    form.processing
                        ? 'bg-gray-500 cursor-not-allowed'
                        : 'bg-blue-500 cursor-pointer'
                "
                :disabled="form.processing"
            >
                Register
            </button>
        </form>
    </div>
</template>
