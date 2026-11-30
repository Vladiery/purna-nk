<script setup>
import { Head } from "@inertiajs/vue3";
import { onMounted } from "vue";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianTentang from "@/Components/TentangKami/BagianTentang.vue";
import BagianFilosofi from "@/Components/TentangKami/BagianFilosofi.vue";
import BagianProgramKerja from "@/Components/TentangKami/BagianProgramKerja.vue";
import BagianOrganisasi from "@/Components/TentangKami/BagianOrganisasi.vue";
import BagianKeanggotaan from "@/Components/TentangKami/BagianKeanggotaan.vue";
import BagianPendanaan from "@/Components/TentangKami/BagianPendanaan.vue";

defineProps({
    organisasi: {
        type: Object,
        default: () => ({ inti: [], timEksekutif: [], koordinatorWilayah: [], bidang: [], dewan: [] }),
    },
    keanggotaan: {
        type: Object,
        default: () => ({ total: 0, wilayahAktif: 0, daftarWilayah: [], jumlahPerWilayah: {} }),
    },
});

onMounted(async () => {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        return;
    }

    const { default: AOS } = await import("aos");

    requestAnimationFrame(() => {
        AOS.init({
            duration: 750,
            easing: "ease-out-cubic",
            once: true,
            offset: 50,
        });

        void import("aos/dist/aos.css");
    });
});
</script>

<template>
    <TataLetakPublik>
        <Head title="Tentang Kami" />
        <BagianTentang />
        <BagianFilosofi />
        <BagianProgramKerja />
        <BagianOrganisasi :organisasi="organisasi" />
        <BagianKeanggotaan :keanggotaan="keanggotaan" />
        <BagianPendanaan />
    </TataLetakPublik>
</template>
