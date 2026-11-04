<script setup>
import { Head } from "@inertiajs/vue3";
import HomeHeader from "@/Components/Home/HomeHeader.vue";
import HeroSection from "@/Components/Home/HeroSection.vue";
import NewsSection from "@/Components/Home/NewsSection.vue";
import ProgramSection from "@/Components/Home/ProgramSection.vue";
import RegionSection from "@/Components/Home/RegionSection.vue";
import SiteFooter from "@/Components/Home/SiteFooter.vue";

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});
</script>

<template>
    <main class="bg-brand-page text-brand-ink overflow-hidden scroll-smooth font-sans">
        <Head title="Beranda" />
        <HomeHeader />
        <HeroSection />
        <NewsSection />
        <ProgramSection />
        <RegionSection />
        <SiteFooter />
    </main>
</template>
