<script setup>
import { nextTick, onMounted, onUnmounted, ref, watch } from "vue";
import { usePage } from "@inertiajs/vue3";
import { ChevronDown, Search } from "@lucide/vue";

const menuOpen = ref(false);
const searchOpen = ref(false);
const searchInput = ref(null);
const searchForm = ref(null);
const isScrolled = ref(false);
const isHeroTransparent = ref(false);
const openMenu = ref(null);
const page = usePage();
const menuLinks = [
    {
        label: "Beranda",
        href: "/#beranda",
        children: [
            { label: "Tentang paguyuban", href: "/#tentang" },
            { label: "Program dan manfaat", href: "/#program" },
            { label: "Berita terkini", href: "/#berita" },
        ],
    },
    {
        label: "Tentang Kami",
        href: "/tentang-kami",
        children: [
            { label: "Filosofi organisasi", href: "/tentang-kami#filosofi" },
            { label: "Struktur organisasi", href: "/tentang-kami#organisasi" },
            { label: "Keanggotaan", href: "/tentang-kami#keanggotaan" },
            { label: "Daftar anggota", href: "/anggota" },
            { label: "Program kerja", href: "/tentang-kami#program-kerja" },
            { label: "Pendanaan", href: "/tentang-kami#pendanaan" },
        ],
    },
    { label: "Informasi", href: "/informasi" },
    { label: "Berita", href: "/berita" },
    { label: "Galeri", href: "/galeri" },
    { label: "Kontak", href: "/kontak" },
];

function updateScrollState() {
    isScrolled.value = window.scrollY > 24;

    const heroSection = document.querySelector("[data-site-hero]");

    isHeroTransparent.value = heroSection !== null
        && heroSection.getBoundingClientRect().bottom > 80;
}

async function toggleSearch() {
    searchOpen.value = !searchOpen.value;

    if (searchOpen.value) {
        await nextTick();
        searchInput.value?.focus();
    }
}

function closeSearch() {
    searchOpen.value = false;
}

function handleSearchButton() {
    if (searchOpen.value) {
        searchForm.value?.requestSubmit();

        return;
    }

    toggleSearch();
}

