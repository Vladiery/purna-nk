<script setup>
import PageContainer from "@/Components/PageContainer.vue";
import { Flower2, Handshake, HeartPulse, Store, Users } from "@lucide/vue";

const programs = [
    {
        number: "01",
        title: "Reuni / Silaturahmi / Wisata",
        description: "Menjaga kebersamaan antaranggota.",
        icon: Users,
        tone: "sage",
    },
    {
        number: "02",
        title: "Santunan Menderita Sakit",
        description: "Bantuan bagi anggota yang sedang sakit.",
        icon: HeartPulse,
        tone: "charcoal",
    },
    {
        number: "03",
        title: "Temu Silaturahmi & Reuni Wilayah",
        description: "Agenda berkala untuk mempererat hubungan antarwilayah.",
        icon: Handshake,
        tone: "featured",
        featured: true,
    },
    {
        number: "04",
        title: "Santunan Kematian (Uang Duka)",
        description: "Dukungan bagi keluarga anggota yang berduka.",
        icon: Flower2,
        tone: "charcoal",
    },
    {
        number: "05",
        title: "Pendirian Unit Bisnis",
        description: "Memperkuat kemandirian ekonomi paguyuban.",
        icon: Store,
        tone: "sage",
    },
];
</script>

<template>
    <section
        id="program"
        class="bg-brand-page relative overflow-hidden py-[72px] max-md:py-14"
    >
        <PageContainer>
            <div class="relative z-10 text-center">
                <span
                    class="inline-block rounded-full border border-[#f1ddc7] bg-[#f8eee2] px-3 py-2 text-sm font-extrabold tracking-wide text-[#e78b25]"
                    >&#10022; FOKUS &amp; REALISASI PAGUYUBAN</span
                >
                <h2
                    class="font-heading mx-auto mt-4 max-w-3xl text-[clamp(27px,3vw,38px)] leading-tight font-extrabold tracking-tight"
                >
                    5 Program Kerja Utama Purna Nindya
                </h2>
                <p class="mx-auto mt-2 max-w-2xl text-base leading-relaxed text-[#717a74]">
                    Mewujudkan kesejahteraan, silaturahmi, dan kesinambungan pengabdian bagi seluruh
                    insan purnatugas PT Nindya Karya.
                </p>
            </div>

            <div
                class="relative mx-auto mt-6 flex min-h-[470px] items-center justify-center gap-3 max-md:grid max-md:min-h-0 max-md:grid-cols-2 max-md:gap-3"
            >
                <div
                    class="absolute h-[390px] w-[min(560px,55%)] rounded-[44px] bg-[#a96532] bg-[url('/batik-program.svg')] bg-repeat shadow-lg max-md:hidden"
                ></div>
                <article
                    v-for="program in programs"
                    :key="program.number"
                    class="group relative z-10 flex h-[310px] w-[18%] flex-col items-center justify-center overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-b px-3 py-5 text-center text-white shadow-lg transition duration-300 hover:-translate-y-2 hover:border-[#d99132] hover:shadow-2xl max-md:h-[250px] max-md:w-full max-md:rounded-[18px] max-md:px-2 max-md:py-3"
                    :class="
                        program.featured
                            ? 'h-[420px] border-2 border-[#d99132] from-[#263b2f] to-[#101e17] max-md:col-span-2 max-md:h-[250px] max-md:w-full'
                            : program.tone === 'charcoal'
                              ? 'to-brand-charcoal-dark from-[#3c4540]'
                              : 'to-brand-charcoal from-[#46544d]'
                    "
                >
                    <span
                        class="pointer-events-none absolute -top-4 -right-2 text-7xl font-black text-white/5 select-none"
                        >{{ program.number }}</span
                    >
                    <span
                        class="relative z-10 mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#d99132]/15 text-[#f0aa50] ring-1 ring-[#d99132]/30"
                        ><component
                            :is="program.icon"
                            class="h-6 w-6"
                    /></span>
                    <h3
                        class="font-heading relative z-10 text-[clamp(16px,1.55vw,20px)] leading-snug font-semibold max-md:text-base"
                        :class="
                            program.featured ? 'text-[clamp(20px,2vw,27px)] max-md:text-[21px]' : ''
                        "
                    >
                        {{ program.title }}
                    </h3>
                    <p class="relative z-10 mt-3 text-base leading-relaxed text-white/70">
                        {{ program.description }}
                    </p>
                </article>
            </div>
        </PageContainer>
    </section>
</template>
