<script setup>
import { computed, ref } from "vue";
import { Download, FileText, Search } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";

const props = defineProps({
    dokumen: {
        type: Array,
        default: () => [],
    },
});

const pencarian = ref("");
const kategoriAktif = ref("Semua");
const kategoriDokumen = computed(() => ["Semua", ...new Set(props.dokumen.map((dokumen) => dokumen.kategori))]);

const dokumenTersaring = computed(() => {
    const kataKunci = pencarian.value.trim().toLocaleLowerCase("id-ID");

    return props.dokumen.filter((dokumen) => {
        const sesuaiKategori =
            kategoriAktif.value === "Semua" || dokumen.kategori === kategoriAktif.value;
        const sesuaiPencarian =
            !kataKunci ||
            [dokumen.judul, dokumen.kategori, dokumen.deskripsi]
                .filter(Boolean)
                .some((nilai) => nilai.toLocaleLowerCase("id-ID").includes(kataKunci));

        return sesuaiKategori && sesuaiPencarian;
    });
});

function formatTanggal(tanggal) {
    const nilaiTanggal = new Date(tanggal);

    if (Number.isNaN(nilaiTanggal.getTime())) {
        return "Tanggal tidak tersedia";
    }

    return new Intl.DateTimeFormat("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    }).format(nilaiTanggal);
}

function formatUkuran(ukuran) {
    if (ukuran < 1024 * 1024) {
        const kilobyte = Math.max(1, Math.round(ukuran / 1024));

        return `${new Intl.NumberFormat("id-ID").format(kilobyte)} KB`;
    }

    return `${new Intl.NumberFormat("id-ID", { maximumFractionDigits: 1 }).format(ukuran / (1024 * 1024))} MB`;
}
</script>

<template>
    <main class="min-h-[520px] bg-[#f1f3f1] pb-20">
        <PageContainer>
            <section
                class="animate-enter-up enter-delay-2 relative z-10 mt-8 rounded-3xl border border-[#e7eee9] bg-white p-7 shadow-sm max-md:p-4"
                id="daftar-dokumen"
                aria-label="Daftar dokumen"
            >
                <label
                    id="cari-dokumen"
                    class="flex min-h-[54px] items-center gap-3 rounded-full bg-[#f5a000] px-5 text-[#30220d] shadow-sm"
                >
                    <Search class="h-5 w-5 shrink-0" aria-hidden="true" />
                    <span class="sr-only">Cari nama dokumen</span>
                    <input
                        v-model="pencarian"
                        class="w-full border-0 bg-transparent p-0 text-base font-medium placeholder:text-[#493713] focus:ring-0"
                        type="search"
                        placeholder="Cari nama dokumen"
                    />
                </label>

                <div id="kategori-dokumen" class="my-4 flex flex-wrap gap-2" aria-label="Filter kategori dokumen">
                    <button
                        v-for="kategori in kategoriDokumen"
                        :key="kategori"
                        class="rounded-full px-5 py-2 text-sm font-semibold transition"
                        :class="
                            kategoriAktif === kategori
                                ? 'bg-white text-[#17583e] shadow-sm'
                                : 'bg-white/50 text-[#557262] hover:bg-white'
                        "
                        type="button"
                        :aria-pressed="kategoriAktif === kategori"
                        @click="kategoriAktif = kategori"
                    >
                        {{ kategori }}
                    </button>
                </div>

                <div class="animate-enter-up enter-delay-3 overflow-hidden rounded-3xl bg-white shadow-sm">
                    <div
                        class="flex min-h-[58px] items-center justify-between gap-3 bg-[#24704f] px-6 text-white max-sm:px-4"
                    >
                        <div class="flex items-center gap-3">
                            <FileText class="h-5 w-5" aria-hidden="true" />
                            <h2 class="text-lg font-extrabold">Unduhan dokumen</h2>
                        </div>
                        <span
                            class="rounded-full bg-[#f28a25] px-4 py-1 text-sm font-bold text-[#3b2815]"
                        >
                            {{ dokumenTersaring.length }} dokumen
                        </span>
                    </div>

                    <ul
                        v-if="dokumenTersaring.length"
                        class="divide-y divide-dashed divide-[#d9e0dc]"
                    >
                        <li
                            v-for="dokumen in dokumenTersaring"
                            :key="dokumen.id"
                            class="group flex items-center justify-between gap-5 px-5 py-4 transition-colors duration-200 hover:bg-[#f7fbf8] max-sm:flex-wrap max-sm:px-4"
                        >
                            <div class="flex min-w-0 items-center gap-4">
                                <span
                                    class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-[#fff0dc] text-[#e7841c] transition-transform duration-200 group-hover:scale-105"
                                >
                                    <FileText class="h-6 w-6" aria-hidden="true" />
                                </span>
                                <div class="min-w-0">
                                    <h3 class="font-bold leading-snug text-[#26382e]">
                                        {{ dokumen.judul }}
                                    </h3>
                                    <p class="mt-1 text-sm text-[#7c8790]">
                                        {{ dokumen.format_file }} ·
                                        {{ formatUkuran(dokumen.ukuran_file) }} ·
                                        {{ formatTanggal(dokumen.tanggal_dokumen) }}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="ml-auto flex shrink-0 items-center gap-3 max-sm:w-full max-sm:justify-end"
                            >
                                <span
                                    class="rounded-full bg-[#eaf4ed] px-4 py-2 text-xs font-semibold text-[#47725a] max-sm:mr-auto"
                                >
                                    {{ dokumen.kategori }}
                                </span>
                                <a
                                    class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-[#20714f] px-4 text-sm font-bold text-white transition hover:bg-[#17583e]"
                                    :href="`/informasi/dokumen/${dokumen.id}/unduh`"
                                >
                                    <Download class="h-4 w-4" aria-hidden="true" />
                                    Unduh
                                </a>
                            </div>
                        </li>
                    </ul>

                    <p v-else class="px-6 py-12 text-center text-sm text-[#66716a]">
                        Tidak ada dokumen yang cocok dengan pencarian atau kategori ini.
                    </p>
                </div>
            </section>
        </PageContainer>
    </main>
</template>
