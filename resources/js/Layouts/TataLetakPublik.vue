<script setup>
import HeaderSitus from "@/Components/Umum/HeaderSitus.vue";
import FooterSitus from "@/Components/Umum/FooterSitus.vue";
</script>

<template>
    <main class="overflow-hidden scroll-smooth bg-brand-page font-sans text-brand-ink">
        <HeaderSitus />
        <slot />
        <FooterSitus />
    </main>
</template>
