<script setup>
import PageContainer from "@/Components/PageContainer.vue";

const logoMeanings = [
    {
        number: "1",
        title: "Jabat Tangan",
        description:
            "memberikan simbol kuatnya jalinan tali “Silaturahmi” sesama Anggota dengan disertai wujud “Kerjasama dan Keakraban” serta ketulusan untuk saling “Memaafkan”.",
    },
    {
        number: "2",
        title: "Bentuk Dasar Lingkaran",
        description:
            "melambangkan  “Persatuan dan Kebersamaan yang Kompak” senantiasa terjalin diantara para Anggota dalam suasana “Guyub-rukun”.",
    },
    {
        number: "3",
        title: "Warna HIJAU pada tulisan Purna Nindya",
        description:
            "diharapkan mampu menumbuhkan motivasi untuk “Hidup Sejahtera,  Stabil dan Berkelanjutan” bagi setiap Anggota dan Organisasi Purna Nindya. ",
    },
    {
        number: "4",
        title: "Warna Oranye",
        description:
            ", menggambarkan adanya “Semangat”  terus-menerus tetap terjaga pada setiap Anggota. ",
    },
];
</script>

<template>
    <section
        id="filosofi"
        class="bg-[#f2f3f1] py-20 max-md:py-14"
    >
        <PageContainer>
            <div class="mb-12 grid items-end gap-6 md:grid-cols-[1.2fr_.8fr]">
                <div data-aos="fade-up" data-aos-duration="700">
                    <span
                        class="inline-flex rounded-full bg-[#ffe2ca] px-3.5 py-1.5 text-xs font-bold tracking-wide text-[#87430a] shadow-xs"
                    >
                        &#9679; BAGIAN 3 • IDENTITAS VISUAL RESMI
                    </span>
                    <h2
                        class="mt-4 font-heading text-3xl font-bold leading-tight tracking-tight text-[#003f24] md:text-[34px]"
                    >
                        Makna Filosofis Logo Purna Nindya
                    </h2>
                </div>
                <p data-aos="fade-up" data-aos-delay="100" data-aos-duration="700" class="text-base leading-relaxed text-[#56635b]">
                    Setiap tarikan garis, lingkaran, dan paduan warna melambangkan jiwa pengabdian,
                    keteguhan karya, dan ikatan silaturahmi yang tak berujung.
                </p>
            </div>

            <div
                data-aos="fade-up"
                data-aos-delay="150"
                data-aos-duration="800"
                class="grid items-center gap-8 rounded-[26px] border border-[#e0e9e2] bg-white p-6 shadow-sm transition-shadow duration-500 hover:shadow-xl md:grid-cols-[.9fr_1.1fr] md:gap-12 md:p-12"
            >
                <div class="flex flex-col items-center justify-center py-4">
                    <div
                        class="group relative grid h-[220px] w-[220px] place-items-center rounded-full border-[6px] border-[#fd9832] shadow-md transition-transform duration-500 hover:scale-105 md:h-[340px] md:w-[340px]"
                    >
                        <div class="animate-rotate-slow pointer-events-none absolute inset-2 rounded-full border-2 border-dashed border-[#9bb6a2]" />
                        <img
                            class="relative z-10 h-[190px] w-[190px] object-contain transition-transform duration-500 ease-out group-hover:scale-105 md:h-[280px] md:w-[280px]"
                            src="/images/Purna%20Nindya%20Connection%20Logo.webp"
                            alt="Logo Purna Nindya"
                        />
                    </div>
                    <p class="mt-6 font-heading text-xl font-bold tracking-wide text-[#003f24]">PURNA NINDYA</p>
                    <p class="mt-1 text-xs font-extrabold tracking-widest text-[#a65c12]">
                        SIMBOL KETEGUHAN &amp; KEHANGATAN
                    </p>
                </div>
                <div class="divide-y divide-[#e4ece6]">
                    <article
                        v-for="(meaning, index) in logoMeanings"
                        :key="meaning.number"
                        data-aos="fade-up"
                        :data-aos-delay="200 + index * 90"
                        class="group flex gap-4 py-5 first:pt-0 last:pb-0 transition-transform duration-300 hover:translate-x-1.5"
                    >
                        <span
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white shadow-xs transition-all duration-300 group-hover:scale-110 group-hover:bg-[#146b46]"
                        >
                            {{ meaning.number }}
                        </span>
                        <div>
                            <h3 class="font-heading text-lg font-bold text-[#06472e] transition-colors duration-200 group-hover:text-[#176a47]">
                                {{ meaning.title }}
                                <span
                                    v-if="meaning.color"
                                    class="ml-1 inline-block h-3.5 w-3.5 rounded-full align-middle shadow-xs"
                                    :style="{ backgroundColor: meaning.color }"
                                />
                                <small
                                    v-if="meaning.color"
                                    class="ml-1 text-xs font-medium text-[#68746c]"
                                >
                                    {{ meaning.color.toUpperCase() }}
                                </small>
                            </h3>
                            <p class="mt-1 text-sm leading-relaxed text-[#59645d]">
                                {{ meaning.description }}
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </PageContainer>
    </section>
</template>
