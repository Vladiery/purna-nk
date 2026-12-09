<script setup>
import { Head, Link, usePage } from "@inertiajs/vue3";
import { ArrowRight, ArrowUpRight, Pencil, Search } from "@lucide/vue";
import { computed, ref } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
const props = defineProps({
    ringkasan: { type: Object, required: true },
    beritaTerbaru: { type: Array, required: true },
    aktivitasTerakhir: { type: Array, required: true },
});

const page = usePage();
const pencarian = ref("");

const bisaKelolaAnggota = computed(() => {
    const r = page.props.auth?.user?.role;
    if (r === "admin") return true;
    const perms = page.props.auth?.user?.permissions || [];
    return perms.includes("kelola anggota") || perms.includes("kelola anggota wilayah");
});

const beritaTerfilter = computed(() => {
    const kataKunci = pencarian.value.trim().toLocaleLowerCase("id-ID");

    if (!kataKunci) {
        return props.beritaTerbaru;
    }

    return props.beritaTerbaru.filter((berita) =>
        [berita.judul, berita.kategori, berita.lokasi]
            .filter(Boolean)
            .some((nilai) => nilai.toLocaleLowerCase("id-ID").includes(kataKunci)),
    );
});

function formatTanggal(tanggal) {
    if (!tanggal) return "â€”";

    return new Intl.DateTimeFormat("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    }).format(new Date(tanggal));
}

function formatWaktuRelatif(tanggal) {
    const selisihDetik = Math.max(0, Math.floor((Date.now() - new Date(tanggal).getTime()) / 1000));

    if (selisihDetik < 60) return "Baru saja";
    if (selisihDetik < 3600) return `${Math.floor(selisihDetik / 60)} menit lalu`;
    if (selisihDetik < 86400) return `Hari ini, ${new Intl.DateTimeFormat("id-ID", { hour: "2-digit", minute: "2-digit" }).format(new Date(tanggal))}`;

    return new Intl.DateTimeFormat("id-ID", { day: "numeric", month: "short", hour: "2-digit", minute: "2-digit" }).format(new Date(tanggal));
}
</script>

<template>
    <AdminLayout active-menu="dashboard">
        <Head title="Beranda Admin" />
        <template #top-left>
            <label class="flex min-w-0 max-w-[340px] flex-1 items-center gap-2 rounded-full border border-[#dfe8e2] bg-white px-3 py-2 text-xs text-[#7b8d82]">
                <Search class="h-3.5 w-3.5 shrink-0" />
                <input v-model="pencarian" class="min-w-0 flex-1 border-0 bg-transparent p-0 text-xs text-[#143d2b] outline-none placeholder:text-[#87968d] focus:ring-0" type="search" placeholder="Cari berita atau dokumen..." aria-label="Cari berita atau dokumen" />
            </label>
        </template>
        <header class="mb-5 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h1 class="admin-page-title text-[#143d2b]">Beranda</h1>
                    <p class="mt-1 text-[15px] text-[#76877d]">
                        Ringkasan konten portal Purna Nindya.
                        <Link :href="route('home')" class="ml-1 font-semibold text-[#176b49] hover:underline">Buka situs <ArrowUpRight class="inline h-3 w-3" /></Link>
                    </p>
                </div>
                <Link :href="route('admin.berita.create')" class="inline-flex min-h-10 shrink-0 items-center gap-2 rounded-lg bg-[#ed941e] px-4 py-2 text-[15px] font-bold text-[#342108] transition hover:bg-[#df8613]">
                    <Pencil class="h-4 w-4" /> Tulis berita
                </Link>
            </header>

            <div class="grid gap-3">
                <section class="min-w-0 rounded-xl border border-[#dfe8e2] bg-white p-4 shadow-[0_1px_3px_rgba(20,61,43,.035)]" aria-labelledby="ringkasan-heading">
                    <div class="mb-3 flex flex-col items-start gap-2 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                        <h2 id="ringkasan-heading" class="admin-section-title text-[#143d2b]">Ringkasan konten</h2>
                        <span class="rounded bg-[#e4f3e9] px-2 py-1 text-[15px] font-medium text-[#22804e]">Diperbarui {{ formatTanggal(beritaTerbaru[0]?.updated_at) }}</span>
                    </div>
                    <div class="mb-5 grid gap-2 sm:grid-cols-4" aria-label="Jumlah konten">
                        <Link :href="route('admin.berita.index')" class="rounded-lg border border-[#e0e9e3] bg-[#f7faf8] p-3">
                            <div class="flex items-center justify-between text-[15px] text-[#74877c]"><span>Berita terbit</span><span>{{ ringkasan.jumlahBeritaTerbit }} / {{ ringkasan.jumlahBeritaTerbit + ringkasan.jumlahBeritaDraf }}</span></div>
                            <p class="mt-2 font-heading text-3xl font-bold leading-none text-[#143d2b]">{{ ringkasan.jumlahBeritaTerbit }}</p>
                            <span class="mt-3 block h-1.5 rounded-full bg-[#2e9e62]" />
                        </Link>
                        <Link :href="route('admin.galeri.index')" class="rounded-lg border border-[#e0e9e3] bg-[#f7faf8] p-3">
                            <div class="flex items-center justify-between text-[15px] text-[#74877c]"><span>Galeri</span><span>album</span></div>
                            <p class="mt-2 font-heading text-3xl font-bold leading-none text-[#143d2b]">{{ ringkasan.jumlahAlbum }}</p>
                            <span class="mt-3 block h-1.5 rounded-full bg-[#438e6a]" />
                        </Link>
                        <Link :href="route('admin.dokumen.index')" class="rounded-lg border border-[#e0e9e3] bg-[#f7faf8] p-3">
                            <div class="flex items-center justify-between text-[15px] text-[#74877c]"><span>Dokumen tersimpan</span><span>aktif</span></div>
                            <p class="mt-2 font-heading text-3xl font-bold leading-none text-[#143d2b]">{{ ringkasan.jumlahDokumen }}</p>
                            <span class="mt-3 block h-1.5 rounded-full bg-[#ed941e]" />
                        </Link>
                        <Link :href="route('admin.anggota.index')" class="block rounded-lg border border-[#f0d49c] bg-[#fffaf1] p-3 transition hover:border-[#e2bc74]">
                            <div class="flex items-center justify-between text-[15px] text-[#74877c]"><span>Anggota terdaftar</span><span>aktif</span></div>
                            <p class="mt-2 font-heading text-3xl font-bold leading-none text-[#143d2b]">{{ ringkasan.jumlahAnggota }}</p>
                            <span class="mt-3 block h-1.5 rounded-full bg-[#2e9e62]" />
                        </Link>
                    </div>
                    <div class="mb-1 flex items-center justify-between gap-3">
                        <h3 id="berita-terbaru-heading" class="admin-section-title text-[#143d2b]">Berita terbaru</h3>
                        <Link :href="route('admin.berita.index')" class="shrink-0 text-[15px] font-medium text-[#718479] hover:text-[#176b49]">Lihat semua <ArrowRight class="inline h-4 w-4" /></Link>
                    </div>
                    <div v-if="beritaTerfilter.length" class="overflow-x-auto">
                        <table class="w-full min-w-[520px] border-collapse text-left">
                            <thead class="text-xs font-semibold tracking-[.08em] text-[#7b8d82]">
                                <tr class="border-b border-[#dfe8e2]"><th class="px-3 py-3">JUDUL</th><th class="px-3 py-3">KATEGORI</th><th class="px-3 py-3">STATUS</th><th class="px-3 py-3">DIPERBARUI</th></tr>
                            </thead>
                            <tbody>
                                <tr v-for="berita in beritaTerfilter" :key="berita.id" class="border-b border-[#e8eeea] text-[15px] last:border-0 hover:bg-[#fbfdfb]">
                                    <td class="max-w-[260px] px-3 py-3 font-medium leading-snug text-[#143d2b]">{{ berita.judul }}</td>
                                    <td class="px-3 py-3"><span class="whitespace-nowrap rounded-full bg-[#e4f3e9] px-2.5 py-1 text-xs font-medium text-[#22804e]">{{ berita.kategori }}</span></td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[#74877c]"><i class="mr-1.5 inline-block h-2 w-2 rounded-full align-middle" :class="berita.status === 'terbit' ? 'bg-[#2e9e62]' : 'bg-[#ed941e]'" />{{ berita.status === "terbit" ? "Terbit" : "Draf" }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[#74877c]">{{ formatTanggal(berita.updated_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="rounded-lg bg-[#f6f9f6] px-3 py-8 text-center text-[15px] text-[#718479]">
                        {{ pencarian ? 'Tidak ada berita yang cocok dengan pencarian.' : 'Belum ada berita di database.' }}
                    </div>
                </section>

                <aside class="rounded-xl border border-[#dfe8e2] bg-white p-4" aria-labelledby="aktivitas-heading">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <h2 id="aktivitas-heading" class="admin-section-title text-[#143d2b]">Aktivitas terakhir</h2>
                        <Link
                            v-if="$page.props.auth?.user?.permissions?.includes('kelola pengaturan')"
                            :href="route('admin.aktivitas.index')"
                            class="shrink-0 text-xs font-semibold text-[#176b49] hover:underline"
                        >
                            Lihat semua ›
                        </Link>
                        <span v-else class="text-xs text-[#84938a]">{{ aktivitasTerakhir.length }} aktivitas</span>
                    </div>
                    <div v-if="aktivitasTerakhir.length" class="mt-4 border-l border-[#cbded1] pl-3">
                        <div v-for="(aktivitas, index) in aktivitasTerakhir" :key="aktivitas.id" class="relative pb-4 last:pb-0">
                            <span class="absolute top-1 -left-[18px] h-2.5 w-2.5 rounded-full border-2 border-white" :class="index === 0 ? 'bg-[#218c56] ring-1 ring-[#218c56]' : 'bg-[#8caf9a]'" />
                            <p class="text-[15px] leading-relaxed text-[#52685c]"><b class="text-[#143d2b]">{{ aktivitas.pengguna?.name || 'Admin' }}</b> {{ aktivitas.aksi }} <b class="text-[#143d2b]">{{ aktivitas.target }}</b></p>
                            <time class="mt-1 block text-xs text-[#84938a]" :datetime="aktivitas.created_at">{{ formatWaktuRelatif(aktivitas.created_at) }}</time>
                        </div>
                    </div>
                    <p v-else class="mt-4 border-t border-[#dfe8e2] pt-4 text-[15px] leading-relaxed text-[#718479]">Belum ada aktivitas tercatat. Aksi admin berikutnya akan muncul di sini.</p>
                </aside>
            </div>
    </AdminLayout>
</template>
