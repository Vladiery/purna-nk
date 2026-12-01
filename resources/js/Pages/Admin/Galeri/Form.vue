<script setup>
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import {
    CalendarDays,
    Check,
    Image as ImageIcon,
    Trash2,
    Upload,
} from "@lucide/vue";
import { computed, onBeforeUnmount, ref } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    album: { type: Object, default: null },
    wilayah: { type: Array, default: () => [] },
});

const form = useForm({
    judul: props.album?.judul || "",
    kategori: props.album?.kategori || "Kegiatan",
    deskripsi: props.album?.deskripsi || "",
    tanggal_album: props.album?.tanggal_album
        ? String(props.album.tanggal_album).slice(0, 10)
        : new Date().toISOString().slice(0, 10),
    lokasi: props.album?.lokasi || "Pusat",
    sampul: null,
    foto: [],
    sampul_foto_id: null,
});

const fotoBaru = ref([]);
const fotoTerpilih = ref([]);
const sampulPreviewBaru = ref("");
const inputFoto = ref(null);
const inputTanggal = ref(null);

const jumlahFoto = computed(() => (props.album?.fotos?.length || 0) + fotoBaru.value.length);
const tanggalAlbumTampilan = computed(() => {
    if (!form.tanggal_album) {
        return "Pilih tanggal";
    }

    return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric",
    }).format(new Date(`${form.tanggal_album}T00:00:00`));
});
const sampulFotoTerpilih = computed(() =>
    props.album?.fotos?.find((foto) => foto.id === Number(form.sampul_foto_id)),
);
const sampulAktif = computed(
    () => sampulPreviewBaru.value || sampulFotoTerpilih.value?.nama_file || props.album?.sampul || "",
);

function pilihFoto(event) {
    tambahFoto(event.target.files);
    event.target.value = "";
}

function jatuhkanFoto(event) {
    tambahFoto(event.dataTransfer.files);
}

function bukaPemilihTanggal() {
    const input = inputTanggal.value;

    if (typeof input?.showPicker === "function") {
        input.showPicker();
        return;
    }

    input?.click();
}

function tambahFoto(files) {
    const tandaFile = (file) => `${file.name}:${file.size}:${file.lastModified}:${file.type}`;
    const tandaFileTerpilih = new Set(fotoBaru.value.map(({ file }) => tandaFile(file)));
    const fotoValid = Array.from(files || []).filter((file) => {
        const tanda = tandaFile(file);

        if (!file.type.startsWith("image/") || tandaFileTerpilih.has(tanda)) {
            return false;
        }

        tandaFileTerpilih.add(tanda);

        return true;
    });
    const jumlahTersisa = Math.max(0, 30 - jumlahFoto.value);

    fotoBaru.value = [
        ...fotoBaru.value,
        ...fotoValid.slice(0, jumlahTersisa).map((file) => ({
            id: `${file.name}-${file.lastModified}-${Math.random()}`,
            file,
            preview: URL.createObjectURL(file),
        })),
    ];
    form.foto = fotoBaru.value.map((foto) => foto.file);
}

function hapusFotoBaru(foto) {
    URL.revokeObjectURL(foto.preview);
    fotoBaru.value = fotoBaru.value.filter((item) => item.id !== foto.id);
    fotoTerpilih.value = fotoTerpilih.value.filter((id) => id !== foto.id);
    form.foto = fotoBaru.value.map((item) => item.file);

    if (form.sampul === foto.file) {
        form.sampul = null;
        sampulPreviewBaru.value = "";
    }
}

function toggleFoto(id) {
    fotoTerpilih.value = fotoTerpilih.value.includes(id)
        ? fotoTerpilih.value.filter((item) => item !== id)
        : [...fotoTerpilih.value, id];
}

function jadikanSampul() {
    const fotoId = fotoTerpilih.value[0];
    const fotoTersimpan = props.album?.fotos?.find((foto) => `tersimpan-${foto.id}` === fotoId);
    const fotoLokal = fotoBaru.value.find((foto) => foto.id === fotoId);

    if (fotoTersimpan) {
        form.sampul_foto_id = fotoTersimpan.id;
        form.sampul = null;
        sampulPreviewBaru.value = "";
    } else if (fotoLokal) {
        form.sampul = fotoLokal.file;
        form.sampul_foto_id = null;
        sampulPreviewBaru.value = fotoLokal.preview;
    }
}

