<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { computed, watch } from "vue";
import { ImagePlus, Save, X } from "@lucide/vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    pengurus: { type: Object, default: null },
    kelompok: { type: Object, required: true },
    anggota: { type: Array, default: () => [] },
});

const form = useForm({
    nama: props.pengurus?.nama || "",
    kelompok: props.pengurus?.kelompok || "inti",
    jabatan: props.pengurus?.jabatan || "",
    wilayah: props.pengurus?.wilayah || "",
    bidang: props.pengurus?.bidang || "",
    periode: props.pengurus?.periode || "2024-2027",
    anggota_id: props.pengurus?.anggota_id || "",
    foto: null,
    hapus_foto: false,
    urutan: props.pengurus?.urutan || 0,
    ditampilkan: props.pengurus?.ditampilkan ?? true,
});

const kelompokHarian = ["inti", "sekretaris", "bendahara", "staf_khusus"];
const pratinjauFoto = computed(() => {
    if (form.foto instanceof File) {
        return URL.createObjectURL(form.foto);
    }

    return form.hapus_foto ? null : props.pengurus?.foto || null;
});
const judulHalaman = computed(() => props.pengurus ? "Ubah pengurus" : "Tambah pengurus");

watch(() => form.kelompok, (kelompok) => {
    if (kelompok !== "koordinator_wilayah") {
        form.wilayah = "";
    }

    if (kelompok !== "bidang") {
        form.bidang = "";
    }
});

function pilihFoto(event) {
    form.foto = event.target.files?.[0] || null;
    form.hapus_foto = false;
}

function simpan() {
    if (props.pengurus) {
        form.transform((data) => ({ ...data, _method: "put" }))
            .post(route("admin.pengurus.update", props.pengurus.id), { forceFormData: true });

        return;
    }

    form.post(route("admin.pengurus.store"), { forceFormData: true });
}
</script>

