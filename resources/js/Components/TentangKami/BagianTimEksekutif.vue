<script setup>
import { FileText, Star, Wallet } from "@lucide/vue";

defineProps({
    teams: { type: Array, default: () => [] },
});

const icons = {
    Sekretaris: FileText,
    Bendahara: Wallet,
    "Staf khusus": Star,
};
</script>

<template>
    <div class="mx-auto grid max-w-[1296px] gap-6 max-md:mt-8 md:grid-cols-3">
        <article
            v-for="team in teams"
            :key="team.title"
            data-aos="fade-up"
            :data-aos-delay="140 + teams.indexOf(team) * 100"
            data-aos-duration="650"
            class="group relative min-h-[320px] overflow-hidden rounded-[28px] border border-brand-sage-border-light bg-white text-center shadow-sm transition-[transform,box-shadow] duration-500 hover:-translate-y-2 hover:shadow-xl"
        >
            <div class="pola-organisasi h-[50px] rounded-t-[28px]" />
            <span
                class="absolute left-1/2 top-[24px] z-10 grid h-[58px] w-[58px] -translate-x-1/2 place-items-center rounded-full border-[4px] border-white bg-brand-orange-strong text-brand-forest-800 transition-transform duration-500 group-hover:scale-110"
                ><component
                    :is="icons[team.title]"
                    class="h-6 w-6"
            /></span>
            <div class="px-5 pb-5 pt-[38px]">
                <span
                    class="inline-flex rounded-full bg-brand-green-surface px-4 py-1.5 text-sm font-semibold text-brand-forest-700"
                    >{{ team.title }}</span
                >
                <ul class="mt-4 space-y-2 text-left text-sm font-medium text-brand-green-ink-moss">
                    <li
                        v-for="member in team.members"
                        :key="member.nama"
                        class="flex min-h-11 items-center gap-2.5"
                    >
                        <img
                            v-if="member.foto"
                            class="h-11 w-11 shrink-0 rounded-full border-2 border-brand-orange-strong object-cover"
                            :src="member.foto"
                            :alt="member.nama"
                        />
                        <span
                            v-else
                            class="grid h-11 w-11 shrink-0 place-items-center rounded-full border-2 border-brand-orange-strong bg-brand-green text-xs font-bold text-white"
                            >{{ member.inisial }}</span
                        >
                        <span>{{ member.nama }}</span>
                    </li>
                </ul>
                <div
                    class="mt-5 border-t border-dashed border-brand-sage-border pt-5 text-lg text-brand-text-muted-green"
                >
                    {{ team.members.length }} orang
                </div>
            </div>
        </article>
    </div>
</template>
