<script setup>
import { computed, ref } from "vue";

const slide = ref(0);
const slides = [
    {
        label: "AGENDA RESMI 2026",
        title: "Purna Bakti Nindya Karya",
        text: "Wadah kebersamaan dan pengabdian lanjutan bagi purnakarya PT Nindya Karya untuk tetap terhubung dan saling mendukung di masa purnatugas.",
    },
    {
        label: "RUANG KEBERSAMAAN",
        title: "Tetap Terhubung, Terus Bertumbuh",
        text: "Merawat silaturahmi dan menghadirkan manfaat bagi keluarga besar Purna Nindya di seluruh Indonesia.",
    },
    {
        label: "PAGUYUBAN PURNAKARYA",
        title: "Bersama Menjaga Warisan Kebaikan",
        text: "Meneruskan semangat pengabdian melalui kepedulian, kebersamaan, dan kontribusi nyata.",
    },
];
const current = computed(() => slides[slide.value]);
</script>

<template>
    <section
        id="beranda"
        class="relative isolate h-[750px] bg-[#1b2c22] text-white max-md:h-[690px]"
    >
        <img
            class="absolute inset-0 -z-10 h-full w-full object-cover object-[center_45%] max-md:object-[42%_center]"
            src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=2200&q=85"
            alt="Anggota Paguyuban Purna Nindya berkumpul"
        />
        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(7,35,23,.9),rgba(16,22,19,.68)_50%,rgba(91,48,12,.72)),linear-gradient(0deg,rgba(7,11,9,.82),transparent_58%)]"
        ></div>

        <div
            class="absolute top-[49%] right-[max(8%,calc((100vw-1180px)/2))] w-[min(700px,68%)] -translate-y-[39%] text-right max-md:top-auto max-md:right-[19px] max-md:bottom-[150px] max-md:left-[19px] max-md:w-auto max-md:translate-y-0 max-md:text-center"
        >
            <span
                class="mb-4 inline-block rounded-full bg-[#e88a1e] px-3 py-2 text-sm font-extrabold tracking-wide text-white"
            >
                &#10022; {{ current.label }}
            </span>
            <h1
                class="font-heading text-[clamp(38px,4.4vw,64px)] leading-tight font-extrabold tracking-tight max-md:text-[clamp(37px,10vw,53px)]"
            >
                {{ current.title }}
            </h1>
            <p
                class="mt-4 ml-auto max-w-2xl text-base leading-relaxed text-white/80 max-md:mx-auto max-md:mb-5"
            >
                {{ current.text }}
            </p>
            <div class="flex justify-end gap-3 max-md:flex-col max-md:items-center max-md:gap-2">
                <a
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-[#FBF6EA] px-5 text-base font-bold text-[#14432D] transition hover:-translate-y-0.5 hover:bg-white"
                    href="#berita"
                >
                    Lihat Kegiatan Selengkapnya
                    <span class="text-brand-orange" aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </div>

        <div
            class="absolute right-[4%] bottom-6 left-[4%] flex items-center gap-3 max-md:right-4 max-md:bottom-4 max-md:left-4 max-md:flex-wrap max-md:gap-2"
        >
            <div class="flex items-center gap-1 rounded-full bg-white/25 px-2 py-1">
                <button
                    v-for="(_, index) in slides"
                    :key="index"
                    class="h-2 w-2 rounded-full bg-white transition-all"
                    :class="slide === index ? 'w-6 bg-orange-400' : ''"
                    :aria-label="`Slide ${index + 1}`"
                    @click="slide = index"
                ></button>
            </div>
            <span class="rounded-full bg-white/25 px-3 py-1 text-sm tracking-widest text-white"
                >0{{ slide + 1 }} / 03</span
            >
            <div
                class="ml-auto flex gap-1 rounded-full border border-white/20 bg-black/40 p-1 max-md:order-3 max-md:mt-1 max-md:grid max-md:w-full max-md:grid-cols-3 max-md:gap-1 max-md:rounded-2xl"
            >
                <button
                    v-for="(name, index) in ['Silaturahmi', 'Kesejahteraan', 'Reuni Akbar']"
                    :key="name"
                    class="rounded-full px-3 py-2 text-sm text-white/75 transition hover:bg-white/20 max-md:px-1 max-md:text-xs max-md:whitespace-nowrap"
                    :class="slide === index ? 'bg-white/25 text-white' : ''"
                    @click="slide = index"
                >
                    0{{ index + 1 }}. {{ name }}
                </button>
            </div>
        </div>
    </section>
</template>
