<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import {
    AlertCircle,
    Check,
    CheckCircle2,
    Eye,
    EyeOff,
    KeyRound,
    Mail,
    ShieldCheck,
    UserRound,
} from "@lucide/vue";
import { computed, reactive } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const form = useForm({
    password_lama: "",
    password: "",
    password_confirmation: "",
});

const tampilSandi = reactive({
    password_lama: false,
    password: false,
    password_confirmation: false,
});

const syaratSandi = computed(() => [
    {
        label: "Minimal 8 karakter",
        terpenuhi: form.password.length >= 8,
    },
    {
        label: "Berbeda dari kata sandi saat ini",
        terpenuhi:
            form.password.length > 0 && form.password !== form.password_lama,
    },
    {
        label: "Konfirmasi kata sandi sama",
        terpenuhi:
            form.password_confirmation.length > 0 &&
            form.password === form.password_confirmation,
    },
]);

function kirim() {
    form.put(route("admin.pengaturan.akun.update"), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <Head title="Pengaturan Akun - Ruang Pengelola" />
    <AdminLayout active-menu="akun">
        <div class="mx-auto max-w-5xl">
            <!-- Breadcrumb -->
            <div class="mb-3 text-sm text-[#7b8d82]">
                <span>Ruang pengelola</span>
                <span class="px-2">›</span>
                <b class="font-semibold text-[#143d2b]">Pengaturan akun</b>
            </div>

            <!-- Page Title -->
            <header class="mb-6">
                <h1 class="admin-page-title text-[#143d2b]">Pengaturan akun</h1>
                <p class="mt-1 text-sm text-[#6b7d72]">
                    Kelola keamanan akun Anda dengan memperbarui kata sandi secara berkala.
                </p>
            </header>

            <!-- Success Alert -->
            <div
                v-if="$page.props.flash?.success"
                class="mb-6 flex items-center gap-3 rounded-2xl border border-[#c4e3cf] bg-[#eef8f2] px-5 py-4 text-sm font-semibold text-[#176543]"
            >
                <CheckCircle2 class="h-5 w-5 shrink-0" />
                <span>{{ $page.props.flash.success }}</span>
            </div>

            <div class="grid gap-5 lg:grid-cols-[320px_1fr]">
                <!-- Kartu Identitas -->
                <aside class="h-fit rounded-3xl border border-[#e1e8e3] bg-white p-6 shadow-xs">
                    <div class="flex items-center gap-3">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-[#f1deb6] font-heading text-lg font-bold text-[#103d2b]">
                            {{ $page.props.auth?.user?.name?.slice(0, 1)?.toUpperCase() || "P" }}
                        </span>
                        <div class="min-w-0">
                            <strong class="block truncate font-heading text-base font-bold text-[#143d2b]">
                                {{ $page.props.auth?.user?.name }}
                            </strong>
                            <span class="mt-1 inline-flex items-center gap-1.5 rounded-lg bg-[#eaf2ec] px-2 py-0.5 text-[11px] font-bold text-[#24794a]">
                                <ShieldCheck class="h-3.5 w-3.5" />
                                {{ $page.props.auth?.user?.labelPeran || "Pengelola" }}
                            </span>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-3 border-t border-[#e6ece7] pt-4 text-sm">
                        <div class="flex items-start gap-2.5">
                            <UserRound class="mt-0.5 h-4 w-4 shrink-0 text-[#8ba096]" />
                            <div class="min-w-0">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-[#798e81]">Nama lengkap</dt>
                                <dd class="truncate font-semibold text-[#143d2b]">{{ $page.props.auth?.user?.name }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <Mail class="mt-0.5 h-4 w-4 shrink-0 text-[#8ba096]" />
                            <div class="min-w-0">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-[#798e81]">Email</dt>
                                <dd class="break-all font-mono text-xs font-semibold text-[#143d2b]">{{ $page.props.auth?.user?.email }}</dd>
                            </div>
                        </div>
                    </dl>

                    <div class="mt-5 flex items-start gap-2 rounded-2xl border border-[#f2e2c4] bg-[#fdf8ee] p-3.5 text-xs leading-relaxed text-[#8a5c11]">
                        <AlertCircle class="mt-0.5 h-4 w-4 shrink-0 text-[#c27c13]" />
                        <span>
                            Gunakan kata sandi yang unik dan tidak dipakai di akun lain. Jangan bagikan kata sandi Anda kepada siapa pun.
                        </span>
                    </div>
                </aside>

                <!-- Form Ganti Kata Sandi -->
                <form class="rounded-3xl border border-[#e1e8e3] bg-white p-6 shadow-xs sm:p-7" @submit.prevent="kirim">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#103d2b] text-white">
                            <KeyRound class="h-5 w-5" />
                        </span>
                        <div>
                            <h2 class="font-heading text-lg font-bold text-[#143d2b]">Ganti kata sandi</h2>
                            <p class="text-xs text-[#7b8d82]">
                                Masukkan kata sandi saat ini untuk memastikan perubahan dilakukan oleh pemilik akun.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Kata sandi saat ini -->
                        <div>
                            <label for="password_lama" class="block text-xs font-bold uppercase tracking-wider text-[#456453]">
                                Kata sandi saat ini <span class="text-red-500">*</span>
                            </label>
                            <div class="relative mt-1.5">
                                <input
                                    id="password_lama"
                                    v-model="form.password_lama"
                                    :type="tampilSandi.password_lama ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi yang sedang dipakai"
                                    class="h-12 w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] pl-4 pr-12 text-sm text-[#143d2b] transition placeholder:text-[#9aa79f] focus:border-[#176543] focus:bg-white focus:ring-[#176543]/15"
                                    required
                                />
                                <button
                                    type="button"
                                    class="absolute right-2 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-lg text-[#7b8d82] transition hover:bg-[#eef3f0] hover:text-[#143d2b]"
                                    :aria-label="tampilSandi.password_lama ? 'Sembunyikan kata sandi saat ini' : 'Tampilkan kata sandi saat ini'"
                                    @click="tampilSandi.password_lama = !tampilSandi.password_lama"
                                >
                                    <component :is="tampilSandi.password_lama ? EyeOff : Eye" class="h-4 w-4" />
                                </button>
                            </div>
                            <p v-if="form.errors.password_lama" class="mt-1.5 text-xs font-semibold text-[#a3342c]">
                                {{ form.errors.password_lama }}
                            </p>
                        </div>

                        <div class="border-t border-[#eef2ee] pt-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <!-- Kata sandi baru -->
                                <div>
                                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#456453]">
                                        Kata sandi baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative mt-1.5">
                                        <input
                                            id="password"
                                            v-model="form.password"
                                            :type="tampilSandi.password ? 'text' : 'password'"
                                            autocomplete="new-password"
                                            placeholder="Minimal 8 karakter"
                                            class="h-12 w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] pl-4 pr-12 text-sm text-[#143d2b] transition placeholder:text-[#9aa79f] focus:border-[#176543] focus:bg-white focus:ring-[#176543]/15"
                                            required
                                        />
                                        <button
                                            type="button"
                                            class="absolute right-2 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-lg text-[#7b8d82] transition hover:bg-[#eef3f0] hover:text-[#143d2b]"
                                            :aria-label="tampilSandi.password ? 'Sembunyikan kata sandi baru' : 'Tampilkan kata sandi baru'"
                                            @click="tampilSandi.password = !tampilSandi.password"
                                        >
                                            <component :is="tampilSandi.password ? EyeOff : Eye" class="h-4 w-4" />
                                        </button>
                                    </div>
                                    <p v-if="form.errors.password" class="mt-1.5 text-xs font-semibold text-[#a3342c]">
                                        {{ form.errors.password }}
                                    </p>
                                </div>

                                <!-- Konfirmasi kata sandi baru -->
                                <div>
                                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#456453]">
                                        Konfirmasi kata sandi baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative mt-1.5">
                                        <input
                                            id="password_confirmation"
                                            v-model="form.password_confirmation"
                                            :type="tampilSandi.password_confirmation ? 'text' : 'password'"
                                            autocomplete="new-password"
                                            placeholder="Ulangi kata sandi baru"
                                            class="h-12 w-full rounded-xl border-[#d3ddd6] bg-[#fbfdfb] pl-4 pr-12 text-sm text-[#143d2b] transition placeholder:text-[#9aa79f] focus:border-[#176543] focus:bg-white focus:ring-[#176543]/15"
                                            required
                                        />
                                        <button
                                            type="button"
                                            class="absolute right-2 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-lg text-[#7b8d82] transition hover:bg-[#eef3f0] hover:text-[#143d2b]"
                                            :aria-label="tampilSandi.password_confirmation ? 'Sembunyikan konfirmasi kata sandi' : 'Tampilkan konfirmasi kata sandi'"
                                            @click="tampilSandi.password_confirmation = !tampilSandi.password_confirmation"
                                        >
                                            <component :is="tampilSandi.password_confirmation ? EyeOff : Eye" class="h-4 w-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Checklist syarat kata sandi -->
                            <ul class="mt-4 space-y-1.5 rounded-2xl bg-[#f7faf8] p-4 text-xs">
                                <li
                                    v-for="syarat in syaratSandi"
                                    :key="syarat.label"
                                    class="flex items-center gap-2 font-medium"
                                    :class="syarat.terpenuhi ? 'text-[#176543]' : 'text-[#7b8d82]'"
                                >
                                    <span
                                        class="grid h-4 w-4 shrink-0 place-items-center rounded-full border"
                                        :class="syarat.terpenuhi ? 'border-[#176543] bg-[#176543] text-white' : 'border-[#cbd5cf] bg-white'"
                                    >
                                        <Check v-if="syarat.terpenuhi" class="h-2.5 w-2.5 stroke-[3]" />
                                    </span>
                                    {{ syarat.label }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-[#eef2ee] pt-5 sm:flex-row sm:items-center sm:justify-end">
                        <button
                            type="button"
                            class="inline-flex h-12 items-center justify-center rounded-xl border border-[#d3ddd6] bg-white px-6 text-sm font-bold text-[#4e6456] transition hover:bg-[#f2f6f3]"
                            :disabled="form.processing"
                            @click="form.reset()"
                        >
                            Bersihkan isian
                        </button>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-[#e99428] px-8 text-sm font-bold text-[#2a1b06] shadow-sm transition hover:bg-[#db8416] disabled:opacity-60"
                        >
                            <KeyRound class="h-4 w-4" />
                            {{ form.processing ? "Menyimpan..." : "Simpan kata sandi baru" }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
