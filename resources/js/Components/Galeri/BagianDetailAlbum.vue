<script setup>
import { Link } from "@inertiajs/vue3";
import { CalendarDays, Camera, Image as ImageIcon, MapPin, Tag } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";

defineProps({
    album: { type: Object, required: true },
    albumLain: { type: Array, default: () => [] },
});

function formatTanggal(tanggal, panjang = false) {
    if (!tanggal) return "Tanggal belum tersedia";

    return new Intl.DateTimeFormat("id-ID", {
        ...(panjang ? { weekday: "long" } : {}),
        day: "numeric",
        month: panjang ? "long" : "short",
        year: "numeric",
    }).format(new Date(`${String(tanggal).slice(0, 10)}T00:00:00`));
}

</script>

<template>
    <main class="min-h-[650px] bg-[#eff6f1] pb-16 pt-14 max-md:pt-9">
        <PageContainer>
            <Link :href="route('galeri.index')" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-[#526d5c] transition hover:text-[#176543]">
                <span aria-hidden="true">&larr;</span> Kembali ke galeri
            </Link>

            <section class="rounded-2xl border border-[#e2ece5] bg-white px-6 py-5 shadow-sm max-md:px-4" aria-label="Informasi album">
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3 text-sm text-[#748397]">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#e4f1e8] px-3 py-1.5 font-semibold text-[#34734e]"><Tag class="h-4 w-4" />{{ album.kategori }}</span>
                    <span class="inline-flex items-center gap-2"><CalendarDays class="h-4 w-4 text-[#8195ad]" />{{ formatTanggal(album.tanggal_album, true) }}</span>
                    <span v-if="album.lokasi" class="inline-flex items-center gap-2"><MapPin class="h-4 w-4 text-[#8195ad]" />{{ album.lokasi }}</span>
                    <span class="inline-flex items-center gap-2"><Camera class="h-4 w-4 text-[#8195ad]" />{{ album.fotos.length }} foto</span>
                </div>
                <p v-if="album.deskripsi" class="mt-4 max-w-5xl text-base leading-relaxed text-[#69788b]">{{ album.deskripsi }}</p>
            </section>

            <section v-if="album.fotos.length" class="album-photo-grid mt-6" aria-label="Foto dalam album">
                <figure v-for="(foto, index) in album.fotos" :key="foto.id" class="album-photo relative overflow-hidden rounded-2xl bg-[#18543d]">
                    <img v-if="foto.nama_file" class="h-full w-full object-cover" :src="foto.nama_file" :alt="foto.teks_alternatif || `${album.judul}, foto ${index + 1}`" loading="lazy" />
                    <div v-else class="grid h-full w-full place-items-center bg-[linear-gradient(140deg,#397b5e,#123c2b)] text-white/45">
                        <ImageIcon class="h-10 w-10" aria-hidden="true" />
                    </div>
                    <figcaption class="absolute bottom-3 left-3 grid h-7 min-w-7 place-items-center rounded-full bg-[#10271c]/90 px-2 text-xs font-bold text-white">{{ index + 1 }}</figcaption>
                </figure>
            </section>

            <section v-else class="mt-6 grid min-h-56 place-items-center rounded-2xl border border-dashed border-[#bfd1c3] bg-white/70 px-5 py-12 text-center" aria-label="Foto album belum tersedia">
                <div>
                    <ImageIcon class="mx-auto h-9 w-9 text-[#7a9985]" aria-hidden="true" />
                    <h2 class="mt-3 font-semibold text-[#315b42]">Foto album belum ditambahkan</h2>
                    <p class="mt-1 text-sm text-[#829087]">Dokumentasi untuk album ini akan tampil setelah foto diunggah.</p>
                </div>
            </section>

            <section v-if="albumLain.length" class="mt-14" aria-labelledby="album-lain-heading">
                <div class="mb-4 flex items-center gap-3">
                    <h2 id="album-lain-heading" class="font-heading text-xl font-bold text-[#243e31]">Album lainnya</h2>
                    <span class="h-px flex-1 bg-[#d5e4d9]" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <Link v-for="item in albumLain" :key="item.id" :href="route('galeri.show', item.slug)" class="group overflow-hidden rounded-xl border border-[#e2ece5] bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="relative h-36 overflow-hidden bg-[#246349]">
                            <img v-if="item.sampul" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" :src="item.sampul" :alt="item.judul" loading="lazy" />
                            <div v-else class="h-full w-full bg-[linear-gradient(145deg,transparent_38%,rgba(9,54,37,.55)_38%,rgba(9,54,37,.55)_62%,transparent_62%),linear-gradient(35deg,#397c60,#1c513b)]" aria-hidden="true" />
                        </div>
                        <div class="p-4">
                            <h3 class="line-clamp-2 text-base font-bold leading-snug text-[#263d31]">{{ item.judul }}</h3>
                            <p class="mt-2 text-sm text-[#748397]">{{ formatTanggal(item.tanggal_album) }} · {{ item.fotos_count }} foto</p>
                        </div>
                    </Link>
                </div>
            </section>
        </PageContainer>
    </main>
</template>

<style scoped>
.album-photo-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0.75rem;
}

.album-photo {
    height: 12rem;
}

@media (min-width: 640px) {
    .album-photo-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (min-width: 1024px) {
    .album-photo-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
</style>
