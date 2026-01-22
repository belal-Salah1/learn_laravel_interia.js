<script setup>
import TextInput from "../../components/TextInput.vue";
import { useForm } from "@inertiajs/vue3";

const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null,
});
const submit = () => {
    form.post(route("register"), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => form.reset(...Object.keys(form.errors)),
    });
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
