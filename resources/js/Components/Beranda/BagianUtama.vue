<script setup>
import { useSiteSettings } from "@/composables/useSiteSettings";

const {
    heroLabel,
    heroTitle,
    heroText,
    heroButton,
    heroHref,
    heroImage,
} = useSiteSettings();
</script>

<template>
    <section
        id="beranda"
        data-site-hero
        class="relative isolate h-[750px] overflow-hidden bg-[linear-gradient(115deg,#123c2d_0%,#176343_55%,#253a2b_100%)] text-white max-md:h-[690px]"
    >
        <div
            v-if="heroImage"
            class="absolute inset-0 -z-20 overflow-hidden"
            aria-hidden="true"
        >
            <img
                class="animate-slow-zoom absolute inset-0 h-full w-full object-cover object-center will-change-transform"
                :src="heroImage"
                alt=""
                fetchpriority="high"
                decoding="async"
            />
        </div>
        <div
            v-else
            class="absolute inset-0 -z-20 bg-[radial-gradient(ellipse_at_top_right,rgba(30,112,75,0.45),transparent_70%)]"
            aria-hidden="true"
        />

        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(7,35,23,.72),rgba(16,22,19,.45)_50%,rgba(91,48,12,.58)),linear-gradient(0deg,rgba(7,11,9,.62),transparent_58%)]"
            aria-hidden="true"
        />

        <div
            class="absolute top-[49%] right-[max(8%,calc((100vw-1180px)/2))] w-[min(700px,68%)] -translate-y-[39%] text-right max-md:top-auto max-md:right-[19px] max-md:bottom-[150px] max-md:left-[19px] max-md:w-auto max-md:translate-y-0 max-md:text-center"
        >
            <div class="will-change-transform">
                <span
                    class="mb-4 inline-block rounded-full bg-[#e88a1e] px-3.5 py-2 text-sm font-extrabold tracking-wide text-white shadow-sm transition-transform duration-300 hover:scale-105"
                >
                    &#10022; {{ heroLabel }}
                </span>
                <h1
                    class="mt-2 font-heading text-[clamp(38px,4.4vw,64px)] leading-tight font-extrabold tracking-tight max-md:text-[clamp(37px,10vw,53px)]"
                >
                    {{ heroTitle }}
                </h1>
                <p
                    class="mt-4 ml-auto max-w-2xl text-base leading-relaxed text-white/85 max-md:mx-auto max-md:mb-5"
                >
                    {{ heroText }}
                </p>
                <div class="mt-6 flex justify-end gap-3 max-md:mt-4 max-md:flex-col max-md:items-center max-md:gap-2">
                    <a
                        class="group inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-[#FBF6EA] px-6 text-base font-bold text-[#14432D] shadow-md transition-all duration-300 hover:-translate-y-0.5 hover:bg-white hover:shadow-lg active:translate-y-0"
                        :href="heroHref"
                    >
                        {{ heroButton }}
                        <span class="text-brand-orange inline-block transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-0.5" aria-hidden="true">&#8599;</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="absolute right-[4%] bottom-6 left-[4%] flex items-center gap-3 max-md:right-4 max-md:bottom-4 max-md:left-4">
            <span class="rounded-full bg-white/20 px-3 py-1 text-sm font-semibold tracking-widest text-white backdrop-blur-sm">
                01 / 01
            </span>
            <div class="ml-auto rounded-full border border-white/20 bg-black/40 p-1 backdrop-blur-md max-md:max-w-[75%]">
                <span class="block rounded-full bg-white/25 px-3.5 py-2 text-sm font-bold text-white max-md:truncate max-md:text-xs">
                    01. {{ heroLabel }}
                </span>
            </div>
        </div>
    </section>
</template>
