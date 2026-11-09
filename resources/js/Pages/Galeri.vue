<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianHero from "@/Components/Galeri/BagianHero.vue";
import BagianKumpulanAlbum from "@/Components/Galeri/BagianKumpulanAlbum.vue";

defineProps({
    album: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <TataLetakPublik>
        <Head title="Galeri Purna Nindya" />
        <BagianHero />
        <BagianKumpulanAlbum :album="album" />
    </TataLetakPublik>
</template>
