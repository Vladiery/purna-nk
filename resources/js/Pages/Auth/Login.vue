<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { Eye, EyeOff, LockKeyhole, Mail } from "@lucide/vue";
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

    <main class="login-page relative isolate min-h-screen overflow-hidden bg-[#f1f3f1] text-[#183f2e]">
        <span class="login-green-panel absolute inset-0 bg-[#174d37] [clip-path:polygon(0_0,60%_0,49%_100%,0_100%)]" />

        <div class="login-layout relative z-10 grid min-h-screen grid-cols-1 lg:grid-cols-[50%_50%]">
            <section class="login-left-panel relative min-h-[260px] overflow-hidden text-white lg:min-h-screen">
                <div class="login-brand absolute top-[8vh] left-[7.5%] flex items-center gap-5 max-lg:top-6 max-lg:left-6 max-lg:gap-3">
                    <span class="login-logo grid h-[68px] w-[68px] shrink-0 place-items-center overflow-hidden rounded-full border-[4px] border-[#d78b22] bg-[#fbf6ea] p-1 max-lg:h-14 max-lg:w-14 max-lg:border-[3px]">
                        <img class="h-full w-full object-contain" src="/images/Purna%20Nindya%20Connection%20Logo.webp" alt="Logo Purna Nindya" />
                    </span>
                    <span>
                        <b class="login-brand-name block text-2xl font-extrabold leading-tight max-lg:text-xl">Purna Nindya Karya</b>
                        <span class="login-brand-subtitle mt-1 block text-lg text-white/75 max-lg:text-sm">Paguyuban Purna Bakti</span>
                    </span>
                </div>

                <div class="login-pitch absolute top-[45%] left-[7.5%] max-w-[600px] -translate-y-1/2 max-lg:top-auto max-lg:right-6 max-lg:bottom-6 max-lg:left-6 max-lg:translate-y-0">
                    <h1 class="login-pitch-title font-heading text-[clamp(30px,3vw,46px)] leading-[1.08] font-bold tracking-tight max-lg:text-2xl">
                        Ruang kerja <span class="text-[#f2a84b]">pengelola</span> situs
                    </h1>
                    <p class="login-pitch-description mt-5 max-w-[520px] text-[clamp(15px,1.3vw,20px)] leading-relaxed text-white/80 max-lg:mt-2 max-lg:text-sm">
                        Kelola berita, galeri, dokumen, dan data keanggotaan Purna Nindya Karya.
                    </p>
                </div>

                <span class="login-ring pointer-events-none absolute right-0 bottom-[-130px] h-[260px] w-[260px] rounded-full border-[5px] border-[#bd872e]/80 max-lg:hidden" aria-hidden="true" />
                <p class="login-footer absolute bottom-[8vh] left-[7.5%] text-lg text-white/60 max-lg:hidden">
                    &copy; {{ new Date().getFullYear() }} Paguyuban Purna Bakti Nindya Karya
                </p>
            </section>

            <section class="login-form-panel flex min-h-[calc(100vh-260px)] items-center justify-center px-7 py-12 sm:px-12 lg:min-h-screen lg:px-10 2xl:px-14">
                <div class="login-form-content w-full max-w-[700px]">
                    <p class="login-kicker text-xs font-extrabold tracking-[.16em] text-[#c7821f] sm:text-sm">
                        KHUSUS PENGELOLA
                    </p>
                    <h2 class="login-title font-heading mt-2 text-4xl leading-tight font-bold text-[#164b36] sm:text-[42px]">
                        Masuk
                    </h2>
                    <p class="login-subtitle mt-2 text-sm leading-relaxed text-[#65736b] sm:text-base">
                        Gunakan email dan kata sandi dari admin.
                    </p>

                    <form class="login-form mt-6" @submit.prevent="submit">
                        <div>
                            <label class="login-field-label mb-2 block text-base font-bold text-[#164b36] sm:text-lg" for="email">
                                Email
                            </label>
                            <div class="login-input-wrap relative">
                                <Mail class="login-field-icon pointer-events-none absolute top-1/2 left-5 h-6 w-6 -translate-y-1/2 text-[#247653]" aria-hidden="true" />
                                <input
                                    id="email"
                                    v-model="form.email"
                                    class="login-field-input h-12 w-full rounded-xl border-2 border-[#d1ddd5] bg-white pl-12 pr-4 text-base text-[#164b36] outline-none transition placeholder:text-[#84938a] focus:border-[#176d49] focus:ring-4 focus:ring-[#176d49]/15 sm:text-lg"
                                    type="email"
                                    name="email"
                                    autocomplete="username"
                                    placeholder="nama@email.com"
                                    required
                                    autofocus
                                    :aria-invalid="Boolean(form.errors.email)"
                                    aria-describedby="email-error"
                                />
                            </div>
                            <p v-if="form.errors.email" id="email-error" class="mt-2 text-sm font-medium text-red-700" role="alert">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <div>
                            <label class="login-field-label mb-2 block text-base font-bold text-[#164b36] sm:text-lg" for="password">
                                Kata sandi
                            </label>
                            <div class="login-input-wrap relative">
                                <LockKeyhole class="login-field-icon pointer-events-none absolute top-1/2 left-5 h-6 w-6 -translate-y-1/2 text-[#247653]" aria-hidden="true" />
                                <input
                                    id="password"
                                    v-model="form.password"
                                    class="login-field-input login-password-input h-12 w-full rounded-xl border-2 border-[#d1ddd5] bg-white pl-12 pr-28 text-base text-[#164b36] outline-none transition placeholder:text-[#84938a] focus:border-[#176d49] focus:ring-4 focus:ring-[#176d49]/15 sm:text-lg"
                                    :type="passwordVisible ? 'text' : 'password'"
                                    name="password"
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi"
                                    required
                                    :aria-invalid="Boolean(form.errors.password)"
                                    aria-describedby="password-error"
                                />
                                <button
                                    class="login-password-toggle absolute top-1/2 right-3 inline-flex -translate-y-1/2 items-center gap-1.5 text-xs font-bold text-[#247653] transition hover:text-[#164b36] sm:text-sm"
                                    type="button"
                                    :aria-label="passwordVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    @click="passwordVisible = !passwordVisible"
                                >
                                    <component :is="passwordVisible ? EyeOff : Eye" class="h-4 w-4 sm:hidden" aria-hidden="true" />
                                    <span>{{ passwordVisible ? 'Sembunyikan' : 'Tampilkan' }}</span>
                                </button>
                            </div>
                            <p v-if="form.errors.password" id="password-error" class="mt-2 text-sm font-medium text-red-700" role="alert">
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <label class="login-remember inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#5d6c63] sm:text-base">
                            <input
                                v-model="form.remember"
                                class="login-checkbox h-4 w-4 rounded-md border-2 border-[#aebdb3] text-[#176d49] focus:ring-2 focus:ring-[#176d49]/25"
                                type="checkbox"
                                name="remember"
                            />
                            Ingat saya
                        </label>

                        <button
                            class="login-submit flex min-h-[52px] w-full items-center justify-center rounded-xl bg-[#176b49] px-5 text-lg font-bold text-white shadow-[0_8px_18px_rgba(22,82,57,0.2)] transition hover:-translate-y-0.5 hover:bg-[#12583b] focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-[#f0a13a] disabled:cursor-wait disabled:opacity-70 sm:text-xl"
                            type="submit"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Memeriksa…' : 'Masuk' }}
                        </button>
                    </form>

                    <div class="login-help mt-5 rounded-r-xl border-l-[5px] border-[#f28a25] bg-white px-4 py-3 text-sm leading-relaxed text-[#58675e] sm:text-base">
                        <b class="text-[#164b36]">Lupa kata sandi?</b>
                        Hubungi admin lewat WhatsApp, nanti kata sandi baru dikirimkan.
                    </div>

                    <Link class="login-back-link mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#247653] transition hover:text-[#164b36] sm:text-base" href="/">
                        <span aria-hidden="true">&larr;</span>
                        Kembali ke beranda
                    </Link>
                </div>
            </section>
        </div>
    </main>
