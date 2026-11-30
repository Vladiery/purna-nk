<script setup>
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";
import {
    AlertCircle,
    ArrowLeft,
    Check,
    CheckCircle2,
    Copy,
    Eye,
    EyeOff,
    MapPin,
    Send,
    Shield,
    Sparkles,
    UserCheck,
} from "@lucide/vue";
import { computed, ref, watch } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    roles: { type: Object, default: () => ({}) },
    wilayahOptions: { type: Array, default: () => [] },
});

const page = usePage();

const roleDetails = {
    admin: {
        label: "Admin",
        badge: "Akses Penuh",
        desc: "Akses penuh ke seluruh fitur dan pengaturan ruang pengelola.",
        icon: Shield,
    },
    pengelola: {
        label: "Pengelola",
        badge: "Konten & Arsip",
        desc: "Kelola berita, galeri, dan dokumen organisasi.",
        icon: UserCheck,
    },
    koordinator_wilayah: {
        label: "Koordinator Wilayah",
        badge: "Anggota Wilayah",
        desc: "Kelola data anggota dan impor anggota pada satu wilayah yang ditentukan.",
        icon: MapPin,
    },
};

const form = useForm({
    name: "",
    email: "",
    role: "pengelola",
    wilayah: "",
    password: "",
    password_confirmation: "",
});

const dataPenggunaBaru = ref(null);
const tersalin = ref(false);
const passwordVisible = ref(false);

function generatePassword() {
    const chars = "abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789";
    const randomIndex = () =>
        crypto.getRandomValues(new Uint32Array(1))[0] % chars.length;
    const grup = () =>
        Array.from({ length: 4 }, () => chars[randomIndex()]).join("");
    const passwordBaru = [grup(), grup(), grup()].join("-");

    form.password = passwordBaru;
    form.password_confirmation = passwordBaru;
    passwordVisible.value = true;
}

watch(
    () => page.props.flash?.penggunaBaru,
    (val) => {
        if (val) {
            dataPenggunaBaru.value = val;
        }
    },
    { immediate: true }
);

watch(() => form.role, (role) => {
    if (role !== "koordinator_wilayah") {
        form.wilayah = "";
    }
});

function submit() {
    form.post(route("admin.pengguna.store"), {
        preserveScroll: true,
        onSuccess: () => {
            // Flash data auto-captured by watcher
        },
    });
}

function copyPassword() {
    if (!dataPenggunaBaru.value?.password) return;
    navigator.clipboard.writeText(dataPenggunaBaru.value.password).then(() => {
        tersalin.value = true;
        setTimeout(() => {
            tersalin.value = false;
        }, 2500);
    });
}

const waUrl = computed(() => {
    if (!dataPenggunaBaru.value) return "#";
    const user = dataPenggunaBaru.value;
    const loginUrl = window.location.origin + "/login";
    const roleLabel =
        roleDetails[user.role]?.label || props.roles[user.role] || user.role;

    const pesan = `Halo Bapak/Ibu ${user.name},\n\nAkun Anda untuk Ruang Pengelola Purna Nindya Connection telah dibuat:\n\n• Peran: ${roleLabel}\n• Email: ${user.email}\n• Kata Sandi Sementara: ${user.password}\n\nSilakan masuk melalui tautan berikut:\n${loginUrl}\n\nDemi keamanan, mohon segera ganti kata sandi setelah masuk pertama kali.\n\nTerima kasih.`;

    return `https://wa.me/?text=${encodeURIComponent(pesan)}`;
});
</script>

