<script setup>
import { computed, ref, watch } from "vue";
import { Head } from "@inertiajs/vue3";
import { ArrowRight, Search } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
import TataLetakPublik from "@/Layouts/TataLetakPublik.vue";
import { useSiteSettings } from "@/composables/useSiteSettings";

const props = defineProps({
    anggota: {
        type: Array,
        default: () => [],
    },
    jumlahAnggota: {
        type: Number,
        default: 0,
    },
    wilayahOptions: {
        type: Array,
        default: () => [],
    },
});

const pencarian = ref("");
const wilayahAktif = ref("");
const hurufAktif = ref("");
const batasTampilan = ref(18);
const semuaHuruf = "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("");
const { tautanEmail } = useSiteSettings();

const daftarWilayah = computed(() => props.wilayahOptions.map((nama) => ({
    nama,
    label: nama.replace(/^Wilayah [IVX]+:\s*/, ""),
})));

const anggotaSesuaiPencarianDanWilayah = computed(() => {
    const kataKunci = pencarian.value.trim().toLocaleLowerCase("id-ID");

    return props.anggota.filter((anggota) => {
        const nama = anggota.nama.toLocaleLowerCase("id-ID");
        const cocokNama = !kataKunci || nama.includes(kataKunci);
        const cocokWilayah = !wilayahAktif.value || anggota.wilayah === wilayahAktif.value;

        return cocokNama && cocokWilayah;
    });
});

const hurufTersedia = computed(() => new Set(
    anggotaSesuaiPencarianDanWilayah.value.map((anggota) => anggota.nama.charAt(0).toLocaleUpperCase("id-ID")),
));

const anggotaTersaring = computed(() => anggotaSesuaiPencarianDanWilayah.value.filter((anggota) => (
    !hurufAktif.value || anggota.nama.charAt(0).toLocaleUpperCase("id-ID") === hurufAktif.value
)));

const anggotaDitampilkan = computed(() => anggotaTersaring.value.slice(0, batasTampilan.value));

const kelompokAnggota = computed(() => {
    const kelompok = new Map();

    anggotaDitampilkan.value.forEach((anggota) => {
        const huruf = anggota.nama.charAt(0).toLocaleUpperCase("id-ID");

        if (!kelompok.has(huruf)) {
            kelompok.set(huruf, []);
        }

        kelompok.get(huruf).push(anggota);
    });

    return Array.from(kelompok, ([huruf, daftar]) => ({ huruf, daftar }));
});

watch([pencarian, wilayahAktif, hurufAktif], () => {
    batasTampilan.value = 18;
});

function labelWilayah(namaWilayah) {
    return namaWilayah?.replace(/^Wilayah [IVX]+:\s*/, "") || "Wilayah belum dicatat";
}
</script>

