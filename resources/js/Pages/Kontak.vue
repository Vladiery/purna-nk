<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
import BagianKontak from "@/Components/Kontak/BagianKontak.vue";
</script>

<template>
    <TataLetakPublik>
        <Head title="Hubungi Kami" />
        <HeroHalamanPublik
            :breadcrumbs="[{ label: 'Beranda', href: '/' }, { label: 'Kontak' }]"
            title="Hubungi Kami"
            description="Semua keperluan dilayani secara langsung lewat satu nomor WhatsApp admin sekretariat paguyuban."
        />
        <BagianKontak />
    </TataLetakPublik>
</template>
