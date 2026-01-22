<script setup>
</script>

<template>
    <Head>  
        <meta head-key="description" name="viewport" content="this is the default content">
    </Head>
    <div>
        <header>
            
            <nav class="flex justify-between bg-gray-200 p-4"> 
                <h1 class="text-3x font-bold">{{ $page.props.auth.user }}</h1>
                <div class="space-x-6">
                    <Link :href="route('home')" class="text-base">Home</Link>
                    <Link :href="route('register')" class="text-base">Register</Link>
                </div>
               
            </nav>
        </header>

        <main class="pt-4">
            <slot />
        </main>
    </div>
</template>