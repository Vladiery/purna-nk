<script setup>
import PageContainer from "@/Components/PageContainer.vue";

const logoMeanings = [
    {
        number: "1",
        title: "Jabat Tangan & Gunung",
        description:
            "Persaudaraan abadi yang tak pernah putus, serta kokohnya karya konstruksi yang telah dibangun para purnakarya untuk kemajuan negeri.",
    },
    {
        number: "2",
        title: "Lingkaran Emas Melingkar",
        description:
            "Silaturahmi tanpa ujung, kebulatan tekad, dan integritas yang kokoh, serta kehormatan di masa usia emas.",
    },
    {
        number: "3",
        title: "Warna Hijau Nindya",
        color: "#003f24",
        description:
            "Kejayaan dan loyalitas BUMN, ketenangan dan dedikasi, serta ketenangan batin di masa pensiun.",
    },
    {
        number: "4",
        title: "Warna Oranye Emas",
        color: "#fd9832",
        description:
            "Semangat hidup yang tak kunjung padam, optimisme di masa purna dinas, kehangatan kekeluargaan, dan kearifan senior bagi generasi muda.",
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
                <div>
                    <span
                        class="inline-flex rounded-full bg-[#ffe2ca] px-3 py-1.5 text-xs font-bold tracking-wide text-[#87430a]"
                    >
                        &#9679; BAGIAN 3 • IDENTITAS VISUAL RESMI
                    </span>
                    <h2
                        class="mt-4 font-heading text-3xl font-bold leading-tight tracking-tight text-[#003f24] md:text-[34px]"
                    >
                        Makna Filosofis Logo Purna Nindya
                    </h2>
                </div>
                <p class="text-base leading-relaxed text-[#56635b]">
                    Setiap tarikan garis, lingkaran, dan paduan warna melambangkan jiwa pengabdian,
                    keteguhan karya, dan ikatan silaturahmi yang tak berujung.
                </p>
            </div>

            <div
                class="grid items-center gap-8 rounded-[26px] border border-[#e0e9e2] bg-white p-8 shadow-sm md:grid-cols-[.9fr_1.1fr] md:gap-12 md:p-12"
            >
                <div class="flex flex-col items-center justify-center py-4">
                    <div
                        class="relative grid h-64 w-64 place-items-center rounded-full border-[6px] border-[#fd9832] before:absolute before:inset-2 before:rounded-full before:border-2 before:border-dashed before:border-[#b9c9bd] md:h-[280px] md:w-[280px]"
                    >
                        <span
                            class="absolute -top-2 left-1/2 grid h-8 w-8 -translate-x-1/2 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white"
                            >1</span
                        >
                        <span
                            class="absolute -right-3 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white"
                            >2</span
                        >
                        <span
                            class="absolute bottom-2 left-5 grid h-8 w-8 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white"
                            >3</span
                        >
                        <span
                            class="absolute bottom-2 right-5 grid h-8 w-8 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white"
                            >4</span
                        >
                        <div
                            class="grid h-32 w-32 place-items-center rounded-full bg-[#f7f8f5] shadow-inner md:h-36 md:w-36"
                        >
                            <div
                                class="grid h-24 w-24 place-items-center rounded-full border border-[#ead8a5] bg-white text-center shadow-sm md:h-28 md:w-28"
                            >
                                <span
                                    class="font-heading text-4xl font-bold leading-none text-[#cf8a2b]"
                                    >PN</span
                                >
                                <span
                                    class="-mt-7 text-[10px] font-extrabold tracking-[.2em] text-[#176543]"
                                    >PURNA<br />NINDYA</span
                                >
                            </div>
                        </div>
                        <span
                            class="absolute left-[12%] top-[28%] h-8 w-px rotate-[-42deg] bg-[#003f24]"
                        />
                        <span
                            class="absolute right-[12%] top-[28%] h-8 w-px rotate-[42deg] bg-[#003f24]"
                        />
                        <span
                            class="absolute bottom-[28%] left-[12%] h-8 w-px rotate-[42deg] bg-[#003f24]"
                        />
                        <span
                            class="absolute bottom-[28%] right-[12%] h-8 w-px rotate-[-42deg] bg-[#003f24]"
                        />
                    </div>
                    <p class="mt-6 font-heading text-xl font-bold text-[#003f24]">PURNA NINDYA</p>
                    <p class="mt-1 text-xs font-extrabold tracking-wide text-[#a65c12]">
                        SIMBOL KETEGUHAN &amp; KEHANGATAN
                    </p>
                </div>
                <div class="divide-y divide-[#e4ece6]">
                    <article
                        v-for="meaning in logoMeanings"
                        :key="meaning.number"
                        class="flex gap-4 py-5 first:pt-0 last:pb-0"
                    >
                        <span
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white"
                            >{{ meaning.number }}</span
                        >
                        <div>
                            <h3 class="font-heading text-lg font-bold text-[#06472e]">
                                {{ meaning.title }}
                                <span
                                    v-if="meaning.color"
                                    class="ml-1 inline-block h-3.5 w-3.5 rounded-full align-middle"
                                    :style="{ backgroundColor: meaning.color }"
                                />
                                <small
                                    v-if="meaning.color"
                                    class="ml-1 text-xs font-medium text-[#68746c]"
                                    >{{ meaning.color.toUpperCase() }}</small
                                >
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
