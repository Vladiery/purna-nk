<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import {
    MapPin,
    Pencil,
    Plus,
    Save,
    Search,
    Shield,
    ShieldCheck,
    Settings,
    Trash2,
    UserCheck,
    Users,
    UsersRound,
    X,
} from "@lucide/vue";
import { computed, onBeforeUnmount, ref, watch } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { confirmAction } from "@/composables/useAdminFeedback";

const props = defineProps({
    daftarPengguna: { type: Array, default: () => [] },
    roles: { type: Object, default: () => ({}) },
    wilayahOptions: { type: Array, default: () => [] },
    heroSettings: { type: Object, required: true },
    contactSettings: { type: Object, required: true },
});

const pencarian = ref("");
const tabAktif = ref("pengaturan");
const operasiPengguna = useForm({});
const modalUbahPengguna = ref(false);
const penggunaDiedit = ref(null);
const formUbahPengguna = useForm({
    name: "",
    email: "",
    role: "pengelola",
    wilayah: "",
});
const formHero = useForm({
    hero_label: props.heroSettings.hero_label,
    hero_title: props.heroSettings.hero_title,
    hero_text: props.heroSettings.hero_text,
    hero_button: props.heroSettings.hero_button,
    hero_href: props.heroSettings.hero_href,
    hero_image: null,
});
const formKontak = useForm({
    email: props.contactSettings.email,
    telepon: props.contactSettings.telepon,
    jam_layanan: props.contactSettings.jam_layanan,
    alamat_sekretariat: props.contactSettings.alamat_sekretariat,
    whatsapp: props.contactSettings.whatsapp,
});
const pratinjauHero = ref(props.heroSettings.hero_image);

watch(() => formHero.hero_image, (gambar) => {
    if (pratinjauHero.value?.startsWith("blob:")) {
        URL.revokeObjectURL(pratinjauHero.value);
    }

    pratinjauHero.value = gambar instanceof File
        ? URL.createObjectURL(gambar)
        : props.heroSettings.hero_image;
});

onBeforeUnmount(() => {
    if (pratinjauHero.value?.startsWith("blob:")) {
        URL.revokeObjectURL(pratinjauHero.value);
    }
});

function pilihGambarHero(event) {
    formHero.hero_image = event.target.files?.[0] || null;
}

function simpanHero() {
    formHero.transform((data) => ({ ...data, _method: "put" }))
        .post(route("admin.pengaturan.hero-beranda.update"), { forceFormData: true });
}

function simpanKontak() {
    formKontak.put(route("admin.pengaturan.kontak.update"));
}

const roleMeta = {
    admin: { label: "Admin", badgeClass: "bg-[#eaf4ee] text-[#1e7c49]", icon: ShieldCheck },
    pengelola: { label: "Pengelola", badgeClass: "bg-[#eef2f9] text-[#2c5da8]", icon: UserCheck },
    koordinator_wilayah: { label: "Koordinator Wilayah", badgeClass: "bg-[#eaf4ee] text-[#1e7c49]", icon: MapPin },
};

const penggunaTersaring = computed(() => {
    const q = pencarian.value.trim().toLowerCase();
    if (!q) return props.daftarPengguna;
    return props.daftarPengguna.filter(
        (u) =>
            u.name?.toLowerCase().includes(q) ||
            u.email?.toLowerCase().includes(q) ||
            u.wilayah?.toLowerCase().includes(q) ||
            u.role?.toLowerCase().includes(q)
    );
});

const totalPengguna = computed(() => props.daftarPengguna.length);
const totalAdmin = computed(() => props.daftarPengguna.filter((u) => u.role === "admin").length);
const totalPengelola = computed(() => props.daftarPengguna.filter((u) => u.role === "pengelola").length);
const judulHalaman = computed(() => tabAktif.value === "pengaturan" ? "Pengaturan Panel" : "Daftar Admin");

function formatTanggal(str) {
    if (!str) return "—";
    const d = new Date(str);
    return d.toLocaleDateString("id-ID", {
        day: "numeric",
        month: "short",
        year: "numeric",
    });
}

