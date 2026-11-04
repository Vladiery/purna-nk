<script setup>
import { Head } from "@inertiajs/vue3";
import {
    CalendarDays,
    ChevronDown,
    FileText,
    Star,
    UserRound,
    UsersRound,
    Wallet,
} from "@lucide/vue";
import HomeHeader from "@/Components/Home/HomeHeader.vue";
import PageContainer from "@/Components/PageContainer.vue";
import SiteFooter from "@/Components/Home/SiteFooter.vue";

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

const chairman = {
    initials: "HK",
    role: "Ketua",
    name: "Haedar A. Karim",
    period: "2024 - 2027",
};

const deputyChairman = {
    initials: "BS",
    role: "Wakil Ketua",
    name: "Bambang Sardjono",
    period: "2024 - 2027",
};

const executiveTeams = [
    {
        title: "Sekretaris",
        icon: FileText,
        members: [
            { initials: "HH", name: "Harry Dwi Husodo" },
            { initials: "HC", name: "Hernawan Chandra" },
        ],
    },
    {
        title: "Bendahara",
        icon: Wallet,
        members: [
            { initials: "MW", name: "Maimunah Wahab" },
            { initials: "PS", name: "Puji Setyastuti" },
        ],
    },
    {
        title: "Staf khusus",
        icon: Star,
        members: [
            { initials: "HN", name: "Hari Nuredhi" },
            { initials: "DH", name: "Didik Herdianto" },
            { initials: "IS", name: "Imam Sugianto" },
        ],
    },
];

const regionCoordinators = [
    { region: "Sumatera Bag. Utara", name: "Alex Hendra" },
    { region: "Sumatera Bag. Selatan", name: "Fatoni Heri" },
    { region: "DKI - Banten - Jabar", name: "Putu Prapanca Widiasa" },
    { region: "Jateng - DIY - Kalimantan", name: "Iwan Sudrajad" },
    { region: "Jawa Timur", name: "Moh. Maksum" },
    { region: "Bali - Nusra", name: "Abdurahman" },
    { region: "Sulawesi - Maluku - Papua", name: "Mustafa Kamal" },
];

const departments = [
    {
        title: "Bidang keanggotaan",
        count: 3,
        coordinator: "Titot Hendrito Hendro",
        members: ["M. Kamil Bambang Sutrisno", "M. Sopan"],
    },
    {
        title: "VIII. Bidang Kesejahteraan & Sosial",
        count: 4,
        coordinator: "Firdaus",
        members: ["Tati Supriati", "Iqn Surjandono", "Agus Ontowiryo"],
    },
    {
        title: "IX. General Affair",
        count: 1,
        coordinator: "Nuri Damayanti",
        members: [],
    },
];

const advisoryBoards = [
    {
        title: "Dewan penasihat",
        count: 14,
        members: [
            "Moch. Soejoethi",
            "Robert Mulyono",
            "Kiming Marsono",
            "I Gusti Ngurah Putra",
            "Indradjaja Manopol",
            "Didiek Subandono",
            "Santoso Hardjendro",
            "Bambang Setyo Utomo",
            "Moch. Subagyo IN",
            "Sugeng Santoso",
            "Erijanto",
            "Edy Sularso",
            "Danny Koestanto",
            "T. Muhyil Rgina",
        ],
    },
    {
        title: "Dewan pembina",
        count: 10,
        members: [
            "Moegiarso",
            "Purwaningsih Nugroho",
            "Mulyo Suwiryo",
            "Herlan Sutrisno",
            "Sri Haryanto",
            "Firmansyah",
            "Arif Putranto",
            "Eduard Rixson Batubara",
            "Yusarwanto",
            "Hidayat Wahyudi",
        ],
    },
];

</script>