<template>
    <TataLetakPublik>
        <Head title="Daftar Anggota - Purna Nindya" />

        <HeroHalamanPublik
            compact
            :breadcrumbs="[
                { label: 'Beranda', href: '/' },
                { label: 'Tentang Kami', href: route('about') },
                { label: 'Keanggotaan' },
            ]"
            title="Keluarga Besar Purna Nindya"
            description="Anggota yang bersedia dicantumkan namanya. Silaturahmi dimulai dari saling mengenal."
        />

        <div class="bg-[#eff6f1] pb-2 text-[#143d2b]">
            <PageContainer>
                <section class="flex border-b border-[#dce8df] py-[34px] max-sm:flex-col max-sm:gap-5" aria-label="Ringkasan keanggotaan">
                    <div class="flex-1 border-l border-[#dce8df] px-[30px] first:border-0 first:pl-0 max-sm:px-0">
                        <strong class="block font-heading text-[44px] leading-[1.1]">{{ jumlahAnggota.toLocaleString("id-ID") }}</strong>
                        <span class="text-[17px] text-[#667a6e]">anggota terdaftar</span>
                    </div>
                    <div class="flex-1 border-l border-[#dce8df] px-[30px] max-sm:border-0 max-sm:px-0">
                        <strong class="block font-heading text-[44px] leading-[1.1]">{{ wilayahOptions.length }}</strong>
                        <span class="text-[17px] text-[#667a6e]">wilayah di seluruh Indonesia</span>
                    </div>
                    <div class="flex-1 border-l border-[#dce8df] px-[30px] max-sm:border-0 max-sm:px-0">
                        <strong class="block font-heading text-[44px] leading-[1.1]">2024</strong>
                        <span class="text-[17px] text-[#667a6e]">tahun perkumpulan berdiri</span>
                    </div>
                </section>

                <section class="pb-2" aria-labelledby="judul-daftar-anggota">
                    <h2 id="judul-daftar-anggota" class="mt-10 mb-1 font-heading text-[34px] font-bold max-md:text-[30px]">
                        Daftar anggota
                        <span class="ml-2 inline-block align-middle rounded-full bg-[#fdecd6] px-2.5 py-1 font-sans text-sm font-bold text-[#a45a07]">{{ jumlahAnggota.toLocaleString("id-ID") }} anggota aktif</span>
                    </h2>
                    <p class="mb-[22px] text-[17.5px] text-[#667a6e]">Menampilkan anggota aktif yang bersedia dicantumkan. Diurutkan berdasarkan abjad.</p>

                    <label class="mb-4 flex h-[60px] items-center gap-3 rounded-2xl border-2 border-[#d3e1d7] bg-white px-5 text-[19px] text-[#667a6e] focus-within:border-[#176543]">
                        <Search class="h-5 w-5 shrink-0" aria-hidden="true" />
                        <span class="sr-only">Cari nama anggota</span>
                        <input v-model="pencarian" type="search" placeholder="Cari nama anggota..." class="w-full border-0 bg-transparent p-0 text-base text-[#143d2b] placeholder:text-[#87948b] focus:ring-0" />
                    </label>

                    <div class="mb-[18px] flex flex-wrap gap-2.5" aria-label="Filter wilayah anggota">
                        <button type="button" class="rounded-full border px-5 py-2 text-sm font-semibold transition" :class="wilayahAktif === '' ? 'border-[#103d2b] bg-[#103d2b] text-white' : 'border-[#d3e1d7] bg-white text-[#143d2b] hover:border-[#103d2b]'" :aria-pressed="wilayahAktif === ''" @click="wilayahAktif = ''">
                            Semua wilayah
                        </button>
                        <button v-for="wilayah in daftarWilayah" :key="wilayah.nama" type="button" class="rounded-full border px-5 py-2 text-sm font-semibold transition" :class="wilayahAktif === wilayah.nama ? 'border-[#103d2b] bg-[#103d2b] text-white' : 'border-[#d3e1d7] bg-white text-[#143d2b] hover:border-[#103d2b]'" :aria-pressed="wilayahAktif === wilayah.nama" @click="wilayahAktif = wilayah.nama">
                            {{ wilayah.label }}
                        </button>
                    </div>

                    <nav class="mb-[26px] flex flex-wrap gap-1 text-base font-bold text-[#9fb0a5]" aria-label="Pilih huruf awal nama">
                        <button v-for="huruf in semuaHuruf" :key="huruf" type="button" class="grid h-[30px] w-[30px] place-items-center rounded-lg transition disabled:cursor-not-allowed disabled:opacity-40" :class="hurufAktif === huruf ? 'bg-[#dcebe1] text-[#143d2b]' : hurufTersedia.has(huruf) ? 'text-[#143d2b] hover:bg-[#dcebe1]' : ''" :disabled="!hurufTersedia.has(huruf)" :aria-pressed="hurufAktif === huruf" @click="hurufAktif = hurufAktif === huruf ? '' : huruf">
                            {{ huruf }}
                        </button>
                    </nav>

                    <p class="mb-4 text-sm text-[#667a6e]">Menampilkan {{ anggotaDitampilkan.length.toLocaleString("id-ID") }} dari {{ anggotaTersaring.length.toLocaleString("id-ID") }} anggota</p>
                    <div v-if="kelompokAnggota.length" class="columns-1 gap-[50px] md:columns-2 lg:columns-3">
                        <section v-for="kelompok in kelompokAnggota" :key="kelompok.huruf" class="mb-[26px] break-inside-avoid" :aria-label="`Anggota dengan huruf ${kelompok.huruf}`">
                            <h3 class="mb-2 border-b-2 border-[#dce8df] pb-1 font-heading text-[30px] font-bold text-[#e99428]">{{ kelompok.huruf }}</h3>
                            <ul>
                                <li v-for="anggotaItem in kelompok.daftar" :key="`${anggotaItem.nama}-${anggotaItem.wilayah}`" class="flex justify-between gap-3 border-b border-dashed border-[#dce8df] py-[9px] text-[17px] font-semibold">
                                    <span>{{ anggotaItem.nama }}</span>
                                    <span class="shrink-0 text-right text-sm font-medium text-[#667a6e]">{{ labelWilayah(anggotaItem.wilayah) }}</span>
                                </li>
                            </ul>
                        </section>
                    </div>
                    <p v-else class="rounded-2xl border border-[#dce8df] bg-white px-5 py-8 text-center text-[#667a6e]">
                        Tidak ada anggota yang sesuai dengan pencarian ini.
                    </p>

                    <div v-if="anggotaDitampilkan.length < anggotaTersaring.length" class="my-9 mb-11 flex justify-center">
                        <button type="button" class="rounded-[14px] border-2 border-[#103d2b] px-8 py-3.5 text-lg font-bold transition hover:bg-[#103d2b] hover:text-white" @click="batasTampilan += 18">
                            Tampilkan lebih banyak
                        </button>
                    </div>
                </section>

                <aside class="mb-[40px] flex items-center gap-5 rounded-[16px] border border-[#dce8df] bg-[#e3efe7] p-[20px_24px] max-md:flex-col max-md:items-start max-md:p-4">
                    <p class="text-sm leading-[1.6] text-[#46594d]">
                        <strong class="mb-0.5 block font-heading text-base text-[#143d2b]">Hanya nama dan wilayah yang ditampilkan</strong>
                        Nomor telepon dan alamat tidak dipublikasikan. Ingin nama Anda dicantumkan atau diperbarui? Hubungi pengurus.
                    </p>
                    <a :href="tautanEmail" class="flex shrink-0 items-center gap-1.5 rounded-[10px] bg-[#e99428] px-4 py-2.5 text-sm font-extrabold whitespace-nowrap text-[#2a1b06] transition hover:bg-[#f4aa43] max-md:w-full max-md:justify-center">
                        Hubungi pengurus
                        <ArrowRight class="h-4 w-4" aria-hidden="true" />
                    </a>
                </aside>
            </PageContainer>
        </div>
    </TataLetakPublik>
</template>
