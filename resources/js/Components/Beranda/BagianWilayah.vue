<script setup>
import { BadgeCheck, MapPin, Network, Users } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";

const stats = [
    {
        value: "3.450+",
        label: "ANGGOTA TERDAFTAR",
        description: "Purnakarya terdata resmi dalam paguyuban nasional.",
        icon: Users,
        accent: "green",
    },
    {
        value: "8 Korwil",
        label: "REGIONAL AKTIF",
        description: "Kepengurusan aktif lintas pulau dan provinsi.",
        icon: Network,
        accent: "orange",
    },
    {
        value: "92%",
        label: "TINGKAT PARTISIPASI",
        description: "Kehadiran dalam agenda temu tahunan dan silaturahmi.",
        icon: BadgeCheck,
        accent: "green",
    },
    {
        value: "34 Posko",
        label: "TITIK SILATURAHMI",
        description: "Cabang posko komunikasi dan layanan sosial sesama anggota.",
        icon: MapPin,
        accent: "orange",
    },
];

const regions = [
    {
        name: "Korwil I: DKI Jakarta & Banten",
        total: "980+ Anggota (28%)",
        percent: "84%",
        tone: "green",
    },
    { name: "Korwil II: Jawa Barat", total: "720+ Anggota (21%)", percent: "72%", tone: "green" },
    {
        name: "Korwil III: Jawa Tengah & DIY",
        total: "610+ Anggota (18%)",
        percent: "58%",
        tone: "orange",
    },
    {
        name: "Korwil IV: Jawa Timur & Bali-Nusa",
        total: "540+ Anggota (16%)",
        percent: "48%",
        tone: "orange",
    },
    {
        name: "Korwil V: Sumatra Bagian Utara & Selatan",
        total: "320+ Anggota (9%)",
        percent: "37%",
        tone: "green",
    },
    {
        name: "Korwil VI: Kalimantan & Sulawesi",
        total: "180+ Anggota (5%)",
        percent: "22%",
        tone: "green",
    },
    {
        name: "Korwil VII: Maluku & Papua",
        total: "100+ Anggota (3%)",
        percent: "13%",
        tone: "orange",
    },
];
</script>

<template>
    <section
        id="tentang"
        class="bg-brand-page pb-10"
    >
        <PageContainer>
            <div class="text-center">
                <span
                    class="inline-block rounded-full border border-brand-orange-border bg-brand-orange-pale px-3 py-2 text-sm font-extrabold tracking-wide text-brand-orange-mid"
                    >&#10022; DISTRIBUSI &amp; JANGKAUAN WILAYAH</span
                >
                <h2
                    class="mx-auto mt-4 max-w-3xl font-heading text-[clamp(27px,3vw,38px)] font-extrabold leading-tight tracking-tight"
                >
                    Sebaran Anggota Purna Nindya di Seluruh Indonesia
                </h2>
            </div>

            <div
                class="my-11 grid grid-cols-2 gap-px overflow-hidden border border-brand-gray-border-soft bg-white max-md:my-8 md:grid-cols-4 md:gap-0"
            >
                <article
                    v-for="(stat, index) in stats"
                    :key="stat.label"
                    class="relative flex min-h-[124px] items-start gap-3 bg-white p-3 text-brand-green-ink-charcoal max-md:min-h-[110px] max-md:gap-2 max-md:px-2 md:bg-transparent"
                >
                    <component
                        :is="stat.icon"
                        class="h-11 w-11 shrink-0 rounded-xl bg-brand-green-surface-alt p-2 text-brand-green-bright max-md:h-[34px] max-md:w-[34px]"
                        :class="
                            stat.accent === 'orange'
                                ? 'bg-brand-orange-faint text-brand-orange-soft'
                                : ''
                        "
                    />
                    <div>
                        <strong class="block text-2xl leading-tight max-md:text-lg">{{
                            stat.value
                        }}</strong
                        ><b class="block text-sm text-brand-sage-deep">{{ stat.label }}</b>
                        <p class="mt-1 text-sm leading-snug text-brand-sage-gray-alt">
                            {{ stat.description }}
                        </p>
                    </div>
                    <span
                        v-if="index < stats.length - 1"
                        aria-hidden="true"
                        class="absolute right-[8%] top-0 hidden h-[125%] w-px origin-top -rotate-[27deg] bg-brand-green-border-light md:block"
                    />
                </article>
            </div>

            <div
                class="rounded-2xl border border-brand-gray-border-pale bg-white p-6 text-brand-green-ink-charcoal shadow-md max-md:px-4"
            >
                <h3
                    class="mb-6 border-b border-brand-gray-surface-soft pb-4 font-heading text-lg font-bold"
                >
                    Rincian Sebaran Berdasarkan Koordinator Wilayah (Korwil)
                </h3>
                <div class="grid grid-cols-2 gap-x-8 gap-y-5 max-md:grid-cols-1">
                    <div
                        v-for="region in regions"
                        :key="region.name"
                        class="last:col-span-full"
                    >
                        <div
                            class="mb-2 flex items-center justify-between gap-2 max-md:flex-col max-md:items-start"
                        >
                            <b class="flex items-center gap-2 text-base"
                                ><i
                                    class="h-2 w-2 rounded-full"
                                    :class="
                                        region.tone === 'orange'
                                            ? 'bg-brand-orange-bright'
                                            : 'bg-brand-region-green'
                                    "
                                />{{ region.name }}</b
                            >
                            <strong
                                class="whitespace-nowrap text-sm"
                                :class="
                                    region.tone === 'orange'
                                        ? 'text-brand-orange-darkish'
                                        : 'text-brand-green-mid'
                                "
                                >{{ region.total }}</strong
                            >
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-brand-green-surface-light">
                            <span
                                class="block h-full rounded-full"
                                :class="
                                    region.tone === 'orange'
                                        ? 'bg-brand-orange-bright'
                                        : 'bg-brand-region-green'
                                "
                                :style="{ width: region.percent }"
                            />
                        </div>
                    </div>
                </div>
                <div
                    class="mt-6 flex items-center justify-between gap-5 border-t border-brand-gray-surface-soft pt-4 max-md:flex-col max-md:items-start"
                >
                    <p class="text-base text-brand-sage-gray">
                        <b class="text-brand-orange-mid">&#9432;</b> Perubahan domisili atau
                        koordinasi perwakilan daerah dapat dilaporkan melalui sekretariat Korwil.
                    </p>
                    <a
                        class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-full bg-brand-orange px-5 text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-brand-orange-dark max-md:w-full max-md:whitespace-normal"
                        href="#kontak"
                        >Lihat Direktori Korwil &amp; Kontak Pengurus Wilayah &#8599;</a
                    >
                </div>
            </div>
        </PageContainer>
    </section>
</template>
