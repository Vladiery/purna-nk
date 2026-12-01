<script setup>
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { computed, ref, watch } from "vue";
import { CalendarDays, ChevronDown, MapPin, Newspaper, Pencil, Search, Trash2 } from "@lucide/vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    berita: { type: Array, default: () => [] },
    filtros: { type: Object, default: () => ({}) },
    jumlahKategori: { type: Object, required: true },
    wilayah: { type: Array, default: () => [] },
    tahun: { type: Array, default: () => [] },
});

const kataKunci = ref(props.filtros.q || "");
const wilayahAktif = ref(props.filtros.wilayah || "");
const tahunAktif = ref(props.filtros.tahun || "");
const kategoriAktif = ref(props.filtros.kategori || "Semua");
const modePilihBerita = ref(false);
const beritaTerpilih = ref([]);
const semuaBeritaTerpilih = computed(() =>
    props.berita.length > 0 && props.berita.every((item) => beritaTerpilih.value.includes(item.id))
);
const kelompokBerita = computed(() =>
    props.berita.reduce((kelompok, item, index) => {
        const urutanKelompok = Math.floor(index / 50);

        if (!kelompok[urutanKelompok]) {
            kelompok[urutanKelompok] = {
                awal: urutanKelompok * 50 + 1,
                akhir: Math.min((urutanKelompok + 1) * 50, props.berita.length),
                items: [],
            };
        }

        kelompok[urutanKelompok].items.push(item);

        return kelompok;
    }, [])
);
const formHapusBatch = useForm({ ids: [] });
let timer;

const kategori = computed(() => ["Semua", "Duka", "Sakit", "Acara", "Informasi", "Draf"]);

function ubahModePilihBerita() {
    modePilihBerita.value = !modePilihBerita.value;
    beritaTerpilih.value = [];
}

function pilihSemuaBerita(event) {
    const semuaIdBerita = props.berita.map((item) => item.id);

    beritaTerpilih.value = event.target.checked
        ? [...new Set([...beritaTerpilih.value, ...semuaIdBerita])]
        : beritaTerpilih.value.filter((id) => !semuaIdBerita.includes(id));
}

async function hapusBeritaTerpilih() {
    const ids = [...beritaTerpilih.value];

    if (ids.length === 0) {
        return;
    }

    const dikonfirmasi = await confirmAction({
        title: "Hapus berita terpilih?",
        message: `${ids.length} berita dan gambar terkait akan dihapus permanen.`,
        confirmLabel: "Ya, hapus berita",
    });
    if (!dikonfirmasi) {
        return;
    }

    formHapusBatch.ids = ids;
    formHapusBatch.delete(route("admin.berita.batch-destroy"), {
        preserveScroll: true,
        onSuccess: () => {
            beritaTerpilih.value = [];
            modePilihBerita.value = false;
            formHapusBatch.reset();
        },
    });
}

