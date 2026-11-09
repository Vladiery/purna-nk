<script setup>
import { Link } from "@inertiajs/vue3";
import PageContainer from "@/Components/PageContainer.vue";

defineProps({
    breadcrumbs: {
        type: Array,
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <section
        class="relative isolate min-h-[386px] overflow-hidden bg-[#173f30] pb-12 pt-32 text-white max-md:min-h-[340px] max-md:pb-10 max-md:pt-28"
    >
        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(115deg,#173b2c_0%,#173b2c_58%,#214a37_58%,#214a37_100%)]"
        />
        <span
            class="absolute bottom-0 left-0 h-20 w-20 bg-[#f28a25] [clip-path:polygon(0_0,0_100%,100%_100%)]"
        />

        <PageContainer wide>
            <nav
                class="mb-3 flex flex-wrap items-center gap-2 text-sm text-white/65"
                aria-label="Breadcrumb"
            >
                <template v-for="(breadcrumb, index) in breadcrumbs" :key="breadcrumb.label">
                    <Link
                        v-if="breadcrumb.href"
                        class="transition hover:text-white"
                        :href="breadcrumb.href"
                    >
                        {{ breadcrumb.label }}
                    </Link>
                    <span v-else :class="index === breadcrumbs.length - 1 ? 'font-semibold text-white' : ''">
                        {{ breadcrumb.label }}
                    </span>
                    <span v-if="index < breadcrumbs.length - 1" aria-hidden="true">/</span>
                </template>
            </nav>

            <h1
                class="font-heading max-w-3xl text-[clamp(42px,4vw,50px)] leading-[1.08] font-bold tracking-tight max-md:text-4xl"
            >
                {{ title }}
            </h1>
            <p class="mt-3 max-w-3xl text-base leading-relaxed text-[#bdd4c8]">
                {{ description }}
            </p>
        </PageContainer>
    </section>
</template>
