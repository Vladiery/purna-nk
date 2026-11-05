<script setup>
import { CalendarDays, UserRound } from "@lucide/vue";
import { chairman, deputyChairman } from "./dataOrganisasi.js";
</script>

<template>
    <article
        class="relative mx-auto max-w-[520px] overflow-hidden rounded-[32px] bg-brand-forest-800 px-8 py-8 text-center text-white max-md:rounded-[26px] max-md:px-5 max-md:py-7"
    >
        <span
            class="pointer-events-none absolute -top-8 right-0 h-[220px] w-[220px] rounded-full border border-brand-gold/40"
        />
        <span
            class="pointer-events-none absolute right-[34px] top-[-8px] h-[128px] w-[128px] rounded-full border border-brand-gold/30"
        />
        <span
            class="pointer-events-none absolute -bottom-16 -left-5 h-[170px] w-[170px] rounded-full border border-white/10"
        />
        <div
            class="relative z-10 mx-auto grid h-[124px] w-[124px] place-items-center rounded-full border-[5px] border-white bg-brand-orange-strong text-[36px] font-medium text-brand-forest-800 max-md:h-24 max-md:w-24 max-md:text-3xl"
        >
            {{ chairman.initials }}
        </div>
        <span
            class="relative z-10 mt-5 inline-flex items-center gap-2 rounded-full bg-brand-orange-strong px-5 py-1.5 text-base font-semibold text-brand-forest-800"
        >
            <UserRound class="h-4 w-4" />{{ chairman.role }}
        </span>
        <h2
            class="relative z-10 mt-5 font-heading text-[clamp(27px,2.5vw,34px)] font-bold leading-tight"
        >
            {{ chairman.name }}
        </h2>
        <div class="relative z-10 mx-auto mt-5 max-w-[440px] border-t border-white/25 pt-5">
            <p class="flex items-center justify-center gap-3 text-base text-brand-sage-text-light">
                <CalendarDays class="h-5 w-5" /> Periode {{ chairman.period }}
            </p>
        </div>
    </article>

    <div class="mx-auto h-[60px] w-[3px] bg-brand-green" />

    <article
        class="relative mx-auto max-w-[460px] overflow-hidden rounded-[30px] border border-brand-green-border bg-white text-center shadow-sm"
    >
        <div class="pola-organisasi h-[82px] rounded-t-[30px]" />
        <span
            class="absolute left-1/2 top-[34px] z-10 grid h-[96px] w-[96px] -translate-x-1/2 place-items-center rounded-full border-[5px] border-white bg-brand-orange-strong text-2xl font-medium text-brand-forest-800"
        >
            {{ deputyChairman.initials }}
        </span>
        <div class="px-7 pb-6 pt-[58px] max-md:px-4">
            <span
                class="inline-flex rounded-full bg-brand-green-surface px-5 py-1.5 text-base font-semibold text-brand-forest-700"
                >{{ deputyChairman.role }}</span
            >
            <h3 class="mt-3 font-heading text-2xl font-bold text-brand-green-ink">
                {{ deputyChairman.name }}
            </h3>
            <div
                class="mx-auto mt-5 max-w-[380px] border-t border-dashed border-brand-sage-border pt-4"
            >
                <p
                    class="flex items-center justify-center gap-3 text-base text-brand-text-muted-green"
                >
                    <CalendarDays class="h-4 w-4" />Periode {{ deputyChairman.period }}
                </p>
            </div>
        </div>
    </article>

    <div class="relative mx-auto hidden h-16 max-w-[970px] md:block">
        <span class="absolute left-1/2 top-0 h-8 w-[3px] -translate-x-1/2 bg-brand-green" />
        <span class="absolute left-[16.66%] right-[16.66%] top-8 h-[3px] bg-brand-green" />
        <span class="absolute left-[16.66%] top-8 h-8 w-[3px] -translate-x-1/2 bg-brand-green" />
        <span class="absolute left-1/2 top-8 h-8 w-[3px] -translate-x-1/2 bg-brand-green" />
        <span class="absolute left-[83.34%] top-8 h-8 w-[3px] -translate-x-1/2 bg-brand-green" />
        <span
            class="absolute left-1/2 top-[22px] z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-brand-green-pale bg-brand-orange-strong"
        />
        <span
            class="absolute bottom-[-2px] left-[16.66%] z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-brand-green-pale bg-brand-orange-strong"
        />
        <span
            class="absolute bottom-[-2px] left-1/2 z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-brand-green-pale bg-brand-orange-strong"
        />
        <span
            class="absolute bottom-[-2px] left-[83.34%] z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-brand-green-pale bg-brand-orange-strong"
        />
    </div>
</template>