<template>
    <Head title="Tambah Pengguna - Ruang Pengelola" />
    <AdminLayout active-menu="pengaturan">
        <!-- SUCCESS STATE (#ok view) -->
        <div v-if="dataPenggunaBaru" class="mx-auto max-w-2xl py-6 sm:py-10">
            <div class="overflow-hidden rounded-3xl border border-[#d2ded6] bg-white p-6 shadow-xl sm:p-10">
                <div class="text-center">
                    <div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-[#e6f4ec] text-[#1c7847] shadow-inner">
                        <CheckCircle2 class="h-9 w-9 stroke-[2.2]" />
                    </div>
                    <h1 class="font-heading text-2xl font-bold tracking-tight text-[#143d2b] sm:text-3xl">
                        Pengguna berhasil dibuat!
                    </h1>
                    <p class="mt-2 text-sm leading-relaxed text-[#607469] sm:text-[15px]">
                        Akun baru telah aktif. Kata sandi yang Anda tetapkan ditampilkan di bawah ini agar mudah Anda salin dan bagikan lewat WhatsApp.
                    </p>
                </div>

                <!-- User Summary Card -->
                <div class="mt-8 space-y-3 rounded-2xl border border-[#e1e8e3] bg-[#f8faf8] p-5">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#798e81]">Nama Lengkap</span>
                        <strong class="text-sm font-bold text-[#143d2b] sm:text-base">{{ dataPenggunaBaru.name }}</strong>
                    </div>
                    <div class="border-t border-[#e6ece7] pt-2.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#798e81]">Alamat Email</span>
                        <strong class="font-mono text-sm font-semibold text-[#143d2b]">{{ dataPenggunaBaru.email }}</strong>
                    </div>
                    <div class="border-t border-[#e6ece7] pt-2.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#798e81]">Peran & Akses</span>
                        <span class="inline-flex items-center gap-1.5 text-sm font-bold text-[#1c7847]">
                            <span class="h-2 w-2 rounded-full bg-[#1c7847]" />
                            {{ roleDetails[dataPenggunaBaru.role]?.label || dataPenggunaBaru.role }}
                        </span>
                    </div>
                    <div v-if="dataPenggunaBaru.wilayah" class="border-t border-[#e6ece7] pt-2.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#798e81]">Wilayah kelolaan</span>
                        <strong class="text-sm font-bold text-[#143d2b]">{{ dataPenggunaBaru.wilayah }}</strong>
                    </div>
                </div>

                <!-- Password Box -->
                <div class="mt-6 rounded-2xl border-2 border-dashed border-[#1c7847]/30 bg-[#f1f8f3] p-6 text-center">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#2d7d51]">
                        Kata Sandi Akun
                    </span>
                    <div class="mt-3 flex items-center justify-center gap-3">
                        <div class="select-all rounded-xl border border-[#c2ddcb] bg-white px-5 py-3 font-mono text-2xl font-extrabold tracking-wider text-[#143d2b] shadow-sm sm:text-3xl">
                            {{ dataPenggunaBaru.password }}
                        </div>
                    </div>

                    <!-- Warning Alert -->
                    <div class="mt-4 flex items-start justify-center gap-2 text-xs font-medium text-[#7d5612]">
                        <AlertCircle class="h-4 w-4 shrink-0 text-[#c27c13] mt-0.5" />
                        <span>Simpan atau bagikan kata sandi ini kepada pengguna yang bersangkutan. Pengguna dapat menggantinya sendiri setelah berhasil masuk.</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 space-y-3">
                    <button
                        type="button"
                        class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#103d2b] text-sm font-bold text-white shadow-md transition hover:bg-[#0c2e20]"
                        @click="copyPassword"
                    >
                        <component :is="tersalin ? Check : Copy" class="h-4 w-4" />
                        {{ tersalin ? "Kata sandi tersalin!" : "Salin kata sandi" }}
                    </button>

                    <a
                        :href="waUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex h-12 w-full items-center justify-center gap-2 rounded-xl border border-[#25d366]/40 bg-[#f3fcf6] text-sm font-bold text-[#128c7e] transition hover:bg-[#e7faef]"
                    >
                        <Send class="h-4 w-4 text-[#25d366]" />
                        Kirim informasi lewat WhatsApp
                    </a>

                    <Link
                        :href="route('admin.pengaturan.index')"
                        class="flex h-11 w-full items-center justify-center gap-2 rounded-xl border border-[#d2ded6] bg-white text-sm font-semibold text-[#486354] transition hover:bg-[#f5f8f6]"
                    >
                        Selesai, kembali ke Pengaturan
                    </Link>
                </div>
            </div>
        </div>

        <!-- FORM VIEW -->
        <div v-else class="mx-auto max-w-6xl">
            <!-- Breadcrumb -->
            <div class="mb-3 text-sm text-[#7b8d82]">
                <Link :href="route('admin.pengaturan.index')" class="hover:underline">Pengaturan</Link>
                <span class="px-2">›</span>
                <b class="font-semibold text-[#143d2b]">Tambah pengguna</b>
            </div>

            <!-- Page Title -->
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="admin-page-title text-[#143d2b]">Tambah pengguna</h1>
                    <p class="mt-1 text-sm text-[#6b7d72]">
                        Buat akun admin atau pengelola yang diberi akses ke ruang pengelola.
                    </p>
                </div>
                <Link
                    :href="route('admin.pengaturan.index')"
                    class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#d3ddd6] bg-white px-4 text-xs font-bold text-[#4e6456] transition hover:bg-[#f2f6f3]"
                >
                    <ArrowLeft class="h-4 w-4" /> Batal
                </Link>
            </div>

            <form @submit.prevent="submit">
                <div class="space-y-6">
                        <!-- Step 1: Siapa -->
                        <section class="rounded-3xl border border-[#e1e8e3] bg-white p-6 shadow-sm sm:p-7">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#103d2b] text-xs font-bold text-white">1</span>
                                <div>
                                    <h2 class="font-heading text-lg font-bold text-[#143d2b]">Siapa</h2>
                                    <p class="text-xs text-[#7b8d82]">Informasi identitas akun pengguna baru.</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#456453]">
                                        Nama lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        placeholder="Contoh: Bambang Sudarsono"
                                        class="mt-1.5 h-12 w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 text-sm text-[#143d2b] transition placeholder:text-[#9aa79f] focus:border-[#176543] focus:bg-white focus:ring-[#176543]/15"
                                        required
                                    />
                                    <p v-if="form.errors.name" class="mt-1.5 text-xs font-semibold text-[#a3342c]">
                                        {{ form.errors.name }}
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#456453]">
                                        Alamat email <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        placeholder="bambang.sudarsono@purnanindya.or.id"
                                        class="mt-1.5 h-12 w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 text-sm text-[#143d2b] transition placeholder:text-[#9aa79f] focus:border-[#176543] focus:bg-white focus:ring-[#176543]/15"
                                        required
                                    />
                                    <p class="mt-1 text-xs text-[#7b8d82]">
                                        Digunakan untuk masuk ke ruang pengelola. Pastikan email aktif.
                                    </p>
                                    <p v-if="form.errors.email" class="mt-1.5 text-xs font-semibold text-[#a3342c]">
                                        {{ form.errors.email }}
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- Step 2: Peran & Hak Akses -->
                        <section class="rounded-3xl border border-[#e1e8e3] bg-white p-6 shadow-sm sm:p-7">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#103d2b] text-xs font-bold text-white">2</span>
                                <div>
                                    <h2 class="font-heading text-lg font-bold text-[#143d2b]">Peran & Hak Akses</h2>
                                    <p class="text-xs text-[#7b8d82]">Pilih tingkatan hak akses yang sesuai dengan tugasnya.</p>
                                </div>
                            </div>

                            <!-- Role Cards -->
                            <div class="grid gap-3 sm:grid-cols-2">
                                <button
                                    v-for="(meta, rKey) in roleDetails"
                                    :key="rKey"
                                    type="button"
                                    class="relative flex flex-col rounded-2xl border p-4 text-left transition-all duration-150"
                                    :class="[
                                        form.role === rKey
                                            ? 'border-[#176543] bg-[#f4f9f5] ring-2 ring-[#176543]/20 shadow-xs'
                                            : 'border-[#dfe8e2] bg-white hover:border-[#b8ccbf] hover:bg-[#fafcfa]',
                                    ]"
                                    @click="form.role = rKey"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <component
                                                :is="meta.icon"
                                                class="h-4 w-4"
                                                :class="form.role === rKey ? 'text-[#176543]' : 'text-[#7b8d82]'"
                                            />
                                            <span class="font-heading text-sm font-bold text-[#143d2b]">{{ meta.label }}</span>
                                        </div>
                                        <div
                                            class="grid h-5 w-5 place-items-center rounded-full border transition"
                                            :class="[
                                                form.role === rKey
                                                    ? 'border-[#176543] bg-[#176543] text-white'
                                                    : 'border-[#cbd5cf] bg-white',
                                            ]"
                                        >
                                            <Check v-if="form.role === rKey" class="h-3 w-3 stroke-[3]" />
                                        </div>
                                    </div>
                                    <p class="mt-2 text-xs leading-relaxed text-[#687b70]">{{ meta.desc }}</p>
                                    <span
                                        class="mt-3 inline-block self-start rounded-md px-2 py-0.5 text-[10px] font-bold"
                                        :class="[
                                            form.role === rKey
                                                ? 'bg-[#176543]/15 text-[#176543]'
                                                : 'bg-[#eef3f0] text-[#718579]',
                                        ]"
                                    >
                                        {{ meta.badge }}
                                    </span>
                                </button>
                            </div>
                            <p v-if="form.errors.role" class="mt-2 text-xs font-semibold text-[#a3342c]">
                                {{ form.errors.role }}
                            </p>
                            <div v-if="form.role === 'koordinator_wilayah'" class="mt-4 rounded-xl border border-[#dce7df] bg-[#f7fbf8] p-4">
                                <label class="block text-sm font-semibold text-[#28513d]" for="wilayah-koordinator">Wilayah yang dikelola</label>
                                <select id="wilayah-koordinator" v-model="form.wilayah" class="mt-2 w-full rounded-xl border border-[#d3ddd6] bg-white px-4 py-3 text-sm text-[#143d2b] focus:border-[#176543] focus:ring-[#176543]/15" required>
                                    <option value="">Pilih wilayah</option>
                                    <option v-for="wilayah in wilayahOptions" :key="wilayah" :value="wilayah">{{ wilayah }}</option>
                                </select>
                                <p class="mt-2 text-xs text-[#687b70]">Koordinator hanya dapat melihat dan mengelola anggota di wilayah yang dipilih.</p>
                                <p v-if="form.errors.wilayah" class="mt-1 text-xs font-semibold text-[#a3342c]">{{ form.errors.wilayah }}</p>
                            </div>
                        </section>

                        <!-- Step 3: Kata Sandi -->
                        <section class="rounded-3xl border border-[#e1e8e3] bg-white p-6 shadow-sm sm:p-7">
                            <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#103d2b] text-xs font-bold text-white">3</span>
                                    <div>
                                        <h2 class="font-heading text-lg font-bold text-[#143d2b]">Kata Sandi</h2>
                                        <p class="text-xs text-[#7b8d82]">Tentukan kata sandi yang akan dipakai pengguna untuk masuk.</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-[#d3ddd6] bg-[#fbfdfb] px-3 text-xs font-bold text-[#176543] transition hover:bg-[#f2f6f3]"
                                    @click="generatePassword"
                                >
                                    <Sparkles class="h-3.5 w-3.5" /> Buat otomatis
                                </button>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#456453]">
                                        Kata sandi <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative mt-1.5">
                                        <input
                                            id="password"
                                            v-model="form.password"
                                            :type="passwordVisible ? 'text' : 'password'"
                                            autocomplete="new-password"
                                            placeholder="Minimal 8 karakter"
                                            class="h-12 w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] pl-4 pr-12 text-sm text-[#143d2b] transition placeholder:text-[#9aa79f] focus:border-[#176543] focus:bg-white focus:ring-[#176543]/15"
                                            required
                                        />
                                        <button
                                            type="button"
                                            class="absolute right-2 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-lg text-[#7b8d82] transition hover:bg-[#eef3f0] hover:text-[#143d2b]"
                                            :aria-label="passwordVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                            @click="passwordVisible = !passwordVisible"
                                        >
                                            <component :is="passwordVisible ? EyeOff : Eye" class="h-4 w-4" />
                                        </button>
                                    </div>
                                    <p class="mt-1 text-xs text-[#7b8d82]">
                                        Minimal 8 karakter. Catat kata sandi ini untuk diberikan kepada pengguna.
                                    </p>
                                    <p v-if="form.errors.password" class="mt-1.5 text-xs font-semibold text-[#a3342c]">
                                        {{ form.errors.password }}
                                    </p>
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#456453]">
                                        Konfirmasi kata sandi <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        :type="passwordVisible ? 'text' : 'password'"
                                        autocomplete="new-password"
                                        placeholder="Ulangi kata sandi"
                                        class="mt-1.5 h-12 w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] px-4 text-sm text-[#143d2b] transition placeholder:text-[#9aa79f] focus:border-[#176543] focus:bg-white focus:ring-[#176543]/15"
                                        required
                                    />
                                    <p class="mt-1 text-xs text-[#7b8d82]">
                                        Harus sama dengan kata sandi di samping agar tidak salah ketik.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- Actions -->
                        <div class="flex flex-col-reverse gap-3 rounded-3xl border border-[#e1e8e3] bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                            <Link
                                :href="route('admin.pengaturan.index')"
                                class="inline-flex h-12 items-center justify-center rounded-xl border border-[#d3ddd6] bg-white px-6 text-sm font-bold text-[#4e6456] transition hover:bg-[#f2f6f3]"
                            >
                                Batal
                            </Link>

                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-[#e99428] px-8 text-sm font-bold text-[#2a1b06] shadow-sm transition hover:bg-[#db8416] disabled:opacity-60"
                            >
                                <Sparkles class="h-4 w-4" />
                                {{ form.processing ? "Menyimpan..." : "Simpan pengguna" }}
                            </button>
                        </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
