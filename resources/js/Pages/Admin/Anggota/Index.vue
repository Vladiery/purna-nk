<script setup>
import { Head, router, useForm } from "@inertiajs/vue3";
import { CheckCircle2, Download, Pencil, Plus, Search, Trash2, Upload, UsersRound, X } from "@lucide/vue";
import { computed, onBeforeUnmount, ref, watch } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    anggota: { type: Array, default: () => [] },
    counts: { type: Object, required: true },
    wilayahOptions: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const tampilan = ref("daftar");
const kataKunci = ref(props.filters.q || "");
const wilayahAktif = ref(props.filters.wilayah || "");
const statusAktif = ref(props.filters.status || "semua");
const modePilih = ref(false);
const anggotaTerpilih = ref([]);
const modalTerbuka = ref(false);
const modeEdit = ref(false);
const inputBerkas = ref(null);
const berkasTerpilih = ref(null);
const namaBerkas = ref("");
const sedangMemeriksa = ref(false);
let timer;

const formAnggota = useForm({
    id: null,
    nomor_anggota: "",
    nama: "",
    alamat: "",
    telepon: "",
    wilayah: "",
    status: "aktif",
    tampil_di_situs: true,
});
const formHapusBatch = useForm({ ids: [] });
const formImpor = useForm({ anggota_batch: [] });
const hasilAnalisis = ref({ total_baris: 0, siap_diimpor: 0, diperbarui: 0, perlu_diperbaiki: 0, preview: [], data_valid: [] });

const semuaTerpilih = computed(() => props.anggota.length > 0 && props.anggota.every((item) => anggotaTerpilih.value.includes(item.id)));
const kelompokAnggota = computed(() => props.anggota.reduce((kelompok, item, index) => {
    const urutanKelompok = Math.floor(index / 50);
    if (!kelompok[urutanKelompok]) {
        kelompok[urutanKelompok] = { awal: urutanKelompok * 50 + 1, akhir: Math.min((urutanKelompok + 1) * 50, props.anggota.length), items: [] };
    }
    kelompok[urutanKelompok].items.push(item);
    return kelompok;
}, []));

