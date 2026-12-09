<script setup>
import { computed, ref } from "vue";
import { Link } from "@inertiajs/vue3";
import { CalendarDays, Image as ImageIcon, Search } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";

const props = defineProps({
    album: {
        type: Array,
        default: () => [],
    },
});

const tahunAktif = ref("Semua tahun");
const kategoriAktif = ref("Semua");
const pencarian = ref("");

function tahunAlbum(album) {
    return String(album.tanggal_album || "").slice(0, 4);
}

const daftarTahun = computed(() => [
    { nama: "Semua tahun", jumlah: props.album.length },
    ...Object.entries(
        props.album.reduce((jumlah, item) => {
            const tahun = tahunAlbum(item);
            jumlah[tahun] = (jumlah[tahun] || 0) + 1;

            return jumlah;
        }, {}),
    )
        .sort(([tahunA], [tahunB]) => Number(tahunB) - Number(tahunA))
        .map(([nama, jumlah]) => ({ nama, jumlah })),
]);

const daftarKategori = computed(() => [
    { nama: "Semua", jumlah: props.album.length },
    ...Object.entries(
        props.album.reduce((jumlah, item) => {
            jumlah[item.kategori] = (jumlah[item.kategori] || 0) + 1;

            return jumlah;
        }, {}),
    ).map(([nama, jumlah]) => ({ nama, jumlah })),
]);

const albumTersaring = computed(() => {
    const kataKunci = pencarian.value.trim().toLocaleLowerCase("id-ID");

    return props.album.filter((item) => {
        const cocokTahun = tahunAktif.value === "Semua tahun" || tahunAlbum(item) === tahunAktif.value;
        const cocokKategori = kategoriAktif.value === "Semua" || item.kategori === kategoriAktif.value;
        const cocokPencarian = [item.judul, item.lokasi, item.kategori]
            .filter(Boolean)
            .some((teks) => teks.toLocaleLowerCase("id-ID").includes(kataKunci));

        return cocokTahun && cocokKategori && cocokPencarian;
    });
});

const jumlahFoto = computed(() =>
    albumTersaring.value.reduce((total, item) => total + Number(item.fotos_count || 0), 0),
);

const albumPerTahun = computed(() => {
    const grup = albumTersaring.value.reduce((hasil, item) => {
        const tahun = tahunAlbum(item);
        hasil[tahun] ??= [];
        hasil[tahun].push(item);

        return hasil;
    }, {});

    return Object.entries(grup)
        .sort(([tahunA], [tahunB]) => Number(tahunB) - Number(tahunA))
        .map(([tahun, album]) => ({
            tahun,
            album,
            jumlahFoto: album.reduce((total, item) => total + Number(item.fotos_count || 0), 0),
        }));
});

function formatTanggal(tanggal) {
    if (!tanggal || Number.isNaN(new Date(tanggal).getTime())) {
        return "Tanggal belum tersedia";
    }

    return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "short",
        year: "numeric",
    }).format(new Date(tanggal));
}
</script>

