<script setup>
import { Head, Link } from "@inertiajs/vue3";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";

defineProps({
    kataKunci: {
        type: String,
        required: true,
    },
    hasil: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <TataLetakPublik>
        <Head :title="`Hasil pencarian: ${kataKunci}`" />
        <section class="mx-auto min-h-[70vh] max-w-5xl px-6 pb-20 pt-32 max-md:px-5 max-md:pt-28">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#d87913]">Pencarian situs</p>
            <h1 class="mt-2 font-heading text-4xl font-bold text-[#143d2b] max-md:text-3xl">
                Hasil untuk “{{ kataKunci }}”
            </h1>
            <p class="mt-3 text-[#64736a]">{{ hasil.length }} hasil ditemukan.</p>

            <div v-if="hasil.length" class="mt-8 grid gap-4">
                <component
                    :is="item.jenis === 'Dokumen' ? 'a' : Link"
                    v-for="(item, index) in hasil"
                    :key="`${item.jenis}-${index}`"
                    :href="item.url"
                    class="rounded-2xl border border-[#dce6df] bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-[#248557] hover:shadow-md max-md:p-5"
                >
                    <span class="rounded-full bg-[#e7f3ec] px-3 py-1 text-xs font-bold text-[#176343]">
                        {{ item.jenis }}
                    </span>
                    <h2 class="mt-3 font-heading text-xl font-bold text-[#143d2b]">{{ item.judul }}</h2>
                    <p v-if="item.ringkasan" class="mt-2 line-clamp-2 text-sm leading-6 text-[#64736a]">
                        {{ item.ringkasan }}
                    </p>
                </component>
            </div>

            <div v-else class="mt-8 rounded-2xl border border-[#dce6df] bg-white p-8 text-[#64736a]">
                Belum ada konten yang cocok. Coba gunakan kata kunci lain.
            </div>
        </section>
    </TataLetakPublik>
</template>
