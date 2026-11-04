<script setup>
import { computed, onMounted, onUnmounted, ref } from "vue";
import { Search } from "@lucide/vue";

const props = defineProps({
    isAboutPage: {
        type: Boolean,
        default: false,
    },
});

const menuOpen = ref(false);
const isScrolled = ref(false);
const menuLinks = computed(() => {
    const home = props.isAboutPage ? "/" : "";

    return [
        { label: "Beranda", href: props.isAboutPage ? "/" : "#beranda" },
        { label: "Tentang Kami", href: "/tentang-kami" },
        { label: "Informasi", href: `${home}#program` },
        { label: "Berita", href: `${home}#berita` },
        { label: "Galeri", href: `${home}#program` },
        { label: "Kontak", href: `${home}#kontak` },
    ];
});

function updateScrollState() {
    isScrolled.value = window.scrollY > 24;
}

onMounted(() => {
    updateScrollState();
    window.addEventListener("scroll", updateScrollState, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener("scroll", updateScrollState);
});
</script>

<template>
    <Teleport to="body">
        <header
            class="fixed left-1/2 z-[1000] flex h-16 w-[min(1180px,84vw)] max-w-[1180px] -translate-x-1/2 items-center justify-between rounded-full border border-white/20 bg-white/5 px-0 shadow-lg shadow-black/20 backdrop-blur-lg transition-all duration-300 md:max-lg:w-[calc(100%-32px)] md:max-lg:px-5 max-md:top-3 max-md:h-[58px] max-md:w-[calc(100%-38px)] max-md:px-0"
            :class="isScrolled ? 'top-2 shadow-xl' : 'top-5'"
        >
            <a
                class="ml-4 grid h-10 w-10 place-items-center rounded-full border-2 border-[#d99132] bg-[#f8f4e7] text-sm font-black text-[#31734c] max-md:ml-2"
                href="#beranda"
                aria-label="Purna Nindya"
            >
                PN
            </a>

            <nav
                class="flex items-center gap-7 max-md:absolute max-md:top-16 max-md:right-0 max-md:left-0 max-md:hidden max-md:flex-col max-md:items-stretch max-md:gap-0 max-md:rounded-2xl max-md:border max-md:border-white/20 max-md:bg-[#14231b]/95 max-md:p-2"
                :class="menuOpen ? 'max-md:!flex' : ''"
                aria-label="Navigasi utama"
            >
                <a
                    v-for="item in menuLinks"
                    :key="item.href"
                    class="py-2 text-base font-semibold text-white drop-shadow-[0_1px_2px_#000000b3] transition hover:text-orange-300 max-md:border-b max-md:border-white/10 max-md:px-2"
                    :href="item.href"
                    :class="item.label === 'Tentang Kami' && isAboutPage ? 'underline decoration-[#f9a32b] decoration-2 underline-offset-8' : ''"
                    @click="menuOpen = false"
                >
                    {{ item.label }}
                </a>
            </nav>

            <div class="mr-4 ml-3 flex items-center gap-2 max-md:mr-2 max-md:ml-2 max-md:gap-1.5">
                <button
                    class="grid h-10 w-10 place-items-center rounded-full border border-white/30 bg-white/10 text-2xl text-white drop-shadow-[0_1px_2px_#000000b3] max-md:h-9 max-md:w-9 max-md:text-xl"
                    aria-label="Cari"
                >
                    <Search class="h-[18px] w-[18px]" :stroke-width="2" />
                </button>
                <a
                    class="bg-brand-orange hover:bg-brand-orange-dark rounded-full px-4 py-3 text-base font-bold text-white drop-shadow-[0_1px_2px_#000000b3] transition hover:-translate-y-0.5 max-md:px-2.5 max-md:py-2 max-md:text-sm max-md:whitespace-nowrap"
                    href="/login"
                >
                    Portal Anggota &#8599;
                </a>
                <button
                    class="hidden h-10 w-10 place-items-center rounded-full border border-white/30 bg-white/10 text-2xl text-white drop-shadow-[0_1px_2px_#000000b3] max-md:grid max-md:h-9 max-md:w-9 max-md:text-xl"
                    aria-label="Buka navigasi"
                    :aria-expanded="menuOpen"
                    @click="menuOpen = !menuOpen"
                >
                    &#9776;
                </button>
            </div>
        </header>
    </Teleport>
</template>
