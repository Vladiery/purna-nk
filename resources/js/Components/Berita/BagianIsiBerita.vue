<script setup>
import { computed, ref } from "vue";
import { Building2, Copy, Image as ImageIcon, Mail, MapPin, MessageCircle } from "@lucide/vue";
import { Link } from "@inertiajs/vue3";
import PageContainer from "@/Components/PageContainer.vue";
import { useSiteSettings } from "@/composables/useSiteSettings";

const props = defineProps({
    berita: {
        type: Object,
        required: true,
    },
    beritaTerbaru: {
        type: Array,
        default: () => [],
    },
    kategoriBerita: {
        type: Array,
        default: () => [],
    },
    beritaSebelumnya: {
        type: Object,
        default: null,
    },
});

const berita = computed(() => props.berita);
const beritaTerbaru = computed(() => props.beritaTerbaru);
const kategoriBerita = computed(() => props.kategoriBerita);
const beritaSebelumnya = computed(() => props.beritaSebelumnya);

const { email, tautanEmail } = useSiteSettings();

const tautanHalaman = ref("");
const tautanTersalin = ref(false);

if (typeof window !== "undefined") {
    tautanHalaman.value = window.location.href;
}

const tautanWhatsApp = computed(() =>
    `https://wa.me/?text=${encodeURIComponent(`${props.berita.judul} ${tautanHalaman.value}`)}`,
);

const paragrafIsi = computed(() =>
    (props.berita.isi || "")
        .split(/\n\s*\n/)
        .map((paragraf) => paragraf.trim())
        .filter(Boolean),
);

function formatTanggal(tanggal, pendek = false) {
    if (!tanggal || Number.isNaN(new Date(tanggal).getTime())) {
        return "Tanggal belum tersedia";
    }

    return new Intl.DateTimeFormat("id-ID", {
        day: "numeric",
        month: pendek ? "short" : "long",
        year: "numeric",
    }).format(new Date(tanggal));
}

async function salinTautan() {
    if (!navigator.clipboard || !tautanHalaman.value) {
        return;
    }

    await navigator.clipboard.writeText(tautanHalaman.value);
    tautanTersalin.value = true;
    window.setTimeout(() => {
        tautanTersalin.value = false;
    }, 1800);
}
</script>

