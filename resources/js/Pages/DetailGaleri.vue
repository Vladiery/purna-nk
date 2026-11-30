<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
import BagianDetailAlbum from "@/Components/Galeri/BagianDetailAlbum.vue";

defineProps({
    album: { type: Object, required: true },
    albumLain: { type: Array, default: () => [] },
});
</script>

<template>
    <TataLetakPublik>
        <Head :title="`${album.judul} — Galeri Purna Nindya`" />
        <HeroHalamanPublik
            :breadcrumbs="[{ label: 'Beranda', href: '/' }, { label: 'Galeri', href: '/galeri' }, { label: album.judul }]"
            :title="album.judul"
            description="Kenangan masa bekerja dan dokumentasi kegiatan anggota dari tahun ke tahun."
        />
        <BagianDetailAlbum :album="album" :album-lain="albumLain" />
    </TataLetakPublik>
</template>
