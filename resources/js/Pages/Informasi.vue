<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
import BagianDaftarDokumen from "@/Components/Informasi/BagianDaftarDokumen.vue";
import { useAos } from "@/composables/useAos";

defineProps({
    dokumen: {
        type: Array,
        default: () => [],
    },
});

useAos();
</script>

<template>
    <TataLetakPublik>
        <Head title="Informasi dan Unduhan Dokumen" />
        <HeroHalamanPublik
            animate
            :breadcrumbs="[
                { label: 'Beranda', href: '/' },
                { label: 'Informasi' },
                { label: 'Pusat Unduhan Dokumen' },
            ]"
            title="Pusat Unduhan Dokumen & Berkas Perkumpulan"
            description="Akses dokumen organisasi dalam satu tempat."
        />
        <BagianDaftarDokumen :dokumen="dokumen" />
    </TataLetakPublik>
</template>
