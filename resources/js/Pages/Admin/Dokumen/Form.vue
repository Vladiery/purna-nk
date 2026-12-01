<script setup>
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { computed, ref } from "vue";
import { Check, ChevronLeft, Trash2, Upload } from "@lucide/vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    dokumen: { type: Object, default: null },
    kategori: { type: Array, default: () => [] },
});

const form = useForm({
    judul: props.dokumen?.judul || "",
    kategori: props.dokumen?.kategori || "ART",
    nomor_dokumen: props.dokumen?.nomor_dokumen || "",
    tanggal_dokumen: props.dokumen?.tanggal_dokumen?.slice(0, 10) || new Date().toISOString().slice(0, 10),
    berlaku_sampai: props.dokumen?.berlaku_sampai?.slice(0, 10) || "",
    deskripsi: props.dokumen?.deskripsi || "",
    ditampilkan: props.dokumen?.ditampilkan ?? true,
    berkas: null,
});
const berkasInput = ref(null);
const namaBerkas = ref("");
const ukuranBerkas = ref(null);
const ukuranTampilan = computed(() => {
    const ukuran = ukuranBerkas.value ?? props.dokumen?.ukuran_file;
    if (!ukuran) return "";
    return ukuran < 1024 * 1024 ? `${Math.max(1, Math.round(ukuran / 1024))} KB` : `${new Intl.NumberFormat("id-ID", { maximumFractionDigits: 1 }).format(ukuran / (1024 * 1024))} MB`;
});

function pilihBerkas(event) {
    const berkas = event.target.files?.[0];
    if (!berkas) return;
    form.berkas = berkas;
    namaBerkas.value = berkas.name;
    ukuranBerkas.value = berkas.size;
}

function simpan() {
    const url = props.dokumen
        ? route("admin.dokumen.update", props.dokumen.id)
        : route("admin.dokumen.store");

    if (props.dokumen) {
        form.transform((data) => ({ ...data, _method: "put" })).post(url, { forceFormData: true });
        return;
    }

    form.post(url, {
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            form.clearErrors();
            namaBerkas.value = "";
            ukuranBerkas.value = null;
            if (berkasInput.value) {
                berkasInput.value.value = "";
            }
        },
    });
}

async function hapusDokumen() {
    const dikonfirmasi = await confirmAction({
        title: "Hapus dokumen ini?",
        message: "Dokumen dan berkas yang terkait akan dihapus permanen.",
        confirmLabel: "Ya, hapus dokumen",
    });
    if (dikonfirmasi) {
        router.delete(route("admin.dokumen.destroy", props.dokumen.id));
    }
}
</script>

