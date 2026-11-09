<script setup>
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
</script>

<template>
    <HeroHalamanPublik
        :breadcrumbs="[{ label: 'Beranda', href: '/' }, { label: 'Berita' }]"
        title="Kabar Purna Nindya"
        description="Berita duka, kabar anggota yang sakit, dan acara di tingkat pusat maupun wilayah."
    />
</template>
