<script setup>
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import { CalendarDays, Check, ChevronLeft, Heart, Image as ImageIcon, Plus, ScrollText, Trash2 } from "@lucide/vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    berita: { type: Object, default: null },
    wilayah: { type: Array, default: () => [] },
});

const pilihanKategori = [
    { value: "Duka", subtitle: "Kabar kepergian", icon: ScrollText, color: "rose" },
    { value: "Sakit", subtitle: "Ajak mendoakan", icon: Heart, color: "orange" },
    { value: "Acara", subtitle: "Pusat atau wilayah", icon: CalendarDays, color: "green" },
    { value: "Informasi", subtitle: "Kabar paguyuban", icon: ImageIcon, color: "blue" },
];

const form = useForm({
    judul: props.berita?.judul || "",
    kategori: props.berita?.kategori || "Duka",
    isi: props.berita?.isi || "",
    gambar: null,
    lokasi: props.berita?.lokasi || "",
    tanggal: props.berita?.tanggal || new Date().toISOString().slice(0, 10),
    status: props.berita?.status || "draft",
    informasi_tambahan: props.berita?.informasi_tambahan?.length ? props.berita.informasi_tambahan : [{ label: "Rumah duka", nilai: "" }, { label: "Pemakaman", nilai: "" }],
});

const fotoPreview = ref(props.berita?.gambar || "");
const fileInput = ref(null);

function pilihFoto(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    form.gambar = file;
    fotoPreview.value = URL.createObjectURL(file);
}

function jatuhkanFoto(event) {
    const file = event.dataTransfer.files?.[0];
    if (!file) return;
    form.gambar = file;
    fotoPreview.value = URL.createObjectURL(file);
}

function tambahBaris() {
    if (form.informasi_tambahan.length < 10) form.informasi_tambahan.push({ label: "", nilai: "" });
}

function hapusBaris(index) {
    form.informasi_tambahan.splice(index, 1);
}

async function hapusBerita() {
    const dikonfirmasi = await confirmAction({
        title: "Hapus berita ini?",
        message: "Berita dan gambar yang terkait akan dihapus permanen.",
        confirmLabel: "Ya, hapus berita",
    });
    if (dikonfirmasi) {
        router.delete(route("admin.berita.destroy", props.berita.id));
    }
}

function simpan(status) {
    form.status = status;
    const url = props.berita ? route("admin.berita.update", props.berita.id) : route("admin.berita.store");
    if (props.berita) {
        form.transform((data) => ({ ...data, _method: "put" })).post(url, { forceFormData: true });
    } else {
        form.post(url, { forceFormData: true });
    }
}
</script>

