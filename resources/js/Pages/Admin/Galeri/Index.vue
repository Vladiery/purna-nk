<script setup>
import { Head, Link, router } from "@inertiajs/vue3";
import { CalendarDays, ChevronDown, ChevronLeft, ChevronRight, Image as ImageIcon, MapPin, Plus, Search } from "@lucide/vue";
import { onBeforeUnmount, ref, watch } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    album: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    jumlahAlbum: { type: Number, default: 0 },
    jumlahFoto: { type: Number, default: 0 },
    jumlahKategori: { type: Object, default: () => ({}) },
    wilayah: { type: Array, default: () => [] },
    tahun: { type: Array, default: () => [] },
});

const kataKunci = ref(props.filters.q || "");
const wilayahAktif = ref(props.filters.wilayah || "");
const tahunAktif = ref(props.filters.tahun || "");
const kategoriAktif = ref(props.filters.kategori || "Semua");
const kategori = ["Semua", "Kegiatan", "Kenangan lama"];
let timer;

function terapkanFilter() {
    router.get(route("admin.galeri.index"), {
        q: kataKunci.value || undefined,
        wilayah: wilayahAktif.value || undefined,
        tahun: tahunAktif.value || undefined,
        kategori: kategoriAktif.value === "Semua" ? undefined : kategoriAktif.value,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

watch(kataKunci, () => {
    clearTimeout(timer);
    timer = setTimeout(terapkanFilter, 300);
});

onBeforeUnmount(() => clearTimeout(timer));

function pilihKategori(item) {
    kategoriAktif.value = item;
    terapkanFilter();
}

function formatTanggal(tanggal) {
    if (!tanggal) return "Tanggal belum tersedia";

    return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "short",
        year: "numeric",
    }).format(new Date(`${String(tanggal).slice(0, 10)}T00:00:00`));
}
</script>

<template>
    <Head title="Kelola Galeri" />

    <AdminLayout active-menu="galeri">
        <header class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[15px] text-[#829087]">Ruang pengelola <span class="px-1">â€º</span> <b class="text-[#315642]">Galeri</b></p>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <h1 class="admin-page-title text-[#153e2d]">Galeri</h1>
                    <span class="rounded-full bg-[#e1f2e8] px-3 py-1 text-[15px] font-bold text-[#25834f]">{{ jumlahAlbum }} album Â· {{ jumlahFoto }} foto</span>
                </div>
            </div>
            <Link :href="route('admin.galeri.create')" class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#ed941e] px-4 text-[15px] font-bold text-[#33220b] shadow-sm transition hover:bg-[#df8613]">
                <Plus class="h-4 w-4" /> Buat album
            </Link>
        </header>

        <div class="mb-4 grid gap-3 lg:grid-cols-[minmax(240px,1fr)_210px_170px]">
            <label class="flex h-12 items-center gap-3 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#829087]">
                <Search class="h-5 w-5 shrink-0" />
                <input v-model="kataKunci" class="w-full border-0 p-0 text-[15px] text-[#153e2d] outline-none placeholder:text-[#89978e] focus:ring-0" type="search" placeholder="Cari nama album..." />
            </label>
            <label class="flex h-12 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#456453]">
                <MapPin class="h-4 w-4 shrink-0 text-[#829087]" />
                <select v-model="wilayahAktif" class="w-full border-0 bg-transparent p-0 text-[15px] focus:ring-0" @change="terapkanFilter">
                    <option value="">Semua wilayah</option>
                    <option v-for="item in wilayah" :key="item" :value="item">{{ item }}</option>
                </select>
                <ChevronDown class="h-4 w-4 shrink-0" />
            </label>
            <label class="flex h-12 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#456453]">
                <CalendarDays class="h-4 w-4 shrink-0 text-[#829087]" />
                <select v-model="tahunAktif" class="w-full border-0 bg-transparent p-0 text-[15px] focus:ring-0" @change="terapkanFilter">
                    <option value="">Semua tahun</option>
                    <option v-for="item in tahun" :key="item" :value="item">Tahun {{ item }}</option>
                </select>
                <ChevronDown class="h-4 w-4 shrink-0" />
            </label>
        </div>

        <div class="mb-5 flex flex-wrap gap-2" aria-label="Filter kategori album">
            <button v-for="item in kategori" :key="item" class="inline-flex h-10 items-center gap-2 rounded-full border px-4 text-[15px] font-semibold transition" :class="kategoriAktif === item ? 'border-[#103f2d] bg-[#103f2d] text-white' : 'border-[#dce6df] bg-white text-[#566b5e] hover:border-[#9ab3a2]'" type="button" @click="pilihKategori(item)">
                {{ item }} <span class="text-xs opacity-70">{{ item === "Semua" ? jumlahAlbum : jumlahKategori[item] || 0 }}</span>
            </button>
        </div>

        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-[#cce9d7] bg-[#e9f7ee] px-4 py-3 text-[15px] font-semibold text-[#1c7547]" role="status">
            {{ $page.props.flash.success }}
        </div>

        <section v-if="album.data.length" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Daftar album galeri">
            <Link v-for="item in album.data" :key="item.id" :href="route('admin.galeri.edit', item.id)" class="group block min-w-0 overflow-hidden rounded-xl border border-[#dce8df] bg-[#123525] shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#176543]">
                <div class="relative grid h-[155px] place-items-center overflow-hidden bg-[#14523a]" :style="{ backgroundColor: item.kategori === 'Kenangan lama' ? '#c96d0b' : '#14523a', backgroundImage: 'repeating-linear-gradient(45deg,transparent 0 10px,rgba(255,255,255,.08) 11px 12px,transparent 13px 20px),repeating-linear-gradient(-45deg,transparent 0 10px,rgba(255,255,255,.08) 11px 12px,transparent 13px 20px)' }">
                    <img v-if="item.sampul" class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" :src="item.sampul" :alt="item.judul" />
                    <div v-else class="grid h-10 w-10 place-items-center rounded-md border border-white/30 text-white/45">
                        <ImageIcon class="h-7 w-7" aria-hidden="true" />
                    </div>
                    <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-semibold text-[#496152]">
                        <CalendarDays v-if="item.kategori === 'Kegiatan'" class="h-3 w-3" aria-hidden="true" />
                        <span v-else aria-hidden="true">&#10227;</span>
                        {{ item.kategori }}
                    </span>
                    <span class="absolute right-3 top-3 rounded-md bg-[#10271c]/90 px-2 py-1 text-[10px] font-semibold text-white"><ImageIcon class="mr-1 inline h-3 w-3" aria-hidden="true" />{{ item.fotos_count }}</span>
                </div>
                <div class="min-h-[70px] px-3.5 py-3 text-white">
                    <h2 class="line-clamp-2 text-xs font-semibold leading-relaxed">{{ item.judul }}</h2>
                    <p class="mt-1 text-[10px] text-[#a6c8b2]">
                        <span>{{ formatTanggal(item.tanggal_album) }}</span>
                        <span v-if="item.lokasi">Â· {{ item.lokasi }}</span>
                    </p>
                </div>
            </Link>
        </section>

        <section v-else class="rounded-2xl border border-dashed border-[#bfd1c3] bg-white px-5 py-14 text-center">
            <ImageIcon class="mx-auto h-9 w-9 text-[#7a9985]" aria-hidden="true" />
            <h2 class="admin-section-title mt-3 text-[#315b42]">{{ jumlahAlbum ? "Album tidak ditemukan" : "Belum ada album foto" }}</h2>
            <p class="mt-1 text-[15px] text-[#829087]">{{ jumlahAlbum ? "Coba ubah filter atau kata kunci pencarian." : "Tambahkan album dan foto untuk mulai mengisi galeri." }}</p>
            <Link v-if="!jumlahAlbum" :href="route('admin.galeri.create')" class="mt-4 inline-flex h-10 items-center gap-2 rounded-xl bg-[#ed941e] px-4 text-[15px] font-bold text-[#33220b]"><Plus class="h-4 w-4" /> Buat album</Link>
        </section>

        <footer v-if="album.data.length" class="mt-6 flex flex-wrap items-center justify-between gap-4 text-[15px] text-[#829087]">
            <p>Menampilkan {{ album.from || 0 }}â€“{{ album.to || 0 }} dari {{ album.total }} album</p>
            <nav class="flex items-center gap-2" aria-label="Halaman album">
                <Link v-if="album.prev_page_url" :href="album.prev_page_url" class="grid h-10 w-10 place-items-center rounded-xl border border-[#dfe8e2] bg-white hover:bg-[#f3f7f4]" aria-label="Halaman sebelumnya"><ChevronLeft class="h-4 w-4" /></Link>
                <span class="grid h-10 min-w-10 place-items-center rounded-xl bg-[#103f2d] px-3 font-bold text-white">{{ album.current_page }}</span>
                <Link v-if="album.next_page_url" :href="album.next_page_url" class="grid h-10 w-10 place-items-center rounded-xl border border-[#dfe8e2] bg-white hover:bg-[#f3f7f4]" aria-label="Halaman berikutnya"><ChevronRight class="h-4 w-4" /></Link>
            </nav>
        </footer>
    </AdminLayout>
</template>
