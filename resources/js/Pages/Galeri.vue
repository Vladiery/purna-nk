<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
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
        <HeroHalamanPublik
            :breadcrumbs="[{ label: 'Beranda', href: '/' }, { label: 'Galeri' }]"
            title="Galeri Purna Nindya"
            description="Kenangan masa bekerja dan dokumentasi kegiatan anggota dari tahun ke tahun."
        />
        <BagianKumpulanAlbum :album="album" />
    </TataLetakPublik>
</template>