async function ubahStatusPengguna(user) {
    const isActive = user.is_active;
    const dikonfirmasi = await confirmAction({
        title: isActive ? "Nonaktifkan akun?" : "Aktifkan akun?",
        message: isActive
            ? `Akun ${user.name} tidak akan bisa masuk ke panel sampai diaktifkan kembali.`
            : `Akun ${user.name} akan mendapat akses kembali ke panel.`,
        confirmLabel: isActive ? "Ya, nonaktifkan" : "Ya, aktifkan",
        tone: isActive ? "danger" : "warning",
    });
    if (!dikonfirmasi) return;

    operasiPengguna.patch(route("admin.pengguna.status", user.id));
}

watch(() => formUbahPengguna.role, (role) => {
    if (role !== "koordinator_wilayah") {
        formUbahPengguna.wilayah = "";
    }
});

function bukaUbahPengguna(user) {
    penggunaDiedit.value = user;
    formUbahPengguna.clearErrors();
    formUbahPengguna.name = user.name || "";
    formUbahPengguna.email = user.email || "";
    formUbahPengguna.role = user.role || "pengelola";
    formUbahPengguna.wilayah = user.wilayah || "";
    modalUbahPengguna.value = true;
}

function simpanUbahPengguna() {
    if (!penggunaDiedit.value) return;

    formUbahPengguna.put(route("admin.pengguna.update", penggunaDiedit.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            modalUbahPengguna.value = false;
            penggunaDiedit.value = null;
        },
    });
}

async function hapusPengguna(user) {
    const dikonfirmasi = await confirmAction({
        title: "Hapus akun pengguna?",
        message: `Akun ${user.name} (${user.email}) akan dihapus permanen dan tidak lagi bisa masuk ke panel.`,
        confirmLabel: "Ya, hapus akun",
        tone: "danger",
    });
    if (!dikonfirmasi) return;

    operasiPengguna.delete(route("admin.pengguna.destroy", user.id), {
        preserveScroll: true,
    });
}

async function resetSandiPengguna(user) {
    const dikonfirmasi = await confirmAction({
        title: "Reset kata sandi?",
        message: `Kata sandi ${user.name} akan diganti. Sandi sementara baru akan ditampilkan sekali dan wajib diganti saat login.`,
        confirmLabel: "Ya, reset sandi",
        tone: "warning",
    });
    if (!dikonfirmasi) return;

    operasiPengguna.post(route("admin.pengguna.reset-password", user.id));
}
</script>

