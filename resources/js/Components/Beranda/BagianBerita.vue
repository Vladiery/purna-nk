<script setup>
import { computed, onMounted, onUnmounted, ref } from "vue";
import { Link } from "@inertiajs/vue3";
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

function geserKe(indeksBerita) {
    const jumlahBerita = props.berita.length;

    if (jumlahBerita > 0) {
        indexAktif.value = (indeksBerita + jumlahBerita) % jumlahBerita;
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
        class="relative isolate min-h-[590px] bg-[#f1f3f1] py-16 max-md:min-h-0 max-md:py-11"
    >
        <div
            class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[510px] overflow-hidden rounded-b-[50%_8%] bg-[linear-gradient(115deg,#1e704b_0%,#26764e_52%,#365f3b_100%)] max-md:h-[420px] max-md:rounded-b-[35%_6%]"
            aria-hidden="true"
        >
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(255,255,255,0.13)_1px,transparent_1.3px)] bg-[length:22px_22px]" />
            <div class="animate-float-gentle absolute -top-[150px] right-[4%] h-[420px] w-[420px] rounded-full border border-white/10 max-md:-top-[100px] max-md:right-[-90px] max-md:h-[300px] max-md:w-[300px]" />
            <div class="animate-pulse-subtle absolute -top-[80px] right-[10%] h-[300px] w-[300px] rounded-full border border-white/15 max-md:-top-[50px] max-md:right-[-42px] max-md:h-[205px] max-md:w-[205px]" />
            <div class="animate-pulse-subtle absolute -left-24 bottom-[-100px] h-[300px] w-[300px] rounded-full bg-[#46a676]/25 blur-3xl" />
        </div>

        <div class="relative z-10">
            <PageContainer>
                <div
                    class="mb-6 flex items-end justify-between gap-5 max-md:mb-4 max-md:flex-col max-md:items-start"
                >
                    <div data-aos="fade-up" data-aos-duration="700">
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
                        data-aos="fade-left"
                        data-aos-duration="700"
                        class="group inline-flex min-h-11 items-center justify-center gap-1.5 rounded-full bg-white px-5 text-base font-bold text-brand-green-link shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md"
                        href="/berita"
                    >
                        <span>Arsip Seluruh Warta</span>
                        <span class="inline-block transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-0.5">&#8599;</span>
                    </a>
                </div>

                <div data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
                    <Transition name="news-card" mode="out-in">
                        <article
                            v-if="beritaAktif"
                            :key="beritaAktif.id"
                            class="group grid min-h-[420px] grid-cols-[58%_42%] overflow-hidden rounded-3xl border border-brand-gray-border-light bg-white shadow-xl transition-shadow duration-500 hover:shadow-2xl max-md:grid-cols-1"
                            aria-live="polite"
                        >
                            <div
                                class="latar-gambar-berita relative grid min-h-[420px] place-items-center overflow-hidden max-md:min-h-[260px]"
                            >
                                <img
                                    v-if="beritaAktif.gambar"
                                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                    :src="beritaAktif.gambar"
                                    alt=""
                                    loading="lazy"
                                    decoding="async"
                                />
                                <span
                                    class="absolute left-5 top-5 rounded-full bg-white/90 px-3.5 py-2 text-sm font-extrabold text-brand-sage-ink shadow-sm backdrop-blur-sm transition-transform duration-300 group-hover:scale-105"
                                >
                                    {{ beritaAktif.kategori }} · {{ beritaAktif.menit_baca ?? 2 }} MIN BACA
                                </span>
                                <span
                                    class="absolute right-5 top-5 rounded-full bg-black/40 px-3.5 py-2 text-sm font-bold text-white shadow-sm backdrop-blur-sm"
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
                            <div class="flex flex-col gap-3 p-6 sm:p-7">
                                <div class="flex justify-between gap-3 text-sm text-brand-text-sage-muted">
                                    <b class="text-brand-coral">&#8857; {{ beritaAktif.kategori }}</b>
                                    <time :datetime="beritaAktif.diterbitkan_pada">
                                        {{ formatTanggal(beritaAktif.diterbitkan_pada) }}
                                    </time>
                                </div>
                                <h3 class="mt-2 font-heading text-xl leading-snug font-bold">
                                    <Link
                                        v-if="beritaAktif.slug"
                                        class="transition-colors duration-200 hover:text-brand-green-strong"
                                        :href="route('berita.show', { slug: beritaAktif.slug })"
                                    >
                                        {{ beritaAktif.judul }}
                                    </Link>
                                    <span v-else>{{ beritaAktif.judul }}</span>
                                </h3>
                                <p class="text-base leading-relaxed text-brand-text-muted-gray">
                                    {{ beritaAktif.ringkasan }}
                                </p>
                                <div
                                    class="mt-3 rounded-xl bg-brand-page-muted p-3 text-base text-brand-green-muted transition-colors group-hover:bg-[#eef5f0]"
                                >
                                    &#8982;
                                    {{ beritaAktif.lokasi || "Informasi Paguyuban Purna Nindya Karya" }}
                                </div>
                                <div
                                    class="mt-auto flex items-center gap-3 border-t border-brand-gray-surface pt-4"
                                >
                                    <span
                                        class="grid h-9 w-9 place-items-center rounded-full border-2 border-brand-green-border-pale bg-brand-header-green text-sm font-bold text-white shadow-sm"
                                    >
                                        {{ beritaAktif.inisial_penulis }}
                                    </span>
                                    <span>
                                        <b class="block text-base">{{ beritaAktif.nama_penulis }}</b>
                                        <small class="mt-0.5 block text-sm text-brand-text-sage-muted">
                                            {{ beritaAktif.jabatan_penulis }}
                                        </small>
                                    </span>
                                    <Link
                                        v-if="beritaAktif.slug"
                                        class="ml-auto inline-flex items-center gap-1 rounded-full bg-brand-page-muted px-3.5 py-2 text-sm font-semibold text-brand-green-strong transition-all duration-300 hover:bg-[#e1f0e7] hover:text-[#124d34]"
                                        :href="route('berita.show', { slug: beritaAktif.slug })"
                                    >
                                        Detail Warta &#8599;
                                    </Link>
                                </div>
                            </div>
                        </article>
                    </Transition>
                </div>

                <div v-if="berita.length > 1" class="mt-6 flex items-center justify-center gap-3">
                    <button
                        class="grid h-9 w-9 place-items-center rounded-full border border-brand-green-border bg-white text-brand-green shadow-sm transition-all duration-200 hover:scale-105 hover:bg-brand-green-pale active:scale-95"
                        type="button"
                        aria-label="Berita sebelumnya"
                        @click="geserKe(indexAktif - 1)"
                    >
                        <ChevronLeft class="h-5 w-5" />
                    </button>
                    <div class="flex items-center gap-1.5 rounded-full bg-brand-gray-mid/80 px-2.5 py-1.5 backdrop-blur-sm">
                        <button
                            v-for="(item, index) in berita"
                            :key="item.id"
                            class="h-2 rounded-full transition-all duration-500 ease-out"
                            :class="indexAktif === index ? 'w-6 bg-orange-400' : 'w-2 bg-white/70 hover:bg-white'"
                            :aria-label="`Halaman berita ${index + 1}`"
                            :aria-current="indexAktif === index ? 'true' : undefined"
                            type="button"
                            @click="geserKe(index)"
                        ></button>
                    </div>
                    <span class="rounded-full bg-brand-gray-mid/80 px-3 py-1 text-sm font-semibold tracking-widest text-white backdrop-blur-sm">
                        {{ String(indexAktif + 1).padStart(2, "0") }} /
                        {{ String(berita.length).padStart(2, "0") }}
                    </span>
                    <button
                        class="grid h-9 w-9 place-items-center rounded-full border border-brand-green-border bg-white text-brand-green shadow-sm transition-all duration-200 hover:scale-105 hover:bg-brand-green-pale active:scale-95"
                        type="button"
                        aria-label="Berita berikutnya"
                        @click="geserKe(indexAktif + 1)"
                    >
                        <ChevronRight class="h-5 w-5" />
                    </button>
                </div>
            </PageContainer>
        </div>
    </section>
</template>
