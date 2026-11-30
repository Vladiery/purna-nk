<script setup>
import { Clock3, Mail } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";
import { useSiteSettings } from "@/composables/useSiteSettings";

const { email, jamLayanan, tautanEmail } = useSiteSettings();
</script>

<template>
    <footer
        id="kontak"
        class="bg-brand-footer py-6 text-white"
    >
        <PageContainer
            class="flex min-h-[47px] w-[min(1180px,calc(100%-60px))] items-center justify-between gap-8 max-md:w-[calc(100%-36px)] max-md:flex-col max-md:items-start max-md:gap-6"
        >
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-full bg-white p-1">
                    <img class="h-full w-full object-contain" src="/images/Purna%20Nindya%20Connection%20Logo.webp" alt="Logo Purna Nindya" />
                </span>
                <div>
                    <b class="block text-sm leading-tight">Purna Nindya</b>
                    <span class="mt-1 block text-[10px] text-brand-sage-text"
                        >Paguyuban Purnakarya PT Nindya Karya</span
                    >
                </div>
            </div>

            <div
                class="flex items-center gap-5 text-[10px] text-brand-sage-text max-sm:flex-col max-sm:items-start max-sm:gap-3"
            >
                <a
                    class="inline-flex items-center gap-2 transition hover:text-white"
                    :href="tautanEmail"
                >
                    <Mail
                        class="h-3.5 w-3.5 text-brand-teal"
                        aria-hidden="true"
                    />
                    <span>{{ email }}</span>
                </a>
                <span class="inline-flex items-center gap-2">
                    <Clock3
                        class="h-3.5 w-3.5 text-brand-teal"
                        aria-hidden="true"
                    />
                    <span>{{ jamLayanan }}</span>
                </span>
            </div>
        </PageContainer>
    </footer>
</template>