async function hapusFotoTersimpan(foto) {
    const dikonfirmasi = await confirmAction({
        title: "Hapus foto ini?",
        message: "Foto akan dihapus dari album dan tidak dapat dipulihkan.",
        confirmLabel: "Ya, hapus foto",
    });
    if (dikonfirmasi) {
        router.delete(route("admin.galeri.foto.destroy", { galeri: props.album.id, foto: foto.id }), {
            preserveScroll: true,
        });
    }
}

function simpan() {
    if (form.processing) {
        return;
    }

    const url = props.album
        ? route("admin.galeri.update", props.album.id)
        : route("admin.galeri.store");
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            fotoBaru.value.forEach((foto) => URL.revokeObjectURL(foto.preview));
            fotoBaru.value = [];
            fotoTerpilih.value = [];
            sampulPreviewBaru.value = "";
            form.foto = [];
            form.sampul = null;
            form.sampul_foto_id = null;
        },
    };

    if (props.album) {
        form.transform((data) => ({ ...data, _method: "put" })).post(url, options);
        return;
    }

    form.post(url, options);
}

async function hapusAlbum() {
    const dikonfirmasi = await confirmAction({
        title: "Hapus album ini?",
        message: `Album “${props.album.judul}” beserta semua fotonya akan dihapus permanen.`,
        confirmLabel: "Ya, hapus album",
    });
    if (dikonfirmasi) {
        router.delete(route("admin.galeri.destroy", props.album.id));
    }
}

onBeforeUnmount(() => {
    fotoBaru.value.forEach((foto) => URL.revokeObjectURL(foto.preview));
});
</script>