<template>
    <main class="overflow-hidden bg-[#f1f3f1] font-sans text-[#192b21]">
        <Head title="Tentang Kami" />
        <HomeHeader is-about-page />

        <section id="tentang" class="relative isolate min-h-[575px] bg-[#06472e] text-white">
            <img
                class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
                src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2200&q=85"
                alt="Gedung-gedung tinggi sebagai simbol karya dan pengabdian"
            />
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(0,63,36,.98)_0%,rgba(0,63,36,.91)_40%,rgba(0,63,36,.45)_100%),linear-gradient(0deg,rgba(0,63,36,.8),rgba(0,63,36,.12))]" />
            <div class="absolute inset-y-0 left-[40%] -z-10 hidden w-[23%] bg-[#003f24]/45 lg:block" />

            <PageContainer class="flex min-h-[575px] items-center pb-7 pt-28 max-md:min-h-[650px] max-md:pt-28">
                <div class="max-w-[570px]">
                    <nav class="mb-9 flex items-center gap-3 text-sm text-white/80" aria-label="Breadcrumb">
                        <a class="transition hover:text-white" href="/">Beranda</a>
                        <span aria-hidden="true">&gt;</span>
                        <span>Profil</span>
                        <span aria-hidden="true">&gt;</span>
                        <span class="font-bold text-white">Tentang Purna Nindya</span>
                    </nav>
                    <p class="mb-2 text-xl">Tentang</p>
                    <h1 class="font-heading text-[clamp(38px,4vw,54px)] leading-[1.08] font-bold tracking-tight">
                        Paguyuban Purna Bakti Nindya Karya
                    </h1>
                    <p class="mt-5 max-w-[550px] text-base leading-[1.65] text-white/85">
                        Paguyuban Purna Nindya Karya ("Purna NK") didirikan oleh keluarga besar purnatugas PT Nindya Karya (Persero) untuk mengelola, mempererat silaturahmi, dan memperjuangkan hak serta kesejahteraan bersama sebagaimana ditetapkan dalam Anggaran Dasar dan Anggaran Rumah Tangga Paguyuban.
                    </p>
                </div>
            </PageContainer>
            <span class="absolute bottom-0 left-0 h-12 w-12 bg-[#fd9832] [clip-path:polygon(0_0,0_100%,100%_100%)]" />
        </section>

        <section id="filosofi" class="bg-[#f2f3f1] py-20 max-md:py-14">
            <PageContainer>
                <div class="mb-12 grid items-end gap-6 md:grid-cols-[1.2fr_.8fr]">
                    <div>
                        <span class="inline-flex rounded-full bg-[#ffe2ca] px-3 py-1.5 text-xs font-bold tracking-wide text-[#87430a]">
                            &#9679; BAGIAN 3 • IDENTITAS VISUAL RESMI
                        </span>
                        <h2 class="font-heading mt-4 text-3xl leading-tight font-bold tracking-tight text-[#003f24] md:text-[34px]">
                            Makna Filosofis Logo Purna Nindya
                        </h2>
                    </div>
                    <p class="text-base leading-relaxed text-[#56635b]">
                        Setiap tarikan garis, lingkaran, dan paduan warna melambangkan jiwa pengabdian, keteguhan karya, dan ikatan silaturahmi yang tak berujung.
                    </p>
                </div>

                <div class="grid items-center gap-8 rounded-[26px] border border-[#e0e9e2] bg-white p-8 shadow-sm md:grid-cols-[.9fr_1.1fr] md:gap-12 md:p-12">
                    <div class="flex flex-col items-center justify-center py-4">
                        <div class="relative grid h-64 w-64 place-items-center rounded-full border-[6px] border-[#fd9832] before:absolute before:inset-2 before:rounded-full before:border-2 before:border-dashed before:border-[#b9c9bd] md:h-[280px] md:w-[280px]">
                            <span class="absolute -top-2 left-1/2 grid h-8 w-8 -translate-x-1/2 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white">1</span>
                            <span class="absolute top-1/2 -right-3 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white">2</span>
                            <span class="absolute bottom-2 left-5 grid h-8 w-8 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white">3</span>
                            <span class="absolute right-5 bottom-2 grid h-8 w-8 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white">4</span>
                            <div class="grid h-32 w-32 place-items-center rounded-full bg-[#f7f8f5] shadow-inner md:h-36 md:w-36">
                                <div class="grid h-24 w-24 place-items-center rounded-full border border-[#ead8a5] bg-white text-center shadow-sm md:h-28 md:w-28">
                                    <span class="font-heading text-4xl font-bold leading-none text-[#cf8a2b]">PN</span>
                                    <span class="-mt-7 text-[10px] font-extrabold tracking-[.2em] text-[#176543]">PURNA<br />NINDYA</span>
                                </div>
                            </div>
                            <span class="absolute top-[28%] left-[12%] h-8 w-px rotate-[-42deg] bg-[#003f24]" />
                            <span class="absolute top-[28%] right-[12%] h-8 w-px rotate-[42deg] bg-[#003f24]" />
                            <span class="absolute bottom-[28%] left-[12%] h-8 w-px rotate-[42deg] bg-[#003f24]" />
                            <span class="absolute right-[12%] bottom-[28%] h-8 w-px rotate-[-42deg] bg-[#003f24]" />
                        </div>
                        <p class="font-heading mt-6 text-xl font-bold text-[#003f24]">PURNA NINDYA</p>
                        <p class="mt-1 text-xs font-extrabold tracking-wide text-[#a65c12]">SIMBOL KETEGUHAN &amp; KEHANGATAN</p>
                    </div>
                    <div class="divide-y divide-[#e4ece6]">
                        <article v-for="meaning in logoMeanings" :key="meaning.number" class="flex gap-4 py-5 first:pt-0 last:pb-0">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#003f24] text-sm font-bold text-white">{{ meaning.number }}</span>
                            <div>
                                <h3 class="font-heading text-lg font-bold text-[#06472e]">
                                    {{ meaning.title }}
                                    <span v-if="meaning.color" class="ml-1 inline-block h-3.5 w-3.5 rounded-full align-middle" :style="{ backgroundColor: meaning.color }" />
                                    <small v-if="meaning.color" class="ml-1 text-xs font-medium text-[#68746c]">{{ meaning.color.toUpperCase() }}</small>
                                </h3>
                                <p class="mt-1 text-sm leading-relaxed text-[#59645d]">{{ meaning.description }}</p>
                            </div>
                        </article>
                    </div>
                </div>
            </PageContainer>
        </section>

        <section id="organisasi" class="relative isolate overflow-hidden bg-[#eaf6ec] py-14 max-md:py-9">
            <span class="pointer-events-none absolute top-[4%] -right-28 h-96 w-96 rounded-full border-4 border-[#cf8b2f]/25">
                <span class="absolute top-10 -left-16 h-64 w-64 rounded-full border-4 border-[#176543]/20" />
            </span>
            <span class="pointer-events-none absolute top-[8%] left-[7%] h-72 w-72 rounded-full border-4 border-[#176543]/20">
                <span class="absolute top-8 left-24 h-56 w-56 rounded-full border-4 border-[#cf8b2f]/25" />
            </span>
            <span class="pointer-events-none absolute top-[18%] left-[2%] h-48 w-48 rounded-full border-4 border-[#cf8b2f]/20">
                <span class="absolute top-6 left-24 h-40 w-40 rounded-full border-4 border-[#176543]/20" />
            </span>
            <span class="pointer-events-none absolute top-[34%] -left-32 h-96 w-96 rounded-full border-4 border-[#176543]/20">
                <span class="absolute top-14 left-28 h-64 w-64 rounded-full border-4 border-[#cf8b2f]/20" />
            </span>
            <span class="pointer-events-none absolute top-[48%] right-[1%] h-72 w-72 rounded-full border-4 border-[#cf8b2f]/20">
                <span class="absolute top-10 -left-14 h-56 w-56 rounded-full border-4 border-[#176543]/20" />
            </span>
            <span class="pointer-events-none absolute top-[64%] left-[7%] h-64 w-64 rounded-full border-4 border-[#176543]/20">
                <span class="absolute top-8 left-28 h-48 w-48 rounded-full border-4 border-[#cf8b2f]/20" />
            </span>
            <span class="pointer-events-none absolute right-[16%] bottom-[4%] h-48 w-48 rounded-full border-4 border-[#cf8b2f]/25">
                <span class="absolute top-6 -left-10 h-40 w-40 rounded-full border-4 border-[#176543]/20" />
            </span>
            <span class="pointer-events-none absolute top-[29%] right-[32%] h-56 w-56 rounded-full border-4 border-[#176543]/15">
                <span class="absolute top-8 -left-12 h-44 w-44 rounded-full border-4 border-[#cf8b2f]/20" />
            </span>
            <span class="pointer-events-none absolute top-[78%] right-[4%] h-72 w-72 rounded-full border-4 border-[#176543]/15">
                <span class="absolute top-10 -left-14 h-56 w-56 rounded-full border-4 border-[#cf8b2f]/20" />
            </span>
            <span class="pointer-events-none absolute top-[86%] left-[34%] h-48 w-48 rounded-full border-4 border-[#cf8b2f]/15">
                <span class="absolute top-6 left-20 h-40 w-40 rounded-full border-4 border-[#176543]/20" />
            </span>
            <div class="relative z-10 mx-auto w-full px-8 max-md:px-4">
                <div class="mx-auto max-w-[1180px]">
                    <header class="mx-auto mb-10 max-w-3xl text-center">
                        <span class="inline-flex rounded-full bg-[#ffe0c3] px-4 py-2 text-xs font-bold uppercase tracking-wide text-[#87430a]">
                            Struktur Organisasi
                        </span>
                        <h2 class="font-heading mt-4 text-3xl font-bold tracking-tight text-[#06472e] md:text-4xl">
                            Susunan Pengurus Purna Nindya
                        </h2>
                        <p class="mx-auto mt-3 max-w-2xl text-base leading-relaxed text-[#59645d]">
                            Insan yang menggerakkan silaturahmi dan pengabdian bersama seluruh purnakarya PT Nindya Karya.
                        </p>
                        <span class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-2 text-sm font-semibold text-[#176543]">
                            <CalendarDays class="h-4 w-4" /> Periode 2024 - 2027
                        </span>
                    </header>

                    <article class="relative mx-auto max-w-[520px] overflow-hidden rounded-[32px] bg-[#10482f] px-8 py-8 text-center text-white max-md:rounded-[26px] max-md:px-5 max-md:py-7">
                        <span class="pointer-events-none absolute -top-8 right-0 h-[220px] w-[220px] rounded-full border border-[#cf8b2f]/40" />
                        <span class="pointer-events-none absolute top-[-8px] right-[34px] h-[128px] w-[128px] rounded-full border border-[#cf8b2f]/30" />
                        <span class="pointer-events-none absolute -bottom-16 -left-5 h-[170px] w-[170px] rounded-full border border-white/10" />
                        <div class="relative z-10 mx-auto grid h-[124px] w-[124px] place-items-center rounded-full border-[5px] border-white bg-[#f8952e] text-[36px] font-medium text-[#10482f] max-md:h-24 max-md:w-24 max-md:text-3xl">
                            {{ chairman.initials }}
                        </div>
                        <span class="relative z-10 mt-5 inline-flex items-center gap-2 rounded-full bg-[#f8952e] px-5 py-1.5 text-base font-semibold text-[#10482f]">
                            <UserRound class="h-4 w-4" />{{ chairman.role }}
                        </span>
                        <h2 class="font-heading relative z-10 mt-5 text-[clamp(27px,2.5vw,34px)] leading-tight font-bold">{{ chairman.name }}</h2>
                        <div class="relative z-10 mx-auto mt-5 max-w-[440px] border-t border-white/25 pt-5">
                            <p class="flex items-center justify-center gap-3 text-base text-[#d3e1d8]">
                                <CalendarDays class="h-5 w-5" /> Periode {{ chairman.period }}
                            </p>
                        </div>
                    </article>

                    <div class="mx-auto h-[60px] w-[3px] bg-[#176543]" />

                    <article class="relative mx-auto max-w-[460px] overflow-hidden rounded-[30px] border border-[#d8e1da] bg-white text-center shadow-sm">
                        <div class="org-patterned-header h-[82px] rounded-t-[30px]" />
                        <span class="absolute top-[34px] left-1/2 z-10 grid h-[96px] w-[96px] -translate-x-1/2 place-items-center rounded-full border-[5px] border-white bg-[#f8952e] text-2xl font-medium text-[#10482f]">
                            {{ deputyChairman.initials }}
                        </span>
                        <div class="px-7 pt-[58px] pb-6 max-md:px-4">
                            <span class="inline-flex rounded-full bg-[#e8f3e9] px-5 py-1.5 text-base font-semibold text-[#174b33]">{{ deputyChairman.role }}</span>
                            <h3 class="font-heading mt-3 text-2xl font-bold text-[#192b21]">{{ deputyChairman.name }}</h3>
                            <div class="mx-auto mt-5 max-w-[380px] border-t border-dashed border-[#bec9c0] pt-4">
                                <p class="flex items-center justify-center gap-3 text-base text-[#66756b]"><CalendarDays class="h-4 w-4" />Periode {{ deputyChairman.period }}</p>
                            </div>
                        </div>
                    </article>

                    <div class="relative mx-auto hidden h-16 max-w-[970px] md:block">
                        <span class="absolute top-0 left-1/2 h-8 w-[3px] -translate-x-1/2 bg-[#176543]" />
                        <span class="absolute top-8 right-[16.66%] left-[16.66%] h-[3px] bg-[#176543]" />
                        <span class="absolute top-8 left-[16.66%] h-8 w-[3px] -translate-x-1/2 bg-[#176543]" />
                        <span class="absolute top-8 left-1/2 h-8 w-[3px] -translate-x-1/2 bg-[#176543]" />
                        <span class="absolute top-8 left-[83.34%] h-8 w-[3px] -translate-x-1/2 bg-[#176543]" />
                        <span class="absolute top-[22px] left-1/2 z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-[#eaf6ec] bg-[#f8952e]" />
                        <span class="absolute bottom-[-2px] left-[16.66%] z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-[#eaf6ec] bg-[#f8952e]" />
                        <span class="absolute bottom-[-2px] left-1/2 z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-[#eaf6ec] bg-[#f8952e]" />
                        <span class="absolute bottom-[-2px] left-[83.34%] z-10 h-5 w-5 -translate-x-1/2 rounded-full border-[3px] border-[#eaf6ec] bg-[#f8952e]" />
                    </div>

                    <div class="mx-auto grid max-w-[1296px] gap-6 md:grid-cols-3 max-md:mt-8">
                        <article v-for="team in executiveTeams" :key="team.title" class="relative min-h-[320px] overflow-hidden rounded-[28px] border border-[#d9e2da] bg-white text-center shadow-sm">
                            <div class="org-patterned-header h-[50px] rounded-t-[28px]" />
                            <span class="absolute top-[24px] left-1/2 z-10 grid h-[58px] w-[58px] -translate-x-1/2 place-items-center rounded-full border-[4px] border-white bg-[#f8952e] text-[#10482f]"><component :is="team.icon" class="h-6 w-6" /></span>
                            <div class="px-5 pt-[38px] pb-5">
                                <span class="inline-flex rounded-full bg-[#e8f3e9] px-4 py-1.5 text-sm font-semibold text-[#174b33]">{{ team.title }}</span>
                                <ul class="mt-4 space-y-2 text-left text-sm font-medium text-[#23382b]">
                                    <li v-for="member in team.members" :key="member.name" class="flex min-h-11 items-center gap-2.5">
                                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full border-2 border-[#f8952e] bg-[#176543] text-xs font-bold text-white">{{ member.initials }}</span>
                                        <span>{{ member.name }}</span>
                                    </li>
                                </ul>
                                <div class="mt-5 border-t border-dashed border-[#bec9c0] pt-5 text-lg text-[#66756b]">{{ team.members.length }} orang</div>
                            </div>
                        </article>
                    </div>

                    <div class="mt-16 flex items-center gap-5 text-center">
                        <span class="h-px flex-1 bg-[#aebdb1]" />
                        <h3 class="rounded-full bg-[#10482f] px-7 py-2 text-lg font-bold text-white">Koordinator wilayah</h3>
                        <span class="h-px flex-1 bg-[#aebdb1]" />
                    </div>
                    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <article v-for="coordinator in regionCoordinators" :key="coordinator.region" class="min-h-[100px] rounded-[24px] border border-[#d9e2da] bg-white px-6 py-5 shadow-sm">
                            <p class="text-lg font-semibold leading-snug text-[#b75f08]">{{ coordinator.region }}</p>
                            <p class="mt-1 text-lg font-semibold leading-snug text-[#1c3024]">{{ coordinator.name }}</p>
                        </article>
                    </div>

                    <div class="mt-16 flex items-center gap-5 text-center">
                        <span class="h-px flex-1 bg-[#aebdb1]" />
                        <h3 class="rounded-full bg-[#10482f] px-7 py-2 text-lg font-bold text-white">Bidang</h3>
                        <span class="h-px flex-1 bg-[#aebdb1]" />
                    </div>
                    <div class="mt-6 space-y-5">
                        <details v-for="(department, index) in departments" :key="department.title" class="group overflow-hidden rounded-[28px] border border-[#d9e2da] bg-white shadow-sm" :open="index === 0">
                            <summary class="org-patterned-header flex cursor-pointer list-none items-center justify-between gap-4 px-8 py-6 text-white max-md:px-5">
                                <span class="text-xl font-bold">{{ department.title }}</span>
                                <span class="flex shrink-0 items-center gap-4">
                                    <span class="rounded-full bg-[#f8952e] px-5 py-2 text-lg font-semibold text-[#10482f]">{{ department.count }} orang</span>
                                    <ChevronDown class="h-5 w-5 transition-transform group-open:rotate-180" />
                                </span>
                            </summary>
                            <div v-if="department.coordinator" class="px-8 py-8 text-lg max-md:px-5">
                                <p class="font-semibold text-[#b75f08]">Koordinator</p>
                                <p class="mt-1 text-xl font-semibold text-[#1c3024]">{{ department.coordinator }}</p>
                                <p class="mt-6 font-semibold text-[#b75f08]">Anggota</p>
                                <ul class="mt-3 space-y-2">
                                    <li v-for="member in department.members" :key="member" class="flex items-center gap-3 text-[#1c3024]"><span class="h-3 w-3 rounded-full bg-[#f8952e]" />{{ member }}</li>
                                </ul>
                            </div>
                        </details>
                    </div>

                    <div class="mt-8 grid items-start gap-6 md:grid-cols-2">
                        <details v-for="board in advisoryBoards" :key="board.title" open class="group overflow-hidden rounded-[28px] border border-[#d9e2da] bg-white shadow-sm">
                            <summary class="org-patterned-header flex min-h-[148px] cursor-pointer list-none items-center gap-6 px-9 py-6 text-white max-md:min-h-[112px] max-md:gap-4 max-md:px-5">
                                <span class="grid h-[82px] w-[82px] shrink-0 place-items-center rounded-full border-[5px] border-white bg-[#f8952e] text-[#10482f] max-md:h-16 max-md:w-16">
                                    <UsersRound class="h-7 w-7" />
                                </span>
                                <h3 class="font-heading min-w-0 flex-1 text-2xl font-bold max-md:text-xl">{{ board.title }}</h3>
                                <span class="shrink-0 rounded-full bg-[#f8952e] px-5 py-2 text-xl font-semibold text-[#10482f] max-md:px-3 max-md:text-base">{{ board.count }} orang</span>
                                <ChevronDown class="h-5 w-5 shrink-0 transition-transform group-open:rotate-180" />
                            </summary>
                            <ol class="px-9 py-5 max-md:px-5">
                                <li v-for="(member, index) in board.members" :key="member" class="flex min-h-[76px] items-center gap-8 border-b border-dashed border-[#c7d0c9] last:border-0 max-md:gap-5">
                                    <span class="w-8 shrink-0 text-xl font-semibold text-[#b75f08]">{{ String(index + 1).padStart(2, '0') }}</span>
                                    <span class="text-xl leading-snug text-[#203228] max-md:text-base">{{ member }}</span>
                                </li>
                            </ol>
                        </details>
                    </div>
                </div>
            </div>
        </section>

        <SiteFooter />
    </main>
</template>

<style scoped>
.org-patterned-header {
    background-color: #207148;
    background-image:
        repeating-linear-gradient(45deg, transparent 0 18px, rgb(255 255 255 / 18%) 19px 20px, transparent 21px 36px),
        repeating-linear-gradient(-45deg, transparent 0 18px, rgb(255 255 255 / 18%) 19px 20px, transparent 21px 36px);
}
</style>
