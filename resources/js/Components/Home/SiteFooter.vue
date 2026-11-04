<script setup>
import PageContainer from "@/Components/PageContainer.vue";
</script>

<template>
    <footer
        id="kontak"
        class="bg-[linear-gradient(110deg,#075139,#176543_51%,#e88912)] py-14 pb-5 text-white"
    >
        <PageContainer
            class="flex justify-between gap-12 pb-10 max-md:flex-col max-md:gap-8 max-md:pb-7"
        >
            <div class="grid max-w-[530px] grid-cols-[55px_1fr] content-start gap-x-3">
                <span
                    class="grid h-[55px] w-[55px] place-items-center rounded-xl border-2 border-[#d99132] bg-[#f8f4e7] text-sm font-black text-[#31734c]"
                    >PN</span
                >
                <div class="pt-2">
                    <b class="block text-xl">Purna Nindya</b
                    ><small class="mt-1 block text-sm font-bold text-white/75"
                        >PAGUYUBAN PURNAKARYA PT NINDYA KARYA</small
                    >
                </div>
            </div>
            <div class="w-80 max-md:w-full">
                <h3 class="font-heading mb-4 border-b border-white/20 pb-3 text-base font-bold">
                    KONTAK &amp; SEKRETARIAT
                </h3>
                <p class="mb-3 text-base leading-relaxed text-white/85">
                    &#8982; Graha Nindya, Jakarta Timur
                </p>
                <p class="mb-3 text-base text-white/85">&#9742; (021) 8093276</p>
                <p class="mb-3 text-base text-white/85">&#9993; info@purnanindya.or.id</p>
            </div>
        </PageContainer>
        <PageContainer
            class="flex items-center justify-between gap-5 border-t border-white/20 pt-5 text-sm text-white/75 max-md:flex-col max-md:items-start max-md:leading-relaxed"
        >
            <span>&copy; 2025 Paguyuban Purna Nindya.</span>
        </PageContainer>
    </footer>
</template>