<template>
    <Head :title="album ? 'Ubah Album Galeri' : 'Buat Album Galeri'" />

    <AdminLayout active-menu="galeri">
        <div class="mx-auto max-w-[1500px]">
            <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[15px] text-[#829087]">
                        <Link :href="route('admin.galeri.index')" class="font-semibold text-[#24794a] hover:underline">â€¹ Galeri</Link>
                        <span class="px-1">â€º</span>
                        <span>{{ album?.judul || "Album baru" }}</span>
                    </p>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <h1 class="admin-page-title text-[#153e2d]">{{ album?.judul || "Buat album" }}</h1>
                        <span class="rounded-full bg-[#e1f3e8] px-3 py-1 text-[15px] font-bold text-[#24794a]">{{ jumlahFoto }} foto</span>
                    </div>
                </div>
                <label class="inline-flex h-12 cursor-pointer items-center gap-2 rounded-2xl bg-[#ed941e] px-5 text-[15px] font-bold text-[#33220b] shadow-sm transition hover:bg-[#df8613]">
                    <Upload class="h-5 w-5" /> Tambah foto
                    <input ref="inputFoto" class="sr-only" type="file" accept="image/jpeg,image/png,image/webp" multiple @change="pilihFoto" />
                </label>
            </header>

            <form class="album-form-layout items-start" @submit.prevent="simpan">
                <div class="min-w-0 space-y-5">
                    <label
                        class="flex min-h-32 cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-[#b9c8bd] bg-[#fafcfa] px-5 py-6 text-center transition hover:border-[#176543] hover:bg-[#f1f7f3]"
                        @dragover.prevent
                        @drop.prevent="jatuhkanFoto"
                    >
                        <span class="grid h-14 w-14 place-items-center rounded-full bg-[#e1f3e8] text-[#24794a]"><ImageIcon class="h-7 w-7" /></span>
                        <span class="text-lg font-bold text-[#176543]">Seret foto ke sini, atau klik untuk memilih</span>
                        <span class="text-[15px] text-[#829087]">Bisa banyak sekaligus. JPG, PNG, atau WebP, maksimal 30 foto.</span>
                        <input class="sr-only" type="file" accept="image/jpeg,image/png,image/webp" multiple @change="pilihFoto" />
                    </label>
                    <p v-if="form.errors.foto" class="text-[15px] text-red-700">{{ form.errors.foto }}</p>
                    <ul v-if="Object.keys(form.errors).some((key) => key.startsWith('foto.'))" class="list-inside list-disc text-[15px] text-red-700">
                        <li v-for="(pesan, key) in form.errors" :key="key">{{ key.startsWith('foto.') ? pesan : '' }}</li>
                    </ul>

                    <div v-if="fotoTerpilih.length" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#103f2d] px-5 py-4 text-white">
                        <strong>{{ fotoTerpilih.length }} foto dipilih</strong>
                        <div class="flex gap-2">
                            <button class="rounded-xl border border-white/35 px-4 py-2 text-[15px] font-semibold transition hover:bg-white/10" type="button" @click="jadikanSampul">Jadikan sampul</button>
                            <button class="selection-clear rounded-xl bg-white px-4 py-2 text-[15px] font-semibold transition hover:bg-[#fff4f2]" type="button" @click="fotoTerpilih = []">Batal pilih</button>
                        </div>
                    </div>

                    <p class="text-[15px] text-[#829087]">Pilih foto untuk mengatur sampul album. Foto baru akan disimpan bersama album.</p>
                    <div v-if="album?.fotos?.length || fotoBaru.length" class="grid grid-cols-2 gap-x-3 gap-y-5 sm:grid-cols-3 lg:grid-cols-4">
                        <article v-for="foto in album?.fotos || []" :key="`tersimpan-${foto.id}`" class="min-w-0">
                            <div class="album-photo-tile" :class="{ 'album-photo-selected': fotoTerpilih.includes(`tersimpan-${foto.id}`) }">
                                <img class="h-full w-full object-cover" :src="foto.nama_file" :alt="foto.teks_alternatif || album.judul" />
                                <span v-if="sampulAktif === foto.nama_file" class="absolute right-2 top-2 rounded-full bg-[#ed941e] px-3 py-1 text-xs font-bold text-[#33220b]">Sampul</span>
                                <button class="absolute left-2 top-2 grid h-8 w-8 place-items-center rounded-lg bg-[#103f2d]/90 text-white" type="button" :aria-label="`Pilih foto ${foto.id}`" :aria-pressed="fotoTerpilih.includes(`tersimpan-${foto.id}`)" @click="toggleFoto(`tersimpan-${foto.id}`)">
                                    <Check v-if="fotoTerpilih.includes(`tersimpan-${foto.id}`)" class="h-5 w-5" /><span v-else class="h-4 w-4 rounded border border-white/80" />
                                </button>
                                <button class="absolute bottom-2 right-2 grid h-8 w-8 place-items-center rounded-lg bg-white/95 text-[#a53c34] shadow" type="button" :aria-label="`Hapus foto ${foto.id}`" @click="hapusFotoTersimpan(foto)"><Trash2 class="h-4 w-4" /></button>
                            </div>
                            <p class="mt-2 truncate px-1 text-[15px] text-[#52685a]">{{ foto.teks_alternatif || album.judul }}</p>
                        </article>
                        <article v-for="(foto, index) in fotoBaru" :key="foto.id" class="min-w-0">
                            <div class="album-photo-tile" :class="{ 'album-photo-selected': fotoTerpilih.includes(foto.id) }">
                                <img class="h-full w-full object-cover" :src="foto.preview" :alt="foto.file.name" />
                                <span v-if="sampulPreviewBaru === foto.preview" class="absolute right-2 top-2 rounded-full bg-[#ed941e] px-3 py-1 text-xs font-bold text-[#33220b]">Sampul</span>
                                <button class="absolute left-2 top-2 grid h-8 w-8 place-items-center rounded-lg bg-[#103f2d]/90 text-white" type="button" :aria-label="`Pilih foto baru ${index + 1}`" :aria-pressed="fotoTerpilih.includes(foto.id)" @click="toggleFoto(foto.id)">
                                    <Check v-if="fotoTerpilih.includes(foto.id)" class="h-5 w-5" /><span v-else class="h-4 w-4 rounded border border-white/80" />
                                </button>
                                <button class="absolute bottom-2 right-2 grid h-8 w-8 place-items-center rounded-lg bg-white/95 text-[#a53c34] shadow" type="button" :aria-label="`Hapus ${foto.file.name} dari pilihan`" @click="hapusFotoBaru(foto)"><Trash2 class="h-4 w-4" /></button>
                            </div>
                            <p class="mt-2 truncate px-1 text-[15px] text-[#52685a]">{{ foto.file.name }}</p>
                        </article>
                    </div>
                    <div v-else class="rounded-2xl border border-dashed border-[#d4e0d7] bg-white px-5 py-8 text-center text-[15px] text-[#829087]">
                        Belum ada foto. Tambahkan beberapa foto untuk melihat pratinjau album.
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#dce6df] pt-4 text-[15px] text-[#829087]">
                        <span>Menampilkan {{ jumlahFoto }} foto</span>
                        <span v-if="form.progress" class="font-semibold text-[#24794a]">Mengunggah {{ form.progress.percentage }}%</span>
                    </div>
                </div>

                <aside class="space-y-4 lg:sticky lg:top-4">
                    <section class="rounded-2xl border border-[#dfe8e2] bg-white p-6 shadow-[0_2px_8px_rgba(20,61,43,.04)]" aria-labelledby="tentang-album-heading">
                        <h2 id="tentang-album-heading" class="admin-section-title text-[#153e2d]">Tentang album</h2>

                        <label class="mt-2 block">
                            <span class="mb-1 block font-semibold text-[#315642]">Nama album</span>
                            <input v-model="form.judul" class="h-11 w-full rounded-xl border border-[#d1ddd5] bg-white px-4 text-[15px] text-[#214b36] focus:border-[#176d49] focus:ring-2 focus:ring-[#176d49]/15" type="text" maxlength="180" placeholder="Contoh: Silaturahmi anggota" required />
                            <small v-if="form.errors.judul" class="mt-1 block text-[15px] text-red-700">{{ form.errors.judul }}</small>
                        </label>

                        <fieldset class="mt-2">
                            <legend class="mb-1 font-semibold text-[#315642]">Jenis</legend>
                            <div class="grid grid-cols-2 gap-2">
                                <button v-for="jenis in ['Kegiatan', 'Kenangan lama']" :key="jenis" class="album-category-choice h-10 whitespace-nowrap rounded-xl border-2 px-1 text-[15px] font-semibold transition" :class="{ 'is-active': form.kategori === jenis }" type="button" :aria-pressed="form.kategori === jenis" @click="form.kategori = jenis">{{ jenis }}</button>
                            </div>
                            <small v-if="form.errors.kategori" class="mt-1 block text-[15px] text-red-700">{{ form.errors.kategori }}</small>
                        </fieldset>

                        <dl class="mt-3 divide-y divide-dashed divide-[#d5e0d8] text-[15px] text-[#536b5c]">
                            <div class="flex min-h-9 items-center justify-between gap-3 py-1">
                                <dt>Wilayah</dt>
                                <dd class="relative max-w-[68%]">
                                    <select v-model="form.lokasi" class="album-inline-select w-full border-0 bg-transparent py-1 pl-2 pr-5 text-right font-bold text-[#214b36] focus:ring-0">
                                        <option v-for="item in wilayah" :key="item" :value="item">{{ item }}</option>
                                    </select>
                                </dd>
                            </div>
                            <div class="flex min-h-9 items-center justify-between gap-3 py-1">
                                <dt>Tanggal acara</dt>
                                <dd>
                                    <div class="album-date-row">
                                        <span class="font-bold text-[#214b36]">{{ tanggalAlbumTampilan }}</span>
                                        <button class="grid h-7 w-7 place-items-center rounded-md text-[#214b36] transition hover:bg-[#eaf3ec]" type="button" aria-label="Pilih tanggal acara" @click="bukaPemilihTanggal"><CalendarDays class="h-4 w-4" /></button>
                                        <input ref="inputTanggal" v-model="form.tanggal_album" class="sr-only" type="date" aria-label="Tanggal acara" required />
                                    </div>
                                </dd>
                            </div>
                            <div class="flex min-h-9 items-center justify-between gap-3 py-1">
                                <dt>Status</dt>
                                <dd class="font-bold text-[#174d37]">{{ album ? "Tersimpan" : "Siap disimpan" }}</dd>
                            </div>
                        </dl>
                        <p v-if="form.errors.lokasi" class="mt-1 text-[15px] text-red-700">{{ form.errors.lokasi }}</p>
                        <p v-if="form.errors.tanggal_album" class="mt-1 text-[15px] text-red-700">{{ form.errors.tanggal_album }}</p>

                        <label class="mt-2 block">
                            <span class="mb-1 block font-semibold text-[#315642]">Keterangan <span class="font-normal text-[#829087]">(boleh kosong)</span></span>
                            <textarea v-model="form.deskripsi" class="min-h-28 w-full resize-y rounded-xl border border-[#d1ddd5] bg-white px-4 py-3 text-[15px] leading-relaxed text-[#214b36] focus:border-[#176d49] focus:ring-2 focus:ring-[#176d49]/15" maxlength="2000" placeholder="Ceritakan singkat tentang album ini..."></textarea>
                            <small v-if="form.errors.deskripsi" class="mt-1 block text-[15px] text-red-700">{{ form.errors.deskripsi }}</small>
                        </label>

                        <div class="mt-3 overflow-hidden rounded-xl bg-[#174d37]">
                            <div class="aspect-[16/9] bg-[#174d37]">
                                <img v-if="sampulAktif" class="h-full w-full object-cover" :src="sampulAktif" :alt="form.judul || 'Sampul album'" />
                                <div v-else class="grid h-full place-items-center text-white/60"><ImageIcon class="h-9 w-9" /></div>
                            </div>
                            <p class="px-3 py-2 text-xs text-white/75">Pratinjau sampul album</p>
                        </div>
                        <p v-if="form.errors.sampul" class="mt-2 text-[15px] text-red-700">{{ form.errors.sampul }}</p>
                        <p v-if="form.errors.sampul_foto_id" class="mt-2 text-[15px] text-red-700">{{ form.errors.sampul_foto_id }}</p>

                        <button class="mt-3 inline-flex h-12 w-full items-center justify-center rounded-xl bg-[#ed941e] px-4 text-[15px] font-bold text-[#33220b] transition hover:bg-[#df8613] disabled:cursor-wait disabled:opacity-60" type="submit" :disabled="form.processing">{{ form.processing ? "Menyimpan..." : "Simpan perubahan" }}</button>
                        <button v-if="album" class="mt-3 inline-flex h-11 w-full items-center justify-center rounded-xl border border-[#e5c9c5] bg-white px-4 text-[15px] font-semibold text-[#9a3f37] transition hover:bg-[#fff8f7]" type="button" @click="hapusAlbum">Hapus album</button>
                        <Link :href="route('admin.galeri.index')" class="mt-3 flex h-11 items-center justify-center rounded-xl border border-[#dbe5de] text-[15px] font-semibold text-[#456453] hover:bg-[#f7faf8]">Batal</Link>
                    </section>
                </aside>
            </form>
        </div>
    </AdminLayout>
</template>

<style scoped>
.album-form-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-items: start;
    gap: 1.25rem;
}

.album-photo-tile {
    position: relative;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    border: 2px solid transparent;
    border-radius: 1rem;
    background: linear-gradient(135deg, #e9a640, #c97b17);
}

.album-photo-selected {
    border-color: #103f2d;
    box-shadow: 0 0 0 2px #103f2d;
}

.selection-clear {
    min-width: 96px;
    color: #a53c34 !important;
    white-space: nowrap;
}

.album-inline-select {
    cursor: pointer;
}

.album-category-choice {
    border-color: #d7e0d9;
    background: #fff;
    color: #62776a;
}

.album-category-choice:hover {
    border-color: #8fac98;
}

.album-category-choice.is-active {
    border-color: #174d37;
    background: #f0f7f2;
    color: #174d37;
}

.album-date-row {
    display: flex;
    min-height: 2rem;
    align-items: center;
    justify-content: flex-end;
    gap: 0.35rem;
    white-space: nowrap;
}

@media (min-width: 1024px) {
    .album-form-layout {
        grid-template-columns: minmax(0, 1fr) 320px;
    }
}
</style>