<template>
    <Head :title="berita ? 'Ubah Berita' : 'Tulis Berita'" />
    <AdminLayout active-menu="berita">
        <header class="mb-6 flex items-end justify-between gap-4">
            <div><p class="text-[15px] text-[#829087]">Ruang pengelola <span class="px-1">â€º</span><Link :href="route('admin.berita.index')" class="hover:text-[#24794a]">Berita</Link><span class="px-1">â€º</span><b class="text-[#315642]">{{ berita ? 'Ubah' : 'Baru' }}</b></p><h1 class="admin-page-title mt-2 text-[#153e2d]">{{ berita ? 'Ubah berita' : 'Tulis berita' }}</h1></div>
            <Link :href="route('admin.berita.index')" class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#d7e2da] bg-white px-4 font-semibold text-[#315642] hover:bg-[#f8faf8]"><ChevronLeft class="h-4 w-4"/>Kembali</Link>
        </header>

        <form class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]" @submit.prevent="simpan('terbit')">
            <div class="space-y-5">
                <section class="rounded-[24px] border border-[#dfe8e2] bg-white p-6 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-8">
                    <div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">1</span><div><h2 class="admin-section-title text-[#194832]">Jenis berita</h2><p class="mt-1 text-[#829087]">Duka dan anggota sakit tampil paling atas di situs.</p></div></div>
                    <div class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-4">
                        <button v-for="item in pilihanKategori" :key="item.value" type="button" class="flex min-h-[76px] items-center gap-3 rounded-2xl border-2 px-4 text-left transition" :class="form.kategori === item.value ? 'border-[#174b36] bg-[#f2f8f4]' : 'border-[#dbe5de] bg-white hover:border-[#9db8a5]'" @click="form.kategori = item.value"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-full" :class="{ 'bg-[#fae8e6] text-[#a84840]': item.color === 'rose', 'bg-[#fff0dc] text-[#b7731e]': item.color === 'orange', 'bg-[#e2f3e8] text-[#24794a]': item.color === 'green', 'bg-[#e8f0f8] text-[#47729a]': item.color === 'blue' }"><component :is="item.icon" class="h-5 w-5"/></span><span><b class="block text-[15px] text-[#214b36]">{{ item.value }}</b><small class="text-[15px] text-[#829087]">{{ item.subtitle }}</small></span><Check v-if="form.kategori === item.value" class="ml-auto h-4 w-4 text-[#1d7748]"/></button>
                    </div>
                    <p v-if="form.errors.kategori" class="mt-2 text-[15px] text-red-700">{{ form.errors.kategori }}</p>
                </section>

                <section class="rounded-[24px] border border-[#dfe8e2] bg-white p-6 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-8">
                    <div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">2</span><div><h2 class="admin-section-title text-[#194832]">Judul dan isi</h2><p class="mt-1 text-[#829087]">Tulis dengan kalimat singkat dan jelas.</p></div></div>
                    <label class="mb-2 block font-bold text-[#315642]" for="judul">Judul berita</label><input id="judul" v-model="form.judul" class="h-14 w-full rounded-xl border-2 border-[#d2dfd6] px-4 text-[15px] text-[#315642] outline-none focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10" type="text" placeholder="Berita duka: (nama anggota)" maxlength="180" required/><p v-if="form.errors.judul" class="mt-1 text-[15px] text-red-700">{{ form.errors.judul }}</p>
                    <label class="mb-2 mt-5 block font-bold text-[#315642]" for="isi">Isi berita</label><textarea id="isi" v-model="form.isi" class="min-h-48 w-full resize-y rounded-xl border-2 border-[#d2dfd6] px-4 py-3 text-[15px] leading-relaxed text-[#315642] outline-none focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10" placeholder="Tulis isi berita di sini..." required/><p v-if="form.errors.isi" class="mt-1 text-[15px] text-red-700">{{ form.errors.isi }}</p>
                </section>

                <section class="rounded-[24px] border border-[#dfe8e2] bg-white p-6 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-8">
                    <div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">3</span><div><h2 class="admin-section-title text-[#194832]">Foto</h2><p class="mt-1 text-[#829087]">Boleh dikosongkan. Foto dibatasi maksimal 5 MB.</p></div></div>
                    <input ref="fileInput" class="sr-only" type="file" accept="image/jpeg,image/png,image/webp" @change="pilihFoto"/><button class="relative grid min-h-40 w-full place-items-center overflow-hidden rounded-2xl border-2 border-dashed border-[#bfd0c4] bg-[#fafcfb] text-[#718479] transition hover:border-[#34835a] hover:bg-[#f4f9f5]" type="button" @click="fileInput?.click()" @dragover.prevent @drop.prevent="jatuhkanFoto"><img v-if="fotoPreview" :src="fotoPreview" alt="Pratinjau foto berita" class="absolute inset-0 h-full w-full object-cover"/><span v-else class="flex items-center gap-3"><ImageIcon class="h-7 w-7"/><span><b class="text-[#24794a]">Pilih foto</b> atau seret ke sini</span></span><span v-if="fotoPreview" class="absolute bottom-3 rounded-full bg-black/60 px-3 py-1 text-xs text-white">Klik untuk mengganti foto</span></button><p v-if="form.errors.gambar" class="mt-1 text-[15px] text-red-700">{{ form.errors.gambar }}</p>
                </section>

                <section class="rounded-[24px] border border-[#dfe8e2] bg-white p-6 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-8">
                    <div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">4</span><div><h2 class="admin-section-title text-[#194832]">Informasi tambahan</h2><p class="mt-1 text-[#829087]">Opsional, ditampilkan sebagai kotak informasi di halaman berita.</p></div></div>
                    <div class="space-y-3"><div v-for="(row, index) in form.informasi_tambahan" :key="index" class="grid grid-cols-[minmax(110px,190px)_minmax(0,1fr)_40px] gap-2"><input v-model="row.label" class="h-12 min-w-0 rounded-xl border-2 border-[#d2dfd6] px-3 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-0" :aria-label="`Label informasi ${index + 1}`" placeholder="Label"/><input v-model="row.nilai" class="h-12 min-w-0 rounded-xl border-2 border-[#d2dfd6] px-3 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-0" :aria-label="`Nilai informasi ${index + 1}`" placeholder="Isi informasi"/><button class="grid h-12 place-items-center rounded-lg text-[#8a9a90] hover:bg-[#fff1ef] hover:text-[#b24a40]" type="button" :aria-label="`Hapus baris ${index + 1}`" @click="hapusBaris(index)"><Trash2 class="h-4 w-4"/></button></div></div>
                    <button class="mt-4 inline-flex items-center gap-2 font-semibold text-[#24794a] hover:text-[#164b35] disabled:opacity-50" type="button" :disabled="form.informasi_tambahan.length >= 10" @click="tambahBaris"><Plus class="h-4 w-4"/>Tambah baris</button>
                </section>
            </div>

            <aside class="rounded-[24px] border border-[#dfe8e2] bg-white p-6 shadow-[0_2px_8px_rgba(20,61,43,.035)] xl:sticky xl:top-4">
                <h2 class="admin-section-title text-[#194832]">Penerbitan</h2>
                <dl class="mt-4 divide-y divide-dashed divide-[#d7e2da] text-[15px] text-[#536b5c]"><div class="flex items-center justify-between gap-3 py-3"><dt>Status</dt><dd class="font-bold text-[#214b36]">{{ form.status === 'terbit' ? 'Terbit' : 'Draf' }}</dd></div><div class="flex items-center justify-between gap-3 py-3"><dt>Wilayah</dt><dd class="max-w-[180px]"><select v-model="form.lokasi" class="max-w-full border-0 bg-transparent p-0 text-right font-bold text-[#214b36] focus:ring-0"><option value="">Pusat</option><option v-for="item in wilayah" :key="item" :value="item">{{ item }}</option></select></dd></div><div class="flex items-center justify-between gap-3 py-3"><dt>Tanggal</dt><dd><input v-model="form.tanggal" class="w-[130px] border-0 bg-transparent p-0 text-right font-bold text-[#214b36] focus:ring-0" type="date"/></dd></div><div class="flex items-center justify-between gap-3 py-3"><dt>Penulis</dt><dd class="font-bold text-[#214b36]">{{ $page.props.auth?.user?.name }}</dd></div></dl>
                <p v-if="form.errors.tanggal || form.errors.lokasi || form.errors.status" class="mt-2 text-[15px] text-red-700">{{ form.errors.tanggal || form.errors.lokasi || form.errors.status }}</p>
                <div class="mt-4 grid gap-3"><button class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-[#ed941e] px-4 font-bold text-[#33220b] transition hover:bg-[#df8613] disabled:cursor-wait disabled:opacity-60" type="button" :disabled="form.processing" @click="simpan('terbit')"><Check class="h-4 w-4"/>Terbitkan sekarang</button><button class="min-h-12 rounded-xl border border-[#d7e2da] bg-white px-4 font-semibold text-[#315642] hover:bg-[#f8faf8] disabled:opacity-60" type="button" :disabled="form.processing" @click="simpan('draft')">{{ form.processing ? 'Menyimpan...' : 'Simpan sebagai draf' }}</button></div>
                <p class="mt-4 rounded-xl border border-[#f2d298] bg-[#fff7e8] p-4 text-[15px] leading-relaxed text-[#97681d]">Wilayah berita dapat dipilih sesuai lokasi kegiatan.</p>
                <button v-if="berita" class="mt-5 w-full rounded-xl border border-red-200 px-4 py-2.5 text-[15px] font-semibold text-red-700 hover:bg-red-50" type="button" @click="hapusBerita">Hapus berita</button>
            </aside>
        </form>
    </AdminLayout>
</template>
