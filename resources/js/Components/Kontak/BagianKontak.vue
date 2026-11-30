<script setup>
import {
    ArrowRight,
    Bell,
    Clipboard,
    Grid2X2,
    HandHeart,
    Phone,
    Smartphone,
} from "@lucide/vue";
import PageContainer from "@/Components/PageContainer.vue";
import { useSiteSettings } from "@/composables/useSiteSettings";

const { telepon, jamLayanan, alamatSekretariat, tautanTelepon, tautanWhatsApp } = useSiteSettings();

const keperluan = [
    {
        judul: "Mendaftar jadi anggota",
        deskripsi: "Bertanya cara bergabung",
        pesan: "Halo Admin Sekretariat, saya ingin bertanya tentang pendaftaran menjadi anggota.",
        ikon: Clipboard,
    },
    {
        judul: "Santunan",
        deskripsi: "Anggota sakit atau berpulang",
        pesan: "Halo Admin Sekretariat, saya ingin bertanya mengenai santunan anggota.",
        ikon: HandHeart,
    },
    {
        judul: "Memberi kabar",
        deskripsi: "Kabar duka atau anggota sakit",
        pesan: "Halo Admin Sekretariat, saya ingin menyampaikan kabar anggota.",
        ikon: Bell,
    },
    {
        judul: "Bertanya hal lain",
        deskripsi: "Informasi umum paguyuban",
        pesan: "Halo Admin Sekretariat, saya ingin bertanya tentang Paguyuban Purna Nindya.",
        ikon: Grid2X2,
    },
];
</script>

<template>
    <main class="min-h-[778px] bg-[#eff6f1] pb-28 max-md:min-h-0 max-md:pb-16">
        <PageContainer
            wide
            class="pt-14 max-md:pt-8"
        >
            <div class="grid items-start gap-8 lg:grid-cols-[2fr_.96fr]">
                <section class="space-y-7">
                    <a
                        id="layanan-sekretariat"
                        class="group relative flex min-h-[140px] items-center gap-5 overflow-hidden rounded-2xl bg-[#174a35] px-7 py-6 text-white shadow-sm transition hover:shadow-md max-md:flex-wrap max-md:px-5"
                        :href="tautanWhatsApp('Halo Admin Sekretariat, saya ingin menghubungi sekretariat Paguyuban Purna Nindya.')"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="absolute inset-0 bg-[#0d3c29]/50 [clip-path:polygon(0_50%,50%_0,100%_50%,50%_100%)]" />
                        <span class="relative z-10 grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-[#f28a25] text-white shadow-sm">
                            <Smartphone class="h-7 w-7" aria-hidden="true" />
                        </span>
                        <span class="relative z-10 min-w-0 flex-1">
                            <span class="inline-block rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-[#c5dfd0]">
                                LAYANAN CEPAT TERPADU
                            </span>
                            <b class="mt-2 block text-2xl font-bold max-md:text-xl">Admin Sekretariat</b>
                            <span class="mt-1 block text-sm text-white/80">
                                Melayani konsultasi &amp; administrasi lewat WhatsApp
                            </span>
                        </span>
                        <span class="relative z-10 rounded-xl border border-white/10 bg-[#173b2c]/60 px-4 py-3 text-right max-md:ml-[84px] max-md:text-left">
                            <small class="block text-xs text-white/70">Jam Operasional:</small>
                            <b class="mt-1 block text-sm text-[#a6d8bc]">{{ jamLayanan }}</b>
                        </span>
                    </a>

                    <section id="pilih-keperluan" class="rounded-3xl border border-[#e3ebe5] bg-white p-8 shadow-sm max-md:p-5">
                        <h2 class="text-2xl font-bold tracking-tight text-[#1d2938] max-md:text-xl">
                            Apa keperluan Bapak/Ibu?
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#667386]">
                            Tekan salah satu tombol pilihan di bawah. Aplikasi WhatsApp Anda akan langsung terbuka
                            dengan template pesan yang sudah disiapkan otomatis.
                        </p>
                        <div class="mt-7 grid gap-4 sm:grid-cols-2">
                            <a
                                v-for="item in keperluan"
                                :key="item.judul"
                                class="group flex min-h-[90px] items-center gap-4 rounded-2xl border border-[#315b44] bg-[#eff6f1] p-4 transition hover:-translate-y-0.5 hover:bg-[#e8f2eb] hover:shadow-sm"
                                :href="tautanWhatsApp(item.pesan)"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-[#e6eee8] bg-white text-[#174a35] shadow-sm">
                                    <component :is="item.ikon" class="h-5 w-5" aria-hidden="true" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <b class="block text-sm font-bold text-[#1d2938]">{{ item.judul }}</b>
                                    <small class="mt-1 block text-xs text-[#7d8897]">{{ item.deskripsi }}</small>
                                </span>
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#174a35] text-white transition group-hover:bg-[#f28a25]">
                                    <ArrowRight class="h-4 w-4" aria-hidden="true" />
                                </span>
                            </a>
                        </div>
                    </section>
                </section>

                <aside class="space-y-6">
                    <section id="telepon-sekretariat" class="rounded-3xl border border-[#e3ebe5] bg-white p-7 shadow-sm max-md:p-5">
                        <h2 class="text-xl font-bold tracking-tight text-[#1d2938]">
                            Lebih suka menelepon?
                        </h2>
                        <p class="mt-1 text-sm leading-relaxed text-[#778295]">
                            Hubungi langsung sambungan telepon kantor sekretariat kami pada hari kerja.
                        </p>

                        <div class="mt-5 space-y-4">
                            <div class="rounded-xl border border-[#d3e4d9] bg-[#eff6f1] px-4 py-3.5">
                                <span class="block text-xs font-semibold text-[#ee791c]">TELEPON SEKRETARIAT</span>
                                <a class="mt-1 block text-lg font-bold text-[#1d2938] transition hover:text-[#176543]" :href="tautanTelepon">
                                    {{ telepon }}
                                </a>
                            </div>
                            <div class="rounded-xl border border-[#d3e4d9] bg-[#eff6f1] px-4 py-3.5">
                                <span class="block text-xs font-semibold text-[#ee791c]">ALAMAT SEKRETARIAT</span>
                                <p class="mt-1 text-sm leading-relaxed text-[#263243]">
                                    {{ alamatSekretariat }}
                                </p>
                            </div>
                        </div>

                        <a
                            class="mt-6 flex min-h-12 items-center justify-center gap-2 rounded-full bg-[#174a35] px-4 text-sm font-bold text-white transition hover:bg-[#0e3d2b]"
                            :href="tautanTelepon"
                        >
                            <Phone class="h-4 w-4 fill-current" aria-hidden="true" />
                            Telepon Sekretariat
                        </a>
                    </section>

                    <section class="rounded-3xl border border-[#e3ebe5] bg-white p-6 shadow-sm max-md:p-5">
                        <h2 class="flex items-center gap-2 text-base font-bold text-[#1d2938]">
                            <Bell class="h-4 w-4 fill-[#f28a25] text-[#f28a25]" aria-hidden="true" />
                            Pemberitahuan Duka Cita
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-[#667386]">
                            Untuk kabar duka darurat di luar jam operasional, pesan WhatsApp tetap dapat dikirimkan
                            dan akan segera ditindaklanjuti oleh koordinator wilayah masing-masing.
                        </p>
                    </section>
                </aside>
            </div>
        </PageContainer>
    </main>
</template>
