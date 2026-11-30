<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import PageContainer from "@/Components/PageContainer.vue";

const props = defineProps({
    keanggotaan: {
        type: Object,
        default: () => ({ total: 0, wilayahAktif: 0, daftarWilayah: [], jumlahPerWilayah: {} }),
    },
});

const statistikKeanggotaan = computed(() => [
    { nilai: props.keanggotaan.total.toLocaleString("id-ID"), label: "anggota" },
    { nilai: props.keanggotaan.wilayahAktif.toLocaleString("id-ID"), label: "wilayah" },
    { nilai: "2024", label: "berdiri" },
]);

const namaWilayahSingkat = [
    "Sumatera Bag. Utara",
    "Sumatera Bag. Selatan",
    "DKI - Banten - Jabar",
    "Jateng - DIY - Kalimantan",
    "Jatim",
    "Bali - Nusra",
    "Sulawesi - Maluku - Papua",
];

const wilayahAnggota = computed(() => {
    const wilayahTerisi = props.keanggotaan.daftarWilayah.map((nama, index) => ({
        nama: namaWilayahSingkat[index] ?? nama,
        judul: nama,
        jumlah: Number(props.keanggotaan.jumlahPerWilayah?.[nama] ?? 0),
    }));
    const jumlahTerbanyak = Math.max(0, ...wilayahTerisi.map(({ jumlah }) => jumlah));

    return wilayahTerisi.map((wilayah) => ({
        ...wilayah,
        persentase: jumlahTerbanyak > 0 ? `${Math.round((wilayah.jumlah / jumlahTerbanyak) * 100)}%` : "0%",
        terbanyak: wilayah.jumlah === jumlahTerbanyak && jumlahTerbanyak > 0,
    }));
});
</script>

<template>
    <section id="keanggotaan" class="relative isolate overflow-hidden bg-[linear-gradient(125deg,#063e2a_0%,#0b5b3d_60%,#07432f_100%)] py-[82px] before:pointer-events-none before:absolute before:inset-0 before:bg-[linear-gradient(45deg,transparent_48%,rgba(255,255,255,0.12)_49%,rgba(255,255,255,0.12)_51%,transparent_52%),linear-gradient(-45deg,transparent_48%,rgba(255,255,255,0.12)_49%,rgba(255,255,255,0.12)_51%,transparent_52%)] before:bg-[length:22px_22px] before:opacity-25 max-md:py-12">
        <PageContainer class="relative z-10">
            <div class="mx-auto grid max-w-[1118px] items-center gap-12 lg:grid-cols-[1fr_1.05fr] lg:gap-[90px]">
                <div data-aos="fade-right" data-aos-duration="700">
                    <p class="mb-1 text-[13.5px] font-extrabold tracking-[.14em] text-[#f4b457]">
                        TENTANG KAMI
                    </p>
                    <h2 class="mb-[18px] font-heading text-[44px] leading-[1.1] font-bold text-white max-md:text-4xl">
                        Keanggotaan
                    </h2>
                    <p class="mb-7 max-w-[470px] text-[19px] leading-[1.7] text-white/75 max-md:text-base">
                        Keluarga besar mantan karyawan dan karyawati PT Nindya Karya, tersebar di tujuh wilayah dan terus terhubung lewat silaturahmi.
                    </p>

                    <div class="mb-8 flex flex-wrap items-center gap-y-4">
                        <div
                            v-for="(statistik, index) in statistikKeanggotaan"
                            :key="statistik.label"
                            class="flex items-center gap-2 border-r border-white/20 pr-5 first:pr-5 last:border-0 last:pr-0 max-sm:mr-4 sm:mr-5 sm:pr-5"
                            :class="index === statistikKeanggotaan.length - 1 ? 'mr-0' : ''"
                        >
                            <strong class="font-heading text-[clamp(30px,4vw,46px)] leading-none text-white">
                                {{ statistik.nilai }}
                            </strong>
                            <span class="text-base text-white/65">{{ statistik.label }}</span>
                        </div>
                    </div>

                    <Link :href="route('anggota-publik.index')" class="inline-flex items-center gap-2 rounded-[14px] bg-[#e99428] px-7 py-4 text-lg font-extrabold text-[#2a1b06] transition hover:bg-[#f4aa43] max-md:px-5 max-md:py-3 max-md:text-base">
                        Lihat daftar anggota
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </Link>
                </div>

                <div class="min-w-0" data-aos="fade-left" data-aos-delay="100" data-aos-duration="750">
                    <h3 class="mb-[18px] flex items-center justify-between gap-3 text-sm font-bold tracking-[.04em] text-white/75">
                        <span>ANGGOTA PER WILAYAH</span>
                        <span class="shrink-0 rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[13px] font-bold tracking-normal text-white">Data anggota aktif</span>
                    </h3>
                    <ol class="space-y-[15px]">
                        <li v-for="(wilayah, index) in wilayahAnggota" :key="wilayah.nama" data-aos="fade-left" :data-aos-delay="160 + index * 55" class="grid grid-cols-[minmax(190px,1.2fr)_minmax(100px,2fr)_40px] items-center gap-3 max-sm:grid-cols-[minmax(145px,1.2fr)_minmax(50px,2fr)_34px] max-sm:gap-2">
                            <span class="text-[15px] font-semibold leading-snug text-white/90">{{ wilayah.nama }}</span>
                            <div class="h-[14px] overflow-hidden rounded-[9px] bg-white/10">
                                <span class="block h-full rounded-[9px]" :style="{ width: wilayah.persentase, background: wilayah.terbanyak ? 'linear-gradient(90deg, #e99428, #f4b457)' : 'linear-gradient(90deg, #53c991, #a4edc6)' }" />
                            </div>
                            <strong class="text-right text-base font-extrabold text-white">{{ wilayah.jumlah }}</strong>
                        </li>
                    </ol>
                </div>
            </div>
        </PageContainer>
    </section>
</template>
