<script setup>
import { Link, router, usePage } from "@inertiajs/vue3";
import {
    ArrowRight,
    ChevronRight,
    FileText,
    House,
    Images,
    KeyRound,
    LogOut,
    Menu,
    Newspaper,
    Settings,
    UserRound,
    UsersRound,
    X,
} from "@lucide/vue";
import { computed, ref } from "vue";
import AdminFeedback from "@/Components/Admin/AdminFeedback.vue";

defineProps({
    activeMenu: { type: String, default: "berita" },
});

const page = usePage();
const sidebarDiperluas = ref(false);
const menuMobileTerbuka = ref(false);

const penggunaAktif = computed(() => page.props.auth?.user ?? {});
const hakAksesPengguna = computed(() => page.props.auth?.user?.permissions || []);
const peranPengguna = computed(() => penggunaAktif.value?.role || "");
const ruteDasbor = computed(() => peranPengguna.value === "koordinator_wilayah" ? "admin.anggota.index" : "admin.dashboard");

function penggunaMemilikiIzin(namaIzin) {
    if (peranPengguna.value === "admin") return true;
    return hakAksesPengguna.value.includes(namaIzin);
}

const menuKontenAdmin = [
    { label: "Berita", icon: Newspaper, route: "admin.berita.index", key: "berita", permission: "kelola berita" },
    { label: "Galeri", icon: Images, route: "admin.galeri.index", key: "galeri", permission: "kelola galeri" },
    { label: "Dokumen", icon: FileText, route: "admin.dokumen.index", key: "dokumen", permission: "kelola dokumen" },
];

const menuOrganisasiAdmin = [
    { label: "Anggota", icon: UsersRound, route: "admin.anggota.index", key: "anggota", permission: "kelola anggota" },
    { label: "Pengurus", icon: UserRound, route: "admin.pengurus.index", key: "pengurus", permission: "kelola pengurus" },
];

const menuKontenTersedia = computed(() =>
    menuKontenAdmin.filter((item) => penggunaMemilikiIzin(item.permission))
);

const menuOrganisasiTersedia = computed(() =>
    menuOrganisasiAdmin.filter((item) => {
        if (item.key === "anggota") {
            return penggunaMemilikiIzin("kelola anggota") || penggunaMemilikiIzin("kelola anggota wilayah");
        }
        return penggunaMemilikiIzin(item.permission);
    })
);

const labelPeran = computed(() => page.props.auth?.user?.labelPeran || (peranPengguna.value === "admin" ? "Admin" : "Pengelola"));

function logout() {
    router.post(route("logout"));
}
</script>

