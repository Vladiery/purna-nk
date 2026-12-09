<script setup>
import { Head, Link, router } from "@inertiajs/vue3";
import { ArrowLeft, ChevronLeft, ChevronRight, Clock, History, Search } from "@lucide/vue";
import { onBeforeUnmount, ref, watch } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    aktivitas: { type: Object, required: true },
    daftarPengguna: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const kataKunci = ref(props.filters.q || "");
const penggunaDipilih = ref(props.filters.user_id || "");
let timer;

function terapkanFilter() {
    router.get(
        route("admin.aktivitas.index"),
        {
            q: kataKunci.value || undefined,
            user_id: penggunaDipilih.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true }
    );
}

watch(kataKunci, () => {
    clearTimeout(timer);
    timer = setTimeout(terapkanFilter, 300);
});

onBeforeUnmount(() => clearTimeout(timer));

function formatTanggalLengkap(tanggal) {
    if (!tanggal) return "—";

    return new Intl.DateTimeFormat("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    }).format(new Date(tanggal));
}

function formatWaktuRelatif(tanggal) {
    if (!tanggal) return "";
    const selisihDetik = Math.max(0, Math.floor((Date.now() - new Date(tanggal).getTime()) / 1000));

    if (selisihDetik < 60) return "Baru saja";
    if (selisihDetik < 3600) return `${Math.floor(selisihDetik / 60)} menit lalu`;
    if (selisihDetik < 86400) return `${Math.floor(selisihDetik / 3600)} jam lalu`;

    return `${Math.floor(selisihDetik / 86400)} hari lalu`;
}
</script>

<template>
    <Head title="Riwayat Aktivitas Admin - Ruang Pengelola" />
    <AdminLayout active-menu="dashboard">
        <div class="mx-auto max-w-6xl">
            <div class="mb-3 text-sm text-[#7b8d82]">
                <Link :href="route('admin.dashboard')" class="hover:underline">Beranda</Link>
                <span class="px-2">›</span>
                <b class="font-semibold text-[#143d2b]">Riwayat aktivitas</b>
            </div>

            <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="admin-page-title text-[#143d2b]">Riwayat aktivitas</h1>
                        <span class="rounded-full bg-[#e1f2e8] px-3 py-1 text-xs font-bold text-[#25834f]">
                            {{ aktivitas.total }} catatan
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-[#6b7d72]">
                        Catatan kronologis seluruh perubahan data yang dilakukan oleh admin dan pengelola panel.
                    </p>
                </div>
                <Link
                    :href="route('admin.dashboard')"
                    class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#d3ddd6] bg-white px-4 text-xs font-bold text-[#4e6456] transition hover:bg-[#f2f6f3]"
                >
                    <ArrowLeft class="h-4 w-4" /> Kembali ke Beranda
                </Link>
            </header>

            <div class="mb-5 grid gap-3 sm:grid-cols-[minmax(240px,1fr)_240px]">
                <label class="flex h-12 items-center gap-3 rounded-xl border border-[#dbe5de] bg-white px-4 text-[#829087]">
                    <Search class="h-4 w-4 shrink-0" />
                    <input
                        v-model="kataKunci"
                        type="search"
                        placeholder="Cari aksi, target data, atau nama pengelola..."
                        class="w-full border-0 bg-transparent p-0 text-sm text-[#153e2d] outline-none placeholder:text-[#89978e] focus:ring-0"
                    />
                </label>
                <select
                    v-model="penggunaDipilih"
                    class="h-12 rounded-xl border border-[#dbe5de] bg-white px-4 text-sm text-[#456453] focus:border-[#176b49] focus:ring-[#176b49]/20"
                    @change="terapkanFilter"
                >
                    <option value="">Semua pengelola</option>
                    <option v-for="user in daftarPengguna" :key="user.id" :value="String(user.id)">
                        {{ user.name }}
                    </option>
                </select>
            </div>

            <section class="overflow-hidden rounded-3xl border border-[#dfe8e2] bg-white shadow-xs">
                <div v-if="aktivitas.data.length" class="w-full overflow-x-auto">
                    <table class="w-full min-w-[720px] border-collapse text-left">
                        <thead class="border-b border-[#e1e8e3] bg-[#fafcfa] text-[11px] font-bold uppercase tracking-wider text-[#7b8d82]">
                            <tr>
                                <th class="px-5 py-4">Pengelola</th>
                                <th class="px-5 py-4">Aksi</th>
                                <th class="px-5 py-4">Target</th>
                                <th class="px-5 py-4 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#edf2ee] text-sm">
                            <tr v-for="item in aktivitas.data" :key="item.id" class="transition hover:bg-[#f8faf8]">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#eaf2ec] font-heading text-xs font-bold text-[#143d2b]">
                                            {{ item.pengguna?.name?.slice(0, 1)?.toUpperCase() || "A" }}
                                        </span>
                                        <div class="min-w-0">
                                            <strong class="block truncate font-bold text-[#143d2b]">{{ item.pengguna?.name || "Admin" }}</strong>
                                            <span v-if="item.pengguna?.email" class="block truncate font-mono text-xs text-[#718579]">{{ item.pengguna.email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-[#456453]">{{ item.aksi }}</td>
                                <td class="max-w-[320px] truncate px-5 py-4 font-semibold text-[#143d2b]" :title="item.target">{{ item.target }}</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="block text-xs font-semibold text-[#143d2b]">{{ formatTanggalLengkap(item.created_at) }}</span>
                                    <span class="mt-0.5 inline-flex items-center gap-1 text-[11px] text-[#7b8d82]">
                                        <Clock class="h-3 w-3" /> {{ formatWaktuRelatif(item.created_at) }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="grid min-h-60 place-items-center px-6 py-12 text-center">
                    <div>
                        <History class="mx-auto h-9 w-9 text-[#93a59a]" />
                        <h2 class="admin-section-title mt-3 text-[#143d2b]">Belum ada catatan aktivitas</h2>
                        <p class="mt-1 text-sm text-[#77877d]">Coba ubah filter pencarian atau tunggu aktivitas admin berikutnya.</p>
                    </div>
                </div>

                <footer v-if="aktivitas.last_page > 1" class="flex flex-wrap items-center justify-between gap-3 border-t border-[#e4ebe6] px-5 py-4 text-xs text-[#718479]">
                    <span>Menampilkan {{ aktivitas.from }}–{{ aktivitas.to }} dari {{ aktivitas.total }} catatan</span>
                    <div class="flex items-center gap-2">
                        <Link
                            v-if="aktivitas.prev_page_url"
                            :href="aktivitas.prev_page_url"
                            preserve-scroll
                            class="inline-flex h-9 items-center gap-1 rounded-lg border border-[#d3ddd6] bg-white px-3 font-semibold text-[#355443] hover:bg-[#f2f6f3]"
                        >
                            <ChevronLeft class="h-4 w-4" /> Sebelumnya
                        </Link>
                        <span class="px-2 font-bold text-[#143d2b]">Halaman {{ aktivitas.current_page }} / {{ aktivitas.last_page }}</span>
                        <Link
                            v-if="aktivitas.next_page_url"
                            :href="aktivitas.next_page_url"
                            preserve-scroll
                            class="inline-flex h-9 items-center gap-1 rounded-lg border border-[#d3ddd6] bg-white px-3 font-semibold text-[#355443] hover:bg-[#f2f6f3]"
                        >
                            Berikutnya <ChevronRight class="h-4 w-4" />
                        </Link>
                    </div>
                </footer>
            </section>
        </div>
    </AdminLayout>
</template>
