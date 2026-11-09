<script setup>
import { Head } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianHero from "@/Components/Informasi/BagianHero.vue";
import BagianDaftarDokumen from "@/Components/Informasi/BagianDaftarDokumen.vue";

defineProps({
    dokumen: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <TataLetakPublik>
        <Head title="Informasi dan Unduhan Dokumen" />
        <BagianHero />
        <BagianDaftarDokumen :dokumen="dokumen" />
    </TataLetakPublik>
</template>