function terapkanFilter() {
    router.get(route("admin.anggota.index"), {
        q: kataKunci.value || undefined,
        wilayah: wilayahAktif.value || undefined,
        status: statusAktif.value === "semua" ? undefined : statusAktif.value,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

watch(kataKunci, () => {
    clearTimeout(timer);
    timer = setTimeout(terapkanFilter, 300);
});
onBeforeUnmount(() => clearTimeout(timer));

function bukaTambah() {
    modeEdit.value = false;
    formAnggota.reset();
    formAnggota.clearErrors();
    formAnggota.status = "aktif";
    formAnggota.tampil_di_situs = true;
    modalTerbuka.value = true;
}

function bukaUbah(item) {
    modeEdit.value = true;
    formAnggota.clearErrors();
    Object.assign(formAnggota, {
        id: item.id, nomor_anggota: item.nomor_anggota, nama: item.nama, alamat: item.alamat || "",
        telepon: item.telepon || "", wilayah: item.wilayah || "", status: item.status, tampil_di_situs: item.tampil_di_situs,
    });
    modalTerbuka.value = true;
}

function simpanAnggota() {
    const opsi = { onSuccess: () => { modalTerbuka.value = false; } };
    if (modeEdit.value) {
        formAnggota.put(route("admin.anggota.update", formAnggota.id), opsi);
        return;
    }
    formAnggota.post(route("admin.anggota.store"), opsi);
}

function toggleDiSitus(item) {
    if (item.status !== "wafat") router.patch(route("admin.anggota.toggle-di-situs", item.id), {}, { preserveScroll: true });
}

function ubahModePilih() {
    modePilih.value = !modePilih.value;
    anggotaTerpilih.value = [];
}

function pilihSemua(event) {
    const ids = props.anggota.map((item) => item.id);
    anggotaTerpilih.value = event.target.checked ? ids : anggotaTerpilih.value.filter((id) => !ids.includes(id));
}

async function hapusTerpilih() {
    if (!anggotaTerpilih.value.length) return;
    const dikonfirmasi = await confirmAction({
        title: "Hapus anggota terpilih?",
        message: `${anggotaTerpilih.value.length} anggota akan dihapus permanen dari data situs.`,
        confirmLabel: "Ya, hapus anggota",
    });
    if (!dikonfirmasi) return;
    formHapusBatch.ids = anggotaTerpilih.value;
    formHapusBatch.delete(route("admin.anggota.batch-destroy"), { preserveScroll: true, onSuccess: () => { anggotaTerpilih.value = []; modePilih.value = false; } });
}

function pilihBerkas() { inputBerkas.value?.click(); }
async function analisisBerkas(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    berkasTerpilih.value = file;
    namaBerkas.value = file.name;
    sedangMemeriksa.value = true;
    const data = new FormData();
    data.append("berkas", file);
    try {
        const response = await fetch(route("admin.anggota.pratinjau-impor"), { method: "POST", headers: { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || "", Accept: "application/json" }, body: data });
        if (response.ok) hasilAnalisis.value = await response.json();
    } finally { sedangMemeriksa.value = false; }
}
function prosesImpor() {
    formImpor.anggota_batch = hasilAnalisis.value.data_valid;
    formImpor.post(route("admin.anggota.impor"), { preserveScroll: true, onSuccess: () => { tampilan.value = "daftar"; } });
}

function teleponTersamar(telepon) {
    const nomor = String(telepon || "").replace(/\D/g, "");
    return nomor.length > 7 ? `${nomor.slice(0, 4)}-••••-${nomor.slice(-4)}` : "—";
}
function labelStatus(status) { return status === "aktif" ? "Aktif" : status === "nonaktif" ? "Nonaktif" : "Wafat"; }

const urlEksporExcel = computed(() => route("admin.anggota.ekspor", {
    q: kataKunci.value || undefined,
    wilayah: wilayahAktif.value || undefined,
    status: statusAktif.value === "semua" ? undefined : statusAktif.value,
}));
</script>

<template>
    <Head title="Kelola Anggota" />
    <AdminLayout active-menu="anggota">
        <template v-if="tampilan === 'daftar'">
            <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm text-[#829087]">Ruang pengelola <span class="px-1">›</span> <b class="text-[#315642]">Anggota</b></p>
                    <div class="mt-2 flex flex-wrap items-center gap-3"><h1 class="admin-page-title text-[#153e2d]">Anggota</h1><span class="rounded-full bg-[#e1f2e8] px-3 py-1 text-sm font-bold text-[#25834f]">{{ counts.semua }} anggota</span></div>
                    <p v-if="wilayahOptions.length === 1" class="mt-1 text-xs font-semibold text-[#718479]">Cakupan wilayah: {{ wilayahOptions[0] }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-sm font-semibold text-[#456453] transition hover:bg-[#f3f7f4]" @click="ubahModePilih"><UsersRound class="h-4 w-4" />{{ modePilih ? 'Selesai memilih' : 'Pilih anggota' }}</button>
                    <a :href="urlEksporExcel" class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-sm font-semibold text-[#456453] transition hover:bg-[#f3f7f4]"><FileSpreadsheet class="h-4 w-4" />Ekspor Excel</a>
                    <button type="button" class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#dbe5de] bg-white px-4 text-sm font-semibold text-[#456453] transition hover:bg-[#f3f7f4]" @click="tampilan = 'impor'"><Download class="h-4 w-4" />Impor data</button>
                    <button type="button" class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#ed941e] px-4 text-sm font-bold text-[#33220b] shadow-sm transition hover:bg-[#df8613]" @click="bukaTambah"><Plus class="h-4 w-4" />Tambah anggota</button>
                </div>
            </header>

            <div class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(240px,1fr)_220px_240px]">
                <label class="flex h-12 items-center gap-3 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#829087]"><Search class="h-5 w-5 shrink-0" /><input v-model="kataKunci" class="w-full border-0 p-0 text-sm text-[#153e2d] outline-none placeholder:text-[#89978e] focus:ring-0" type="search" placeholder="Cari nama, nomor, alamat, atau telepon..." /></label>
                <select v-model="wilayahAktif" class="h-12 rounded-xl border border-[#dbe5de] bg-white px-4 text-sm text-[#456453] focus:border-[#176b49] focus:ring-[#176b49]/20" @change="terapkanFilter"><option value="">Semua wilayah</option><option v-for="wilayah in wilayahOptions" :key="wilayah" :value="wilayah">{{ wilayah }}</option></select>
                <div class="grid min-w-[230px] grid-cols-4 rounded-xl border border-[#dbe5de] bg-white p-1"><button v-for="item in [['semua', 'Semua'], ['aktif', 'Aktif'], ['nonaktif', 'Nonaktif'], ['wafat', 'Wafat']]" :key="item[0]" class="min-w-0 rounded-lg px-1 py-2 text-[11px] font-bold whitespace-nowrap transition" :class="statusAktif === item[0] ? 'bg-[#103f2d] text-white' : 'text-[#68796f] hover:bg-[#f3f7f4]'" type="button" @click="statusAktif = item[0]; terapkanFilter()">{{ item[1] }}</button></div>
            </div>

            <div v-if="anggotaTerpilih.length" class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-[#f0d2ce] bg-[#fff8f7] px-4 py-3"><span class="text-sm font-semibold text-[#7f3d36]">{{ anggotaTerpilih.length }} anggota dipilih</span><button type="button" title="Hapus anggota terpilih" aria-label="Hapus anggota terpilih" :disabled="formHapusBatch.processing" class="grid h-10 w-10 place-items-center rounded-lg border border-[#e7c4c0] bg-white text-[#a3342c] transition hover:bg-[#fff0ee] disabled:opacity-60" @click="hapusTerpilih"><Trash2 class="h-4 w-4" /></button></div>
            <section class="overflow-hidden rounded-[24px] border border-[#dfe8e2] bg-white shadow-[0_2px_8px_rgba(20,61,43,.04)]">
                <div v-if="anggota.length" class="max-h-[620px] overflow-x-auto overflow-y-auto">
                    <table class="w-full min-w-[1080px] border-collapse text-left">
                        <thead class="sticky top-0 z-10 bg-white text-xs font-bold tracking-[.06em] text-[#829087]">
                            <tr class="border-b border-[#dfe8e2]">
                                <th v-if="modePilih" class="w-12 px-4 py-4 text-center">
                                    <input type="checkbox" :checked="semuaTerpilih" class="rounded border-[#cbd8ce] text-[#176b49] focus:ring-[#176b49]" aria-label="Pilih semua anggota" @change="pilihSemua" />
                                </th>
                                <th class="w-14 px-4 py-4 text-center">NO</th>
                                <th class="px-4 py-4 whitespace-nowrap">NO ANGGOTA</th>
                                <th class="px-4 py-4 min-w-[180px]">NAMA</th>
                                <th class="px-4 py-4 min-w-[200px]">WILAYAH</th>
                                <th class="px-4 py-4 min-w-[240px]">ALAMAT</th>
                                <th class="px-4 py-4 whitespace-nowrap">NO HP</th>
                                <th class="px-4 py-4 whitespace-nowrap">STATUS</th>
                                <th class="px-4 py-4 whitespace-nowrap text-center">DI SITUS</th>
                                <th class="px-5 py-4 text-right whitespace-nowrap">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="kelompok in kelompokAnggota" :key="kelompok.awal">
                                <tr class="border-y border-[#dce8df] bg-[#f3f8f4]">
                                    <td :colspan="modePilih ? 10 : 9" class="px-5 py-2.5 text-xs font-extrabold tracking-[.08em] text-[#2c6a49]">
                                        ANGGOTA {{ kelompok.awal }}–{{ kelompok.akhir }}
                                    </td>
                                </tr>
                                <tr v-for="(item, index) in kelompok.items" :key="item.id" class="border-b border-[#e5ece7] text-sm transition hover:bg-[#fbfdfb]" :class="{ 'opacity-55': item.status === 'wafat' }">
                                    <td v-if="modePilih" class="px-4 py-4 text-center">
                                        <input v-model="anggotaTerpilih" :value="item.id" type="checkbox" class="rounded border-[#cbd8ce] text-[#176b49] focus:ring-[#176b49]" :aria-label="`Pilih ${item.nama}`" />
                                    </td>
                                    <td class="px-4 py-4 text-center font-medium text-[#76877d]">{{ kelompok.awal + index }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap font-medium text-[#4f6659]">{{ item.nomor_anggota }}</td>
                                    <td class="px-4 py-4 font-bold text-[#173f2e]">{{ item.nama }}</td>
                                    <td class="px-4 py-4 text-xs font-semibold leading-relaxed text-[#587064]">{{ item.wilayah || '—' }}</td>
                                    <td class="max-w-[280px] truncate px-4 py-4 text-[#617469]" :title="item.alamat || 'Tidak ada alamat'">{{ item.alamat || '—' }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap font-mono text-xs text-[#617469]">{{ teleponTersamar(item.telepon) }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-2">
                                            <i class="h-2.5 w-2.5 rounded-full" :class="item.status === 'aktif' ? 'bg-[#2da168]' : item.status === 'nonaktif' ? 'bg-[#b7c0ba]' : 'bg-[#75827b]'" />
                                            {{ labelStatus(item.status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center">
                                        <button v-if="item.status !== 'wafat'" type="button" class="relative inline-flex h-[22px] w-[38px] items-center rounded-full transition-colors" :class="item.tampil_di_situs ? 'bg-[#2da168]' : 'bg-[#cbd5cf]'" :aria-label="item.tampil_di_situs ? 'Sembunyikan dari situs' : 'Tampilkan di situs'" @click="toggleDiSitus(item)">
                                            <span class="inline-block h-4 w-4 rounded-full bg-white shadow transition-all" :class="item.tampil_di_situs ? 'translate-x-[19px]' : 'translate-x-[3px]'" />
                                        </button>
                                        <span v-else class="text-[#9aa79f]">—</span>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <button type="button" class="inline-flex items-center gap-1 font-bold text-[#24794a] transition hover:text-[#164b35]" @click="bukaUbah(item)">
                                            <Pencil class="h-3.5 w-3.5" /> Ubah
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div v-else class="grid min-h-64 place-items-center px-6 text-center">
                    <div>
                        <UsersRound class="mx-auto h-9 w-9 text-[#93a59a]" />
                        <h2 class="admin-section-title mt-3">Belum ada anggota</h2>
                        <p class="mt-1 text-sm text-[#77877d]">Coba ubah pencarian atau filter yang digunakan.</p>
                    </div>
                </div>
                <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-[#e4ebe6] px-6 py-4 text-sm text-[#829087]">
                    <span>Menampilkan seluruh {{ anggota.length }} anggota sesuai filter · nomor telepon disamarkan</span>
                    <span class="rounded-full bg-[#eef5f0] px-3 py-1 text-xs font-semibold text-[#47735b]">Per 50 anggota</span>
                </footer>
            </section>
        </template>

        <template v-else>
            <header class="mb-6 flex items-end justify-between gap-4"><div><button type="button" class="text-sm font-semibold text-[#26764c] hover:underline" @click="tampilan = 'daftar'">‹ Kembali ke anggota</button><h1 class="admin-page-title mt-2 text-[#153e2d]">Impor anggota</h1><p class="mt-1 text-sm text-[#718479]">Unggah templat Excel atau CSV untuk menambah dan memperbarui data sekaligus.</p></div><button type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-[#dbe5de] text-[#597065]" aria-label="Tutup impor" @click="tampilan = 'daftar'"><X class="h-5 w-5" /></button></header>
            <div class="mx-auto max-w-4xl space-y-5"><section class="rounded-2xl border border-[#dfe8e2] bg-white p-6 shadow-sm"><div class="flex flex-wrap items-center justify-between gap-4"><div class="flex gap-4"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">1</span><div><h2 class="font-heading text-xl font-bold text-[#143d2b]">Unduh templat</h2><p class="mt-1 text-sm text-[#718479]">Gunakan susunan kolom yang sudah disediakan agar wilayah terbaca otomatis.</p></div></div><a :href="route('admin.anggota.unduh-templat')" class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#dbe5de] px-4 text-sm font-bold text-[#275f43] hover:bg-[#f3f7f4]"><Download class="h-4 w-4" />Unduh Excel</a></div></section>
            <section class="rounded-2xl border border-[#dfe8e2] bg-white p-6 shadow-sm"><div class="flex gap-4"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">2</span><div><h2 class="font-heading text-xl font-bold text-[#143d2b]">Pilih berkas</h2><p class="mt-1 text-sm text-[#718479]">Format .xlsx atau .csv, maksimal 5 MB.</p></div></div><input ref="inputBerkas" class="sr-only" type="file" accept=".xlsx,.csv" @change="analisisBerkas" /><button type="button" class="mt-5 flex min-h-36 w-full items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-[#b9c8bd] bg-[#fafcfa] px-5 text-sm text-[#64766b] transition hover:bg-[#f2f8f3]" @click="pilihBerkas"><Upload class="h-6 w-6 text-[#26764c]" /><span v-if="sedangMemeriksa" class="font-semibold">Memeriksa berkas...</span><span v-else><b class="text-[#26764c]">{{ namaBerkas || 'Pilih berkas untuk diunggah' }}</b><small class="mt-1 block">Klik untuk memilih file</small></span></button></section>
            <section v-if="namaBerkas" class="rounded-2xl border border-[#dfe8e2] bg-white p-6 shadow-sm"><div class="flex gap-4"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">3</span><div><h2 class="font-heading text-xl font-bold text-[#143d2b]">Periksa sebelum disimpan</h2><p class="mt-1 text-sm text-[#718479]">Baris bermasalah tidak akan ikut diimpor.</p></div></div><div class="mt-5 flex flex-wrap gap-2"><span class="rounded-full bg-[#e1f3e8] px-3 py-1.5 text-sm font-bold text-[#1f7a49]">{{ hasilAnalisis.siap_diimpor }} siap impor</span><span class="rounded-full bg-[#fff0dc] px-3 py-1.5 text-sm font-bold text-[#a96513]">{{ hasilAnalisis.diperbarui }} diperbarui</span><span v-if="hasilAnalisis.perlu_diperbaiki" class="rounded-full bg-[#fbe8e6] px-3 py-1.5 text-sm font-bold text-[#ae463e]">{{ hasilAnalisis.perlu_diperbaiki }} perlu diperbaiki</span></div><div class="mt-5 overflow-x-auto rounded-xl border border-[#e1e8e3]"><table class="w-full min-w-[600px] text-left text-sm"><thead class="bg-[#f5f8f5] text-xs tracking-[.08em] text-[#718479]"><tr><th class="px-4 py-3">NAMA</th><th class="px-4 py-3">NO ANGGOTA</th><th class="px-4 py-3">WILAYAH</th><th class="px-4 py-3">HASIL</th></tr></thead><tbody><tr v-for="item in hasilAnalisis.preview" :key="item.nomor_anggota" class="border-t border-[#e5ece7]"><td class="px-4 py-3 font-semibold">{{ item.nama }}</td><td class="px-4 py-3">{{ item.nomor_anggota }}</td><td class="px-4 py-3">{{ item.wilayah || '—' }}</td><td class="px-4 py-3">{{ item.pesan_hasil }}</td></tr></tbody></table></div><div class="mt-5 flex justify-end"><button type="button" :disabled="!hasilAnalisis.data_valid.length || formImpor.processing" class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#ed941e] px-5 text-sm font-bold text-[#33220b] disabled:cursor-not-allowed disabled:opacity-50" @click="prosesImpor"><CheckCircle2 class="h-4 w-4" />Impor {{ hasilAnalisis.siap_diimpor }} anggota</button></div></section></div>
        </template>

        <div v-if="modalTerbuka" class="fixed inset-0 z-[70] grid place-items-center bg-[#103d2b]/45 p-4 backdrop-blur-sm" @click.self="modalTerbuka = false"><form class="w-full max-w-2xl overflow-hidden rounded-[24px] bg-white shadow-2xl" @submit.prevent="simpanAnggota"><header class="flex items-center justify-between border-b border-[#e1e8e3] px-6 py-5"><div><h2 class="font-heading text-2xl font-bold text-[#143d2b]">{{ modeEdit ? 'Ubah anggota' : 'Tambah anggota baru' }}</h2><p class="mt-1 text-sm text-[#718479]">Data ini dipakai pada daftar anggota publik.</p></div><button type="button" class="rounded-lg p-2 text-[#6c7c73] hover:bg-[#f2f6f3]" aria-label="Tutup" @click="modalTerbuka = false"><X class="h-5 w-5" /></button></header><div class="grid gap-4 p-6 sm:grid-cols-2"><label class="sm:col-span-1"><span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Nomor anggota</span><input v-model="formAnggota.nomor_anggota" class="w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15" required /><small v-if="formAnggota.errors.nomor_anggota" class="text-red-700">{{ formAnggota.errors.nomor_anggota }}</small></label><label><span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Nama lengkap</span><input v-model="formAnggota.nama" class="w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15" required /></label><label class="sm:col-span-2"><span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Alamat</span><input v-model="formAnggota.alamat" class="w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15" placeholder="Alamat lengkap anggota" /></label><label><span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Nomor telepon</span><input v-model="formAnggota.telepon" class="w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15" /></label><label><span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Wilayah</span><select v-model="formAnggota.wilayah" class="w-full rounded-xl border-[#d3ddd6] bg-white px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15"><option value="">Pilih wilayah</option><option v-for="wilayah in wilayahOptions" :key="wilayah" :value="wilayah">{{ wilayah }}</option></select></label><label><span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Status</span><select v-model="formAnggota.status" class="w-full rounded-xl border-[#d3ddd6] bg-white px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option><option value="wafat">Wafat</option></select></label><label class="flex items-center gap-3 self-end rounded-xl border border-[#dce7df] bg-[#f7fbf8] px-4 py-3 text-sm font-semibold text-[#28513d]"><input v-model="formAnggota.tampil_di_situs" type="checkbox" class="rounded border-[#b9c8bd] text-[#176543] focus:ring-[#176543]" />Tampilkan di situs publik</label></div><footer class="flex justify-end gap-3 border-t border-[#e1e8e3] px-6 py-4"><button type="button" class="rounded-xl border border-[#d3ddd6] px-5 py-2.5 text-sm font-semibold text-[#355443]" @click="modalTerbuka = false">Batal</button><button type="submit" :disabled="formAnggota.processing" class="rounded-xl bg-[#ed941e] px-5 py-2.5 text-sm font-bold text-[#33220b] disabled:opacity-60">{{ formAnggota.processing ? 'Menyimpan...' : 'Simpan anggota' }}</button></footer></form></div>
    </AdminLayout>
</template>
