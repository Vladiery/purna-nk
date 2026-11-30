<script setup>
import HeroHalamanPublik from "@/Components/Umum/HeroHalamanPublik.vue";
</script>

<template>
    <HeroHalamanPublik
        :breadcrumbs="[
            { label: 'Beranda', href: '/' },
            { label: 'Profil' },
            { label: 'Tentang Purna Nindya' },
        ]"
        title="Perkumpulan Purna Bakti Nindya Karya"
        description="Perkumpulan Purna Bakti Nindya Karya (&ldquo;Purna Nindya&rdquo;) didirikan oleh Keluarga Besar mantan Karyawan dan Karyawati yang telah memasuki masa pensiun dari PT Nindya Karya atau pernah bekerja di PT Nindya Karya selama kurun waktu tertentu, untuk kegiatan berkomunikasi dan bersilaturahmi, sebagaimana ditetapkan dalam Anggaran Dasar dan Anggaran Rumah Tangga Perkumpulan."
    >
        <template #actions>
            <a
                class="inline-flex items-center gap-2 rounded-full bg-[#ef971f] px-6 py-3 text-sm font-extrabold text-[#172b20] transition duration-300 hover:-translate-y-0.5 hover:bg-[#ffc16b] hover:shadow-lg hover:shadow-black/20"
                href="#organisasi"
            >
                Kenali pengurus <span aria-hidden="true">&rarr;</span>
            </a>
            <a
                class="inline-flex items-center rounded-full border border-white/25 bg-white/5 px-6 py-3 text-sm font-bold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-white/15"
                href="#keanggotaan"
            >
                Jejak keanggotaan
            </a>
        </template>
    </HeroHalamanPublik>
</template>
