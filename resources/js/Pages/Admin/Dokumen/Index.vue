<script setup>
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { ChevronLeft, ChevronRight, Download, FileText, Pencil, Plus, Search, Trash2 } from "@lucide/vue";
import { computed, onBeforeUnmount, ref, watch } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    dokumen: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    jumlahDokumen: { type: Number, default: 0 },
    jumlahDitampilkan: { type: Number, default: 0 },
    jumlahKategori: { type: Object, default: () => ({}) },
    kategori: { type: Array, default: () => [] },
});

const kataKunci = ref(props.filters.q || "");
const kategoriAktif = ref(props.filters.kategori || "Semua");
const tampilanAktif = ref(props.filters.tampilan || "");
const modePilihDokumen = ref(false);
const dokumenTerpilih = ref([]);
const semuaDokumenDiHalamanTerpilih = computed(() =>
    props.dokumen.data.length > 0 && props.dokumen.data.every((item) => dokumenTerpilih.value.includes(item.id))
);
const formHapusBatch = useForm({ ids: [] });
let timer;

function ubahModePilihDokumen() {
    modePilihDokumen.value = !modePilihDokumen.value;
    dokumenTerpilih.value = [];
}

function pilihSemuaDokumenDiHalaman(event) {
    const idDiHalaman = props.dokumen.data.map((item) => item.id);

    dokumenTerpilih.value = event.target.checked
        ? [...new Set([...dokumenTerpilih.value, ...idDiHalaman])]
        : dokumenTerpilih.value.filter((id) => !idDiHalaman.includes(id));
}

async function hapusDokumenTerpilih() {
    const ids = [...dokumenTerpilih.value];

    if (ids.length === 0) {
        return;
    }

    const dikonfirmasi = await confirmAction({
        title: "Hapus dokumen terpilih?",
        message: `${ids.length} dokumen dan berkasnya akan dihapus permanen.`,
        confirmLabel: "Ya, hapus dokumen",
    });
    if (!dikonfirmasi) {
        return;
    }

    formHapusBatch.ids = ids;
    formHapusBatch.delete(route("admin.dokumen.batch-destroy"), {
        preserveScroll: true,
        onSuccess: () => {
            dokumenTerpilih.value = [];
            modePilihDokumen.value = false;
            formHapusBatch.reset();
        },
    });
}

