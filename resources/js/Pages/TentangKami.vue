<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianTentang from "@/Components/TentangKami/BagianTentang.vue";
import BagianFilosofi from "@/Components/TentangKami/BagianFilosofi.vue";
import BagianOrganisasi from "@/Components/TentangKami/BagianOrganisasi.vue";
import BagianPendanaan from "@/Components/TentangKami/BagianPendanaan.vue";
</script>

<template>
    <TataLetakPublik>
        <Head title="Tentang Kami" />
        <BagianTentang />
        <BagianFilosofi />
        <BagianOrganisasi />
        <BagianPendanaan />
    </TataLetakPublik>
</template>
