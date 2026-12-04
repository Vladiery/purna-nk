<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { Eye, EyeOff } from "@lucide/vue";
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
    <Head title="Masuk Pengelola" />

    <main class="relative isolate flex min-h-screen flex-col overflow-hidden bg-[#f3f6f3] px-6 py-4 text-[#123e2d] sm:px-10 sm:py-5">
        <span class="pointer-events-none absolute inset-y-0 right-0 -z-10 w-[35%] bg-[#e5ece8] [clip-path:polygon(48%_0,100%_0,100%_100%,0_100%)]" aria-hidden="true" />
        <span class="pointer-events-none absolute inset-y-0 right-0 -z-10 w-[9%] bg-[#f4e8d2] [clip-path:polygon(70%_0,100%_0,30%_100%,0_100%)]" aria-hidden="true" />

        <div class="mx-auto flex min-h-[calc(100vh-2rem)] w-full max-w-[380px] flex-col sm:min-h-[calc(100vh-2.5rem)]">
            <header class="flex items-center gap-3 sm:gap-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full border-[3px] border-[#ed9425] bg-[#fffdf8] p-1 sm:h-12 sm:w-12" aria-hidden="true">
                    <img class="h-full w-full object-contain" src="/images/Purna%20Nindya%20Connection%20Logo.webp" alt="" />
                </span>
                <span>
                    <span class="block font-heading text-lg font-bold leading-tight text-[#123e2d] sm:text-xl">Purna Nindya</span>
                    <span class="mt-1 block text-[10px] font-bold tracking-[.17em] text-[#73857b] sm:text-xs">RUANG PENGELOLA</span>
                </span>
            </header>

            <section class="my-auto w-full py-4 sm:py-5">
                <h1 class="font-heading text-3xl font-bold leading-tight text-[#123e2d] sm:text-3xl">Masuk</h1>
                <p class="mt-1.5 text-sm leading-relaxed text-[#62786b] sm:text-base">
                    Gunakan email dan kata sandi yang diberikan admin.
                </p>

                <form class="mt-5 space-y-4 sm:mt-6 sm:space-y-5" @submit.prevent="submit">
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-[#123e2d] sm:text-base" for="email">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            class="w-full border-0 border-b-2 border-[#c9d5cd] bg-transparent px-1 py-1.5 text-base text-[#123e2d] outline-none transition placeholder:text-[#8b9a91] focus:border-[#176b49] focus:ring-0 sm:py-2 sm:text-lg"
                            :class="{ 'border-red-600 focus:border-red-600': form.errors.email }"
                            type="email"
                            name="email"
                            autocomplete="username"
                            required
                            autofocus
                            :aria-invalid="Boolean(form.errors.email)"
                            :aria-describedby="form.errors.email ? 'email-error' : undefined"
                        />
                        <p v-if="form.errors.email" id="email-error" class="mt-2 text-sm font-medium text-red-700 sm:text-base" role="alert">
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-[#123e2d] sm:text-base" for="password">Kata sandi</label>
                        <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                class="w-full border-0 border-b-2 border-[#c9d5cd] bg-transparent px-1 py-1.5 pr-24 text-base text-[#123e2d] outline-none transition placeholder:text-[#8b9a91] focus:border-[#176b49] focus:ring-0 sm:py-2 sm:text-lg"
                                :class="{ 'border-red-600 focus:border-red-600': form.errors.password }"
                                :type="passwordVisible ? 'text' : 'password'"
                                name="password"
                                autocomplete="current-password"
                                required
                                :aria-invalid="Boolean(form.errors.password)"
                                :aria-describedby="form.errors.password ? 'password-error' : undefined"
                            />
                            <button
                                class="absolute inset-y-0 right-1 inline-flex items-center gap-1.5 text-xs font-bold text-[#176b49] transition hover:text-[#123e2d] sm:text-sm"
                                type="button"
                                :aria-label="passwordVisible ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                @click="passwordVisible = !passwordVisible"
                            >
                                <component :is="passwordVisible ? EyeOff : Eye" class="h-4 w-4" aria-hidden="true" />
                                <span>{{ passwordVisible ? 'Sembunyikan' : 'Lihat' }}</span>
                            </button>
                        </div>
                        <p v-if="form.errors.password" id="password-error" class="mt-2 text-sm font-medium text-red-700 sm:text-base" role="alert">
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <button
                        class="flex min-h-11 w-full items-center justify-center rounded-xl bg-[#ed9425] px-5 text-base font-bold text-[#2e281e] shadow-[0_8px_20px_rgba(184,119,34,0.18)] transition hover:-translate-y-0.5 hover:bg-[#e68b1c] focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-[#176b49] disabled:cursor-wait disabled:opacity-70 sm:mt-1 sm:min-h-12 sm:text-lg"
                        type="submit"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Memeriksa…' : 'Masuk' }}
                    </button>
                </form>

                <div class="mt-4 flex flex-col gap-2 text-xs sm:mt-4 sm:flex-row sm:items-center sm:justify-between sm:text-sm">
                    <Link class="font-bold text-[#176b49] transition hover:text-[#123e2d]" href="/">
                        <span aria-hidden="true">←</span> Kembali ke situs
                    </Link>
                    <p class="text-[#73857b]">Lupa kata sandi? Hubungi admin</p>
                </div>
            </section>

            <footer class="pb-1 text-center text-[10px] text-[#829489] sm:text-xs">
                &copy; {{ new Date().getFullYear() }} Paguyuban Purna Bakti Nindya Karya
            </footer>
        </div>
    </main>
</template>
