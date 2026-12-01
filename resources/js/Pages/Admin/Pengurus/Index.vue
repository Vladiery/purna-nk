<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { computed, ref } from "vue";
import { CalendarDays, Pencil, Plus, Search, Trash2 } from "@lucide/vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    pengurus: { type: Array, default: () => [] },
    kelompok: { type: Object, required: true },
    jumlahKelompok: { type: Object, default: () => ({}) },
});

const pencarian = ref("");
const tabAktif = ref("semua");
const hapusForm = useForm({});

const tabKelompok = [
    { key: "semua", label: "Semua", kelompok: [] },
    { key: "harian", label: "Pengurus harian", kelompok: ["inti", "sekretaris", "bendahara", "staf_khusus"] },
    { key: "koordinator_wilayah", label: "Koordinator wilayah", kelompok: ["koordinator_wilayah"] },
    { key: "bidang", label: "Bidang", kelompok: ["bidang"] },
    { key: "dewan_penasihat", label: "Dewan penasihat", kelompok: ["dewan_penasihat"] },
    { key: "dewan_pembina", label: "Dewan pembina", kelompok: ["dewan_pembina"] },
];

const jumlahSemua = computed(() => props.pengurus.length);
const jumlahHarian = computed(() => ["inti", "sekretaris", "bendahara", "staf_khusus"]
    .reduce((jumlah, kelompok) => jumlah + Number(props.jumlahKelompok[kelompok] || 0), 0));
const jumlahUntukTab = (tab) => tab.key === "semua"
    ? jumlahSemua.value
    : tab.kelompok.reduce((jumlah, kelompok) => jumlah + Number(props.jumlahKelompok[kelompok] || 0), 0);

const pengurusTersaring = computed(() => {
    const tab = tabKelompok.find((item) => item.key === tabAktif.value);
    const kataKunci = pencarian.value.trim().toLocaleLowerCase("id-ID");

    return props.pengurus.filter((item) => {
        const cocokKelompok = !tab?.kelompok.length || tab.kelompok.includes(item.kelompok);
        const cocokCari = [item.nama, item.jabatan, item.wilayah, item.bidang]
            .filter(Boolean)
            .some((nilai) => nilai.toLocaleLowerCase("id-ID").includes(kataKunci));

        return cocokKelompok && cocokCari;
    });
});

const kelompokTersaring = computed(() => Object.keys(props.kelompok)
    .map((key) => ({ key, label: props.kelompok[key], anggota: pengurusTersaring.value.filter((item) => item.kelompok === key) }))
    .filter((item) => item.anggota.length));

async function hapusPengurus(item) {
    const dikonfirmasi = await confirmAction({
        title: "Hapus pengurus?",
        message: `${item.nama} akan dihapus dari daftar pengurus situs.`,
        confirmLabel: "Ya, hapus pengurus",
    });
    if (!dikonfirmasi) {
        return;
    }

    hapusForm.delete(route("admin.pengurus.destroy", item.id), { preserveScroll: true });
}
</script>