<template>
    <div class="admin-interface latar-panel-admin min-h-screen text-[#143d2b] sm:flex sm:gap-4 sm:px-3.5 sm:py-3.5">
        <button
            v-if="menuMobileTerbuka"
            class="fixed inset-0 z-30 bg-[#143d2b]/35 backdrop-blur-[1px] sm:hidden"
            type="button"
            aria-label="Tutup menu admin"
            @click="menuMobileTerbuka = false"
        />

        <aside
            class="fixed inset-y-0 left-0 z-40 flex h-screen w-[270px] shrink-0 flex-col items-stretch rounded-r-3xl border border-[#e1e8e3] bg-white px-4 py-4 shadow-xl transition-all duration-200 sm:sticky sm:top-3.5 sm:h-[calc(100vh-28px)] sm:max-h-[calc(100vh-28px)] sm:translate-x-0 sm:items-center sm:rounded-[28px] sm:px-0 sm:py-3 sm:shadow-[0_2px_10px_rgba(20,61,43,.06)]"
            :class="[
                menuMobileTerbuka ? 'translate-x-0' : '-translate-x-full sm:translate-x-0',
                sidebarDiperluas ? 'sm:w-[240px] sm:items-stretch sm:px-3 sm:overflow-x-hidden sm:overflow-y-auto' : 'sm:w-[72px]',
            ]"
        >
            <div
                class="flex items-center justify-between border-b border-[#e1e8e3] pb-4 sm:w-full sm:border-b sm:pb-3"
                :class="sidebarDiperluas ? 'sm:justify-between' : 'sm:justify-center'"
            >
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full border-[3px] border-[#e99428] bg-[#fbf6ea] p-0.5" :class="sidebarDiperluas && 'sm:h-11 sm:w-11'">
                        <img class="h-full w-full object-contain" src="/images/Purna%20Nindya%20Connection%20Logo.webp" alt="Logo Purna Nindya" />
                    </span>
                    <span class="min-w-0 flex-1" :class="!sidebarDiperluas && 'sm:hidden'">
                        <b class="block truncate font-heading text-[15px] leading-tight text-[#143d2b]">Purna Nindya</b>
                        <small class="mt-0.5 block text-[10px] font-semibold tracking-[.12em] text-[#7b8d82]">RUANG PENGELOLA</small>
                    </span>
                </div>
                <button class="rounded-lg p-2 text-[#6b7d72] transition hover:bg-[#f2f6f3] hover:text-[#143d2b] sm:hidden" type="button" aria-label="Tutup menu" @click="menuMobileTerbuka = false">
                    <X class="h-5 w-5" />
                </button>
            </div>

            <nav class="mt-3 flex flex-1 flex-col justify-between overflow-y-auto sm:overflow-visible" :class="sidebarDiperluas ? 'sm:items-stretch sm:gap-3' : 'sm:items-center'">
                <div class="space-y-3 sm:space-y-2">
                    <div v-if="peranPengguna !== 'koordinator_wilayah'">
                        <Link
                            :href="route(ruteDasbor)"
                            class="group relative flex h-11 w-full items-center gap-3 rounded-xl px-3.5 text-sm font-semibold transition"
                            :class="[
                                activeMenu === 'dashboard'
                                    ? 'bg-[#103d2b] text-white shadow-[0_4px_12px_rgba(16,61,43,.2)]'
                                    : 'text-[#4e6456] hover:bg-[#f2f6f3] hover:text-[#143d2b]',
                                !sidebarDiperluas && 'sm:h-10 sm:w-10 sm:justify-center sm:rounded-full sm:px-0',
                                !sidebarDiperluas && activeMenu !== 'dashboard' && 'sm:border sm:border-[#e6ece8] sm:bg-[#f2f6f3] sm:text-[#7b8d82]',
                                sidebarDiperluas && 'sm:h-10 sm:w-full sm:justify-start sm:gap-3 sm:rounded-[14px] sm:px-3',
                            ]"
                            :title="peranPengguna === 'koordinator_wilayah' ? 'Anggota' : 'Beranda'"
                            @click="menuMobileTerbuka = false"
                        >
                            <component :is="peranPengguna === 'koordinator_wilayah' ? UsersRound : House" class="h-5 w-5 shrink-0 sm:h-[18px] sm:w-[18px]" />
                            <span class="min-w-0 truncate text-[14px]" :class="!sidebarDiperluas && 'sm:hidden'">{{ peranPengguna === 'koordinator_wilayah' ? 'Anggota' : 'Beranda' }}</span>
                            <span v-if="!sidebarDiperluas" class="pointer-events-none absolute left-14 z-20 hidden whitespace-nowrap rounded-lg bg-[#143d2b] px-3 py-1.5 text-xs text-white shadow-md sm:group-hover:block sm:group-focus-visible:block">{{ peranPengguna === 'koordinator_wilayah' ? 'Anggota' : 'Beranda' }}</span>
                        </Link>
                    </div>

                    <div v-if="menuKontenTersedia.length" class="border-t border-[#e1e8e3] pt-3 sm:border-0 sm:pt-0">
                        <p class="px-2 pb-1.5 text-[10px] font-bold tracking-[.14em] text-[#9aa89f]" :class="!sidebarDiperluas && 'sm:hidden'">KONTEN</p>
                        <div class="space-y-1">
                            <Link
                                v-for="item in menuKontenTersedia"
                                :key="item.key"
                                :href="route(item.route)"
                                class="group relative flex h-11 w-full items-center gap-3 rounded-xl px-3.5 text-sm font-medium transition"
                                :class="[
                                    activeMenu === item.key
                                        ? 'bg-[#103d2b] text-white shadow-[0_4px_12px_rgba(16,61,43,.2)] font-semibold'
                                        : 'text-[#4e6456] hover:bg-[#f2f6f3] hover:text-[#143d2b]',
                                    !sidebarDiperluas && 'sm:h-10 sm:w-10 sm:justify-center sm:rounded-full sm:px-0',
                                    !sidebarDiperluas && activeMenu !== item.key && 'sm:border sm:border-[#e6ece8] sm:bg-[#f2f6f3] sm:text-[#7b8d82] sm:hover:border-[#c7d9cc]',
                                    sidebarDiperluas && 'sm:h-9 sm:w-full sm:justify-start sm:gap-2.5 sm:rounded-lg sm:px-2.5 sm:text-xs',
                                    sidebarDiperluas && activeMenu === item.key && 'sm:bg-[#103d2b] sm:text-white',
                                    sidebarDiperluas && activeMenu !== item.key && 'sm:bg-transparent sm:text-[#5d7165]',
                                ]"
                                :title="item.label"
                                @click="menuMobileTerbuka = false"
                            >
                                <component :is="item.icon" class="h-5 w-5 shrink-0 sm:h-[18px] sm:w-[18px]" :class="sidebarDiperluas && 'sm:h-4 sm:w-4'" />
                                <span class="min-w-0 flex-1 truncate text-[14px]" :class="[sidebarDiperluas && 'sm:text-xs', !sidebarDiperluas && 'sm:hidden']">{{ item.label }}</span>
                                <span v-if="!sidebarDiperluas" class="pointer-events-none absolute left-14 z-20 hidden whitespace-nowrap rounded-lg bg-[#143d2b] px-3 py-1.5 text-xs text-white shadow-md sm:group-hover:block sm:group-focus-visible:block">{{ item.label }}</span>
                            </Link>
                        </div>
                    </div>

                    <div v-if="menuOrganisasiTersedia.length" class="border-t border-[#e1e8e3] pt-3 sm:border-t sm:pt-3">
                        <p class="px-2 pb-1.5 text-[10px] font-bold tracking-[.14em] text-[#9aa89f]" :class="!sidebarDiperluas && 'sm:hidden'">ORGANISASI</p>
                        <div class="space-y-1">
                            <component
                                :is="item.route ? Link : 'button'"
                                v-for="item in menuOrganisasiTersedia"
                                :key="item.key"
                                :href="item.route ? route(item.route) : undefined"
                                :disabled="!item.route"
                                :type="item.route ? undefined : 'button'"
                                class="group relative flex h-11 w-full items-center gap-3 rounded-xl px-3.5 text-sm font-medium transition"
                                :class="[
                                    item.route ? 'cursor-pointer' : 'cursor-not-allowed opacity-70',
                                    activeMenu === item.key
                                        ? 'bg-[#103d2b] text-white shadow-[0_4px_12px_rgba(16,61,43,.2)] font-semibold'
                                        : 'text-[#4e6456] hover:bg-[#f2f6f3] hover:text-[#143d2b]',
                                    !sidebarDiperluas && 'sm:h-10 sm:w-10 sm:justify-center sm:rounded-full sm:px-0',
                                    !sidebarDiperluas && activeMenu !== item.key && 'sm:border sm:border-[#e6ece8] sm:bg-[#f2f6f3] sm:text-[#7b8d82] sm:hover:border-[#c7d9cc]',
                                    sidebarDiperluas && 'sm:h-9 sm:w-full sm:justify-start sm:gap-2.5 sm:rounded-lg sm:px-2.5 sm:text-xs',
                                    sidebarDiperluas && activeMenu === item.key && 'sm:bg-[#103d2b] sm:text-white',
                                    sidebarDiperluas && activeMenu !== item.key && 'sm:bg-transparent sm:text-[#5d7165]',
                                ]"
                                :title="item.route ? item.label : `${item.label} — modul belum tersedia`"
                                @click="menuMobileTerbuka = false"
                            >
                                <component :is="item.icon" class="h-5 w-5 shrink-0 sm:h-[18px] sm:w-[18px]" :class="sidebarDiperluas && 'sm:h-4 sm:w-4'" />
                                <span class="min-w-0 flex-1 truncate text-[14px]" :class="[sidebarDiperluas && 'sm:text-xs', !sidebarDiperluas && 'sm:hidden']">{{ item.label }}</span>
                                <span v-if="!sidebarDiperluas" class="pointer-events-none absolute left-14 z-20 hidden whitespace-nowrap rounded-lg bg-[#143d2b] px-3 py-1.5 text-xs text-white shadow-md sm:group-hover:block sm:group-focus-visible:block">{{ item.label }}</span>
                                <span v-if="!item.route" class="rounded-full bg-[#fff0d8] px-1.5 py-0.5 text-[9px] font-bold text-[#b26b10]" :class="!sidebarDiperluas && 'sm:hidden'">Segera</span>
                            </component>
                        </div>
                    </div>
                </div>

                <div class="mt-6 space-y-1.5 border-t border-[#e1e8e3] pt-3 sm:mt-auto sm:pt-3">
                    <Link
                        :href="route('admin.pengaturan.akun.edit')"
                        class="group relative flex h-10 w-full items-center gap-3 rounded-xl px-3.5 text-sm font-medium transition"
                        :class="[
                            activeMenu === 'akun'
                                ? 'bg-[#103d2b] text-white shadow-[0_4px_12px_rgba(16,61,43,.2)] font-semibold'
                                : 'text-[#4e6456] hover:bg-[#f2f6f3] hover:text-[#143d2b]',
                            !sidebarDiperluas && 'sm:h-9 sm:w-9 sm:justify-center sm:rounded-full sm:px-0',
                            !sidebarDiperluas && activeMenu !== 'akun' && 'sm:border sm:border-[#e6ece8] sm:bg-[#f2f6f3] sm:text-[#7b8d82]',
                            sidebarDiperluas && 'sm:h-8 sm:w-full sm:justify-start sm:gap-2 sm:rounded-lg sm:px-2 sm:text-xs',
                            sidebarDiperluas && activeMenu === 'akun' && 'sm:bg-[#103d2b] sm:text-white',
                            sidebarDiperluas && activeMenu !== 'akun' && 'sm:border-transparent sm:bg-transparent sm:text-[#5d7165]',
                        ]"
                        title="Akun saya"
                        aria-label="Akun saya"
                        @click="menuMobileTerbuka = false"
                    >
                        <KeyRound class="h-5 w-5 shrink-0 sm:h-[18px] sm:w-[18px]" :class="sidebarDiperluas && 'sm:h-4 sm:w-4'" />
                        <span class="min-w-0 truncate text-[14px]" :class="[sidebarDiperluas && 'sm:text-xs', !sidebarDiperluas && 'sm:hidden']">Akun saya</span>
                        <span v-if="!sidebarDiperluas" class="pointer-events-none absolute left-14 z-20 hidden whitespace-nowrap rounded-lg bg-[#143d2b] px-3 py-1.5 text-xs text-white shadow-md sm:group-hover:block sm:group-focus-visible:block">Akun saya</span>
                    </Link>

                    <Link
                        v-if="penggunaMemilikiIzin('kelola pengaturan')"
                        :href="route('admin.pengaturan.index')"
                        class="group relative flex h-10 w-full items-center gap-3 rounded-xl px-3.5 text-sm font-medium transition"
                        :class="[
                            activeMenu === 'pengaturan'
                                ? 'bg-[#103d2b] text-white shadow-[0_4px_12px_rgba(16,61,43,.2)] font-semibold'
                                : 'text-[#4e6456] hover:bg-[#f2f6f3] hover:text-[#143d2b]',
                            !sidebarDiperluas && 'sm:h-9 sm:w-9 sm:justify-center sm:rounded-full sm:px-0',
                            !sidebarDiperluas && activeMenu !== 'pengaturan' && 'sm:border sm:border-[#e6ece8] sm:bg-[#f2f6f3] sm:text-[#7b8d82]',
                            sidebarDiperluas && 'sm:h-8 sm:w-full sm:justify-start sm:gap-2 sm:rounded-lg sm:px-2 sm:text-xs',
                            sidebarDiperluas && activeMenu === 'pengaturan' && 'sm:bg-[#103d2b] sm:text-white',
                            sidebarDiperluas && activeMenu !== 'pengaturan' && 'sm:border-transparent sm:bg-transparent sm:text-[#5d7165]',
                        ]"
                        title="Pengaturan"
                        aria-label="Pengaturan"
                        @click="menuMobileTerbuka = false"
                    >
                        <Settings class="h-5 w-5 shrink-0 sm:h-[18px] sm:w-[18px]" :class="sidebarDiperluas && 'sm:h-4 sm:w-4'" />
                        <span class="min-w-0 truncate text-[14px]" :class="[sidebarDiperluas && 'sm:text-xs', !sidebarDiperluas && 'sm:hidden']">Pengaturan</span>
                        <span v-if="!sidebarDiperluas" class="pointer-events-none absolute left-14 z-20 hidden whitespace-nowrap rounded-lg bg-[#143d2b] px-3 py-1.5 text-xs text-white shadow-md sm:group-hover:block sm:group-focus-visible:block">Pengaturan</span>
                    </Link>

                    <button
                        class="group relative hidden sm:flex h-10 w-full items-center gap-2.5 rounded-xl px-2.5 text-xs font-medium text-[#7b8d82] transition hover:bg-[#e8f0ea] hover:text-[#143d2b]"
                        :class="[
                            !sidebarDiperluas && 'sm:h-9 sm:w-9 sm:justify-center sm:rounded-full sm:border sm:border-[#e6ece8] sm:bg-[#f2f6f3] sm:px-0',
                            sidebarDiperluas && 'sm:h-8 sm:w-full sm:justify-start sm:gap-2 sm:rounded-lg sm:border-transparent sm:bg-transparent sm:px-2 sm:hover:bg-[#f2f6f3]',
                        ]"
                        type="button"
                        :title="sidebarDiperluas ? 'Ringkas sidebar' : 'Lebarkan menu'"
                        :aria-label="sidebarDiperluas ? 'Ringkas sidebar' : 'Lebarkan menu'"
                        :aria-expanded="sidebarDiperluas"
                        @click="sidebarDiperluas = !sidebarDiperluas"
                    >
                        <component :is="sidebarDiperluas ? ChevronRight : ArrowRight" class="h-5 w-5 shrink-0 sm:h-[18px] sm:w-[18px]" :class="sidebarDiperluas && 'sm:h-4 sm:w-4'" />
                        <span class="min-w-0 truncate text-[14px]" :class="[sidebarDiperluas && 'sm:text-xs', !sidebarDiperluas && 'sm:hidden']">{{ sidebarDiperluas ? 'Ringkas menu' : 'Lebarkan menu' }}</span>
                        <span v-if="!sidebarDiperluas" class="pointer-events-none absolute left-14 z-20 hidden whitespace-nowrap rounded-lg bg-[#143d2b] px-3 py-1.5 text-xs text-white shadow-md sm:group-hover:block sm:group-focus-visible:block">Lebarkan menu</span>
                    </button>

                    <div class="mt-2 flex items-center gap-2.5 rounded-xl border border-[#e6ece8] bg-[#f6f9f6] p-2.5" :class="!sidebarDiperluas && 'sm:hidden'">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#f1deb6] text-xs font-bold text-[#103d2b]">{{ penggunaAktif.name?.slice(0, 1)?.toUpperCase() || "A" }}</span>
                        <span class="min-w-0 flex-1">
                            <b class="block truncate text-xs font-bold text-[#143d2b]">{{ penggunaAktif.name }}</b>
                            <small class="block text-[10px] text-[#7b8d82]">{{ labelPeran }}</small>
                        </span>
                        <button class="inline-flex items-center gap-1 rounded-lg border border-[#e1e8e3] bg-white px-2 py-1 text-xs font-semibold text-[#a3342c] shadow-xs transition hover:bg-[#fff0ee]" type="button" aria-label="Keluar dari panel" @click="logout">
                            <LogOut class="h-3.5 w-3.5" />
                            <span class="text-[11px]">Keluar</span>
                        </button>
                    </div>
                </div>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 px-4 py-5 sm:px-4 sm:py-3 lg:px-6">
            <div class="mb-5 flex items-center justify-between gap-4">
                <button class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#dfe8e2] bg-white text-[#687c70] sm:hidden" type="button" aria-label="Buka menu" @click="menuMobileTerbuka = true">
                    <Menu class="h-4 w-4" />
                </button>
                <slot name="top-left" />
                <div class="ml-auto flex shrink-0 items-center gap-2 text-[10px] leading-tight text-[#687c70]">
                    <span class="grid h-7 w-7 place-items-center rounded-full bg-[#f1deb6] font-bold text-[#103d2b]">{{ penggunaAktif.name?.slice(0, 1)?.toUpperCase() || "A" }}</span>
                    <span class="hidden sm:block"><b class="block text-xs text-[#143d2b]">{{ penggunaAktif.name }}</b><small>{{ labelPeran }}</small></span>
                    <button class="rounded-full p-1.5 text-[#6b7d72] hover:bg-white" type="button" aria-label="Keluar dari panel" @click="logout"><LogOut class="h-3.5 w-3.5" /></button>
                </div>
            </div>
            <slot />
        </main>

        <AdminFeedback />
    </div>
</template>