<template>
    <main class="bg-[#f1f3f1] pb-16">
        <PageContainer>
            <figure class="relative z-10 -mt-14">
                <div class="relative h-[330px] overflow-hidden rounded-2xl bg-[#28533e] shadow-[0_15px_28px_rgba(20,50,35,0.18)] max-md:h-[230px]">
                    <img
                        v-if="berita.gambar"
                        class="absolute inset-0 h-full w-full object-cover"
                        :src="berita.gambar"
                        :alt="berita.judul"
                    />
                    <template v-else>
                        <div class="absolute inset-0 bg-[#315a46]" />
                        <div
                            class="absolute inset-0 bg-[#193f2e]/65"
                            style="clip-path: polygon(0 0, 50% 48%, 100% 0, 100% 100%, 0 100%)"
                        />
                        <div
                            class="absolute inset-0 bg-[#3d6953]/50"
                            style="clip-path: polygon(0 0, 50% 48%, 100% 0)"
                        />
                        <div class="absolute inset-0 grid place-items-center">
                            <div class="grid h-12 w-12 place-items-center rounded-xl border border-white/25 text-white/55">
                                <ImageIcon class="h-6 w-6" aria-hidden="true" />
                            </div>
                        </div>
                        <span class="absolute bottom-4 left-4 text-xs text-white/70">Area foto kegiatan</span>
                    </template>
                </div>
                <figcaption v-if="berita.gambar" class="px-1 pt-3 text-xs text-[#829087]">
                    {{ berita.judul }}
                </figcaption>
            </figure>

            <div class="mt-8 grid items-start gap-5 lg:grid-cols-[1fr_270px]">
                <article class="rounded-2xl border border-[#e8ece8] bg-white p-7 shadow-sm max-md:p-5">
                    <p class="text-base leading-relaxed text-[#355a47]">
                        {{ berita.ringkasan }}
                    </p>

                    <section v-if="berita.lokasi" class="mt-5 rounded-2xl border border-[#f0e5ca] bg-[#fbf6e9] p-4">
                        <p class="mb-3 text-xs font-bold tracking-[.12em] text-[#c87926]">INFORMASI BERITA</p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="flex items-center gap-3">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#174a35] text-white">
                                    <MapPin class="h-4 w-4" aria-hidden="true" />
                                </span>
                                <span>
                                    <small class="block text-xs text-[#829087]">Lokasi</small>
                                    <b class="mt-0.5 block text-sm text-[#355a47]">{{ berita.lokasi }}</b>
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#174a35] text-white">
                                    <Building2 class="h-4 w-4" aria-hidden="true" />
                                </span>
                                <span>
                                    <small class="block text-xs text-[#829087]">Penerbit</small>
                                    <b class="mt-0.5 block text-sm text-[#355a47]">{{ berita.nama_penulis }}</b>
                                </span>
                            </div>
                        </div>
                    </section>

                    <section
                        v-if="berita.informasi_tambahan?.length"
                        class="mt-5 rounded-2xl border border-[#f0e5ca] bg-[#fbf6e9] p-4"
                    >
                        <p class="mb-3 text-xs font-bold tracking-[.12em] text-[#c87926]">INFORMASI BERITA</p>
                        <dl class="grid gap-3 sm:grid-cols-2">
                            <div v-for="(item, index) in berita.informasi_tambahan" :key="index">
                                <dt class="text-xs text-[#829087]">{{ item.label }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-[#355a47]">{{ item.nilai }}</dd>
                            </div>
                        </dl>
                    </section>

                    <div class="mt-6 space-y-4 text-sm leading-7 text-[#53675c]">
                        <p v-for="(paragraf, index) in paragrafIsi" :key="index" class="whitespace-pre-line">
                            {{ paragraf }}
                        </p>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full bg-[#edf4ef] px-3 py-1.5 text-xs font-semibold text-[#557262]">
                            #{{ berita.kategori }}
                        </span>
                        <span v-if="berita.lokasi" class="rounded-full bg-[#edf4ef] px-3 py-1.5 text-xs font-semibold text-[#557262]">
                            #{{ berita.lokasi }}
                        </span>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-[#edf0ed] pt-4">
                        <span class="mr-2 text-xs font-semibold text-[#66776d]">Bagikan berita ini</span>
                        <a
                            class="inline-flex items-center gap-2 rounded-full bg-[#15583d] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0d432e]"
                            :href="tautanWhatsApp"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <MessageCircle class="h-3.5 w-3.5" aria-hidden="true" />
                            WhatsApp
                        </a>
                        <button
                            class="inline-flex items-center gap-2 rounded-full border border-[#9bb5a2] px-4 py-2 text-xs font-semibold text-[#456b54] transition hover:bg-[#edf4ef]"
                            type="button"
                            @click="salinTautan"
                        >
                            <Copy class="h-3.5 w-3.5" aria-hidden="true" />
                            {{ tautanTersalin ? "Tautan tersalin" : "Salin tautan" }}
                        </button>
                    </div>

                    <div class="mt-5 rounded-2xl bg-[#f4f6f3] p-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-[#176543] text-xs font-bold text-white">
                                {{ berita.inisial_penulis || "PN" }}
                            </span>
                            <span>
                                <b class="block text-sm text-[#244735]">{{ berita.nama_penulis }}</b>
                                <small class="mt-1 block text-xs text-[#7b897f]">
                                    {{ berita.jabatan_penulis || "Paguyuban Purna Nindya" }}
                                    <span aria-hidden="true">·</span>
                                    Diterbitkan {{ formatTanggal(berita.diterbitkan_pada) }}
                                </small>
                            </span>
                        </div>
                        <Link
                            class="mt-3 inline-flex rounded-full bg-[#e5efe8] px-4 py-2 text-xs font-semibold text-[#47725a] transition hover:bg-[#d8e9de]"
                            href="/berita"
                        >
                            <span aria-hidden="true">&#8592;</span>
                            <span class="ml-2">Kembali ke Kabar Purna Nindya</span>
                        </Link>
                    </div>

                    <Link
                        v-if="beritaSebelumnya"
                        class="mt-4 block rounded-2xl border border-[#e5e9e5] p-4 transition hover:border-[#9bb5a2] hover:bg-[#fbfcfb]"
                        :href="`/berita/${beritaSebelumnya.slug}`"
                    >
                        <span class="text-[10px] font-bold tracking-wide text-[#c87926]">
                            <span aria-hidden="true">&#8592;</span>
                            BERITA SEBELUMNYA
                        </span>
                        <b class="mt-1 block text-sm text-[#355a47]">{{ beritaSebelumnya.judul }}</b>
                    </Link>
                </article>

                <aside class="space-y-4">
                    <section class="rounded-2xl bg-[#124631] p-5 text-white shadow-sm">
                        <h2 class="font-heading text-xl leading-tight font-bold">Punya kabar untuk disampaikan?</h2>
                        <p class="mt-3 text-xs leading-relaxed text-white/75">
                            Hubungi koordinator wilayah Anda atau sekretariat pusat agar kabar dapat diterbitkan.
                        </p>
                        <a
                            class="mt-4 inline-flex rounded-full bg-[#fbf6e9] px-4 py-2.5 text-xs font-bold text-[#28553e] transition hover:bg-white"
                            :href="tautanEmail"
                        >
                            Hubungi koordinator <span class="ml-1" aria-hidden="true">&#8599;</span>
                        </a>
                        <a class="mt-3 flex items-center gap-2 text-[11px] text-[#f2b735]" :href="tautanEmail">
                            <Mail class="h-3.5 w-3.5" aria-hidden="true" />
                            {{ email }}
                        </a>
                    </section>

                    <section class="rounded-2xl border border-[#e8ece8] bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-bold text-[#244735]">Berita terbaru</h2>
                        <div class="mt-3 divide-y divide-dashed divide-[#e5e9e5]">
                            <Link
                                v-for="(item, index) in beritaTerbaru"
                                :key="item.id"
                                class="flex gap-3 py-3 first:pt-0 last:pb-0"
                                :href="`/berita/${item.slug}`"
                            >
                                <span
                                    class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-xl text-white"
                                    :class="index === 1 ? 'bg-[#df8127]' : 'bg-[#20513a]'"
                                >
                                    <img v-if="item.gambar" class="h-full w-full object-cover" :src="item.gambar" :alt="item.judul" />
                                    <ImageIcon v-else class="h-4 w-4 text-white/60" aria-hidden="true" />
                                </span>
                                <span class="min-w-0">
                                    <b class="line-clamp-2 block text-xs text-[#374457] transition hover:text-[#e8891b]">{{ item.judul }}</b>
                                    <time class="mt-1 block text-[10px] text-[#91a0b3]" :datetime="item.diterbitkan_pada">
                                        {{ formatTanggal(item.diterbitkan_pada, true) }}
                                    </time>
                                </span>
                            </Link>
                            <p v-if="!beritaTerbaru.length" class="py-3 text-xs text-[#91a0b3]">Belum ada berita lainnya.</p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-[#e8ece8] bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-bold text-[#244735]">Kategori</h2>
                        <div class="mt-3 space-y-1.5">
                            <Link
                                v-for="kategori in kategoriBerita"
                                :key="kategori.kategori"
                                class="flex items-center justify-between rounded-lg px-3 py-2 text-xs text-[#64736a] transition hover:bg-[#edf4ef]"
                                href="/berita"
                            >
                                <span>{{ kategori.kategori }}</span>
                                <span>{{ kategori.jumlah }}</span>
                            </Link>
                        </div>
                    </section>
                </aside>
            </div>

            <section v-if="beritaTerbaru.length" class="mt-16">
                <div class="text-center">
                    <span class="rounded-full bg-[#fff0d8] px-3 py-1.5 text-[10px] font-bold tracking-wide text-[#b77120]">
                        ✦ BACA JUGA
                    </span>
                    <h2 class="font-heading mt-3 text-3xl font-bold text-[#174a35] max-md:text-2xl">
                        Berita lainnya dari Purna Nindya
                    </h2>
                </div>
                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    <article
                        v-for="(item, index) in beritaTerbaru"
                        :key="item.id"
                        class="overflow-hidden rounded-2xl border border-[#e1ebe4] bg-white shadow-sm"
                    >
                        <div class="relative h-[135px] overflow-hidden bg-[#2e5842]" :class="index === 0 ? 'bg-[#df8127]' : ''">
                            <img v-if="item.gambar" class="h-full w-full object-cover" :src="item.gambar" :alt="item.judul" />
                            <div v-else class="absolute inset-0 grid place-items-center">
                                <ImageIcon class="h-8 w-8 text-white/45" aria-hidden="true" />
                            </div>
                            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-semibold text-[#52685c]">
                                {{ item.kategori }}
                            </span>
                            <time class="absolute right-3 top-3 rounded-full bg-[#173d2c] px-2.5 py-1 text-[10px] font-semibold text-white" :datetime="item.diterbitkan_pada">
                                {{ formatTanggal(item.diterbitkan_pada, true) }}
                            </time>
                        </div>
                        <div class="p-4">
                            <Link class="font-heading line-clamp-2 text-base font-bold text-[#244735] hover:text-[#c87926]" :href="`/berita/${item.slug}`">
                                {{ item.judul }}
                            </Link>
                            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[#738094]">{{ item.ringkasan }}</p>
                            <Link class="mt-4 inline-block text-xs font-bold text-[#47725a]" :href="`/berita/${item.slug}`">
                                Baca <span aria-hidden="true">&#8599;</span>
                            </Link>
                        </div>
                    </article>
                </div>
            </section>
        </PageContainer>
    </main>
</template>
