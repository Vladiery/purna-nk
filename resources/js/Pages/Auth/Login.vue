<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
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
    <div class="flex min-h-screen items-center justify-center bg-[#103828] px-4 py-8 text-[#143d2b] sm:px-6">
        <Head title="Masuk Pengelola" />

        <div class="w-full max-w-[860px] overflow-hidden rounded-2xl bg-white shadow-[0_24px_60px_rgba(0,0,0,0.3)] lg:grid lg:grid-cols-[1fr_1.05fr]">
            <!-- Left / Mobile Top Photo Panel -->
            <aside class="relative isolate flex flex-col justify-between overflow-hidden bg-[#143f2d] p-7 text-white sm:p-9 lg:min-h-[520px]">
                <img
                    src="/images/Gedung_baru.jpg"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0 -z-20 h-full w-full object-cover object-center opacity-45"
                />
                <div
                    class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgba(16,56,40,0.65)_0%,rgba(12,43,30,0.92)_100%)]"
                    aria-hidden="true"
                />

                <div class="flex items-center justify-between gap-3">
                    <Link href="/" class="inline-flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full bg-white p-1">
                            <img
                                class="h-full w-full object-contain"
                                src="/images/Purna%20Nindya%20Connection%20Logo.webp"
                                alt="Logo Purna Nindya"
                            />
                        </span>
                        <span class="font-heading text-lg font-bold leading-tight text-white">
                            Purna Nindya
                        </span>
                    </Link>

                    <Link
                        href="/"
                        class="text-xs font-medium text-white/80 hover:text-white lg:hidden"
                    >
                        ← Situs
                    </Link>
                </div>

                <div class="hidden lg:block">
                    <p class="font-heading text-2xl font-bold leading-snug text-white">
                        Ruang Pengelola
                    </p>
                    <p class="mt-2 text-sm text-[#c4dcd0]">
                        Paguyuban Purna Bakti PT Nindya Karya
                    </p>
                    <p class="mt-6 text-xs text-[#95b8a6]">
                        &copy; {{ new Date().getFullYear() }} Purna Nindya
                    </p>
                </div>
            </aside>

            <!-- Right Form Panel -->
            <main class="flex flex-col justify-between bg-white p-7 sm:p-9 lg:p-10">
                <div>
                    <div class="mb-7 hidden justify-end lg:flex">
                        <Link href="/" class="text-xs font-semibold text-[#476c59] hover:text-[#143d2b]">
                            ← Kembali ke situs
                        </Link>
                    </div>

                    <h1 class="font-heading text-2xl font-bold text-[#143d2b]">
                        Masuk
                    </h1>
                    <p class="mt-1 text-sm text-[#667a6e]">
                        Gunakan email dan kata sandi pengelola Anda.
                    </p>

                    <form class="mt-6 space-y-4" @submit.prevent="submit">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-[#234836]" for="email">
                                Email
                            </label>
                            <input
                                id="email"
                                v-model="form.email"
                                class="h-11 w-full rounded-lg border border-[#cfd9d2] bg-white px-3.5 text-sm text-[#143d2b] outline-none transition placeholder:text-[#96a69d] focus:border-[#143d2b] focus:ring-2 focus:ring-[#143d2b]/10"
                                :class="{ 'border-red-600 focus:border-red-600 focus:ring-red-600/10': form.errors.email }"
                                type="email"
                                name="email"
                                placeholder="nama@purnanindya.or.id"
                                autocomplete="username"
                                required
                                autofocus
                                :aria-invalid="Boolean(form.errors.email)"
                                :aria-describedby="form.errors.email ? 'email-error' : undefined"
                            />
                            <p v-if="form.errors.email" id="email-error" class="mt-1.5 text-xs font-medium text-red-700" role="alert">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-[#234836]" for="password">
                                Kata sandi
                            </label>
                            <div class="relative">
                                <input
                                    id="password"
                                    v-model="form.password"
                                    class="h-11 w-full rounded-lg border border-[#cfd9d2] bg-white pl-3.5 pr-20 text-sm text-[#143d2b] outline-none transition placeholder:text-[#96a69d] focus:border-[#143d2b] focus:ring-2 focus:ring-[#143d2b]/10"
                                    :class="{ 'border-red-600 focus:border-red-600 focus:ring-red-600/10': form.errors.password }"
                                    :type="passwordVisible ? 'text' : 'password'"
                                    name="password"
                                    autocomplete="current-password"
                                    required
                                    :aria-invalid="Boolean(form.errors.password)"
                                    :aria-describedby="form.errors.password ? 'password-error' : undefined"
                                />
                                <button
                                    class="absolute inset-y-0 right-2.5 text-xs font-semibold text-[#557061] hover:text-[#143d2b]"
                                    type="button"
                                    @click="passwordVisible = !passwordVisible"
                                >
                                    {{ passwordVisible ? "Sembunyikan" : "Lihat" }}
                                </button>
                            </div>
                            <p v-if="form.errors.password" id="password-error" class="mt-1.5 text-xs font-medium text-red-700" role="alert">
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-0.5 text-xs">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-[#4e6659] select-none">
                                <input
                                    v-model="form.remember"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-[#c4d3ca] text-[#143d2b] focus:ring-[#143d2b]/20"
                                />
                                <span>Ingat saya</span>
                            </label>
                            <span class="text-[#788c80]">Lupa sandi? Hubungi admin</span>
                        </div>

                        <button
                            class="mt-2 h-11 w-full rounded-lg bg-[#103d2b] px-4 text-sm font-semibold text-white transition hover:bg-[#17513a] disabled:cursor-wait disabled:opacity-70"
                            type="submit"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? "Memeriksa..." : "Masuk" }}
                        </button>
                    </form>
                </div>

                <p class="mt-7 text-center text-xs text-[#8a9d92] lg:hidden">
                    &copy; {{ new Date().getFullYear() }} Paguyuban Purna Bakti PT Nindya Karya
                </p>
            </main>
        </div>
    </div>
</template>
