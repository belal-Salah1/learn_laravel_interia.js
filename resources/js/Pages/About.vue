
<script setup>
    defineProps({
        user:String
    })
</script>


<template>
    <Head title="About Page" />
    <div class="text-center absolute top-1/4 left-1/2 transform -translate-x-1/2 -translate-y-1/2">

        <h1 class="text-2xl font-bold">This is the about page</h1>
        <p class="text-lg">User comming from the route is : {{ user }} </p>
    </div>
</template>