<template>
    <Head :title="`${judulHalaman} - Ruang Pengelola`" />
    <AdminLayout active-menu="pengaturan">
        <div class="mx-auto max-w-6xl">
            <!-- Breadcrumb -->
            <div class="mb-3 text-sm text-[#7b8d82]">
                <span>Ruang pengelola</span>
                <span class="px-2">›</span>
                <b class="font-semibold text-[#143d2b]">Pengaturan</b>
            </div>

            <!-- Page Title & Header -->
            <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="admin-page-title text-[#143d2b]">{{ judulHalaman }}</h1>
                    <p class="mt-1 text-sm text-[#6b7d72]">
                        {{ tabAktif === 'pengaturan' ? 'Kelola konten beranda dan informasi kontak situs.' : 'Kelola akun yang memiliki akses ke ruang pengelola.' }}
                    </p>
                </div>
                <Link
                    v-if="tabAktif === 'akun'"
                    :href="route('admin.pengguna.create')"
                    class="inline-flex h-12 items-center gap-2 rounded-xl bg-[#e99428] px-5 font-bold text-[#2a1b06] shadow-sm transition hover:bg-[#db8416]"
                >
                    <Plus class="h-5 w-5" /> Tambah akun
                </Link>
            </header>

            <div class="mb-6 grid w-full grid-cols-2 gap-1 rounded-2xl border border-[#dfe8e2] bg-white p-1.5 shadow-sm" role="tablist" aria-label="Bagian pengaturan admin">
                <button
                    id="tab-pengaturan-panel"
                    type="button"
                    role="tab"
                    aria-controls="panel-pengaturan-panel"
                    :aria-selected="tabAktif === 'pengaturan'"
                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl px-4 text-sm font-bold transition"
                    :class="tabAktif === 'pengaturan' ? 'bg-[#103d2b] text-white shadow-sm' : 'text-[#5d7165] hover:bg-[#f2f6f3]'"
                    @click="tabAktif = 'pengaturan'"
                >
                    <Settings class="h-4 w-4" /> Pengaturan Panel
                </button>
                <button
                    id="tab-daftar-admin"
                    type="button"
                    role="tab"
                    aria-controls="panel-daftar-admin"
                    :aria-selected="tabAktif === 'akun'"
                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl px-4 text-sm font-bold transition"
                    :class="tabAktif === 'akun' ? 'bg-[#103d2b] text-white shadow-sm' : 'text-[#5d7165] hover:bg-[#f2f6f3]'"
                    @click="tabAktif = 'akun'"
                >
                    <UsersRound class="h-4 w-4" /> Daftar Admin
                </button>
            </div>

            <div v-if="tabAktif === 'pengaturan'" id="panel-pengaturan-panel" role="tabpanel" aria-labelledby="tab-pengaturan-panel">
            <form class="mb-6 grid gap-5 rounded-2xl border border-[#dfe8e2] bg-white p-5 shadow-sm lg:grid-cols-[minmax(0,1fr)_280px]" @submit.prevent="simpanHero">
                <div class="space-y-4">
                    <div>
                        <h2 class="font-heading text-xl font-bold text-[#143d2b]">Hero beranda</h2>
                        <p class="mt-1 text-sm text-[#6b7d72]">Atur satu judul utama yang tampil di bagian teratas situs.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Label kecil</span>
                            <input v-model="formHero.hero_label" maxlength="80" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                            <small v-if="formHero.errors.hero_label" class="mt-1 block text-red-700">{{ formHero.errors.hero_label }}</small>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Teks tombol</span>
                            <input v-model="formHero.hero_button" maxlength="100" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                            <small v-if="formHero.errors.hero_button" class="mt-1 block text-red-700">{{ formHero.errors.hero_button }}</small>
                        </label>
                    </div>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Judul</span>
                        <input v-model="formHero.hero_title" maxlength="180" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formHero.errors.hero_title" class="mt-1 block text-red-700">{{ formHero.errors.hero_title }}</small>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Deskripsi</span>
                        <textarea v-model="formHero.hero_text" maxlength="2000" rows="3" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formHero.errors.hero_text" class="mt-1 block text-red-700">{{ formHero.errors.hero_text }}</small>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Tautan tombol</span>
                        <input v-model="formHero.hero_href" type="text" maxlength="2048" placeholder="/tentang-kami atau https://..." class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formHero.errors.hero_href" class="mt-1 block text-red-700">{{ formHero.errors.hero_href }}</small>
                    </label>
                </div>

                <aside class="flex flex-col gap-3">
                    <div class="aspect-[4/3] overflow-hidden rounded-xl bg-[#eff6f1]">
                        <img v-if="pratinjauHero" :src="pratinjauHero" alt="Pratinjau gambar hero" class="h-full w-full object-cover" />
                        <div v-else class="grid h-full place-items-center text-sm text-[#7b8d82]">Belum ada gambar</div>
                    </div>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Gambar latar (opsional)</span>
                        <input type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-[#456453] file:mr-3 file:rounded-lg file:border-0 file:bg-[#eaf4ee] file:px-3 file:py-2 file:font-semibold file:text-[#176543]" @change="pilihGambarHero" />
                        <small class="mt-1 block text-xs text-[#7b8d82]">JPG, PNG, atau WebP, maksimal 5 MB.</small>
                        <small v-if="formHero.errors.hero_image" class="mt-1 block text-red-700">{{ formHero.errors.hero_image }}</small>
                    </label>
                    <button type="submit" class="mt-auto inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#e99428] px-4 font-bold text-[#2a1b06] transition hover:bg-[#db8416] disabled:opacity-60" :disabled="formHero.processing">
                        <Save class="h-4 w-4" />{{ formHero.processing ? 'Menyimpan...' : 'Simpan hero' }}
                    </button>
                </aside>
            </form>

            <form class="mb-6 grid gap-5 rounded-2xl border border-[#dfe8e2] bg-white p-5 shadow-sm" @submit.prevent="simpanKontak">
                <div>
                    <h2 class="font-heading text-xl font-bold text-[#143d2b]">Kontak situs</h2>
                    <p class="mt-1 text-sm text-[#6b7d72]">Informasi ini digunakan pada halaman kontak, footer, dan tautan email publik.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Email</span>
                        <input v-model="formKontak.email" type="email" maxlength="255" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formKontak.errors.email" class="mt-1 block text-red-700">{{ formKontak.errors.email }}</small>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Telepon</span>
                        <input v-model="formKontak.telepon" maxlength="60" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formKontak.errors.telepon" class="mt-1 block text-red-700">{{ formKontak.errors.telepon }}</small>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">WhatsApp (kode negara, tanpa +)</span>
                        <input v-model="formKontak.whatsapp" maxlength="20" inputmode="tel" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formKontak.errors.whatsapp" class="mt-1 block text-red-700">{{ formKontak.errors.whatsapp }}</small>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Jam layanan</span>
                        <input v-model="formKontak.jam_layanan" maxlength="120" placeholder="Senin - Jumat, 08.30 - 16.30 WIB" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formKontak.errors.jam_layanan" class="mt-1 block text-red-700">{{ formKontak.errors.jam_layanan }}</small>
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-1.5 block text-sm font-semibold text-[#456453]">Alamat sekretariat</span>
                        <textarea v-model="formKontak.alamat_sekretariat" maxlength="5000" rows="3" class="w-full rounded-xl border border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formKontak.errors.alamat_sekretariat" class="mt-1 block text-red-700">{{ formKontak.errors.alamat_sekretariat }}</small>
                    </label>
                </div>
                <div>
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#e99428] px-4 font-bold text-[#2a1b06] transition hover:bg-[#db8416] disabled:opacity-60" :disabled="formKontak.processing">
                        <Save class="h-4 w-4" />{{ formKontak.processing ? 'Menyimpan...' : 'Simpan kontak' }}
                    </button>
                </div>
            </form>
            </div>

            <div v-if="tabAktif === 'akun'" id="panel-daftar-admin" role="tabpanel" aria-labelledby="tab-daftar-admin">
            <div v-if="$page.props.flash?.sandiSementara" class="mb-6 rounded-2xl border border-[#f1d59d] bg-[#fff8e8] p-5 text-sm text-[#5c4316]">
                <h2 class="font-bold">Sandi sementara untuk {{ $page.props.flash.sandiSementara.name }}</h2>
                <p class="mt-1">Kirimkan sandi ini secara aman. Pengguna wajib menggantinya saat masuk.</p>
                <p class="mt-3 select-all rounded-lg bg-white px-4 py-3 font-mono font-bold">{{ $page.props.flash.sandiSementara.password }}</p>
            </div>

            <!-- Stats Overview -->
            <div class="mb-6 grid gap-4 sm:grid-cols-3">
                <article class="rounded-2xl border border-[#e1e8e3] bg-white p-5 shadow-xs">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#798e81]">Total Pengguna</span>
                    <strong class="mt-1 block font-heading text-3xl font-bold text-[#143d2b]">{{ totalPengguna }}</strong>
                    <span class="text-xs text-[#7b8d82]">Akun aktif terdaftar</span>
                </article>

                <article class="rounded-2xl border border-[#e1e8e3] bg-white p-5 shadow-xs">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#798e81]">Administrator</span>
                    <strong class="mt-1 block font-heading text-3xl font-bold text-[#143d2b]">{{ totalAdmin }}</strong>
                    <span class="text-xs text-[#7b8d82]">Akses penuh sistem</span>
                </article>

                <article class="rounded-2xl border border-[#e1e8e3] bg-white p-5 shadow-xs">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#798e81]">Pengelola</span>
                    <strong class="mt-1 block font-heading text-3xl font-bold text-[#143d2b]">{{ totalPengelola }}</strong>
                    <span class="text-xs text-[#7b8d82]">Akses konten & arsip</span>
                </article>
            </div>

            <!-- Search Bar -->
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <label class="flex h-11 w-full max-w-sm items-center gap-2 rounded-xl border border-[#d3ddd6] bg-white px-4 text-[#7b8d82]">
                    <Search class="h-4 w-4 shrink-0" />
                    <input
                        v-model="pencarian"
                        class="w-full border-0 bg-transparent p-0 text-sm text-[#143d2b] outline-none placeholder:text-[#9aa79f] focus:ring-0"
                        placeholder="Cari nama, email, atau peran..."
                        type="search"
                    />
                </label>
                <span class="text-xs text-[#7b8d82]">
                    Menampilkan <b>{{ penggunaTersaring.length }}</b> dari {{ totalPengguna }} pengguna
                </span>
            </div>

            <!-- Users Table Card -->
            <section class="overflow-hidden rounded-3xl border border-[#dfe8e2] bg-white shadow-xs">
                <div class="flex items-center justify-between gap-2 border-b border-[#e1e8e3] bg-[#f7faf8] px-4 py-2 text-xs font-medium text-[#657d70] sm:hidden">
                    <span>← Geser ke kanan untuk melihat semua kolom</span>
                    <span class="rounded bg-white px-1.5 py-0.5 text-[11px] font-bold text-[#24794a] shadow-xs">Tabel</span>
                </div>

                <div v-if="penggunaTersaring.length" class="w-full max-w-full overflow-x-auto overscroll-x-contain" style="-webkit-overflow-scrolling: touch;">
                    <table class="w-full border-collapse text-left" style="min-width: 920px;">
                        <thead class="border-b border-[#e1e8e3] bg-[#fafcfa] text-[11px] font-bold uppercase tracking-wider text-[#7b8d82]">
                            <tr>
                                <th class="w-14 px-5 py-4 text-center whitespace-nowrap">No</th>
                                <th class="min-w-[220px] px-5 py-4 whitespace-nowrap">Pengguna</th>
                                <th class="w-44 min-w-[170px] px-5 py-4 whitespace-nowrap">Peran</th>
                                <th class="w-36 min-w-[130px] px-5 py-4 text-right whitespace-nowrap">Terdaftar</th>
                                <th class="min-w-[230px] px-5 py-4 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#edf2ee] text-sm">
                            <tr
                                v-for="(u, index) in penggunaTersaring"
                                :key="u.id"
                                class="transition hover:bg-[#f8faf8]"
                            >
                                <td class="px-5 py-4 text-center text-xs font-semibold text-[#7b8d82] whitespace-nowrap">
                                    {{ index + 1 }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#eaf2ec] font-heading text-sm font-bold text-[#143d2b]">
                                            {{ u.name?.slice(0, 1)?.toUpperCase() || "U" }}
                                        </span>
                                        <div class="min-w-0">
                                            <strong class="block truncate font-bold text-[#143d2b]">{{ u.name }}</strong>
                                            <span class="block truncate font-mono text-xs text-[#718579]">{{ u.email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold"
                                        :class="roleMeta[u.role]?.badgeClass || 'bg-[#f0f4f1] text-[#4d6355]'"
                                    >
                                        <component :is="roleMeta[u.role]?.icon || Shield" class="h-3.5 w-3.5" />
                                        {{ roleMeta[u.role]?.label || roles[u.role] || u.role }}
                                    </span>
                                    <small v-if="u.wilayah" class="mt-1 block text-xs text-[#718579]">{{ u.wilayah }}</small>
                                </td>
                                <td class="px-5 py-4 text-right text-xs text-[#7b8d82] whitespace-nowrap">
                                    {{ formatTanggal(u.created_at) }}
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="mr-2 rounded-full px-2.5 py-1 text-xs font-bold" :class="u.is_active ? 'bg-[#eaf4ee] text-[#1e7c49]' : 'bg-[#fcebea] text-[#a3342c]'">{{ u.is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    <button type="button" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 text-xs font-bold text-[#176543] hover:bg-[#edf4ef] disabled:opacity-50" :disabled="operasiPengguna.processing" @click="bukaUbahPengguna(u)"><Pencil class="h-3.5 w-3.5" /> Ubah</button>
                                    <button v-if="u.id !== $page.props.auth?.user?.id" type="button" class="rounded-lg px-2.5 py-2 text-xs font-bold text-[#28513d] hover:bg-[#edf4ef] disabled:opacity-50" :disabled="operasiPengguna.processing" @click="ubahStatusPengguna(u)">{{ u.is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    <button v-if="u.id !== $page.props.auth?.user?.id" type="button" class="rounded-lg px-2.5 py-2 text-xs font-bold text-[#8a5809] hover:bg-[#fff5df] disabled:opacity-50" :disabled="operasiPengguna.processing || !u.is_active" @click="resetSandiPengguna(u)">Reset sandi</button>
                                    <button v-if="u.id !== $page.props.auth?.user?.id" type="button" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 text-xs font-bold text-[#a3342c] hover:bg-[#fcebea] disabled:opacity-50" :disabled="operasiPengguna.processing" @click="hapusPengguna(u)"><Trash2 class="h-3.5 w-3.5" /> Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="grid min-h-56 place-items-center p-8 text-center">
                    <div>
                        <Users class="mx-auto h-8 w-8 text-[#9aa79f]" />
                        <h3 class="mt-2 font-heading text-base font-bold text-[#143d2b]">Tidak ada pengguna ditemukan</h3>
                        <p class="mt-1 text-xs text-[#7b8d82]">Coba sesuaikan kata kunci pencarian Anda.</p>
                    </div>
                </div>
            </section>
            </div>
        </div>

        <div v-if="modalUbahPengguna" class="fixed inset-0 z-[70] grid place-items-center bg-[#103d2b]/45 p-4 backdrop-blur-sm" @click.self="modalUbahPengguna = false">
            <form class="w-full max-w-lg overflow-hidden rounded-[24px] bg-white shadow-2xl" @submit.prevent="simpanUbahPengguna">
                <header class="flex items-center justify-between border-b border-[#e1e8e3] px-6 py-5">
                    <div>
                        <h2 class="font-heading text-2xl font-bold text-[#143d2b]">Ubah pengguna panel</h2>
                        <p class="mt-1 text-sm text-[#718479]">Perbarui identitas, peran, atau wilayah penugasan akun.</p>
                    </div>
                    <button type="button" class="rounded-lg p-2 text-[#6c7c73] hover:bg-[#f2f6f3]" aria-label="Tutup" @click="modalUbahPengguna = false">
                        <X class="h-5 w-5" />
                    </button>
                </header>
                <div class="space-y-4 p-6">
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Nama lengkap</span>
                        <input v-model="formUbahPengguna.name" type="text" maxlength="255" class="w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formUbahPengguna.errors.name" class="mt-1 block text-red-700">{{ formUbahPengguna.errors.name }}</small>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Alamat email</span>
                        <input v-model="formUbahPengguna.email" type="email" maxlength="255" class="w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15" required />
                        <small v-if="formUbahPengguna.errors.email" class="mt-1 block text-red-700">{{ formUbahPengguna.errors.email }}</small>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Peran</span>
                        <select
                            v-model="formUbahPengguna.role"
                            :disabled="penggunaDiedit?.id === $page.props.auth?.user?.id"
                            class="w-full rounded-xl border-[#d3ddd6] bg-white px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15 disabled:bg-[#f4f7f5] disabled:text-[#7b8d82]"
                        >
                            <option v-for="(label, key) in roles" :key="key" :value="key">{{ label }}</option>
                        </select>
                        <small v-if="penggunaDiedit?.id === $page.props.auth?.user?.id" class="mt-1 block text-xs text-[#7b8d82]">Peran akun sendiri tidak dapat diubah di sini.</small>
                        <small v-if="formUbahPengguna.errors.role" class="mt-1 block text-red-700">{{ formUbahPengguna.errors.role }}</small>
                    </label>
                    <label v-if="formUbahPengguna.role === 'koordinator_wilayah'" class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-[#28513d]">Wilayah penugasan</span>
                        <select v-model="formUbahPengguna.wilayah" class="w-full rounded-xl border-[#d3ddd6] bg-white px-4 py-3 text-sm focus:border-[#176543] focus:ring-[#176543]/15" required>
                            <option value="">Pilih wilayah</option>
                            <option v-for="wilayah in wilayahOptions" :key="wilayah" :value="wilayah">{{ wilayah }}</option>
                        </select>
                        <small v-if="formUbahPengguna.errors.wilayah" class="mt-1 block text-red-700">{{ formUbahPengguna.errors.wilayah }}</small>
                    </label>
                </div>
                <footer class="flex justify-end gap-3 border-t border-[#e1e8e3] px-6 py-4">
                    <button type="button" class="rounded-xl border border-[#d3ddd6] px-5 py-2.5 text-sm font-semibold text-[#355443]" @click="modalUbahPengguna = false">Batal</button>
                    <button type="submit" :disabled="formUbahPengguna.processing" class="rounded-xl bg-[#ed941e] px-5 py-2.5 text-sm font-bold text-[#33220b] disabled:opacity-60">{{ formUbahPengguna.processing ? 'Menyimpan...' : 'Simpan perubahan' }}</button>
                </footer>
            </form>
        </div>
    </AdminLayout>
</template>
