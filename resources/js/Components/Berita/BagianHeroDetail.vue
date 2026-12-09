<script setup>
import { CalendarDays, Clock3, MapPin, UserRound } from "@lucide/vue";
import { Link } from "@inertiajs/vue3";
import PageContainer from "@/Components/PageContainer.vue";

defineProps({
    berita: {
        type: Object,
        required: true,
    },
});

function formatTanggal(tanggal) {
    if (!tanggal || Number.isNaN(new Date(tanggal).getTime())) {
        return "Tanggal belum tersedia";
    }

    return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric",
    }).format(new Date(tanggal));
}
</script>

<template>
    <section data-site-hero class="relative isolate overflow-hidden bg-[#103d30] pb-20 pt-28 text-white max-md:pb-16 max-md:pt-24">
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(115deg,#103d30_0%,#103d30_58%,#1a5139_58%,#1a5139_100%)]" />
        <span class="absolute bottom-0 left-0 h-12 w-12 bg-[#f28a25] [clip-path:polygon(0_0,0_100%,100%_100%)]" />
        <PageContainer>
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-white/65" aria-label="Breadcrumb">
                <Link class="transition hover:text-white" href="/">Beranda</Link>
                <span aria-hidden="true">/</span>
                <Link class="transition hover:text-white" href="/berita">Berita</Link>
                <span aria-hidden="true">/</span>
                <span class="max-w-[260px] truncate font-semibold text-white">{{ berita.judul }}</span>
            </nav>

            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-[#f9f6e9] px-3 py-1.5 text-xs font-bold text-[#295b42]">
                    {{ berita.kategori }}
                </span>
                <span v-if="berita.unggulan" class="inline-flex items-center gap-1 rounded-full bg-[#f5a000] px-3 py-1.5 text-xs font-bold text-[#422b0b]">
                    <span aria-hidden="true">&#9873;</span>
                    Berita utama
                </span>
            </div>

            <h1 class="font-heading max-w-[800px] text-[clamp(36px,5vw,54px)] leading-[1.08] font-bold tracking-tight max-md:text-3xl">
                {{ berita.judul }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-[#c6d9ce]">
                <span class="inline-flex items-center gap-2">
                    <CalendarDays class="h-4 w-4 text-[#f3a21d]" aria-hidden="true" />
                    {{ formatTanggal(berita.diterbitkan_pada) }}
                </span>
                <span v-if="berita.lokasi" class="inline-flex items-center gap-2">
                    <MapPin class="h-4 w-4 text-[#f3a21d]" aria-hidden="true" />
                    {{ berita.lokasi }}
                </span>
                <span class="inline-flex items-center gap-2">
                    <UserRound class="h-4 w-4 text-[#f3a21d]" aria-hidden="true" />
                    {{ berita.nama_penulis }}
                </span>
                <span v-if="berita.menit_baca" class="inline-flex items-center gap-2">
                    <Clock3 class="h-4 w-4 text-[#f3a21d]" aria-hidden="true" />
                    {{ berita.menit_baca }} menit baca
                </span>
            </div>
        </PageContainer>
    </section>
</template>
