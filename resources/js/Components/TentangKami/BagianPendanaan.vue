<script setup>
import PageContainer from "@/Components/PageContainer.vue";

const sumberPendanaan = [
    {
        nomor: "1",
        posisiDiagram: 56,
        judul: "Sumbangan Sukarela",
        keterangan:
            "Dari semua unsur perkumpulan: Pelindung, Dewan Penasihat, Dewan Pembina, dan segenap Anggota.",
    },
    {
        nomor: "2",
        posisiDiagram: 168,
        judul: "Donasi Pihak Lain",
        keterangan:
            "Donasi dari pihak lain yang menaruh minat terhadap kegiatan perkumpulan.",
    },
    {
        nomor: "3",
        posisiDiagram: 280,
        judul: "Hasil Unit Usaha",
        keterangan:
            "Hasil usaha dari unit usaha perkumpulan yang sah, diatur tersendiri, dan tidak bertentangan dengan AD/ART.",
    },
];
</script>

<template>
    <section id="pendanaan" class="bg-[#f2f3f1] py-20 max-md:py-12">
        <PageContainer>
            <div class="grid items-start gap-8 lg:grid-cols-[1.1fr_.9fr] lg:gap-8">
                <div class="pl-4 md:pl-10">
                    <p class="mb-1 text-xs font-extrabold tracking-[.18em] text-[#b45309]">
                        TENTANG KAMI
                    </p>
                    <h2 class="font-heading mb-6 text-4xl font-bold text-[#174e37] max-md:text-3xl">
                        Sumber Pendanaan
                    </h2>

                    <ol class="divide-y divide-dashed divide-[#cbd5ce]">
                        <li
                            v-for="sumber in sumberPendanaan"
                            :key="sumber.nomor"
                            class="grid grid-cols-[40px_1fr] items-start gap-4 py-5 first:pt-0 last:pb-0 lg:min-h-[112px] lg:py-4"
                        >
                            <span
                                class="font-heading mt-1 text-4xl leading-none font-bold text-[#b45309]"
                            >
                                {{ sumber.nomor }}
                            </span>
                            <div>
                                <h3 class="text-xl font-extrabold text-[#174e37]">
                                    {{ sumber.judul }}
                                </h3>
                                <p class="mt-1 text-lg leading-relaxed text-[#66716a]">
                                    {{ sumber.keterangan }}
                                </p>
                            </div>
                        </li>
                    </ol>
                </div>

                <div class="mx-auto w-full max-w-[400px] lg:mt-[90px] lg:translate-x-10 lg:self-start">
                    <svg
                        class="h-auto w-full"
                        viewBox="0 0 350 336"
                        role="img"
                        aria-labelledby="diagram-pendanaan-title"
                    >
                        <title id="diagram-pendanaan-title">
                            Tiga sumber pendanaan mengalir ke kas perkumpulan
                        </title>
                        <defs>
                            <pattern
                                id="pola-kas"
                                width="12"
                                height="12"
                                patternTransform="rotate(45)"
                                patternUnits="userSpaceOnUse"
                            >
                                <rect width="12" height="12" fill="#17583e" />
                                <path d="M0 0v12" stroke="#80a48d" stroke-opacity=".38" />
                            </pattern>
                        </defs>

                        <path
                            d="M67 56 L225 168 M67 168 H225 M67 280 L225 168"
                            fill="none"
                            stroke="#d68c2c"
                            stroke-dasharray="1 6"
                            stroke-linecap="round"
                            stroke-width="2"
                        />

                        <g v-for="sumber in sumberPendanaan" :key="`diagram-${sumber.nomor}`">
                            <circle
                                :cy="sumber.posisiDiagram"
                                cx="45"
                                r="22"
                                fill="#fff"
                                stroke="#31805b"
                                stroke-width="2.5"
                            />
                            <text
                                x="45"
                                :y="sumber.posisiDiagram"
                                fill="#b45309"
                                font-family="Georgia, serif"
                                font-size="18"
                                text-anchor="middle"
                                dominant-baseline="central"
                            >
                                {{ sumber.nomor }}
                            </text>
                        </g>

                        <circle cx="225" cy="168" r="56" fill="url(#pola-kas)" />
                        <circle cx="225" cy="168" r="56" fill="none" stroke="#e49a36" stroke-width="3.5" />
                        <text
                            x="225"
                            y="162"
                            fill="#fff"
                            font-family="Georgia, serif"
                            font-size="17"
                            text-anchor="middle"
                        >
                            Kas
                        </text>
                        <text
                            x="225"
                            y="185"
                            fill="#fff"
                            font-family="Georgia, serif"
                            font-size="15"
                            text-anchor="middle"
                        >
                            Perkumpulan
                        </text>
                    </svg>
                </div>
            </div>
        </PageContainer>
    </section>
</template>
