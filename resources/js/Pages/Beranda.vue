<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianUtama from "@/Components/Beranda/BagianUtama.vue";
import BagianBerita from "@/Components/Beranda/BagianBerita.vue";
import BagianProgram from "@/Components/Beranda/BagianProgram.vue";
import BagianWilayah from "@/Components/Beranda/BagianWilayah.vue";

defineProps({
    berita: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <TataLetakPublik>
        <Head title="Beranda" />
        <BagianUtama />
        <BagianBerita :berita="berita" />
        <BagianProgram />
        <BagianWilayah />
    </TataLetakPublik>
</template>
