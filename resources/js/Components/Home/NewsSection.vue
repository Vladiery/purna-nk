<script setup>
import { ChevronLeft, ChevronRight } from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";
</script>

<template>
    <section
        id="berita"
        class="min-h-[590px] bg-[linear-gradient(to_bottom,#176543_0%,#176543_45%,#f2f3f1_45%,#f2f3f1_100%)] py-16 max-md:min-h-0 max-md:py-11"
    >
        <PageContainer>
            <div
                class="mb-6 flex items-end justify-between gap-5 max-md:mb-4 max-md:flex-col max-md:items-start"
            >
                <div>
                    <h2
                        class="font-heading mb-1 text-3xl font-extrabold tracking-tight text-white max-md:text-2xl"
                    >
                        Berita Terkini
                    </h2>
                    <p class="max-w-2xl text-base leading-relaxed text-white/85">
                        Informasi resmi, doa bersama kepedulian sesama rekan purnatugas, serta
                        agenda silaturahmi tahun berjalan.
                    </p>
                </div>
                <a
                    class="inline-flex min-h-11 items-center justify-center rounded-full bg-white px-5 text-base font-bold text-[#286b48] transition hover:-translate-y-0.5"
                    href="#berita"
                    >Arsip Seluruh Warta &#8599;</a
                >
            </div>

            <article
                class="grid min-h-[420px] grid-cols-[58%_42%] overflow-hidden rounded-3xl border border-[#e4e8e4] bg-white shadow-xl max-md:grid-cols-1"
            >
                <div
                    class="relative grid min-h-[420px] place-items-center bg-[linear-gradient(150deg,#9db4a6,#6a8075_48%,#161d19)] max-md:min-h-[260px]"
                >
                    <span
                        class="absolute top-5 left-5 rounded-full bg-white/90 px-3 py-2 text-sm font-extrabold text-[#475a4f]"
                        >PEDULI SESAMA &#183; 4 MIN BACA</span
                    >
                    <span
                        class="absolute top-5 right-5 rounded-full bg-black/40 px-3 py-2 text-sm font-bold text-white"
                        >20 Mei 2025</span
                    >
                    <div
                        class="flex h-[90px] w-[90px] flex-col items-center justify-center gap-2 rounded-full bg-white/10 text-4xl text-white/60"
                    >
                        &#9825;
                        <small class="text-sm">Bersama dalam kepedulian</small>
                    </div>
                </div>
                <div class="flex flex-col gap-3 p-5">
                    <div class="flex justify-between gap-3 text-sm text-[#79837c]">
                        <b class="text-[#d94b40]">&#8857; WARTA DUKA CITA &#183; RESMI</b>
                        <time>24 Mei 2025</time>
                    </div>
                    <h3 class="font-heading mt-2 text-xl leading-snug font-bold">------</h3>
                    <p class="text-base leading-relaxed text-[#69746d]">
                        Innalillahi wa inna ilaihi raji&#39;un. Keluarga besar Paguyuban Purna
                        Nindya Karya menyampaikan belasungkawa mendalam atas wafatnya senior teladan
                        kita di TPU Tanah Kusir.
                    </p>
                    <div class="mt-3 rounded-xl bg-[#f1f5f1] p-3 text-base text-[#42564a]">
                        &#8982; Rumah Duka: Jl. Cempaka Putih Timur No. 14, Jakarta Pusat
                    </div>
                    <div class="mt-auto flex items-center gap-3 border-t border-[#edf0ed] pt-4">
                        <span
                            class="grid h-9 w-9 place-items-center rounded-full border-2 border-[#dcebe0] bg-[#176343] text-sm text-white"
                            >SP</span
                        >
                        <span
                            ><b class="block text-base">Sekretariat Pusat</b
                            ><small class="mt-1 block text-sm text-[#79837c]"
                                >Admin Hubungan Anggota</small
                            ></span
                        >
                        <a
                            class="ml-auto rounded-full bg-[#f1f5f1] px-3 py-2 text-sm text-[#32734f]"
                            href="#kontak"
                            >Detail Warta &#8599;</a
                        >
                    </div>
                </div>
            </article>

            <div class="mt-6 flex items-center justify-center gap-3">
                <button
                    class="grid h-9 w-9 place-items-center rounded-full border border-[#d8e1da] bg-white text-[#176543] shadow-sm transition hover:bg-[#eaf6ec]"
                    type="button"
                    aria-label="Berita sebelumnya"
                >
                    <ChevronLeft class="h-5 w-5" />
                </button>
                <div class="flex items-center gap-1 rounded-full bg-[#aeb7b1] px-2 py-1">
                    <button
                        class="h-2 w-6 rounded-full bg-orange-400/75"
                        aria-label="Halaman berita 1"
                    ></button>
                    <button
                        class="h-2 w-2 rounded-full bg-white"
                        aria-label="Halaman berita 2"
                    ></button>
                    <button
                        class="h-2 w-2 rounded-full bg-white"
                        aria-label="Halaman berita 3"
                    ></button>
                </div>
                <span class="rounded-full bg-[#aeb7b1] px-3 py-1 text-sm tracking-widest text-white"
                    >01 / 03</span
                >
                <button
                    class="grid h-9 w-9 place-items-center rounded-full border border-[#d8e1da] bg-white text-[#176543] shadow-sm transition hover:bg-[#eaf6ec]"
                    type="button"
                    aria-label="Berita berikutnya"
                >
                    <ChevronRight class="h-5 w-5" />
                </button>
            </div>
        </PageContainer>
    </section>
</template>
