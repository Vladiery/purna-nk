<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianHeroDetail from "@/Components/Berita/BagianHeroDetail.vue";
import BagianIsiBerita from "@/Components/Berita/BagianIsiBerita.vue";

defineProps({
    berita: {
        type: Object,
        required: true,
    },
    beritaTerbaru: {
        type: Array,
        default: () => [],
    },
    kategoriBerita: {
        type: Array,
        default: () => [],
    },
    beritaSebelumnya: {
        type: Object,
        default: null,
    },
});
</script>

<template>
    <TataLetakPublik>
        <Head :title="`${berita.judul} | Berita Purna Nindya`" />
        <BagianHeroDetail :berita="berita" />
        <BagianIsiBerita
            :berita="berita"
            :berita-terbaru="beritaTerbaru"
            :kategori-berita="kategoriBerita"
            :berita-sebelumnya="beritaSebelumnya"
        />
    </TataLetakPublik>
</template>
