<script setup>
import { Link } from "@inertiajs/vue3";
import { ArrowRight } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";
import { Flower2, Handshake, HeartPulse, ShieldCheck } from "@lucide/vue";

const programKerja = [
    {
        number: "01",
        title: "Kompensasi Iuran BPJS Kesehatan",
        icon: ShieldCheck,
    },
    {
        number: "02",
        title: "Santunan Anggota Sakit",
        icon: HeartPulse,
    },
    {
        number: "03",
        title: "Reuni, Silaturahmi, dan Wisata",
        icon: Handshake,
        featured: true,
    },
    {
        number: "04",
        title: "Santunan Kematian (Uang Duka)",
        icon: Flower2,
    },
];
</script>

<template>
    <section
        id="program"
        class="bg-brand-page relative overflow-hidden py-[72px] max-md:py-14"
    >
        <PageContainer>
            <div class="relative z-10 text-center" data-aos="fade-up" data-aos-duration="700">
                <span
                    class="inline-block rounded-full border border-[#f1ddc7] bg-[#f8eee2] px-3.5 py-2 text-sm font-extrabold tracking-wide text-[#e78b25] shadow-xs transition-transform duration-300 hover:scale-105"
                >
                    &#10022; FOKUS &amp; REALISASI PAGUYUBAN
                </span>
                <h2
                    class="font-heading mx-auto mt-4 max-w-3xl text-[clamp(27px,3vw,38px)] leading-tight font-extrabold tracking-tight text-[#143d2b]"
                >
                    4 Program Kerja Utama Purna Nindya
                </h2>
                <p class="mx-auto mt-2 max-w-2xl text-base leading-relaxed text-[#717a74]">
                    Mewujudkan Kesejahteraan dan Semangat Kebersamaan dalam kesinambungan Silaturahmi bagi insan Purna Bakti PT Nindya Karya.
                </p>
            </div>

            <div
                class="relative mx-auto mt-8 flex min-h-[390px] items-center justify-center gap-3.5 max-md:grid max-md:min-h-0 max-md:grid-cols-2 max-md:gap-3"
            >
                <div
                    class="absolute h-[390px] w-[min(560px,55%)] rounded-[44px] bg-[#d2e7d9]/80 shadow-md backdrop-blur-sm max-md:hidden"
                    aria-hidden="true"
                ></div>

                <article
                    v-for="(program, urutan) in programKerja"
                    :key="program.number"
                    data-aos="fade-up"
                    :data-aos-delay="urutan * 120"
                    data-aos-duration="750"
                    class="group relative z-10 flex h-[310px] w-[18%] flex-col items-center justify-center overflow-hidden rounded-[22px] border border-white/15 bg-gradient-to-b px-3.5 py-5 text-center text-white shadow-lg transition-all duration-500 ease-out hover:-translate-y-3 hover:border-white/40 hover:shadow-2xl hover:shadow-emerald-950/30 max-md:h-[250px] max-md:w-full max-md:rounded-[18px] max-md:px-2 max-md:py-3"
                    :class="
                        program.featured
                            ? 'from-[#14583d] to-[#073a2b] ring-1 ring-white/20'
                            : 'from-[#24875b] to-[#0e573b]'
                    "
                >
                    <span
                        class="pointer-events-none absolute -top-4 -right-2 select-none text-7xl font-black text-white/5 transition-all duration-500 ease-out group-hover:translate-x-1 group-hover:-translate-y-1 group-hover:text-white/15"
                    >
                        {{ program.number }}
                    </span>

                    <span
                        class="relative z-10 mb-4 flex h-[52px] w-[52px] items-center justify-center rounded-full bg-[#d99132]/15 text-[#f0aa50] ring-1 ring-[#d99132]/40 shadow-inner transition-all duration-300 ease-out group-hover:scale-110 group-hover:bg-[#d99132]/30 group-hover:text-white group-hover:shadow-md"
                    >
                        <component
                            :is="program.icon"
                            class="h-6 w-6 transition-transform duration-300 group-hover:scale-105"
                        />
                    </span>

                    <h3
                        class="font-heading relative z-10 text-[clamp(16px,1.55vw,20px)] leading-snug font-semibold text-white transition-colors duration-300 group-hover:text-amber-100 max-md:text-base"
                        :class="
                            program.featured ? 'text-[clamp(20px,2vw,27px)] font-bold max-md:text-[21px]' : ''
                        "
                    >
                        {{ program.title }}
                    </h3>
                </article>
            </div>

            <div class="relative z-10 mt-6 flex justify-center" data-aos="fade-up" data-aos-delay="400" data-aos-duration="600">
                <Link
                    :href="`${route('about')}#program-kerja`"
                    class="group inline-flex items-center gap-2 rounded-xl border-2 border-[#176543] bg-transparent px-6 py-3 text-sm font-bold text-[#176543] shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#176543] hover:text-white hover:shadow-md active:translate-y-0"
                >
                    <span>Baca selengkapnya</span>
                    <ArrowRight class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true" />
                </Link>
            </div>
        </PageContainer>
    </section>
</template>
