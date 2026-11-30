<script setup>
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
</script>

<template>
    <HeroHalamanPublik
        :breadcrumbs="[
            { label: 'Beranda', href: '/' },
            { label: 'Informasi' },
            { label: 'Pusat Unduhan Dokumen' },
        ]"
        title="Pusat Unduhan Dokumen & Berkas Perkumpulan"
        description="Akses dokumen organisasi dalam satu tempat."
    />
</template>
