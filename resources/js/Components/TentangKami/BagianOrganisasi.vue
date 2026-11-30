<script setup>
import HiasanOrganisasi from "@/Components/TentangKami/HiasanOrganisasi.vue";
import KepalaBagianOrganisasi from "@/Components/TentangKami/KepalaBagianOrganisasi.vue";
import BagianKepemimpinan from "@/Components/TentangKami/BagianKepemimpinan.vue";
import BagianTimEksekutif from "@/Components/TentangKami/BagianTimEksekutif.vue";
import BagianKoordinatorWilayah from "@/Components/TentangKami/BagianKoordinatorWilayah.vue";
import BagianBidang from "@/Components/TentangKami/BagianBidang.vue";
import BagianDewan from "@/Components/TentangKami/BagianDewan.vue";

defineProps({
    organisasi: { type: Object, required: true },
});
</script>

<template>
    <section
        id="organisasi"
        class="relative isolate overflow-hidden bg-brand-green-pale py-14 max-md:py-9"
    >
        <HiasanOrganisasi />
        <div class="relative z-10 mx-auto w-full px-8 max-md:px-4">
            <div class="mx-auto max-w-[1180px]">
                <KepalaBagianOrganisasi />
                <BagianKepemimpinan :inti="organisasi.inti" />
                <BagianTimEksekutif :teams="organisasi.timEksekutif" />
                <BagianKoordinatorWilayah :coordinators="organisasi.koordinatorWilayah" />
                <BagianBidang :departments="organisasi.bidang" />
                <BagianDewan :boards="organisasi.dewan" />
            </div>
        </div>
    </section>
</template>
