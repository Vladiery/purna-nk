<script setup>
import { onMounted, onUnmounted, ref } from "vue";
import { usePage } from "@inertiajs/vue3";
import { Search } from "@lucide/vue";

const menuOpen = ref(false);
const isScrolled = ref(false);
const page = usePage();
const menuLinks = [
    { label: "Beranda", href: "/#beranda" },
    { label: "Tentang Kami", href: "/tentang-kami" },
    { label: "Informasi", href: "/informasi" },
    { label: "Berita", href: "/berita" },
    { label: "Galeri", href: "/galeri" },
    { label: "Kontak", href: "/kontak" },
];

function updateScrollState() {
    isScrolled.value = window.scrollY > 24;
}

function isLinkActive(item) {
    const currentPath = page.url.split(/[?#]/)[0];

    if (item.href === "/#beranda") {
        return currentPath === "/";
    }

    if (item.href.startsWith("/#")) {
        return page.url.includes(item.href);
    }

    return currentPath === item.href || currentPath.startsWith(`${item.href}/`);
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
            class="fixed left-1/2 z-[1000] flex h-16 w-[min(920px,calc(100%-40px))] max-w-[920px] -translate-x-1/2 items-center justify-between rounded-full border border-white/[0.18] bg-[rgba(11,48,32,0.78)] px-0 text-white shadow-[0_8px_24px_rgba(0,0,0,0.18)] backdrop-blur-[14px] backdrop-saturate-[140%] transition-all duration-300 max-md:top-3 max-md:h-[58px] max-md:w-[calc(100%-38px)] max-md:px-0 md:max-lg:w-[calc(100%-32px)] md:max-lg:px-5"
            :class="isScrolled ? 'top-2 shadow-xl' : 'top-4'"
        >
            <a
                class="ml-6 grid h-10 w-10 place-items-center rounded-full border-2 border-brand-gold-border bg-brand-cream text-sm font-black text-brand-logo-green max-md:ml-2"
                href="/#beranda"
                aria-label="Purna Nindya"
            >
                PN
            </a>

            <nav
                class="flex items-center gap-7 max-md:absolute max-md:left-0 max-md:right-0 max-md:top-16 max-md:hidden max-md:flex-col max-md:items-stretch max-md:gap-0 max-md:rounded-2xl max-md:border max-md:border-white/20 max-md:bg-brand-nav-green/95 max-md:p-2"
                :class="menuOpen ? 'max-md:!flex' : ''"
                aria-label="Navigasi utama"
            >
                <a
                    v-for="item in menuLinks"
                    :key="item.href"
                    class="py-2 text-base font-semibold text-white transition hover:text-orange-200 max-md:border-b max-md:border-white/10 max-md:px-2 max-md:text-white max-md:hover:text-orange-300"
                    :class="isLinkActive(item) ? 'rounded-full bg-white/15 px-3' : ''"
                    :href="item.href"
                    @click="menuOpen = false"
                >
                    {{ item.label }}
                </a>
            </nav>

            <div class="ml-3 mr-6 flex items-center gap-2 max-md:ml-2 max-md:mr-2 max-md:gap-1.5">
                <button
                    class="grid h-10 w-10 place-items-center rounded-full border border-white/25 bg-white/10 text-2xl text-white transition hover:bg-white/20 max-md:h-9 max-md:w-9 max-md:text-xl"
                    aria-label="Cari"
                >
                    <Search
                        class="h-[18px] w-[18px]"
                        :stroke-width="2"
                    />
                </button>
                <button
                    class="hidden h-10 w-10 place-items-center rounded-full border border-white/25 bg-white/10 text-2xl text-white transition hover:bg-white/20 max-md:grid max-md:h-9 max-md:w-9 max-md:text-xl"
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
