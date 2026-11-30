<script setup>
defineProps({
    coordinators: { type: Array, default: () => [] },
});
</script>

<template>
    <div class="mt-16 flex items-center gap-5 text-center" data-aos="fade-up">
        <span class="h-px flex-1 bg-brand-sage-mid-light" />
        <h3 class="rounded-full bg-brand-forest-800 px-7 py-2 text-lg font-bold text-white">
            Koordinator wilayah
        </h3>
        <span class="h-px flex-1 bg-brand-sage-mid-light" />
    </div>
    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <article
            v-for="coordinator in coordinators"
            :key="coordinator.region"
            data-aos="fade-up"
            :data-aos-delay="80 + coordinators.indexOf(coordinator) * 65"
            class="min-h-[100px] rounded-[24px] border border-brand-sage-border-light bg-white px-6 py-5 shadow-sm transition-[transform,box-shadow] duration-500 hover:-translate-y-1.5 hover:shadow-lg"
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