<template>
    <main id="daftar-album" class="min-h-[650px] bg-[#eff6f1] pb-14 pt-5 max-md:pt-4">
        <PageContainer>
            <section v-if="album.length" class="animate-enter-up enter-delay-2 rounded-2xl border border-[#e2ece5] bg-white px-5 py-4 shadow-sm max-md:px-4">
                <div id="filter-tahun" class="flex flex-wrap items-center gap-x-3 gap-y-2 border-b border-[#edf1ed] pb-3">
                    <span class="w-[72px] text-[10px] font-bold uppercase tracking-wide text-[#c9793d]">Tahun</span>
                    <div class="flex flex-1 flex-wrap gap-x-4 gap-y-2">
                        <button
                            v-for="tahun in daftarTahun"
                            :key="tahun.nama"
                            class="text-xs transition hover:text-[#174a35]"
                            :class="tahunAktif === tahun.nama ? 'font-semibold text-[#364758]' : 'text-[#8591a0]'"
                            type="button"
                            @click="tahunAktif = tahun.nama"
                        >
                            {{ tahun.nama }} <span class="text-[10px] text-[#a8b3be]">{{ tahun.jumlah }}</span>
                        </button>
                    </div>
                </div>

                <div id="filter-kategori" class="flex flex-wrap items-center gap-x-3 gap-y-3 pt-3">
                    <span class="w-[72px] text-[10px] font-bold uppercase tracking-wide text-[#c9793d]">Kategori</span>
                    <div class="flex flex-1 flex-wrap gap-x-4 gap-y-2">
                        <button
                            v-for="kategori in daftarKategori"
                            :key="kategori.nama"
                            class="text-xs transition hover:text-[#174a35]"
                            :class="kategoriAktif === kategori.nama ? 'font-semibold text-[#364758]' : 'text-[#8591a0]'"
                            type="button"
                            @click="kategoriAktif = kategori.nama"
                        >
                            {{ kategori.nama }} <span class="text-[10px] text-[#a8b3be]">{{ kategori.jumlah }}</span>
                        </button>
                    </div>
                    <label class="w-full sm:ml-auto sm:w-[255px]">
                        <span class="mb-1 block text-[10px] font-medium text-[#64736a]">Cari album</span>
                        <span class="flex h-8 items-center gap-2 rounded-full border border-[#dce8df] bg-[#f1f7f3] px-3 text-[#315642]">
                            <Search class="h-3.5 w-3.5 shrink-0 text-[#74877c]" aria-hidden="true" />
                            <span class="sr-only">Cari nama album</span>
                            <input
                                v-model="pencarian"
                                class="w-full border-0 bg-transparent p-0 text-[11px] text-[#214b36] placeholder:text-[#91a097] focus:ring-0"
                                type="search"
                                placeholder="Cari nama album"
                            />
                        </span>
                    </label>
                </div>
            </section>

            <p v-if="album.length" class="mt-6 text-[11px] text-[#849087]">
                {{ albumTersaring.length }} album, {{ jumlahFoto }} foto
            </p>

            <div v-if="albumPerTahun.length" class="animate-enter-up enter-delay-3 mt-4 space-y-10">
                <section v-for="grup in albumPerTahun" :key="grup.tahun">
                    <div class="mb-4 flex items-center gap-3">
                        <h2 class="font-heading text-xl font-bold text-[#174a35]">{{ grup.tahun }}</h2>
                        <span class="h-px flex-1 bg-[#d5e4d9]" />
                        <span class="rounded-full bg-[#174a35] px-3 py-1 text-[10px] font-semibold text-white">
                            {{ grup.album.length }} album, {{ grup.jumlahFoto }} foto
                        </span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Link
                            v-for="item in grup.album"
                            :key="item.id"
                            :href="route('galeri.show', item.slug)"
                            class="group block overflow-hidden rounded-xl border border-[#dce8df] bg-[#123525] shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#176543]"
                        >
                            <div
                                class="relative grid h-[155px] place-items-center overflow-hidden bg-[#14523a]"
                                :style="{
                                    backgroundColor: item.kategori === 'Kenangan lama' ? '#c96d0b' : '#14523a',
                                    backgroundImage: 'repeating-linear-gradient(45deg,transparent 0 10px,rgba(255,255,255,.08) 11px 12px,transparent 13px 20px),repeating-linear-gradient(-45deg,transparent 0 10px,rgba(255,255,255,.08) 11px 12px,transparent 13px 20px)',
                                }"
                            >
                                <img
                                    v-if="item.sampul"
                                    class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                    :src="item.sampul"
                                    :alt="item.judul"
                                />
                                <div v-else class="grid h-10 w-10 place-items-center rounded-md border border-white/30 text-white/45">
                                    <ImageIcon class="h-7 w-7" aria-hidden="true" />
                                </div>
                                <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-semibold text-[#496152]">
                                    <CalendarDays v-if="item.kategori === 'Kegiatan'" class="h-3 w-3" aria-hidden="true" />
                                    <span v-else aria-hidden="true">&#10227;</span>
                                    {{ item.kategori }}
                                </span>
                                <span class="absolute right-3 top-3 rounded-md bg-[#10271c]/90 px-2 py-1 text-[10px] font-semibold text-white">
                                    <ImageIcon class="mr-1 inline h-3 w-3" aria-hidden="true" />
                                    {{ item.fotos_count }}
                                </span>
                            </div>
                            <div class="min-h-[70px] px-3.5 py-3 text-white">
                                <h3 class="line-clamp-2 text-xs font-semibold leading-relaxed">{{ item.judul }}</h3>
                                <p class="mt-1 text-[10px] text-[#a6c8b2]">
                                    {{ formatTanggal(item.tanggal_album) }}
                                    <span v-if="item.lokasi"> · {{ item.lokasi }}</span>
                                </p>
                            </div>
                        </Link>
                    </div>
                </section>
            </div>

            <div v-else class="mt-7 rounded-2xl border border-dashed border-[#bfd1c3] bg-white/70 px-5 py-14 text-center">
                <ImageIcon class="mx-auto h-8 w-8 text-[#7a9985]" aria-hidden="true" />
                <h2 class="mt-3 font-semibold text-[#315b42]">
                    {{ album.length ? "Album tidak ditemukan" : "Belum ada album foto" }}
                </h2>
                <p class="mt-1 text-sm text-[#829087]">
                    {{ album.length ? "Coba ubah tahun, kategori, atau kata kunci pencarian." : "Galeri akan tampil di sini setelah Anda menambahkan album dan foto." }}
                </p>
            </div>
        </PageContainer>
    </main>
</template>
