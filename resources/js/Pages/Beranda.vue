<script setup>
import { Head } from "@inertiajs/vue3";
import { onMounted } from "vue";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import BagianUtama from "@/Components/Beranda/BagianUtama.vue";
import BagianBerita from "@/Components/Beranda/BagianBerita.vue";
import BagianProgram from "@/Components/Beranda/BagianProgram.vue";
import BagianWilayah from "@/Components/Beranda/BagianWilayah.vue";

defineProps({
    berita: {
        type: Array,
        default: () => [],
    },
    sebaranAnggota: {
        type: Object,
        default: () => ({ total: 0, wilayahAktif: 0, jumlahPerWilayah: {} }),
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
        <Head title="Beranda" />
        <BagianUtama />
        <BagianBerita :berita="berita" />
        <BagianProgram />
        <BagianWilayah :sebaran-anggota="sebaranAnggota" />
    </TataLetakPublik>
</template>