</template>

<style scoped>
.login-page {
    position: relative;
    isolation: isolate;
    min-height: 100vh;
    overflow: hidden;
    background: #f1f3f1;
    color: #183f2e;
}

.login-layout {
    position: relative;
    z-index: 10;
    display: grid;
    min-height: 100vh;
    grid-template-columns: 1fr;
}

.login-green-panel {
    position: absolute;
    inset: 0;
}

.login-green-panel {
    z-index: 0;
    right: 50%;
    background-color: #174d37;
    background-image: none;
    clip-path: none;
}

.login-left-panel {
    position: relative;
    min-height: 260px;
    overflow: hidden;
    color: #fff;
}

.login-brand {
    position: absolute;
    top: 8vh;
    left: 9%;
    display: flex;
    align-items: center;
    gap: 20px;
}

.login-logo {
    display: grid;
    width: 68px;
    height: 68px;
    flex-shrink: 0;
    place-items: center;
    border: 4px solid #d78b22;
    border-radius: 9999px;
    background: #fbf6ea;
    color: #176343;
    font-size: 24px;
    font-weight: 900;
}

.login-brand-name {
    display: block;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.2;
}

.login-brand-subtitle {
    display: block;
    margin-top: 4px;
    color: rgb(255 255 255 / 75%);
    font-size: 18px;
}

.login-pitch {
    position: absolute;
    top: 45%;
    left: 9%;
    max-width: 600px;
    transform: translateY(-50%);
}

.login-pitch-title {
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(30px, 3vw, 46px);
    font-weight: 700;
    letter-spacing: -0.025em;
    line-height: 1.08;
}

.login-pitch-title span {
    color: #f2a84b;
}

.login-pitch-description {
    max-width: 520px;
    margin-top: 20px;
    color: rgb(255 255 255 / 80%);
    font-size: clamp(15px, 1.3vw, 20px);
    line-height: 1.65;
}

.login-ring {
    position: absolute;
    right: 0;
    bottom: -130px;
    width: 260px;
    height: 260px;
    border: 5px solid rgb(189 135 46 / 80%);
    border-radius: 9999px;
    pointer-events: none;
}

