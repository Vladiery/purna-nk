<script setup>
import { computed, ref, watch } from "vue";
import { Link } from "@inertiajs/vue3";
import {
    Bookmark,
    Building2,
    CalendarDays,
    ChevronDown,
    Image as ImageIcon,
    Info,
    MapPin,
    Newspaper,
    Search,
} from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";

const props = defineProps({
    berita: {
        type: Array,
        default: () => [],
    },
});

const pencarian = ref("");
const kategoriAktif = ref("Semua berita");
const wilayahAktif = ref("Semua wilayah");
const urutanAktif = ref("terbaru");
const jumlahBeritaTampil = ref(4);

const jumlahPerKategori = computed(() =>
    props.berita.reduce((jumlah, item) => {
        jumlah[item.kategori] = (jumlah[item.kategori] || 0) + 1;

        return jumlah;
    }, {}),
);

const daftarKategori = computed(() => [
    { nama: "Semua berita", jumlah: props.berita.length },
    ...Object.entries(jumlahPerKategori.value).map(([nama, jumlah]) => ({ nama, jumlah })),
]);

const daftarWilayah = computed(() => [
    { nama: "Semua wilayah", jumlah: props.berita.length },
    ...Object.entries(
        props.berita.reduce((jumlah, item) => {
            if (item.lokasi) {
                jumlah[item.lokasi] = (jumlah[item.lokasi] || 0) + 1;
            }

            return jumlah;
        }, {}),
    ).map(([nama, jumlah]) => ({ nama, jumlah })),
]);

const beritaTerurut = computed(() =>
    [...props.berita].sort((beritaA, beritaB) => {
        const prioritasKategori = (berita) => {
            const kategori = berita.kategori?.toLocaleLowerCase("id-ID") || "";
            const tanggalRilis = new Date(berita.diterbitkan_pada || 0).getTime();
            const sekarang = Date.now();
            const dalamTujuhHari = tanggalRilis >= sekarang - 7 * 24 * 60 * 60 * 1000 && tanggalRilis <= sekarang;

            return kategori.includes("duka") && dalamTujuhHari ? 0 : 1;

        };
        const selisihPrioritas = prioritasKategori(beritaA) - prioritasKategori(beritaB);

        if (selisihPrioritas !== 0) {
            return selisihPrioritas;
        }

        const waktuA = new Date(beritaA.diterbitkan_pada || 0).getTime();
        const waktuB = new Date(beritaB.diterbitkan_pada || 0).getTime();

        return urutanAktif.value === "terlama" ? waktuA - waktuB : waktuB - waktuA;
    }),
);

const beritaTersaring = computed(() => {
    const kataKunci = pencarian.value.trim().toLocaleLowerCase("id-ID");

    return beritaTerurut.value.filter((item) => {
        const cocokKategori = kategoriAktif.value === "Semua berita" || item.kategori === kategoriAktif.value;
        const cocokWilayah = wilayahAktif.value === "Semua wilayah" || item.lokasi === wilayahAktif.value;
        const cocokKataKunci = [item.judul, item.ringkasan, item.isi, item.kategori, item.lokasi]
            .filter(Boolean)
            .some((teks) => teks.toLocaleLowerCase("id-ID").includes(kataKunci));

        return cocokKategori && cocokWilayah && cocokKataKunci;
    });
});

const beritaUnggulan = computed(() => beritaTersaring.value[0]);
const beritaLainnya = computed(() => beritaTersaring.value.slice(1, jumlahBeritaTampil.value + 1));
const beritaTerbaru = computed(() => beritaTerurut.value.slice(0, 3));

watch([pencarian, kategoriAktif, wilayahAktif], () => {
    jumlahBeritaTampil.value = 4;
});

function formatTanggal(tanggal, pendek = false) {
    if (!tanggal) {
        return "Tanggal belum tersedia";
    }

    const waktu = new Date(tanggal);

    if (Number.isNaN(waktu.getTime())) {
        return "Tanggal belum tersedia";
    }

    return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: pendek ? "short" : "long",
        year: "numeric",
    }).format(waktu);
}

function tampilkanBeritaLainnya() {
    jumlahBeritaTampil.value += 4;
}

function sembunyikanGambarGagal(event) {
    event.currentTarget.style.display = "none";
}
</script>

