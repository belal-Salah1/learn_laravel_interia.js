<script setup>
import TextInput from "../../components/TextInput.vue";
import { useForm } from "@inertiajs/vue3";

const form = useForm({
    email: null,
    password: null,
    remember: false,
});
const submit = () => {
    form.post(route("login"), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => form.reset(...Object.keys(form.errors)),
    });
};
</script>
<template>
    <Head title="Login" />
    <div class="text-center my-4 text-2xl font-bold">
        <h1>Login</h1>
    </div>
    <div>
        <form
            action=""
            @submit.prevent="submit"
            class="flex flex-col gap-4 text-center border-2 border-gray-300 rounded-md w-1/2 p-4 mx-auto"
        >
            <text-input
                id="email"
                label="Email"
                placeholderText="Enter your email"
                type="email"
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
            <div class="text-left flex items-center gap-2">
                <label for="remember">Remember me</label>
                <input type="checkbox" id="remember" v-model="form.remember" />
            </div>
            <div class="text-left">
                <p>
                    Don't have an account?
                    <Link class="text-blue-500 hover:underline">Register</Link>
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
                Login
            </button>
        </form>
    </div>
</template>