function terapkanFilter() {
    router.get(route("admin.dokumen.index"), {
        q: kataKunci.value || undefined,
        kategori: kategoriAktif.value === "Semua" ? undefined : kategoriAktif.value,
        tampilan: tampilanAktif.value || undefined,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

watch(kataKunci, () => {
    clearTimeout(timer);
    timer = setTimeout(terapkanFilter, 300);
});

onBeforeUnmount(() => clearTimeout(timer));

function formatUkuran(ukuran) {
    if (ukuran < 1024 * 1024) {
        return `${Math.max(1, Math.round(ukuran / 1024))} KB`;
    }

    return `${new Intl.NumberFormat("id-ID", { maximumFractionDigits: 1 }).format(ukuran / (1024 * 1024))} MB`;
}

function formatTanggal(tanggal) {
    if (!tanggal) return "—";

    return new Intl.DateTimeFormat("id-ID", { day: "2-digit", month: "short", year: "numeric" })
        .format(new Date(`${String(tanggal).slice(0, 10)}T00:00:00`));
}

function segeraBerakhir(tanggal) {
    if (!tanggal) return false;

    const hariTersisa = (new Date(`${String(tanggal).slice(0, 10)}T00:00:00`) - new Date(new Date().toDateString())) / 86400000;

    return hariTersisa >= 0 && hariTersisa <= 30;
}

function formatKategori(kategori) {
    return kategori === "ART" ? "bg-[#e6eef6] text-[#2f5f8a]"
        : kategori === "Produk hukum" ? "bg-[#efe6f6] text-[#6a3f8a]"
            : kategori === "Legalitas" ? "bg-[#fdecd6] text-[#a45a07]"
                : "bg-[#e1f3e8] text-[#1f7a49]";
}

function ubahTampilan(item) {
    router.patch(route("admin.dokumen.visibility", item.id), {
        ditampilkan: !item.ditampilkan,
    }, { preserveScroll: true });
}
</script>

<template>
    <Head title="Kelola Dokumen" />

    <AdminLayout active-menu="dokumen">
        <header class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[15px] text-[#829087]">Ruang pengelola <span class="px-1">›</span> <b class="text-[#315642]">Dokumen</b></p>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <h1 class="admin-page-title text-[#153e2d]">Dokumen</h1>
                    <span class="rounded-full bg-[#e1f2e8] px-3 py-1 text-[15px] font-bold text-[#25834f]">{{ jumlahDokumen }} dokumen</span>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-11 items-center rounded-xl border border-[#dbe5de] bg-white px-4 text-[15px] font-semibold text-[#456453] transition hover:bg-[#f3f7f4]" type="button" @click="ubahModePilihDokumen">{{ modePilihDokumen ? 'Selesai memilih' : 'Pilih dokumen' }}</button>
                <Link :href="route('admin.dokumen.create')" class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#ed941e] px-4 text-[15px] font-bold text-[#33220b] shadow-sm transition hover:bg-[#df8613]"><Plus class="h-4 w-4" /> Unggah dokumen</Link>
            </div>
        </header>

        <div class="mb-4 grid gap-3 lg:grid-cols-[minmax(240px,1fr)_220px]">
            <label class="flex h-12 items-center gap-3 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#829087]"><Search class="h-5 w-5 shrink-0" /><span class="sr-only">Cari dokumen</span><input v-model="kataKunci" class="w-full border-0 p-0 text-[15px] text-[#153e2d] outline-none placeholder:text-[#89978e] focus:ring-0" type="search" placeholder="Cari judul atau nomor dokumen..." /></label>
            <label class="flex h-12 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#456453]"><span class="text-[15px] text-[#829087]">Tampilan</span><select v-model="tampilanAktif" class="ml-auto border-0 bg-transparent p-0 text-[15px] focus:ring-0" @change="terapkanFilter"><option value="">Semua dokumen</option><option value="tampil">Tampil di situs</option><option value="disembunyikan">Disembunyikan</option></select></label>
        </div>

        <div class="mb-5 flex flex-wrap gap-2" aria-label="Filter kategori dokumen">
            <button v-for="item in ['Semua', ...kategori]" :key="item" class="inline-flex h-10 items-center gap-2 rounded-full border px-4 text-[15px] font-semibold transition" :class="kategoriAktif === item ? 'border-[#103f2d] bg-[#103f2d] text-white' : 'border-[#dce6df] bg-white text-[#566b5e] hover:border-[#9ab3a2]'" type="button" @click="kategoriAktif = item; terapkanFilter()">
                {{ item }} <span class="text-xs opacity-70">{{ item === 'Semua' ? jumlahDokumen : jumlahKategori[item] || 0 }}</span>
            </button>
        </div>

        <div v-if="dokumenTerpilih.length" class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#f0d2ce] bg-[#fff8f7] px-4 py-3">
            <span class="text-sm font-semibold text-[#7f3d36]">{{ dokumenTerpilih.length }} dokumen dipilih</span>
            <button class="grid h-10 w-10 place-items-center rounded-lg border border-[#e7c4c0] bg-white text-[#a3342c] transition hover:bg-[#fff0ee] disabled:cursor-wait disabled:opacity-60" type="button" aria-label="Hapus dokumen yang dipilih" title="Hapus dokumen yang dipilih" :disabled="formHapusBatch.processing" @click="hapusDokumenTerpilih"><Trash2 class="h-4 w-4" aria-hidden="true" /></button>
        </div>

        <section class="overflow-hidden rounded-[24px] border border-[#dfe8e2] bg-white shadow-[0_2px_8px_rgba(20,61,43,.04)]" aria-label="Daftar dokumen">
            <div v-if="dokumen.data.length" class="overflow-x-auto">
                <table class="w-full min-w-[920px] border-collapse text-left">
                    <thead class="text-xs font-bold tracking-[.08em] text-[#829087]"><tr class="border-b border-[#dfe8e2]"><th v-if="modePilihDokumen" class="w-12 px-4 py-4"><input type="checkbox" class="rounded border-[#cbd8ce] text-[#176b49] focus:ring-[#176b49]" aria-label="Pilih semua dokumen di halaman ini" :checked="semuaDokumenDiHalamanTerpilih" @change="pilihSemuaDokumenDiHalaman" /></th><th class="px-5 py-4">DOKUMEN</th><th class="px-4 py-4">KATEGORI</th><th class="px-4 py-4">NOMOR</th><th class="px-4 py-4">BERLAKU S.D.</th><th class="px-4 py-4">DIUNDUH</th><th class="px-4 py-4">DI SITUS</th><th class="px-5 py-4 text-right">AKSI</th></tr></thead>
                    <tbody>
                        <tr v-for="item in dokumen.data" :key="item.id" class="border-b border-[#e5ece7] last:border-0 hover:bg-[#fbfdfb]" :class="!item.ditampilkan && 'opacity-60'">
                            <td v-if="modePilihDokumen" class="px-4 py-4"><input v-model="dokumenTerpilih" type="checkbox" :value="item.id" class="rounded border-[#cbd8ce] text-[#176b49] focus:ring-[#176b49]" :aria-label="`Pilih dokumen ${item.judul}`" /></td>
                            <td class="max-w-[370px] px-5 py-4"><div class="flex min-w-0 items-center gap-3"><span class="grid h-11 w-10 shrink-0 place-items-center rounded-lg bg-[#fbe6e3] text-[11px] font-extrabold text-[#a3342c]">{{ item.format_file }}</span><span class="min-w-0"><b class="block truncate text-[15px] text-[#214b36]">{{ item.judul }}</b><small class="text-[#829087]">{{ item.format_file }} · {{ formatUkuran(item.ukuran_file) }}</small></span></div></td>
                            <td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold" :class="formatKategori(item.kategori)">{{ item.kategori }}</span></td>
                            <td class="px-4 py-4 text-[15px] text-[#718479]">{{ item.nomor_dokumen || '—' }}</td>
                            <td class="px-4 py-4 text-[15px] text-[#718479]"><span class="whitespace-nowrap">{{ formatTanggal(item.berlaku_sampai) }}</span><small v-if="segeraBerakhir(item.berlaku_sampai)" class="mt-1 block font-semibold text-[#a9741e]">Segera berakhir</small></td>
                            <td class="px-4 py-4 text-[15px] text-[#718479]"><Download class="mr-1 inline h-4 w-4" />{{ item.jumlah_unduhan }}×</td>
                            <td class="px-4 py-4"><button class="inline-flex items-center gap-2 text-[15px] font-semibold" :class="item.ditampilkan ? 'text-[#24794a]' : 'text-[#829087]'" type="button" :aria-label="item.ditampilkan ? 'Sembunyikan dokumen' : 'Tampilkan dokumen'" @click="ubahTampilan(item)"><span class="relative h-[22px] w-[38px] rounded-full transition" :class="item.ditampilkan ? 'bg-[#2e9e62]' : 'bg-[#c9d2cc]'"><span class="absolute top-[3px] h-4 w-4 rounded-full bg-white transition-all" :class="item.ditampilkan ? 'right-[3px]' : 'left-[3px]'" /></span>{{ item.ditampilkan ? 'Tampil' : 'Disembunyikan' }}</button></td>
                            <td class="px-5 py-4 text-right"><Link :href="route('admin.dokumen.edit', item.id)" class="inline-flex items-center gap-1.5 text-[15px] font-bold text-[#24794a] hover:text-[#164b35]"><Pencil class="h-4 w-4" /> Ubah</Link></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="grid min-h-64 place-items-center px-6 text-center"><div><FileText class="mx-auto h-9 w-9 text-[#93a59a]" /><h2 class="admin-section-title mt-3">Belum ada dokumen</h2><p class="mt-1 text-[15px] text-[#77877d]">Unggah dokumen pertama untuk ditampilkan di situs.</p><Link :href="route('admin.dokumen.create')" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#ed941e] px-4 py-2 font-semibold text-[#33220b]"><Plus class="h-4 w-4" /> Unggah dokumen</Link></div></div>
            <footer v-if="dokumen.data.length" class="flex flex-wrap items-center justify-between gap-4 border-t border-[#e4ebe6] px-6 py-4 text-[15px] text-[#829087]"><p>Menampilkan {{ dokumen.from || 0 }}–{{ dokumen.to || 0 }} dari {{ dokumen.total }} dokumen · {{ jumlahDitampilkan }} tampil di situs</p><nav class="flex items-center gap-2" aria-label="Halaman dokumen"><Link v-if="dokumen.prev_page_url" :href="dokumen.prev_page_url" class="grid h-10 w-10 place-items-center rounded-xl border border-[#dfe8e2] hover:bg-[#f3f7f4]" aria-label="Halaman sebelumnya"><ChevronLeft class="h-4 w-4" /></Link><span class="grid h-10 min-w-10 place-items-center rounded-xl bg-[#103f2d] px-3 font-bold text-white">{{ dokumen.current_page }}</span><Link v-if="dokumen.next_page_url" :href="dokumen.next_page_url" class="grid h-10 w-10 place-items-center rounded-xl border border-[#dfe8e2] hover:bg-[#f3f7f4]" aria-label="Halaman berikutnya"><ChevronRight class="h-4 w-4" /></Link></nav></footer>
        </section>
    </AdminLayout>
</template>
