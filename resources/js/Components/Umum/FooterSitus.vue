<script setup>
import { Link } from "@inertiajs/vue3";
import { Clock3, Mail } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";
import { useSiteSettings } from "@/composables/useSiteSettings";

const { email, jamLayanan, tautanEmail } = useSiteSettings();
</script>

<template>
    <footer
        id="kontak"
        class="border-t-2 border-[#ed9425] bg-[#133e2d] py-6 text-white"
    >
        <PageContainer
            class="flex flex-wrap items-center justify-between gap-6 max-md:flex-col max-md:items-start"
        >
            <Link href="/" class="flex items-center gap-3 transition hover:opacity-90">
                <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-full border-2 border-[#ed9425] bg-[#fffdf8] p-1">
                    <img
                        class="h-full w-full object-contain"
                        src="/images/Purna%20Nindya%20Connection%20Logo.webp"
                        alt="Logo Purna Nindya"
                    />
                </span>
                <div>
                    <b class="block font-heading text-base font-bold leading-tight text-white">Purna Nindya</b>
                    <span class="mt-0.5 block text-xs text-[#b5d0c1]">
                        Paguyuban Purna Bakti PT Nindya Karya
                    </span>
                </div>
            </Link>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2.5 text-xs text-[#cfe3d8]">
                <a
                    class="inline-flex items-center gap-2 transition hover:text-white"
                    :href="tautanEmail"
                >
                    <Mail class="h-4 w-4 text-[#ed9425]" aria-hidden="true" />
                    <span>{{ email }}</span>
                </a>
                <span class="inline-flex items-center gap-2">
                    <Clock3 class="h-4 w-4 text-[#ed9425]" aria-hidden="true" />
                    <span>{{ jamLayanan }}</span>
                </span>
            </div>
        </PageContainer>
    </footer>
</template>
