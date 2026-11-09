<script setup>
import { computed, onMounted, onUnmounted, ref } from "vue";
import { ChevronLeft, ChevronRight } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";

const props = defineProps({
    berita: {
        type: Array,
        default: () => [],
    },
});

const indexAktif = ref(0);
const beritaAktif = computed(() => props.berita[indexAktif.value]);
let penggeserOtomatis;

function geserKe(index) {
    const jumlahBerita = props.berita.length;

    if (jumlahBerita > 0) {
        indexAktif.value = (index + jumlahBerita) % jumlahBerita;
    }
}

function formatTanggal(tanggal) {
    return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric",
    }).format(new Date(tanggal));
}

onMounted(() => {
    if (props.berita.length > 1) {
        penggeserOtomatis = window.setInterval(() => {
            geserKe(indexAktif.value + 1);
        }, 6000);
    }
});

onUnmounted(() => {
    window.clearInterval(penggeserOtomatis);
});
</script>

<template>
    <section
        id="berita"
        class="latar-gradasi-berita min-h-[590px] py-16 max-md:min-h-0 max-md:py-11"
    >
        <PageContainer>
            <div
                class="mb-6 flex items-end justify-between gap-5 max-md:mb-4 max-md:flex-col max-md:items-start"
            >
                <div>
                    <h2
                        class="mb-1 font-heading text-3xl font-extrabold tracking-tight text-white max-md:text-2xl"
                    >
                        Berita Terkini
                    </h2>
                    <p class="max-w-2xl text-base leading-relaxed text-white/85">
                        Informasi resmi, doa bersama kepedulian sesama rekan purnatugas, serta
                        agenda silaturahmi tahun berjalan.
                    </p>
                </div>
                <a
                    class="inline-flex min-h-11 items-center justify-center rounded-full bg-white px-5 text-base font-bold text-brand-green-link transition hover:-translate-y-0.5"
                    href="/berita"
                    >Arsip Seluruh Warta &#8599;</a
                >
            </div>

            <article
                v-if="beritaAktif"
                :key="beritaAktif.id"
                class="grid min-h-[420px] grid-cols-[58%_42%] overflow-hidden rounded-3xl border border-brand-gray-border-light bg-white shadow-xl max-md:grid-cols-1"
                aria-live="polite"
            >
                <div
                    class="latar-gambar-berita relative grid min-h-[420px] place-items-center max-md:min-h-[260px]"
                    :style="beritaAktif.gambar ? { backgroundImage: `url(${beritaAktif.gambar})` } : undefined"
                >
                    <span
                        class="absolute left-5 top-5 rounded-full bg-white/90 px-3 py-2 text-sm font-extrabold text-brand-sage-ink"
                    >
                        {{ beritaAktif.kategori }} · {{ beritaAktif.menit_baca ?? 2 }} MIN BACA
                    </span>
                    <span
                        class="absolute right-5 top-5 rounded-full bg-black/40 px-3 py-2 text-sm font-bold text-white"
                    >
                        {{ formatTanggal(beritaAktif.diterbitkan_pada) }}
                    </span>
                    <div
                        v-if="!beritaAktif.gambar"
                        class="flex h-[90px] w-[90px] flex-col items-center justify-center gap-2 rounded-full bg-white/10 text-4xl text-white/60"
                    >
                        &#9825;
                        <small class="text-center text-sm">Bersama dalam kepedulian</small>
                    </div>
                </div>
                <div class="flex flex-col gap-3 p-5">
                    <div class="flex justify-between gap-3 text-sm text-brand-text-sage-muted">
                        <b class="text-brand-coral">&#8857; {{ beritaAktif.kategori }}</b>
                        <time :datetime="beritaAktif.diterbitkan_pada">
                            {{ formatTanggal(beritaAktif.diterbitkan_pada) }}
                        </time>
                    </div>
                    <h3 class="mt-2 font-heading text-xl leading-snug font-bold">
                        {{ beritaAktif.judul }}
                    </h3>
                    <p class="text-base leading-relaxed text-brand-text-muted-gray">
                        {{ beritaAktif.ringkasan }}
                    </p>
                    <div
                        class="mt-3 rounded-xl bg-brand-page-muted p-3 text-base text-brand-green-muted"
                    >
                        &#8982;
                        {{ beritaAktif.lokasi || "Informasi Paguyuban Purna Nindya Karya" }}
                    </div>
                    <div
                        class="mt-auto flex items-center gap-3 border-t border-brand-gray-surface pt-4"
                    >
                        <span
                            class="grid h-9 w-9 place-items-center rounded-full border-2 border-brand-green-border-pale bg-brand-header-green text-sm text-white"
                        >
                            {{ beritaAktif.inisial_penulis }}
                        </span>
                        <span>
                            <b class="block text-base">{{ beritaAktif.nama_penulis }}</b>
                            <small class="mt-1 block text-sm text-brand-text-sage-muted">
                                {{ beritaAktif.jabatan_penulis }}
                            </small>
                        </span>
                        <a
                            class="ml-auto rounded-full bg-brand-page-muted px-3 py-2 text-sm text-brand-green-strong"
                            href="#kontak"
                            >Detail Warta &#8599;</a
                        >
                    </div>
                </div>
            </article>

            <div v-if="berita.length > 1" class="mt-6 flex items-center justify-center gap-3">
                <button
                    class="grid h-9 w-9 place-items-center rounded-full border border-brand-green-border bg-white text-brand-green shadow-sm transition hover:bg-brand-green-pale"
                    type="button"
                    aria-label="Berita sebelumnya"
                    @click="geserKe(indexAktif - 1)"
                >
                    <ChevronLeft class="h-5 w-5" />
                </button>
                <div class="flex items-center gap-1 rounded-full bg-brand-gray-mid px-2 py-1">
                    <button
                        v-for="(item, index) in berita"
                        :key="item.id"
                        class="h-2 rounded-full transition-all"
                        :class="indexAktif === index ? 'w-6 bg-orange-400/75' : 'w-2 bg-white'"
                        :aria-label="`Halaman berita ${index + 1}`"
                        :aria-current="indexAktif === index ? 'true' : undefined"
                        type="button"
                        @click="geserKe(index)"
                    ></button>
                </div>
                <span class="rounded-full bg-brand-gray-mid px-3 py-1 text-sm tracking-widest text-white">
                    {{ String(indexAktif + 1).padStart(2, "0") }} /
                    {{ String(berita.length).padStart(2, "0") }}
                </span>
                <button
                    class="grid h-9 w-9 place-items-center rounded-full border border-brand-green-border bg-white text-brand-green shadow-sm transition hover:bg-brand-green-pale"
                    type="button"
                    aria-label="Berita berikutnya"
                    @click="geserKe(indexAktif + 1)"
                >
                    <ChevronRight class="h-5 w-5" />
                </button>
            </div>
        </PageContainer>
    </section>
</template>
