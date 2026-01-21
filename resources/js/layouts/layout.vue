<script setup>
</script>

<template>
    <Head>  
        <meta head-key="description" name="viewport" content="this is the default content">
    </Head>
    <div>
        <header>
            <nav class="bg-gray-200 p-4"> 
                <div class="space-x-6 ">
                    <Link href="/" class="text-base">Home</Link>
                    <Link href="/about" class="text-base">About</Link>
                </div>
            </nav>
        </header>

        <main class="pt-4">
            <slot />
        </main>
    </div>
</template>