<template>
    <main class="min-h-[600px] bg-[#eff6f1] py-9 max-md:py-6">
        <PageContainer>
            <div class="animate-enter-up enter-delay-1 mb-7 flex items-center justify-between gap-4 border-b border-[#dce8df] pb-5">
                <p class="text-sm font-medium text-[#60736a]">
                    {{ beritaTersaring.length }} berita ditemukan
                </p>
                <label class="relative">
                    <span class="sr-only">Urutkan berita</span>
                    <select
                        v-model="urutanAktif"
                        class="appearance-none rounded-full border-0 bg-[#153e2e] py-2.5 pl-4 pr-10 text-sm font-semibold text-white shadow-sm focus:ring-2 focus:ring-[#e8891b]"
                    >
                        <option value="terbaru">Terbaru</option>
                        <option value="terlama">Terlama</option>
                    </select>
                    <ChevronDown class="pointer-events-none absolute top-1/2 right-3 h-4 w-4 -translate-y-1/2 text-white" />
                </label>
            </div>

            <div class="grid items-start gap-7 lg:grid-cols-[2fr_.98fr]">
                <section id="daftar-berita" aria-label="Daftar berita" class="min-w-0">
                    <Link
                        v-if="beritaUnggulan"
                        class="animate-enter-up enter-delay-2 group block overflow-hidden rounded-3xl border border-[#e1ebe4] bg-white p-0 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-md"
                        :href="`/berita/${beritaUnggulan.slug}`"
                    >
                        <div class="relative h-[255px] overflow-hidden bg-[#28533e] max-md:h-[210px]">
                            <img
                                v-if="beritaUnggulan.gambar"
                                class="absolute inset-0 block h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                :src="beritaUnggulan.gambar"
                                :alt="beritaUnggulan.judul"
                                @error="sembunyikanGambarGagal"
                            />
                            <template v-else>
                                <div class="absolute inset-0 bg-[#315a46]" />
                                <div
                                    class="absolute inset-0 bg-[#193f2e]/65"
                                    style="clip-path: polygon(0 0, 50% 48%, 100% 0, 100% 100%, 0 100%)"
                                />
                                <div
                                    class="absolute inset-0 bg-[#3d6953]/50"
                                    style="clip-path: polygon(0 0, 50% 48%, 100% 0)"
                                />
                                <div class="absolute inset-0 grid place-items-center">
                                    <div class="grid h-14 w-14 place-items-center rounded-lg border border-white/20 text-white/45">
                                        <ImageIcon class="h-7 w-7" aria-hidden="true" />
                                    </div>
                                </div>
                                <span class="absolute bottom-3 left-4 text-xs text-white/55">
                                    Area foto kegiatan
                                </span>
                            </template>
                            <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-white/90 px-3 py-1.5 text-xs font-semibold text-[#52685c]">
                                <CalendarDays class="h-3.5 w-3.5" aria-hidden="true" />
                                {{ beritaUnggulan.kategori }}
                            </span>
                            <time
                                class="absolute right-4 top-4 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-[#3d5147]"
                                :datetime="beritaUnggulan.diterbitkan_pada"
                            >
                                {{ formatTanggal(beritaUnggulan.diterbitkan_pada, true) }}
                            </time>
                        </div>

                        <div class="relative mx-5 -mt-12 rounded-2xl border border-[#edf0ed] bg-white p-6 shadow-lg max-md:mx-3 max-md:p-4">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#ee8a2a] px-3 py-1.5 text-xs font-bold text-white">
                                <Bookmark class="h-3.5 w-3.5 fill-current" aria-hidden="true" />
                                Berita utama
                            </span>
                            <h2 class="font-heading mt-3 text-2xl leading-snug font-bold text-[#1d2938] max-md:text-xl">
                                {{ beritaUnggulan.judul }}
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-[#738094]">
                                {{ beritaUnggulan.ringkasan }}
                            </p>
                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#edf0ed] pt-3 text-xs text-[#8291a5]">
                                <div class="flex flex-wrap items-center gap-4">
                                    <span v-if="beritaUnggulan.lokasi" class="inline-flex items-center gap-1.5">
                                        <MapPin class="h-3.5 w-3.5" aria-hidden="true" />
                                        {{ beritaUnggulan.lokasi }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <Building2 class="h-3.5 w-3.5" aria-hidden="true" />
                                        {{ beritaUnggulan.nama_penulis }}
                                    </span>
                                </div>
                                <span class="font-bold text-[#263243] transition group-hover:text-[#e8891b]">
                                    Baca selengkapnya
                                    <span aria-hidden="true">&#8599;</span>
                                </span>
                            </div>
                        </div>
                        <div class="h-4" />
                    </Link>

                    <div v-if="beritaLainnya.length" class="mt-7 grid gap-5 sm:grid-cols-2" data-aos="fade-up" data-aos-delay="100">
                        <Link
                            v-for="item in beritaLainnya"
                            :key="item.id"
                            class="group block overflow-hidden rounded-2xl border border-[#e1ebe4] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md"
                            :href="`/berita/${item.slug}`"
                        >
                            <div
                                class="relative h-[155px] overflow-hidden bg-[#2e5842]"
                                :class="item.kategori?.toLowerCase().includes('sakit') ? 'bg-[#d97c20]' : ''"
                            >
                                <img
                                    v-if="item.gambar"
                                    class="absolute inset-0 block h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                                    :src="item.gambar"
                                    :alt="item.judul"
                                    @error="sembunyikanGambarGagal"
                                />
                                <template v-else>
                                    <div class="absolute inset-0 bg-inherit" />
                                    <div
                                        class="absolute inset-0 bg-black/10"
                                        style="clip-path: polygon(0 0, 50% 45%, 100% 0, 100% 100%, 0 100%)"
                                    />
                                    <div class="absolute inset-0 grid place-items-center">
                                        <div class="grid h-11 w-11 place-items-center rounded-md border border-white/25 text-white/50">
                                            <ImageIcon class="h-5 w-5" aria-hidden="true" />
                                        </div>
                                    </div>
                                    <span class="absolute bottom-2 left-3 text-[10px] text-white/60">
                                        Area foto kegiatan
                                    </span>
                                </template>
                                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-[#52685c]">
                                    {{ item.kategori }}
                                </span>
                                <time
                                    class="absolute right-3 top-3 rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-[#3d5147]"
                                    :datetime="item.diterbitkan_pada"
                                >
                                    {{ formatTanggal(item.diterbitkan_pada, true) }}
                                </time>
                            </div>
                            <div class="flex min-h-[245px] flex-col p-4">
                                <h3 class="font-heading text-lg leading-snug font-bold text-[#1d2938]">
                                    {{ item.judul }}
                                </h3>
                                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-[#738094]">
                                    {{ item.ringkasan }}
                                </p>
                                <div class="mt-auto pt-4 text-xs text-[#8291a5]">
                                    <div class="flex flex-wrap items-center gap-3 border-t border-[#edf0ed] pt-3">
                                        <span v-if="item.lokasi" class="inline-flex items-center gap-1">
                                            <MapPin class="h-3.5 w-3.5" aria-hidden="true" />
                                            {{ item.lokasi }}
                                        </span>
                                        <span class="inline-flex items-center gap-1">
                                            <Building2 class="h-3.5 w-3.5" aria-hidden="true" />
                                            {{ item.jabatan_penulis || "Sekretariat" }}
                                        </span>
                                    </div>
                                    <span class="mt-3 inline-block font-bold text-[#263243] transition group-hover:text-[#e8891b]">
                                        Baca
                                        <span aria-hidden="true">&#8599;</span>
                                    </span>
                                </div>
                            </div>
                        </Link>
                    </div>

                    <button
                        v-if="beritaTersaring.length > beritaLainnya.length + 1"
                        class="mx-auto mt-7 block rounded-full bg-[#e5f0e9] px-5 py-2.5 text-xs font-bold text-[#477e61] transition hover:bg-[#d8e9de]"
                        type="button"
                        @click="tampilkanBeritaLainnya"
                    >
                        Tampilkan lebih banyak
                    </button>

                    <div
                        v-if="!beritaTersaring.length"
                        class="rounded-3xl border border-dashed border-[#b8ccbe] bg-white/60 px-5 py-12 text-center"
                    >
                        <Newspaper class="mx-auto h-9 w-9 text-[#7c9a86]" aria-hidden="true" />
                        <h2 class="mt-3 font-semibold text-[#174a35]">Berita tidak ditemukan</h2>
                        <p class="mt-1 text-sm text-[#718078]">
                            Coba kata kunci atau filter yang berbeda.
                        </p>
                    </div>
                </section>

                <aside class="animate-enter-up enter-delay-3 space-y-5" aria-label="Pencarian dan filter berita">
                    <section id="cari-berita" class="rounded-2xl border border-[#e1ebe4] bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-[#1d2938]">Cari berita</h2>
                        <label class="mt-3 flex min-h-10 items-center gap-2 rounded-full bg-[#17231d] px-3 text-white">
                            <Search class="h-4 w-4 shrink-0 text-[#94a5b8]" aria-hidden="true" />
                            <span class="sr-only">Cari judul atau isi berita</span>
                            <input
                                v-model="pencarian"
                                class="w-full border-0 bg-transparent p-0 text-xs text-white placeholder:text-[#8492a2] focus:ring-0"
                                type="search"
                                placeholder="Cari judul atau isi"
                            />
                        </label>
                    </section>

                    <section id="kategori-berita" class="rounded-2xl border border-[#e1ebe4] bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-[#1d2938]">Kategori</h2>
                        <div class="mt-3 space-y-2.5">
                            <button
                                v-for="kategori in daftarKategori"
                                :key="kategori.nama"
                                class="flex w-full items-center gap-2.5 text-left text-sm transition hover:text-[#174a35]"
                                :class="kategoriAktif === kategori.nama ? 'font-semibold text-[#3d4a5a]' : 'text-[#7b8798]'"
                                type="button"
                                @click="kategoriAktif = kategori.nama"
                            >
                                <span
                                    class="h-3 w-3 shrink-0 rounded-full border-2"
                                    :class="kategoriAktif === kategori.nama ? 'border-[#f18a2a] bg-[#f18a2a] ring-2 ring-[#fce5cf]' : 'border-[#f18a2a]'"
                                />
                                <span class="flex-1">{{ kategori.nama }}</span>
                                <span class="text-xs text-[#91a0b3]">{{ kategori.jumlah }}</span>
                            </button>
                        </div>
                    </section>

                    <section id="wilayah-berita" class="rounded-2xl border border-[#e1ebe4] bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-[#1d2938]">Wilayah</h2>
                        <div class="mt-3 space-y-2.5">
                            <button
                                v-for="wilayah in daftarWilayah"
                                :key="wilayah.nama"
                                class="flex w-full items-center gap-2.5 text-left text-sm transition hover:text-[#174a35]"
                                :class="wilayahAktif === wilayah.nama ? 'font-semibold text-[#3d4a5a]' : 'text-[#7b8798]'"
                                type="button"
                                @click="wilayahAktif = wilayah.nama"
                            >
                                <span
                                    class="h-3 w-3 shrink-0 rounded-full border-2"
                                    :class="wilayahAktif === wilayah.nama ? 'border-[#f18a2a] bg-[#f18a2a] ring-2 ring-[#fce5cf]' : 'border-[#f18a2a]'"
                                />
                                <span class="flex-1">{{ wilayah.nama }}</span>
                                <span class="text-xs text-[#91a0b3]">{{ wilayah.jumlah }}</span>
                            </button>
                            <p v-if="daftarWilayah.length === 1" class="pl-[22px] text-xs text-[#91a0b3]">
                                Wilayah berita belum dicantumkan.
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-[#e1ebe4] bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-[#1d2938]">Berita terbaru</h2>
                        <div class="mt-3 divide-y divide-dashed divide-[#e4e9ef]">
                            <div
                                v-for="(item, index) in beritaTerbaru"
                                :key="item.id"
                                class="flex gap-3 py-3 first:pt-0 last:pb-0"
                            >
                                <div
                                    class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-xl text-white"
                                    :class="index === 1 ? 'bg-[#df8127]' : 'bg-[#20513a]'"
                                >
                                    <img
                                        v-if="item.gambar"
                                        class="block h-full w-full rounded-xl object-cover"
                                        :src="item.gambar"
                                        :alt="item.judul"
                                        @error="sembunyikanGambarGagal"
                                    />
                                    <ImageIcon v-else class="h-4 w-4 text-white/50" aria-hidden="true" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <Link
                                        class="line-clamp-2 min-w-0 text-xs font-semibold text-[#374457] transition hover:text-[#e8891b]"
                                        :href="`/berita/${item.slug}`"
                                    >
                                        {{ item.judul }}
                                    </Link>
                                    <time class="mt-1 block text-[10px] text-[#91a0b3]" :datetime="item.diterbitkan_pada">
                                        {{ formatTanggal(item.diterbitkan_pada, true) }}
                                    </time>
                                </div>
                            </div>
                            <p v-if="!beritaTerbaru.length" class="py-3 text-sm text-[#91a0b3]">
                                Belum ada berita terbit.
                            </p>
                        </div>
                    </section>
                </aside>
            </div>

            <div class="mt-10 flex items-start gap-3 rounded-2xl border border-dashed border-[#b6d0bc] bg-[#e8f1e9] px-5 py-4 text-sm leading-relaxed text-[#61766a]" data-aos="fade-up">
                <Info class="mt-0.5 h-4 w-4 shrink-0 text-[#e8891b]" aria-hidden="true" />
                <p>
                    Berita diisi oleh sekretariat, bagian keanggotaan, dan koordinator wilayah.
                    Punya kabar untuk disampaikan? Hubungi koordinator wilayah Anda.
                </p>
            </div>
        </PageContainer>
    </main>
</template>
