<script setup>
import { CalendarDays } from "@lucide/vue";
</script>

<template>
    <header class="mx-auto mb-10 max-w-3xl text-center" data-aos="fade-up" data-aos-duration="700">
        <span
            class="inline-flex rounded-full bg-brand-orange-light px-4 py-2 text-xs font-bold uppercase tracking-wide text-brand-orange-brown"
        >
            Struktur Organisasi
        </span>
        <h2
            class="mt-4 font-heading text-3xl font-bold tracking-tight text-brand-forest-900 md:text-4xl"
        >
            Susunan Pengurus Purna Nindya
        </h2>
        <p class="mx-auto mt-3 max-w-2xl text-base leading-relaxed text-brand-text-muted-forest">
            Insan yang menggerakkan silaturahmi dan pengabdian bersama seluruh purnakarya PT Nindya
            Karya.
        </p>
        <span
            class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-2 text-sm font-semibold text-brand-green"
        >
            <CalendarDays class="h-4 w-4" /> Periode 2024 - 2027
        </span>
    </header>
</template>