<template>
    <AdminLayout active-menu="pengurus">
        <Head :title="judulHalaman" />
        <div class="mx-auto max-w-[1200px]">
            <div class="mb-4 text-sm text-[#7b8d82]"><Link :href="route('admin.pengurus.index')" class="font-semibold text-[#1f6b45]">‹ Pengurus</Link><span class="px-1">›</span>{{ judulHalaman }}</div>
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div><h1 class="font-heading text-3xl font-bold text-[#143d2b]">{{ judulHalaman }}</h1><p class="mt-1 text-sm text-[#6b7d72]">Kelola data yang tampil pada halaman Tentang Kami.</p></div>
                <span class="rounded-lg bg-[#e1f3e8] px-3 py-1.5 text-xs font-bold text-[#1f7a49]">Periode {{ form.periode || '2024–2027' }}</span>
            </div>

            <form class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_320px]" @submit.prevent="simpan">
                <div class="space-y-5">
                    <section class="rounded-2xl border border-[#e1e8e3] bg-white p-6 shadow-sm max-sm:p-4">
                        <h2 class="flex items-center gap-3 font-heading text-xl font-bold"><span class="grid h-8 w-8 place-items-center rounded-full bg-[#103d2b] text-sm text-white">1</span>Orang</h2>
                        <p class="mb-5 ml-11 text-sm text-[#6b7d72]">Nama ditulis seperti yang akan tampil di situs.</p>
                        <label class="mb-4 block"><span class="mb-1.5 block text-sm font-semibold">Nama lengkap</span><input v-model="form.nama" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-2 focus:ring-[#176543]/15" placeholder="Nama pengurus" required /><small v-if="form.errors.nama" class="mt-1 block text-red-700">{{ form.errors.nama }}</small></label>
                        <label class="mb-4 block"><span class="mb-1.5 block text-sm font-semibold">Hubungkan ke data anggota (boleh kosong)</span><select v-model="form.anggota_id" class="w-full rounded-xl border border-[#d3ddd6] bg-white px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15"><option value="">Tidak dihubungkan</option><option v-for="anggotaItem in anggota" :key="anggotaItem.id" :value="anggotaItem.id">{{ anggotaItem.nama }} · {{ anggotaItem.nomor_anggota }}</option></select><small v-if="form.errors.anggota_id" class="mt-1 block text-red-700">{{ form.errors.anggota_id }}</small></label>

                        <div class="mb-2 text-sm font-semibold">Foto (boleh kosong)</div>
                        <label class="flex min-h-[110px] cursor-pointer items-center justify-center gap-4 rounded-2xl border-2 border-dashed border-[#b9c8bd] bg-[#fafcfa] px-4 py-5 text-sm text-[#5b6a62] transition hover:bg-[#f1f7f3]">
                            <img v-if="pratinjauFoto" :src="pratinjauFoto" alt="Pratinjau foto pengurus" class="h-16 w-16 rounded-full object-cover" />
                            <span v-else class="grid h-12 w-12 place-items-center rounded-full bg-[#e1f3e8] text-[#176543]"><ImagePlus class="h-6 w-6" /></span>
                            <span><b class="text-[#176543]">Pilih foto</b> atau seret ke sini<small class="mt-1 block">JPG, PNG, atau WebP · maksimal 2 MB</small></span>
                            <input class="sr-only" type="file" accept="image/jpeg,image/png,image/webp" @change="pilihFoto" />
                        </label>
                        <button v-if="props.pengurus?.foto && !form.hapus_foto" type="button" class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-[#a3342c]" @click="form.hapus_foto = true; form.foto = null"><X class="h-4 w-4" /> Hapus foto</button>
                        <p v-if="form.errors.foto" class="mt-1 text-sm text-red-700">{{ form.errors.foto }}</p>
                    </section>

                    <section class="rounded-2xl border border-[#e1e8e3] bg-white p-6 shadow-sm max-sm:p-4">
                        <h2 class="flex items-center gap-3 font-heading text-xl font-bold"><span class="grid h-8 w-8 place-items-center rounded-full bg-[#103d2b] text-sm text-white">2</span>Kedudukan</h2>
                        <p class="mb-5 ml-11 text-sm text-[#6b7d72]">Pilih kelompoknya; kolom wilayah atau bidang akan menyesuaikan.</p>
                        <label class="mb-4 block"><span class="mb-1.5 block text-sm font-semibold">Kelompok</span><select v-model="form.kelompok" class="w-full rounded-xl border border-[#d3ddd6] bg-white px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15"><option v-for="(label, key) in kelompok" :key="key" :value="key">{{ label }}</option></select><small v-if="form.errors.kelompok" class="mt-1 block text-red-700">{{ form.errors.kelompok }}</small></label>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label><span class="mb-1.5 block text-sm font-semibold">Jabatan</span><input v-model="form.jabatan" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" placeholder="Contoh: Ketua" required /><small v-if="form.errors.jabatan" class="mt-1 block text-red-700">{{ form.errors.jabatan }}</small></label>
                            <label v-if="form.kelompok === 'koordinator_wilayah'"><span class="mb-1.5 block text-sm font-semibold">Wilayah</span><input v-model="form.wilayah" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" placeholder="Contoh: Jawa Timur" required /><small v-if="form.errors.wilayah" class="mt-1 block text-red-700">{{ form.errors.wilayah }}</small></label>
                            <label v-if="form.kelompok === 'bidang'"><span class="mb-1.5 block text-sm font-semibold">Bidang</span><input v-model="form.bidang" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-2 focus:ring-[#176543]/15" placeholder="Nama bidang" required /><small v-if="form.errors.bidang" class="mt-1 block text-red-700">{{ form.errors.bidang }}</small></label>
                        </div>
                    </section>
                </div>

                <aside class="space-y-4 lg:sticky lg:top-5">
                    <section class="rounded-2xl border border-[#e1e8e3] bg-white p-5 shadow-sm">
                        <h2 class="mb-3 font-bold">Penerbitan</h2>
                        <label class="mb-3 block"><span class="mb-1.5 block text-sm text-[#6b7d72]">Periode</span><input v-model="form.periode" class="w-full rounded-xl border border-[#d3ddd6] px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" placeholder="2024-2027" required /><small v-if="form.errors.periode" class="mt-1 block text-red-700">{{ form.errors.periode }}</small></label>
                        <label class="mb-3 block"><span class="mb-1.5 block text-sm text-[#6b7d72]">Urutan</span><input v-model.number="form.urutan" min="0" type="number" class="w-full rounded-xl border border-[#d3ddd6] px-4 py-3 text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" /></label>
                        <label class="flex items-center gap-2 border-t border-dashed border-[#e1e8e3] py-3 text-sm"><input v-model="form.ditampilkan" type="checkbox" class="rounded border-[#b9c8bd] text-[#176543] focus:ring-[#176543]" /> Tampilkan di halaman Tentang Kami</label>
                        <button type="submit" class="mt-2 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#e99428] px-4 font-bold text-[#2a1b06] transition hover:brightness-95 disabled:opacity-60" :disabled="form.processing"><Save class="h-4 w-4" />{{ form.processing ? 'Menyimpan...' : 'Simpan pengurus' }}</button>
                        <Link :href="route('admin.pengurus.index')" class="mt-2 flex h-11 w-full items-center justify-center rounded-xl border border-[#d3ddd6] bg-white font-semibold text-[#143d2b] hover:bg-[#f6f9f6]">Batal</Link>
                        <p class="mt-3 text-xs leading-relaxed text-[#7b8d82]">Perubahan pada pengurus yang ditampilkan akan langsung muncul di halaman Tentang Kami.</p>
                    </section>
                    <div v-if="kelompokHarian.includes(form.kelompok)" class="rounded-xl border border-[#f0d49c] bg-[#fff6e5] p-4 text-sm leading-relaxed text-[#7a520d]">Kelompok ini termasuk pengurus harian dan tidak memiliki kolom wilayah atau bidang.</div>
                </aside>
            </form>
        </div>
    </AdminLayout>
</template>