.login-footer {
    position: absolute;
    bottom: 8vh;
    left: 9%;
    color: rgb(255 255 255 / 60%);
    font-size: 18px;
}

.login-form-panel {
    display: flex;
    min-height: calc(100vh - 260px);
    align-items: center;
    justify-content: center;
    padding: 12px 28px;
    background: #f1f3f1;
}

.login-form-content {
    width: 100%;
    max-width: 700px;
}

.login-kicker {
    color: #c7821f;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.16em;
}

.login-title {
    margin-top: 8px;
    color: #164b36;
    font-family: "Playfair Display", Georgia, serif;
    font-size: 42px;
    font-weight: 700;
    line-height: 1.2;
}

.login-subtitle {
    margin-top: 8px;
    color: #65736b;
    font-size: 16px;
    line-height: 1.5;
}

.login-form {
    display: grid;
    gap: 14px;
    margin-top: 20px;
}

.login-field-label {
    display: block;
    margin-bottom: 8px;
    color: #164b36;
    font-size: 16px;
    font-weight: 700;
}

.login-input-wrap {
    position: relative;
}

.login-field-input {
    width: 100%;
    height: 48px;
    min-height: 48px;
    border: 2px solid #d1ddd5;
    border-radius: 12px;
    outline: none;
    background: #fff;
    padding: 0 16px 0 48px;
    color: #164b36;
    font-size: 16px;
    transition: border-color 150ms ease, box-shadow 150ms ease;
}

.login-password-input {
    padding-right: 100px;
}

.login-field-input::placeholder {
    color: #84938a;
}

.login-field-input:focus {
    border-color: #176d49;
    box-shadow: 0 0 0 4px rgb(23 109 73 / 15%);
}

.login-field-icon {
    position: absolute;
    z-index: 1;
    top: 50%;
    left: 16px;
    width: 20px;
    height: 20px;
    transform: translateY(-50%);
    color: #247653;
    pointer-events: none;
}

.login-password-toggle {
    position: absolute;
    top: 50%;
    right: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transform: translateY(-50%);
    color: #247653;
    font-size: 12px;
    font-weight: 700;
}

.login-checkbox {
    width: 16px;
    height: 16px;
    accent-color: #176d49;
}

.login-remember {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #5d6c63;
    font-size: 14px;
    cursor: pointer;
}

.login-submit {
    display: flex;
    width: 100%;
    min-height: 52px;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 12px;
    background: #176b49;
    padding: 0 24px;
    color: #fff;
    font-size: 18px;
    font-weight: 700;
    box-shadow: 0 8px 18px rgb(22 82 57 / 20%);
    transition: transform 150ms ease, background-color 150ms ease;
}

.login-submit:hover {
    transform: translateY(-2px);
    background: #12583b;
}

.login-submit:disabled {
    cursor: wait;
    opacity: 0.7;
}

.login-help {
    margin-top: 14px;
    border-left: 5px solid #f28a25;
    border-radius: 0 16px 16px 0;
    background: #fff;
    padding: 10px 14px;
    color: #58675e;
    font-size: 14px;
    line-height: 1.4;
}

.login-help b {
    color: #164b36;
}

.login-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
    color: #247653;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
}

.login-back-link:hover {
    color: #164b36;
}

@media (min-width: 640px) {
    .login-form-panel {
        padding: 12px 48px;
    }

    .login-kicker,
    .login-remember,
    .login-back-link,
    .login-help {
        font-size: 14px;
    }

    .login-title {
        font-size: 42px;
    }

    .login-subtitle,
    .login-field-input {
        font-size: 16px;
    }

    .login-field-input,
    .login-submit {
        min-height: 48px;
    }

    .login-submit {
        min-height: 52px;
        font-size: 18px;
    }
}

@media (min-width: 1024px) {
    .login-layout {
        grid-template-columns: 50% 50%;
    }

    .login-left-panel,
    .login-form-panel {
        min-height: 100vh;
    }

    .login-form-panel {
        padding: 12px 8vw;
    }
}

@media (min-width: 1536px) {
    .login-form-panel {
        padding: 12px 8vw;
}
}

@media (max-width: 1023px) {
    .login-green-panel {
        inset: 0 0 auto;
        right: 0;
        height: 260px;
        clip-path: none;
    }

    .login-left-panel {
        min-height: 260px;
    }

    .login-brand {
        top: 24px;
        left: 24px;
        gap: 12px;
    }

    .login-logo {
        width: 56px;
        height: 56px;
        border-width: 3px;
        font-size: 20px;
    }

    .login-brand-name {
        font-size: 20px;
    }

    .login-brand-subtitle {
        font-size: 14px;
    }

    .login-pitch {
        top: auto;
        right: 24px;
        bottom: 24px;
        left: 24px;
        transform: none;
    }

    .login-pitch-title {
        font-size: 24px;
    }

    .login-pitch-description {
        margin-top: 8px;
        font-size: 14px;
    }

    .login-ring,
    .login-footer {
        display: none;
    }
}
</style>