<template>
    <Head :title="dokumen ? 'Ubah Dokumen' : 'Unggah Dokumen'" />

    <AdminLayout active-menu="dokumen">
        <header class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[15px] text-[#829087]"><Link :href="route('admin.dokumen.index')" class="font-semibold text-[#24794a] hover:underline">‹ Dokumen</Link> <span class="px-1">›</span><b class="text-[#315642]">{{ dokumen ? 'Ubah' : 'Unggah dokumen' }}</b></p>
                <h1 class="admin-page-title mt-2 text-[#153e2d]">{{ dokumen ? 'Ubah dokumen' : 'Unggah dokumen' }}</h1>
            </div>
            <Link :href="route('admin.dokumen.index')" class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#d7e2da] bg-white px-4 font-semibold text-[#315642] hover:bg-[#f8faf8]"><ChevronLeft class="h-4 w-4" /> Kembali</Link>
        </header>

        <form class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]" @submit.prevent="simpan">
            <div class="space-y-5">
                <section class="rounded-[24px] border border-[#dfe8e2] bg-white p-5 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-7">
                    <div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">1</span><div><h2 class="admin-section-title text-[#194832]">Berkas</h2><p class="mt-1 text-[15px] text-[#829087]">PDF, Word, atau Excel. Maksimal 10 MB.</p></div></div>
                    <input ref="berkasInput" class="sr-only" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" @change="pilihBerkas" />
                    <button class="flex min-h-32 w-full items-center justify-center gap-4 rounded-2xl border-2 border-dashed border-[#b9c8bd] bg-[#fafcfa] px-5 text-left text-[15px] text-[#5b6a62] transition hover:border-[#176543] hover:bg-[#f1f7f3]" type="button" @click="berkasInput?.click()"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-[#e1f3e8] text-[#176543]"><Upload class="h-6 w-6" /></span><span class="min-w-0"><b class="block truncate text-[#176543]">{{ namaBerkas || dokumen?.nama_file?.split('/').pop() || 'Pilih berkas' }}</b><span class="mt-1 block">{{ namaBerkas || dokumen ? `${dokumen?.format_file || 'Berkas'}${ukuranTampilan ? ` · ${ukuranTampilan}` : ''}` : 'Klik untuk memilih berkas dari perangkat' }}</span></span></button>
                    <p v-if="form.progress" class="mt-3 text-[15px] text-[#536b5c]">Mengunggah {{ form.progress.percentage }}%</p>
                    <p v-if="form.errors.berkas" class="mt-2 text-[15px] text-red-700">{{ form.errors.berkas }}</p>
                </section>

                <section class="rounded-[24px] border border-[#dfe8e2] bg-white p-5 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-7">
                    <div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">2</span><div><h2 class="admin-section-title text-[#194832]">Keterangan</h2><p class="mt-1 text-[15px] text-[#829087]">Informasi ini akan tampil di halaman Informasi.</p></div></div>
                    <label class="mb-2 block font-bold text-[#315642]" for="judul">Judul dokumen</label><input id="judul" v-model="form.judul" class="h-12 w-full rounded-xl border-2 border-[#d2dfd6] px-4 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10" type="text" maxlength="180" required placeholder="Contoh: Anggaran Dasar dan Anggaran Rumah Tangga" /><p v-if="form.errors.judul" class="mt-1 text-[15px] text-red-700">{{ form.errors.judul }}</p>
                    <label class="mb-2 mt-5 block font-bold text-[#315642]" for="kategori">Kategori</label><select id="kategori" v-model="form.kategori" class="h-12 w-full rounded-xl border-2 border-[#d2dfd6] px-4 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10"><option v-for="item in kategori" :key="item" :value="item">{{ item }}</option></select><p v-if="form.errors.kategori" class="mt-1 text-[15px] text-red-700">{{ form.errors.kategori }}</p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2"><div><label class="mb-2 block font-bold text-[#315642]" for="nomor-dokumen">Nomor dokumen <span class="font-normal text-[#829087]">(opsional)</span></label><input id="nomor-dokumen" v-model="form.nomor_dokumen" class="h-12 w-full rounded-xl border-2 border-[#d2dfd6] px-4 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10" type="text" maxlength="120" placeholder="Nomor surat atau keputusan" /><p v-if="form.errors.nomor_dokumen" class="mt-1 text-[15px] text-red-700">{{ form.errors.nomor_dokumen }}</p></div><div><label class="mb-2 block font-bold text-[#315642]" for="tanggal-dokumen">Tanggal dokumen</label><input id="tanggal-dokumen" v-model="form.tanggal_dokumen" class="h-12 w-full rounded-xl border-2 border-[#d2dfd6] px-4 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10" type="date" required /><p v-if="form.errors.tanggal_dokumen" class="mt-1 text-[15px] text-red-700">{{ form.errors.tanggal_dokumen }}</p></div></div>
                    <label class="mb-2 mt-5 block font-bold text-[#315642]" for="deskripsi">Keterangan tambahan <span class="font-normal text-[#829087]">(opsional)</span></label><textarea id="deskripsi" v-model="form.deskripsi" class="min-h-24 w-full rounded-xl border-2 border-[#d2dfd6] px-4 py-3 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10" maxlength="2000" placeholder="Ringkasan isi dokumen"></textarea><p v-if="form.errors.deskripsi" class="mt-1 text-[15px] text-red-700">{{ form.errors.deskripsi }}</p>
                </section>

                <section class="rounded-[24px] border border-[#dfe8e2] bg-white p-5 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-7">
                    <div class="mb-5 flex items-start gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#103f2d] font-bold text-white">3</span><div><h2 class="admin-section-title text-[#194832]">Masa berlaku</h2><p class="mt-1 text-[15px] text-[#829087]">Isi untuk dokumen yang mempunyai tanggal kedaluwarsa.</p></div></div>
                    <label class="mb-2 block font-bold text-[#315642]" for="berlaku-sampai">Berlaku sampai <span class="font-normal text-[#829087]">(opsional)</span></label><input id="berlaku-sampai" v-model="form.berlaku_sampai" class="h-12 w-full rounded-xl border-2 border-[#d2dfd6] px-4 text-[15px] text-[#315642] focus:border-[#176b49] focus:ring-4 focus:ring-[#176b49]/10 sm:max-w-sm" type="date" /><p v-if="form.errors.berlaku_sampai" class="mt-1 text-[15px] text-red-700">{{ form.errors.berlaku_sampai }}</p><p class="mt-3 rounded-xl border border-[#f2d298] bg-[#fff7e8] p-3 text-[15px] leading-relaxed text-[#97681d]">Dokumen yang akan berakhir dalam 30 hari ditandai pada daftar pengelola.</p>
                </section>
            </div>

            <aside class="rounded-[24px] border border-[#dfe8e2] bg-white p-5 shadow-[0_2px_8px_rgba(20,61,43,.035)] sm:p-6 xl:sticky xl:top-4">
                <h2 class="admin-section-title text-[#194832]">Penerbitan</h2>
                <label class="mt-4 flex cursor-pointer items-center gap-3 rounded-xl border-2 px-4 py-3" :class="form.ditampilkan ? 'border-[#103f2d] bg-[#f1f7f3]' : 'border-[#dbe5de] bg-white'"><input v-model="form.ditampilkan" class="rounded border-[#aab9af] text-[#176543] focus:ring-[#176543]" type="checkbox" /><span><b class="block text-[15px] text-[#214b36]">Tampil di situs</b><small class="text-[13px] text-[#829087]">Pengunjung bisa mengunduh berkas</small></span></label>
                <p v-if="form.errors.ditampilkan" class="mt-1 text-[15px] text-red-700">{{ form.errors.ditampilkan }}</p>
                <dl class="mt-4 divide-y divide-dashed divide-[#d7e2da] text-[15px] text-[#536b5c]"><div class="flex items-center justify-between gap-3 py-3"><dt>Pengunggah</dt><dd class="max-w-[170px] truncate font-bold text-[#214b36]">{{ dokumen?.pengunggah?.name || $page.props.auth?.user?.name }}</dd></div><div v-if="ukuranTampilan" class="flex items-center justify-between gap-3 py-3"><dt>Ukuran berkas</dt><dd class="font-bold text-[#214b36]">{{ ukuranTampilan }}</dd></div></dl>
                <button class="mt-4 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#ed941e] px-4 font-bold text-[#33220b] transition hover:bg-[#df8613] disabled:cursor-wait disabled:opacity-60" type="submit" :disabled="form.processing"><Check class="h-4 w-4" />{{ form.processing ? 'Menyimpan...' : 'Simpan dokumen' }}</button>
                <Link :href="route('admin.dokumen.index')" class="mt-3 flex h-11 items-center justify-center rounded-xl border border-[#dbe5de] text-[15px] font-semibold text-[#456453] hover:bg-[#f7faf8]">Batal</Link>
                <button v-if="dokumen" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 px-4 py-2.5 text-[15px] font-semibold text-red-700 hover:bg-red-50" type="button" @click="hapusDokumen"><Trash2 class="h-4 w-4" /> Hapus dokumen</button>
            </aside>
        </form>
    </AdminLayout>
</template>
