<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianHero from "@/Components/Berita/BagianHero.vue";
import BagianDaftarBerita from "@/Components/Berita/BagianDaftarBerita.vue";

defineProps({
    berita: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <TataLetakPublik>
        <Head title="Berita Paguyuban" />
        <BagianHero />
        <BagianDaftarBerita :berita="berita" />
    </TataLetakPublik>
</template>
