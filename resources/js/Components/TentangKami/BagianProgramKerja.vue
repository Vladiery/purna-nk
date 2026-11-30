<script setup>
import PageContainer from "@/Components/PageContainer.vue";
import { Activity, Heart, ShieldCheck, UsersRound } from "@lucide/vue";

const programKerja = [
    { nomor: "01", judul: "Kompensasi Iuran BPJS Kesehatan", deskripsi: "Memberikan kompensasi setoran iuran BPJS Kesehatan bagi anggota perkumpulan secara konsisten setiap bulan, sesuai dengan kemampuan keuangan perkumpulan.", ikon: ShieldCheck },
    { nomor: "02", judul: "Santunan Kematian (Uang Duka)", deskripsi: "Memberikan bantuan santunan kematian kepada ahli waris anggota perkumpulan yang meninggal dunia, sesuai dengan kemampuan keuangan perkumpulan.", ikon: Heart },
    { nomor: "03", judul: "Santunan Anggota Sakit", deskripsi: "Memberikan bantuan berupa santunan bagi anggota perkumpulan yang sedang menderita sakit, sesuai dengan kemampuan keuangan perkumpulan.", ikon: Activity },
    { nomor: "04", judul: "Reuni, Silaturahmi, dan Wisata", deskripsi: "Menyelenggarakan acara reuni, silaturahmi, dan wisata sesuai dengan kondisi keuangan perkumpulan.", ikon: UsersRound },
];
</script>

<template>
    <section id="program-kerja" class="relative isolate overflow-hidden bg-[linear-gradient(125deg,#063e2a_0%,#0b5b3d_60%,#07432f_100%)] py-[82px] before:pointer-events-none before:absolute before:inset-0 before:bg-[linear-gradient(45deg,transparent_48%,rgba(255,255,255,0.12)_49%,rgba(255,255,255,0.12)_51%,transparent_52%),linear-gradient(-45deg,transparent_48%,rgba(255,255,255,0.12)_49%,rgba(255,255,255,0.12)_51%,transparent_52%)] before:bg-[length:22px_22px] before:opacity-25 max-md:py-14">
        <span class="pointer-events-none absolute -left-16 top-20 h-72 w-72 rounded-full border border-white/10" aria-hidden="true" />
        <span class="pointer-events-none absolute right-[8%] top-10 h-52 w-52 rounded-full border border-[#f2d09c]/40" aria-hidden="true" />
        <PageContainer class="relative z-10">
            <div class="mx-auto grid max-w-[1090px] items-start gap-12 md:grid-cols-[285px_minmax(0,1fr)] md:gap-20">
                <div class="pt-2" data-aos="fade-up" data-aos-duration="700">
                    <p class="mb-2 text-[12px] font-extrabold tracking-[.16em] text-[#ffd18a]">YANG KAMI LAKUKAN</p>
                    <h2 class="font-heading text-[38px] font-bold leading-[1.05] text-white max-md:text-3xl">Program Kerja</h2>
                    <span class="mt-4 block h-1 w-12 rounded-full bg-[#ef971f]" />
                    <p class="mt-5 max-w-[270px] text-base leading-[1.7] text-white/75">Empat program untuk menjaga kebersamaan dan kepedulian antaranggota, sesuai kemampuan keuangan perkumpulan.</p>
                </div>
                <ol class="border-y border-dashed border-white/20">
                    <li v-for="(program, index) in programKerja" :key="program.nomor" data-aos="fade-up" :data-aos-delay="100 + index * 90" class="group grid grid-cols-[42px_42px_minmax(0,1fr)] items-center gap-4 py-5 transition-all duration-300 hover:translate-x-2 max-sm:grid-cols-[30px_38px_minmax(0,1fr)] max-sm:gap-2.5">
                        <span class="font-heading text-2xl font-bold text-[#ef971f] transition-transform duration-300 group-hover:scale-110">{{ program.nomor }}</span>
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-[#8ce7b6] transition-all duration-300 group-hover:scale-110 group-hover:bg-white/20 group-hover:text-white group-hover:shadow-lg group-hover:shadow-black/10 max-sm:h-9 max-sm:w-9"><component :is="program.ikon" class="h-[18px] w-[18px]" aria-hidden="true" /></span>
                        <div><h3 class="text-[17px] font-bold leading-snug text-white transition-colors duration-200 group-hover:text-[#ffd18a]">{{ program.judul }}</h3><p class="mt-1 text-sm leading-[1.6] text-white/75">{{ program.deskripsi }}</p></div>
                    </li>
                </ol>
            </div>
        </PageContainer>
    </section>
</template>
