<script setup>
import { ChevronDown } from "@lucide/vue";
defineProps({
    departments: { type: Array, default: () => [] },
});
</script>

<template>
    <div class="mt-16 flex items-center gap-5 text-center" data-aos="fade-up">
        <span class="h-px flex-1 bg-brand-sage-mid-light" />
        <h3 class="rounded-full bg-brand-forest-800 px-7 py-2 text-lg font-bold text-white">
            Bidang
        </h3>
        <span class="h-px flex-1 bg-brand-sage-mid-light" />
    </div>
    <div class="mt-6 space-y-5">
        <details
            v-for="department in departments"
            :key="department.title"
            data-aos="fade-up"
            :data-aos-delay="100 + departments.indexOf(department) * 90"
            class="group overflow-hidden rounded-[28px] border border-brand-sage-border-light bg-white shadow-sm transition-[transform,box-shadow] duration-500 hover:-translate-y-1 hover:shadow-lg"
        >
            <summary
                class="pola-organisasi flex cursor-pointer list-none items-center justify-between gap-4 px-8 py-6 text-white max-md:px-5"
            >
                <span class="text-xl font-bold">{{ department.title }}</span>
                <span class="flex shrink-0 items-center gap-4">
                    <span
                        class="rounded-full bg-brand-orange-strong px-5 py-2 text-lg font-semibold text-brand-forest-800"
                        >{{ department.count }} orang</span
                    >
                    <ChevronDown class="h-5 w-5 transition-transform group-open:rotate-180" />
                </span>
            </summary>
            <div
                v-if="department.coordinator"
                class="px-8 py-8 text-lg max-md:px-5"
            >
                <p class="font-semibold text-brand-orange-deep">Koordinator</p>
                <p class="mt-1 text-xl font-semibold text-brand-green-ink-alt">
                    {{ department.coordinator }}
                </p>
                <p class="mt-6 font-semibold text-brand-orange-deep">Anggota</p>
                <ul class="mt-3 space-y-2">
                    <li
                        v-for="member in department.members"
                        :key="member"
                        class="flex items-center gap-3 text-brand-green-ink-alt"
                    >
                        <span class="h-3 w-3 rounded-full bg-brand-orange-strong" />{{ member }}
                    </li>
                </ul>
            </div>
        </details>
    </div>
</template>
