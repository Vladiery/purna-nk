<script setup>
import { regionCoordinators } from "./dataOrganisasi.js";
</script>

<template>
    <div class="mt-16 flex items-center gap-5 text-center">
        <span class="h-px flex-1 bg-brand-sage-mid-light" />
        <h3 class="rounded-full bg-brand-forest-800 px-7 py-2 text-lg font-bold text-white">
            Koordinator wilayah
        </h3>
        <span class="h-px flex-1 bg-brand-sage-mid-light" />
    </div>
    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <article
            v-for="coordinator in regionCoordinators"
            :key="coordinator.region"
            class="min-h-[100px] rounded-[24px] border border-brand-sage-border-light bg-white px-6 py-5 shadow-sm"
        >
            <p class="text-lg font-semibold leading-snug text-brand-orange-deep">
                {{ coordinator.region }}
            </p>
            <p class="mt-1 text-lg font-semibold leading-snug text-brand-green-ink-alt">
                {{ coordinator.name }}
            </p>
        </article>
    </div>
</template>