<template>
    <AdminLayout active-menu="pengurus">
        <Head title="Pengurus" />
        <div class="mx-auto max-w-[1500px]">
            <div class="mb-3 text-sm text-[#7b8d82]">Ruang pengelola <span class="px-1">›</span> <b class="font-semibold text-[#143d2b]">Pengurus</b></div>
            <div class="mb-6 flex flex-wrap items-center gap-3">
                <h1 class="font-heading text-3xl font-bold text-[#143d2b]">Pengurus</h1>
                <span class="rounded-lg bg-[#e1f3e8] px-3 py-1 text-xs font-bold text-[#1f7a49]">Periode 2024–2027 · Aktif</span>
                <Link :href="route('admin.pengurus.create')" class="ml-auto inline-flex h-12 items-center gap-2 rounded-xl bg-[#e99428] px-5 font-bold text-[#2a1b06] transition hover:brightness-95">
                    <Plus class="h-5 w-5" /> Tambah pengurus
                </Link>
            </div>

            <div class="mb-5 grid gap-4 sm:grid-cols-3">
                <article class="rounded-2xl border border-[#e1e8e3] bg-white p-4 shadow-sm">
                    <p class="text-sm text-[#6b7d72]">Jumlah pengurus</p><strong class="mt-1 block font-heading text-3xl">{{ jumlahSemua }}</strong>
                </article>
                <article class="rounded-2xl border border-[#e1e8e3] bg-white p-4 shadow-sm">
                    <p class="text-sm text-[#6b7d72]">Pengurus harian</p><strong class="mt-1 block font-heading text-3xl">{{ jumlahHarian }}</strong>
                </article>
                <article class="rounded-2xl border border-[#e1e8e3] bg-white p-4 shadow-sm">
                    <p class="text-sm text-[#6b7d72]">Koordinator wilayah</p><strong class="mt-1 block font-heading text-3xl">{{ jumlahKelompok.koordinator_wilayah || 0 }}</strong>
                </article>
            </div>

            <div class="mb-4 flex flex-wrap items-center gap-3">
                <label class="flex h-11 min-w-[240px] flex-1 items-center gap-2 rounded-xl border border-[#d3ddd6] bg-white px-4 text-[#7b8d82] sm:max-w-[360px]">
                    <Search class="h-4 w-4 shrink-0" /><span class="sr-only">Cari nama pengurus</span>
                    <input v-model="pencarian" class="w-full border-0 bg-transparent p-0 text-sm text-[#143d2b] outline-none placeholder:text-[#9aa79f] focus:ring-0" placeholder="Cari nama pengurus..." type="search" />
                </label>
                <span class="ml-auto inline-flex items-center gap-2 text-sm text-[#6b7d72]"><CalendarDays class="h-4 w-4" /> Periode <b class="text-[#143d2b]">2024–2027</b></span>
            </div>

            <div class="mb-4 flex gap-2 overflow-x-auto border-b border-[#e1e8e3]">
                <button v-for="tab in tabKelompok" :key="tab.key" type="button" class="shrink-0 border-b-[3px] px-2 pb-3 pt-2 text-sm text-[#6b7d72] transition" :class="tabAktif === tab.key ? 'border-[#e99428] font-bold text-[#143d2b]' : 'border-transparent hover:text-[#143d2b]'" @click="tabAktif = tab.key">
                    {{ tab.label }} <span class="ml-1 rounded-full bg-[#e8eee9] px-2 py-0.5 text-xs">{{ jumlahUntukTab(tab) }}</span>
                </button>
            </div>

            <div>
                <section class="overflow-hidden rounded-2xl border border-[#e1e8e3] bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] border-collapse text-left">
                            <thead><tr class="text-xs uppercase tracking-[.09em] text-[#6b7d72]"><th class="px-5 py-4 font-semibold">Nama</th><th class="px-4 py-4 font-semibold">Jabatan</th><th class="px-4 py-4 font-semibold">Wilayah / Bidang</th><th class="px-4 py-4 font-semibold">Status</th><th class="px-5 py-4 text-right font-semibold">Aksi</th></tr></thead>
                            <tbody v-for="grup in kelompokTersaring" :key="grup.key">
                                <tr class="bg-[#f1f6f2]"><td colspan="5" class="px-5 py-3 text-xs font-extrabold uppercase tracking-[.09em] text-[#4d6a5a]">{{ grup.label }} <span class="ml-1 font-bold text-[#8a9d92]">{{ grup.anggota.length }}</span></td></tr>
                                <tr v-for="item in grup.anggota" :key="item.id" class="border-t border-[#e1e8e3] transition hover:bg-[#f8fbf8]">
                                    <td class="px-5 py-3.5"><div class="flex items-center gap-3"><img v-if="item.foto" :src="item.foto" :alt="item.nama" class="h-10 w-10 rounded-full object-cover" /><span v-else class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#e1f3e8] text-sm font-extrabold text-[#103d2b]">{{ item.inisial }}</span><span class="font-bold text-[#143d2b]">{{ item.nama }}<small v-if="item.anggota" class="mt-0.5 block font-normal text-[#7b8d82]">{{ item.anggota.nomor_anggota }}</small></span></div></td>
                                    <td class="px-4 py-3.5 text-sm text-[#6b7d72]">{{ item.jabatan }}</td>
                                    <td class="px-4 py-3.5 text-sm text-[#6b7d72]">{{ item.wilayah || item.bidang || '—' }}</td>
                                    <td class="px-4 py-3.5"><span class="inline-flex items-center gap-2 rounded-full bg-[#e1f3e8] px-2.5 py-1 text-xs font-semibold text-[#1f7a49]"><span class="h-2 w-2 rounded-full bg-[#2e9e62]" />{{ item.ditampilkan ? 'Tampil' : 'Disembunyikan' }}</span></td>
                                    <td class="px-5 py-3.5"><div class="flex justify-end gap-1"><Link :href="route('admin.pengurus.edit', item.id)" class="rounded-lg p-2 text-[#b9690c] hover:bg-[#fff6e5]" :aria-label="`Ubah ${item.nama}`"><Pencil class="h-4 w-4" /></Link><button type="button" class="rounded-lg p-2 text-[#a3342c] hover:bg-[#fbe6e3]" :aria-label="`Hapus ${item.nama}`" @click="hapusPengurus(item)"><Trash2 class="h-4 w-4" /></button></div></td>
                                </tr>
                            </tbody>
                            <tbody v-if="!kelompokTersaring.length"><tr><td colspan="5" class="px-5 py-12 text-center text-[#7b8d82]">Tidak ada data pengurus yang cocok.</td></tr></tbody>
                        </table>
                    </div>
                    <div class="border-t border-[#e1e8e3] px-5 py-3 text-sm text-[#6b7d72]">{{ pengurusTersaring.length }} pengurus · Urutan ini digunakan di halaman Tentang Kami.</div>
                </section>

            </div>
        </div>
    </AdminLayout>
</template>
