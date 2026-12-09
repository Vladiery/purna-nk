<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
import BagianDaftarBerita from "@/Components/Berita/BagianDaftarBerita.vue";
import { useAos } from "@/composables/useAos";

defineProps({
    berita: {
        type: Array,
        default: () => [],
    },
});

useAos();
</script>

<template>
    <TataLetakPublik>
        <Head title="Berita Paguyuban" />
        <HeroHalamanPublik
            animate
            :breadcrumbs="[{ label: 'Beranda', href: '/' }, { label: 'Berita' }]"
            title="Kabar Purna Nindya"
            description="Berita duka, kabar anggota yang sakit, dan acara di tingkat pusat maupun wilayah."
        />
        <BagianDaftarBerita :berita="berita" />
    </TataLetakPublik>
</template>
