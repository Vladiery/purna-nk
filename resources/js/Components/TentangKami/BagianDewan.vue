<script setup>
import { ChevronDown, UsersRound } from "@lucide/vue";
defineProps({
    boards: { type: Array, default: () => [] },
});
</script>

<template>
    <div class="mt-8 grid items-start gap-6 md:grid-cols-2">
        <details
            v-for="board in boards"
            :key="board.title"
            data-aos="fade-up"
            :data-aos-delay="100 + boards.indexOf(board) * 110"
            class="group overflow-hidden rounded-[28px] border border-brand-sage-border-light bg-white shadow-sm transition-[transform,box-shadow] duration-500 hover:-translate-y-1 hover:shadow-lg"
        >
            <summary
                class="pola-organisasi flex min-h-[148px] cursor-pointer list-none items-center gap-6 px-9 py-6 text-white max-md:min-h-[112px] max-md:gap-4 max-md:px-5"
            >
                <span
                    class="grid h-[82px] w-[82px] shrink-0 place-items-center rounded-full border-[5px] border-white bg-brand-orange-strong text-brand-forest-800 max-md:h-16 max-md:w-16"
                >
                    <UsersRound class="h-7 w-7" />
                </span>
                <h3 class="min-w-0 flex-1 font-heading text-2xl font-bold max-md:text-xl">
                    {{ board.title }}
                </h3>
                <span
                    class="shrink-0 rounded-full bg-brand-orange-strong px-5 py-2 text-xl font-semibold text-brand-forest-800 max-md:px-3 max-md:text-base"
                    >{{ board.count }} orang</span
                >
                <ChevronDown class="h-5 w-5 shrink-0 transition-transform group-open:rotate-180" />
            </summary>
            <ol class="px-9 py-5 max-md:px-5">
                <li
                    v-for="(member, index) in board.members"
                    :key="member"
                    class="flex min-h-[76px] items-center gap-8 border-b border-dashed border-brand-gray-border last:border-0 max-md:gap-5"
                >
                    <span class="w-8 shrink-0 text-xl font-semibold text-brand-orange-deep">{{
                        String(index + 1).padStart(2, "0")
                    }}</span>
                    <span class="text-xl leading-snug text-brand-green-ink-soft max-md:text-base">{{
                        member
                    }}</span>
                </li>
            </ol>
        </details>
    </div>
</template>