function terapkanFilter() {
    router.get(route("admin.berita.index"), {
        q: kataKunci.value || undefined,
        wilayah: wilayahAktif.value || undefined,
        tahun: tahunAktif.value || undefined,
        kategori: kategoriAktif.value === "Semua" ? undefined : kategoriAktif.value,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

watch(kataKunci, () => {
    clearTimeout(timer);
    timer = setTimeout(() => terapkanFilter(), 300);
});

function pilihKategori(item) {
    kategoriAktif.value = item;
    terapkanFilter();
}

function tanggal(tanggalBerita) {
    return new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "short", year: "numeric" }).format(new Date(`${tanggalBerita}T00:00:00`));
}
</script>

<template>
    <Head title="Kelola Berita" />
    <AdminLayout active-menu="berita">
        <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[15px] text-[#829087]">Ruang pengelola <span class="px-1">â€º</span> <b class="text-[#315642]">Berita</b></p>
                <div class="mt-2 flex items-center gap-3"><h1 class="admin-page-title text-[#153e2d]">Berita</h1><span class="rounded-full bg-[#e1f2e8] px-3 py-1 text-[15px] font-bold text-[#25834f]">{{ berita.length }} berita</span></div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-11 items-center rounded-xl border border-[#dbe5de] bg-white px-4 text-[15px] font-semibold text-[#456453] transition hover:bg-[#f3f7f4]" type="button" @click="ubahModePilihBerita">{{ modePilihBerita ? 'Selesai memilih' : 'Pilih berita' }}</button>
                <Link :href="route('admin.berita.create')" class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#ed941e] px-4 text-[15px] font-bold text-[#33220b] shadow-sm transition hover:bg-[#df8613]"><Pencil class="h-4 w-4" />Tulis berita</Link>
            </div>
        </header>

        <div class="mb-4 grid gap-3 lg:grid-cols-[minmax(240px,1fr)_210px_170px]">
            <label class="flex h-12 items-center gap-3 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#829087]"><Search class="h-5 w-5 shrink-0"/><input v-model="kataKunci" class="w-full border-0 p-0 text-[15px] text-[#153e2d] outline-none placeholder:text-[#89978e] focus:ring-0" type="search" placeholder="Cari judul berita..." /></label>
            <label class="flex h-12 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#456453]"><MapPin class="h-4 w-4 shrink-0 text-[#829087]"/><select v-model="wilayahAktif" class="w-full border-0 bg-transparent p-0 text-[15px] focus:ring-0" @change="terapkanFilter()"><option value="">Semua wilayah</option><option value="Pusat">Pusat</option><option v-for="item in wilayah" :key="item" :value="item">{{ item }}</option></select><ChevronDown class="h-4 w-4 shrink-0"/></label>
            <label class="flex h-12 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#456453]"><CalendarDays class="h-4 w-4 shrink-0 text-[#829087]"/><select v-model="tahunAktif" class="w-full border-0 bg-transparent p-0 text-[15px] focus:ring-0" @change="terapkanFilter()"><option value="">Semua tahun</option><option v-for="item in tahun" :key="item" :value="item">Tahun {{ item }}</option></select><ChevronDown class="h-4 w-4 shrink-0"/></label>
        </div>

        <div class="mb-5 flex flex-wrap gap-2" aria-label="Filter kategori berita">
            <button v-for="item in kategori" :key="item" class="inline-flex h-10 items-center gap-2 rounded-full border px-4 text-[15px] font-semibold transition" :class="kategoriAktif === item ? 'border-[#103f2d] bg-[#103f2d] text-white' : 'border-[#dce6df] bg-white text-[#566b5e] hover:border-[#9ab3a2]'" type="button" @click="pilihKategori(item)">{{ item }} <span class="text-xs opacity-70">{{ jumlahKategori[item] || 0 }}</span></button>
        </div>

        <div v-if="beritaTerpilih.length" class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#f0d2ce] bg-[#fff8f7] px-4 py-3">
            <span class="text-sm font-semibold text-[#7f3d36]">{{ beritaTerpilih.length }} berita dipilih</span>
            <button class="grid h-10 w-10 place-items-center rounded-lg border border-[#e7c4c0] bg-white text-[#a3342c] transition hover:bg-[#fff0ee] disabled:cursor-wait disabled:opacity-60" type="button" aria-label="Hapus berita yang dipilih" title="Hapus berita yang dipilih" :disabled="formHapusBatch.processing" @click="hapusBeritaTerpilih"><Trash2 class="h-4 w-4" aria-hidden="true" /></button>
        </div>

        <section class="overflow-hidden rounded-[24px] border border-[#dfe8e2] bg-white shadow-[0_2px_8px_rgba(20,61,43,.04)]" aria-label="Daftar berita">
            <div v-if="berita.length" class="max-h-[640px] overflow-auto">
                <table class="w-full min-w-[880px] border-collapse text-left">
                    <thead class="sticky top-0 z-10 bg-white text-xs font-bold tracking-[.08em] text-[#829087]"><tr class="border-b border-[#dfe8e2]"><th v-if="modePilihBerita" class="w-12 px-4 py-4"><input type="checkbox" class="rounded border-[#cbd8ce] text-[#176b49] focus:ring-[#176b49]" aria-label="Pilih semua berita" :checked="semuaBeritaTerpilih" @change="pilihSemuaBerita" /></th><th class="px-6 py-4">JUDUL</th><th class="px-4 py-4">KATEGORI</th><th class="px-4 py-4">WILAYAH</th><th class="px-4 py-4">TANGGAL</th><th class="px-4 py-4">STATUS</th><th class="px-6 py-4 text-right">AKSI</th></tr></thead>
                    <tbody>
                        <template v-for="kelompok in kelompokBerita" :key="kelompok.awal">
                        <tr class="border-y border-[#dce8df] bg-[#f3f8f4]"><td :colspan="modePilihBerita ? 7 : 6" class="px-6 py-2.5 text-xs font-extrabold tracking-[.1em] text-[#2c6a49]">BERITA {{ kelompok.awal }}&ndash;{{ kelompok.akhir }}</td></tr>
                        <tr v-for="item in kelompok.items" :key="item.id" class="border-b border-[#e5ece7] last:border-0 hover:bg-[#fbfdfb]">
                            <td v-if="modePilihBerita" class="px-4 py-4"><input v-model="beritaTerpilih" type="checkbox" :value="item.id" class="rounded border-[#cbd8ce] text-[#176b49] focus:ring-[#176b49]" :aria-label="`Pilih berita ${item.judul}`" /></td>
                            <td class="max-w-[440px] px-6 py-4"><div class="text-[15px] font-semibold leading-snug text-[#214b36]">{{ item.judul }} <span v-if="item.prioritasDukaAktif" class="ml-1 text-xs font-bold text-[#b8791a]">ðŸ“Œ Prioritas 7 hari</span></div></td>
                            <td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold" :class="{ 'bg-[#fbe8e6] text-[#ae463e]': item.kategori === 'Duka', 'bg-[#fff0dc] text-[#a96513]': item.kategori === 'Sakit', 'bg-[#e3f3e9] text-[#24794a]': item.kategori === 'Acara', 'bg-[#e7eff8] text-[#47729a]': item.kategori === 'Informasi' }">{{ item.kategori }}</span></td>
                            <td class="px-4 py-4 text-[15px] text-[#718479]">{{ item.wilayah }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-[15px] text-[#718479]">{{ tanggal(item.tanggal) }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-[15px] text-[#718479]"><span class="mr-2 inline-block h-2.5 w-2.5 rounded-full align-middle" :class="item.status === 'terbit' ? 'bg-[#2da168]' : 'bg-[#b6c0ba]'"/>{{ item.status === 'terbit' ? 'Terbit' : 'Draf' }}</td>
                            <td class="px-6 py-4 text-right"><Link :href="route('admin.berita.edit', item.id)" class="inline-flex items-center gap-1.5 text-[15px] font-bold text-[#24794a] hover:text-[#164b35]"><Pencil class="h-4 w-4"/>Ubah</Link></td>
                        </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div v-else class="grid min-h-64 place-items-center px-6 text-center"><div><Newspaper class="mx-auto h-9 w-9 text-[#93a59a]"/><h2 class="admin-section-title mt-3">Belum ada berita</h2><p class="mt-1 text-[15px] text-[#77877d]">Ubah filter pencarian atau buat berita pertama.</p><Link :href="route('admin.berita.create')" class="mt-4 inline-flex rounded-xl bg-[#ed941e] px-4 py-2 font-semibold text-[#33220b]">Tulis berita</Link></div></div>
            <footer class="flex flex-wrap items-center justify-between gap-4 border-t border-[#e4ebe6] px-7 py-4 text-[15px] text-[#829087]"><p>Menampilkan seluruh {{ berita.length }} berita <span class="hidden sm:inline">&middot; Gulir daftar untuk melihat kelompok berikutnya</span></p><span class="rounded-full bg-[#eef5f0] px-3 py-1 text-xs font-semibold text-[#47735b]">Per 50 berita</span></footer>
        </section>
    </AdminLayout>
</template>
