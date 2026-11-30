<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { Link } from "@inertiajs/vue3";
import { ArrowRight } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";

const props = defineProps({
    sebaranAnggota: {
        type: Object,
        default: () => ({ total: 0, wilayahAktif: 0, jumlahPerWilayah: {} }),
    },
});

const sectionRef = ref(null);
const wilayahTampak = ref(false);
const totalDitampilkan = ref(0);

const daftarWilayah = [
    { nama: "Wilayah I: Sumatera Bag. Utara", angka: "I" },
    { nama: "Wilayah II: Sumatera Bag. Selatan", angka: "II" },
    { nama: "Wilayah III: DKI - Banten - Jabar", angka: "III" },
    { nama: "Wilayah IV: Jateng - DIY - Kalimantan", angka: "IV" },
    { nama: "Wilayah V: Jawa Timur", angka: "V" },
    { nama: "Wilayah VI: Bali - Nusra", angka: "VI" },
    { nama: "Wilayah VII: Sulawesi - Maluku - Papua", angka: "VII" },
];

const wilayahAnggota = computed(() => {
    const wilayahDenganJumlah = daftarWilayah.map((wilayah) => ({
        ...wilayah,
        jumlah: Number(props.sebaranAnggota.jumlahPerWilayah?.[wilayah.nama] ?? 0),
    }));
    const jumlahTerbanyak = Math.max(0, ...wilayahDenganJumlah.map(({ jumlah }) => jumlah));

    return wilayahDenganJumlah.map((wilayah, indeksWilayah) => ({
        ...wilayah,
        terbanyak: wilayah.jumlah === jumlahTerbanyak && jumlahTerbanyak > 0,
        warna: indeksWilayah % 2 === 0 ? "hijau-muda" : "hijau-tua",
    }));
});

function jalankanAnimasiCounter(totalAnggota) {
    if (totalAnggota <= 0) {
        totalDitampilkan.value = 0;
        return;
    }

    const durasiMs = 1400;
    const waktuMulai = performance.now();

    function perbaruiFrame(waktuSekarang) {
        const progres = Math.min((waktuSekarang - waktuMulai) / durasiMs, 1);
        const faktorPerlambatan = 1 - Math.pow(1 - progres, 4);
        totalDitampilkan.value = Math.floor(faktorPerlambatan * totalAnggota);

        if (progres < 1) {
            requestAnimationFrame(perbaruiFrame);
        } else {
            totalDitampilkan.value = totalAnggota;
        }
    }

    requestAnimationFrame(perbaruiFrame);
}

onMounted(() => {
    const totalAnggota = Number(props.sebaranAnggota.total || 0);

    if (!window.IntersectionObserver || !sectionRef.value) {
        totalDitampilkan.value = totalAnggota;
        wilayahTampak.value = true;
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                wilayahTampak.value = true;
                jalankanAnimasiCounter(totalAnggota);
                observer.disconnect();
            }
        },
        { threshold: 0.2 }
    );

    observer.observe(sectionRef.value);
});

watch(
    () => props.sebaranAnggota.total,
    (totalAnggotaBaru) => {
        if (wilayahTampak.value) {
            jalankanAnimasiCounter(Number(totalAnggotaBaru || 0));
        }
    }
);
</script>

<template>
    <section
        id="tentang"
        ref="sectionRef"
        class="relative isolate overflow-hidden border-b-[6px] border-[#0c5138] bg-[#e6f2e9] py-[38px] max-md:py-8"
        data-aos="fade-up"
        data-aos-duration="700"
    >
        <div
            class="animate-float-gentle pointer-events-none absolute -top-[155px] right-[10%] z-0 h-[310px] w-[310px] rounded-full border-2 border-[#e8cf91]/60"
            aria-hidden="true"
        />
        <div
            class="animate-pulse-subtle pointer-events-none absolute -top-[180px] right-[7%] z-0 h-[360px] w-[360px] rounded-full border-2 border-[#c5ddce]/75"
            aria-hidden="true"
        />

        <PageContainer wide class="relative z-10">
            <div
                class="mx-auto grid max-w-[1136px] items-center gap-8 lg:grid-cols-[280px_minmax(0,1fr)_194px] lg:gap-6 max-md:gap-6"
            >
                <div>
                    <p class="mb-1 text-[13px] font-extrabold tracking-[.14em] text-[#b85c0d]">
                        ANGGOTA KAMI
                    </p>
                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <strong class="font-heading text-[38px] leading-none text-[#123d2b] transition-all">
                            {{ totalDitampilkan.toLocaleString("id-ID") }}
                        </strong>
                        <span class="text-[19px] text-[#526d5e]">anggota di 7 wilayah</span>
                    </div>
                </div>

                <ol
                    class="flex min-w-0 items-start gap-1.5 max-lg:flex-wrap"
                    aria-label="Jumlah anggota per wilayah"
                >
                    <li
                        v-for="(wilayah, indeksWilayah) in wilayahAnggota"
                        :key="wilayah.nama"
                        class="min-w-[50px] text-center transition-all duration-700 ease-out"
                        :style="{
                            flexGrow: wilayahTampak ? Math.max(wilayah.jumlah, 1) : 0.2,
                            flexBasis: '0%',
                            transitionDelay: `${indeksWilayah * 80}ms`
                        }"
                    >
                        <div
                            class="group relative flex h-11 items-center justify-center rounded-xl text-base font-extrabold text-white shadow-xs transition-all duration-300 hover:-translate-y-1 hover:shadow-md cursor-default select-none"
                            :class="[
                                wilayah.terbanyak
                                    ? 'bg-[#ed9424] text-[#271b0c] ring-2 ring-orange-400/50 shadow-sm'
                                    : wilayah.warna === 'hijau-muda'
                                    ? 'bg-[#2b9f69] hover:bg-[#238859]'
                                    : 'bg-[#176543] hover:bg-[#218357]',
                                !wilayahTampak ? 'scale-95 opacity-50' : 'scale-100 opacity-100'
                            ]"
                            :aria-label="`${wilayah.jumlah} anggota`"
                            :title="wilayah.nama"
                        >
                            {{ wilayah.jumlah.toLocaleString("id-ID") }}
                        </div>
                        <span class="mt-1.5 block text-sm font-semibold text-[#526d5e] transition-colors">
                            {{ wilayah.angka }}
                        </span>
                    </li>
                </ol>

                <Link
                    :href="`${route('about')}#keanggotaan`"
                    class="group inline-flex min-h-[54px] items-center justify-center gap-3 rounded-[14px] bg-[#ed9424] px-6 text-base font-extrabold text-[#2b1c08] shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#f5a942] hover:shadow-md active:translate-y-0 max-lg:justify-self-start max-md:w-full"
                >
                    <span>Lihat sebaran</span>
                    <ArrowRight class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true" />
                </Link>
            </div>
        </PageContainer>
    </section>
</template>