function isLinkActive(item) {
    const currentPath = page.url.split(/[?#]/)[0];

    if (item.href === "/#beranda") {
        return currentPath === "/";
    }

    if (item.href.startsWith("/#")) {
        return page.url.includes(item.href);
    }

    return currentPath === item.href
        || currentPath.startsWith(`${item.href}/`)
        || (item.href === "/tentang-kami" && currentPath === "/anggota");
}

function toggleMenu(href) {
    openMenu.value = openMenu.value === href ? null : href;
}

function closeMenuOnOutsideClick(event) {
    if (!event.target.closest("[data-site-header]")) {
        openMenu.value = null;
    }
}

function closeMenuOnEscape(event) {
    if (event.key === "Escape") {
        openMenu.value = null;
    }
}

watch(() => page.url, async () => {
    await nextTick();
    updateScrollState();
});

onMounted(() => {
    updateScrollState();
    window.addEventListener("scroll", updateScrollState, { passive: true });
    document.addEventListener("pointerdown", closeMenuOnOutsideClick);
    document.addEventListener("keydown", closeMenuOnEscape);
});

onUnmounted(() => {
    window.removeEventListener("scroll", updateScrollState);
    document.removeEventListener("pointerdown", closeMenuOnOutsideClick);
    document.removeEventListener("keydown", closeMenuOnEscape);
});
</script>

<template>
    <Teleport to="body">
        <header
            data-site-header
            class="fixed isolate left-1/2 z-[1000] flex h-16 w-[min(1120px,calc(100%-40px))] max-w-[1120px] -translate-x-1/2 items-center justify-between rounded-full border bg-transparent px-0 transition-[top,border-color,box-shadow,color] duration-500 ease-in-out before:absolute before:inset-0 before:z-[-1] before:rounded-full before:bg-[linear-gradient(110deg,rgba(255,255,255,0.98)_0%,rgba(248,252,249,0.97)_55%,rgba(220,242,226,0.96)_100%)] before:backdrop-blur-[14px] before:backdrop-saturate-[140%] before:transition-opacity before:duration-500 before:ease-in-out max-md:top-3 max-md:h-[58px] max-md:w-[calc(100%-38px)] max-md:px-0 md:max-lg:w-[calc(100%-32px)] md:max-lg:px-5"
            :class="[
                isHeroTransparent
                    ? 'border-transparent text-white shadow-none before:opacity-0'
                    : 'border-[#143d2b]/10 text-[#143d2b] shadow-[0_8px_24px_rgba(0,0,0,0.12)] before:opacity-100',
                isScrolled ? 'top-2' : 'top-4',
                searchOpen ? 'shadow-xl' : '',
            ]"
        >
            <a
                class="ml-5 grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-full border border-white/50 bg-white p-1 max-md:ml-2"
                href="/#beranda"
                aria-label="Purna Nindya"
            >
                <img class="h-full w-full object-contain" src="/images/Purna%20Nindya%20Connection%20Logo.webp" alt="Logo Purna Nindya" />
            </a>

            <nav
                class="flex items-center gap-3 max-md:absolute max-md:left-0 max-md:right-0 max-md:top-16 max-md:hidden max-md:flex-col max-md:items-stretch max-md:gap-0 max-md:rounded-2xl max-md:border max-md:border-[#143d2b]/10 max-md:bg-[#faf9f5]/[0.98] max-md:p-2 max-md:shadow-lg"
                :class="menuOpen ? 'max-md:!flex' : ''"
                aria-label="Navigasi utama"
            >
                <div
                    v-for="item in menuLinks"
                    :key="item.href"
                    class="relative flex items-center gap-0.5 max-md:flex-wrap max-md:border-b max-md:border-[#143d2b]/10 max-md:px-2"
                >
                    <a
                        class="shrink-0 whitespace-nowrap rounded-full py-2 text-base font-semibold transition hover:text-[#e87516] max-md:text-[#143d2b] max-md:hover:text-[#e87516]"
                        :class="[
                            isLinkActive(item)
                                ? (isHeroTransparent ? 'bg-white/15 px-3 text-white' : 'bg-[#e87516]/10 px-3 text-[#d9650b]')
                                : 'px-2.5',
                            isHeroTransparent ? 'text-white hover:text-white/80' : 'text-[#143d2b]',
                        ]"
                        :href="item.href"
                        @click="menuOpen = false; openMenu = null"
                    >
                        {{ item.label }}
                    </a>
                    <button
                        v-if="item.children?.length"
                        class="grid h-7 w-7 shrink-0 place-items-center rounded-full transition hover:bg-[#e87516]/10 hover:text-[#d9650b] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e87516] max-md:text-[#143d2b]"
                        :class="isHeroTransparent ? 'text-white' : 'text-[#143d2b]'"
                        type="button"
                        :aria-label="`${openMenu === item.href ? 'Tutup' : 'Lihat'} isi menu ${item.label}`"
                        :aria-expanded="openMenu === item.href"
                        :aria-controls="`submenu-${item.href.replace(/[^a-z0-9]/gi, '-')}`"
                        @click.stop="toggleMenu(item.href)"
                    >
                        <ChevronDown class="h-4 w-4 transition-transform duration-200" :class="openMenu === item.href ? 'rotate-180' : ''" aria-hidden="true" />
                    </button>

                    <div
                        v-if="item.children?.length && openMenu === item.href"
                        :id="`submenu-${item.href.replace(/[^a-z0-9]/gi, '-')}`"
                        class="absolute top-full left-1/2 z-20 mt-3 w-64 -translate-x-1/2 rounded-2xl border border-[#143d2b]/10 bg-[#faf9f5] p-2 text-left shadow-xl max-md:static max-md:mt-1 max-md:mb-2 max-md:w-full max-md:translate-x-0 max-md:border-0 max-md:bg-white/70 max-md:shadow-none"
                    >
                        <a
                            v-for="child in item.children"
                            :key="child.href"
                            class="block rounded-xl px-3 py-2.5 text-sm font-medium text-[#143d2b] transition hover:bg-[#e87516]/10 hover:text-[#d9650b] focus-visible:bg-[#e87516]/10 focus-visible:text-[#d9650b] focus-visible:outline-none"
                            :href="child.href"
                            @click="openMenu = null; menuOpen = false"
                        >
                            {{ child.label }}
                        </a>
                    </div>
                </div>
            </nav>

            <div class="ml-3 mr-6 flex shrink-0 items-center gap-2 max-md:ml-2 max-md:mr-2 max-md:gap-1.5">
                <form
                    ref="searchForm"
                    method="get"
                    :action="route('cari.index')"
                    class="flex h-10 items-center overflow-hidden rounded-full border border-[#143d2b]/15 bg-white transition-[width,opacity] duration-300 ease-out max-md:h-9"
                    :class="searchOpen ? 'w-[260px] opacity-100 max-md:w-[min(180px,calc(100vw-160px))]' : 'w-0 border-transparent opacity-0'"
                    :aria-hidden="!searchOpen"
                >
                    <input
                        ref="searchInput"
                        class="w-full border-0 bg-transparent px-4 text-sm text-[#143d2b] outline-none placeholder:text-[#143d2b]/55 focus:ring-0"
                        type="search"
                        name="q"
                        required
                        maxlength="120"
                        placeholder="Cari di situs..."
                        aria-label="Cari di situs"
                        :tabindex="searchOpen ? 0 : -1"
                        @keydown.esc="closeSearch"
                    />
                </form>
                <button
                    class="grid h-10 w-10 place-items-center rounded-full border text-2xl transition hover:border-[#e87516]/40 hover:bg-[#e87516]/10 hover:text-[#d9650b] max-md:h-9 max-md:w-9 max-md:text-xl"
                    :class="isHeroTransparent ? 'border-white/30 bg-white/15 text-white hover:bg-white/25' : 'border-[#143d2b]/15 bg-white/60 text-[#143d2b]'"
                    :aria-label="searchOpen ? 'Tutup pencarian' : 'Buka pencarian'"
                    :aria-expanded="searchOpen"
                    @click="handleSearchButton"
                >
                    <Search
                        class="h-[18px] w-[18px]"
                        :stroke-width="2"
                    />
                </button>
                <button
                    class="hidden h-10 w-10 place-items-center rounded-full border text-2xl transition hover:bg-[#e87516]/10 hover:text-[#d9650b] max-md:grid max-md:h-9 max-md:w-9 max-md:text-xl"
                    :class="isHeroTransparent ? 'border-white/30 bg-white/15 text-white' : 'border-[#143d2b]/15 bg-white/60 text-[#143d2b]'"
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
