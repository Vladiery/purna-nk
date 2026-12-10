<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ArrowLeft, ArrowRight, Eye, EyeOff, Lock, Mail, ShieldCheck } from "@lucide/vue";
import { ref } from "vue";

const passwordVisible = ref(false);
const form = useForm({
    email: "",
    password: "",
    remember: false,
});

function submit() {
    form.post("/login", {
        onFinish: () => form.reset("password"),
    });
}
</script>

<template>
    <div class="grid min-h-screen bg-[#f4f7f5] text-[#123e2d] lg:grid-cols-[1.08fr_1fr]">
        <Head title="Masuk Pengelola" />

        <!-- Left Visual Brand Panel (Desktop) -->
        <aside class="relative isolate hidden flex-col justify-between overflow-hidden bg-[#103d2b] p-12 text-white lg:flex xl:p-16">
            <!-- Photo backdrop + refined gradient overlay -->
            <img
                src="/images/Gedung_baru.jpg"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 -z-20 h-full w-full object-cover object-center opacity-35 mix-blend-luminosity"
            />
            <div
                class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(155deg,rgba(16,61,43,0.92)_0%,rgba(16,61,43,0.78)_48%,rgba(10,41,29,0.96)_100%)]"
                aria-hidden="true"
            />
            <!-- Subtle warm amber accent glow -->
            <div
                class="pointer-events-none absolute -right-24 -bottom-24 -z-10 h-80 w-80 rounded-full bg-[#ed9425]/25 blur-3xl"
                aria-hidden="true"
            />

            <!-- Top Brand -->
            <Link href="/" class="animate-enter-up inline-flex w-fit items-center gap-3.5 transition hover:opacity-90">
                <span class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-full border-2 border-[#ed9425] bg-[#fffdf8] p-1 shadow-md">
                    <img
                        class="h-full w-full object-contain"
                        src="/images/Purna%20Nindya%20Connection%20Logo.webp"
                        alt="Logo Purna Nindya"
                    />
                </span>
                <span>
                    <span class="block font-heading text-xl font-bold leading-tight tracking-tight text-white">
                        Purna Nindya
                    </span>
                    <span class="mt-0.5 block text-[11px] font-semibold tracking-[0.18em] text-[#a9ccb9]">
                        PAGUYUBAN PURNA BAKTI
                    </span>
                </span>
            </Link>

            <!-- Center Editorial Message -->
            <div class="animate-enter-up enter-delay-1 max-w-lg">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-[#f7d8a8] backdrop-blur-sm">
                    <ShieldCheck class="h-3.5 w-3.5 text-[#ed9425]" aria-hidden="true" />
                    Portal Pengelola Resmi
                </span>
                <h2 class="mt-5 font-heading text-4xl font-bold leading-[1.15] tracking-tight text-white xl:text-[42px]">
                    Menjaga silaturahmi, merawat kebersamaan.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[#c6dfd1]">
                    Kelola kabar duka, dokumentasi kegiatan, arsip dokumen, serta direktori anggota keluarga besar purna bakti PT Nindya Karya dalam satu ruang terpadu.
                </p>

                <!-- Minimal Frosted Feature Pills -->
                <div class="mt-8 flex flex-wrap gap-2.5 text-xs font-semibold text-[#e6f3ec]">
                    <span class="rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-1.5 backdrop-blur-xs">
                        Berita &amp; Galeri
                    </span>
                    <span class="rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-1.5 backdrop-blur-xs">
                        Direktori Anggota
                    </span>
                    <span class="rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-1.5 backdrop-blur-xs">
                        Dokumen Organisasi
                    </span>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="animate-enter-up enter-delay-2 flex items-center justify-between border-t border-white/10 pt-6 text-xs text-[#9ec0ae]">
                <span>&copy; {{ new Date().getFullYear() }} Paguyuban Purna Bakti Nindya Karya</span>
                <span class="h-1.5 w-10 rounded-full bg-[#ed9425]" aria-hidden="true" />
            </div>
        </aside>

        <!-- Right Login Form Panel -->
        <main class="relative isolate flex flex-col items-center justify-center px-5 py-10 sm:px-10">
            <div class="animate-enter-up w-full max-w-[400px]">
                <!-- Mobile Brand Header -->
                <div class="mb-7 flex items-center justify-center gap-3 lg:hidden">
                    <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-full border-2 border-[#ed9425] bg-[#fffdf8] p-1 shadow-xs">
                        <img
                            class="h-full w-full object-contain"
                            src="/images/Purna%20Nindya%20Connection%20Logo.webp"
                            alt="Logo Purna Nindya"
                        />
                    </span>
                    <div>
                        <span class="block font-heading text-lg font-bold leading-tight text-[#123e2d]">Purna Nindya</span>
                        <span class="block text-[10px] font-bold tracking-[0.16em] text-[#72857a]">RUANG PENGELOLA</span>
                    </div>
                </div>

                <!-- Card -->
                <div class="rounded-3xl border border-[#e1e9e4] bg-white p-7 shadow-[0_18px_45px_rgba(16,61,43,0.06)] sm:p-9">
                    <header class="mb-7">
                        <span class="inline-block rounded-full bg-[#e6f4ec] px-3 py-1 text-[11px] font-bold tracking-wider text-[#176b49] uppercase">
                            Ruang Pengelola
                        </span>
                        <h1 class="mt-3 font-heading text-2xl font-bold tracking-tight text-[#123e2d] sm:text-[28px]">
                            Masuk ke akun
                        </h1>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#647a6d]">
                            Masukkan email dan kata sandi pengelola Anda.
                        </p>
                    </header>

                    <form class="space-y-5" @submit.prevent="submit">
                        <!-- Email -->
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#3d5c4c]" for="email">
                                Email
                            </label>
                            <div class="relative">
                                <Mail
                                    class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-[#85998e]"
                                    aria-hidden="true"
                                />
                                <input
                                    id="email"
                                    v-model="form.email"
                                    class="h-12 w-full rounded-xl border border-[#d6e0da] bg-[#fafcfa] pl-10 pr-4 text-sm text-[#123e2d] outline-none transition placeholder:text-[#96a69d] focus:border-[#176b49] focus:bg-white focus:ring-4 focus:ring-[#176b49]/10"
                                    :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500/10': form.errors.email }"
                                    type="email"
                                    name="email"
                                    placeholder="nama@purnanindya.or.id"
                                    autocomplete="username"
                                    required
                                    autofocus
                                    :aria-invalid="Boolean(form.errors.email)"
                                    :aria-describedby="form.errors.email ? 'email-error' : undefined"
                                />
                            </div>
                            <p v-if="form.errors.email" id="email-error" class="mt-1.5 text-xs font-semibold text-red-600" role="alert">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="mb-1.5 flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#3d5c4c]" for="password">
                                    Kata sandi
                                </label>
                                <span class="text-xs text-[#7b8f84]">Lupa? Hubungi admin</span>
                            </div>
                            <div class="relative">
                                <Lock
                                    class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-[#85998e]"
                                    aria-hidden="true"
                                />
                                <input
                                    id="password"
                                    v-model="form.password"
                                    class="h-12 w-full rounded-xl border border-[#d6e0da] bg-[#fafcfa] pl-10 pr-11 text-sm text-[#123e2d] outline-none transition placeholder:text-[#96a69d] focus:border-[#176b49] focus:bg-white focus:ring-4 focus:ring-[#176b49]/10"
                                    :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500/10': form.errors.password }"
                                    :type="passwordVisible ? 'text' : 'password'"
                                    name="password"
                                    placeholder="Masukkan kata sandi"
                                    autocomplete="current-password"
                                    required
                                    :aria-invalid="Boolean(form.errors.password)"
                                    :aria-describedby="form.errors.password ? 'password-error' : undefined"
                                />
                                <button
                                    class="absolute inset-y-0 right-1.5 inline-flex w-9 items-center justify-center rounded-lg text-[#6e8478] transition hover:bg-[#eef4f0] hover:text-[#123e2d]"
                                    type="button"
                                    :aria-label="passwordVisible ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                    @click="passwordVisible = !passwordVisible"
                                >
                                    <component :is="passwordVisible ? EyeOff : Eye" class="h-4 w-4" aria-hidden="true" />
                                </button>
                            </div>
                            <p v-if="form.errors.password" id="password-error" class="mt-1.5 text-xs font-semibold text-red-600" role="alert">
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <!-- Remember -->
                        <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#546d60] select-none">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-[#c4d3ca] text-[#176b49] focus:ring-[#176b49]/30"
                            />
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <!-- Submit -->
                        <button
                            class="group flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#103d2b] px-5 text-sm font-bold text-white shadow-[0_10px_24px_rgba(16,61,43,0.2)] transition hover:bg-[#17553b] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#176b49] disabled:cursor-wait disabled:opacity-70"
                            type="submit"
                            :disabled="form.processing"
                        >
                            <span>{{ form.processing ? "Memeriksa..." : "Masuk ke Panel" }}</span>
                            <ArrowRight
                                v-if="!form.processing"
                                class="h-4 w-4 text-[#ed9425] transition-transform duration-200 group-hover:translate-x-0.5"
                                aria-hidden="true"
                            />
                        </button>
                    </form>
                </div>

                <!-- Back to site -->
                <div class="mt-6 flex flex-col items-center gap-2 text-center">
                    <Link
                        href="/"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#3c604e] transition hover:text-[#103d2b]"
                    >
                        <ArrowLeft class="h-4 w-4" aria-hidden="true" />
                        <span>Kembali ke beranda situs</span>
                    </Link>
                    <p class="text-xs text-[#83968b] lg:hidden">
                        &copy; {{ new Date().getFullYear() }} Paguyuban Purna Bakti Nindya Karya
                    </p>
                </div>
            </div>
        </main>
    </div>
</template>
