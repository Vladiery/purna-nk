<script setup>
import PageContainer from "@/Components/PageContainer.vue";
</script>

<template>
    <section
        id="tentang"
        class="relative isolate min-h-[575px] bg-[#06472e] text-white"
    >
        <img
            class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2200&q=85"
            alt="Gedung-gedung tinggi sebagai simbol karya dan pengabdian"
        />
        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(0,63,36,.98)_0%,rgba(0,63,36,.91)_40%,rgba(0,63,36,.45)_100%),linear-gradient(0deg,rgba(0,63,36,.8),rgba(0,63,36,.12))]"
        />
        <div class="absolute inset-y-0 left-[40%] -z-10 hidden w-[23%] bg-[#003f24]/45 lg:block" />

        <PageContainer
            class="flex min-h-[575px] items-center pb-7 pt-28 max-md:min-h-[650px] max-md:pt-28"
        >
            <div class="max-w-[570px]">
                <nav
                    class="mb-9 flex items-center gap-3 text-sm text-white/80"
                    aria-label="Breadcrumb"
                >
                    <a
                        class="transition hover:text-white"
                        href="/"
                        >Beranda</a
                    >
                    <span aria-hidden="true">&gt;</span>
                    <span>Profil</span>
                    <span aria-hidden="true">&gt;</span>
                    <span class="font-bold text-white">Tentang Purna Nindya</span>
                </nav>
                <p class="mb-2 text-xl">Tentang</p>
                <h1
                    class="font-heading text-[clamp(38px,4vw,54px)] font-bold leading-[1.08] tracking-tight"
                >
                    Paguyuban Purna Bakti Nindya Karya
                </h1>
                <p class="mt-5 max-w-[550px] text-base leading-[1.65] text-white/85">
                    Paguyuban Purna Nindya Karya ("Purna NK") didirikan oleh keluarga besar
                    purnatugas PT Nindya Karya (Persero) untuk mengelola, mempererat silaturahmi,
                    dan memperjuangkan hak serta kesejahteraan bersama sebagaimana ditetapkan dalam
                    Anggaran Dasar dan Anggaran Rumah Tangga Paguyuban.
                </p>
            </div>
        </PageContainer>
        <span
            class="absolute bottom-0 left-0 h-12 w-12 bg-[#fd9832] [clip-path:polygon(0_0,0_100%,100%_100%)]"
        />
    </section>
</template>
