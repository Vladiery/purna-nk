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
    compact: {
        type: Boolean,
        default: false,
    },
    animate: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <section
        data-site-hero
        class="relative isolate min-h-[386px] overflow-hidden bg-[#173f30] pb-12 text-white max-md:min-h-[340px] max-md:pb-10"
        :class="compact ? 'pt-[152px] max-md:pt-[132px]' : 'pt-32 max-md:pt-28'"
    >
        <div class="absolute inset-0 -z-10 overflow-hidden lg:left-auto lg:right-0 lg:w-[58%]" aria-hidden="true">
            <img
                class="absolute inset-y-0 left-0 h-full w-[55%] object-cover object-center opacity-40 sm:opacity-50 lg:opacity-70"
                style="mask-image: linear-gradient(to right, transparent 0%, black 25%, black 60%, transparent 100%); -webkit-mask-image: linear-gradient(to right, transparent 0%, black 25%, black 60%, transparent 100%)"
                src="/images/Gedung_lama.jpg"
                alt=""
                loading="lazy"
                decoding="async"
            />
            <img
                class="absolute inset-y-0 right-0 h-full w-[55%] object-cover object-center opacity-40 sm:opacity-50 lg:opacity-70"
                style="mask-image: linear-gradient(to left, transparent 0%, black 25%, black 60%, transparent 100%); -webkit-mask-image: linear-gradient(to left, transparent 0%, black 25%, black 60%, transparent 100%)"
                src="/images/Gedung_baru.jpg"
                alt=""
                loading="lazy"
                decoding="async"
            />
            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(23,59,44,.72)_0%,rgba(23,59,44,.52)_55%,rgba(23,59,44,.78)_100%)] lg:bg-[linear-gradient(90deg,#173b2c_0%,rgba(23,59,44,.72)_25%,rgba(23,59,44,.2)_100%)]" />
            <div class="absolute inset-x-0 top-0 h-[35%] bg-[linear-gradient(to_bottom,rgba(23,59,44,.45)_0%,transparent_100%)]" />
            <div class="absolute inset-x-0 bottom-0 h-[25%] bg-[linear-gradient(to_top,rgba(23,59,44,.45)_0%,transparent_100%)]" />
        </div>
        <div
            class="absolute inset-0 -z-20 bg-[linear-gradient(115deg,#173b2c_0%,#173b2c_58%,#214a37_58%,#214a37_100%)]"
        />

        <PageContainer wide>
            <nav
                class="mb-3 flex flex-wrap items-center gap-2 text-sm text-white/65"
                :class="animate && 'animate-enter-up'"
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
                class="font-heading max-w-3xl leading-[1.08] font-bold tracking-tight"
                :class="[
                    compact ? 'text-[42px] max-md:text-[34px]' : 'text-[clamp(42px,4vw,50px)] max-md:text-4xl',
                    animate && 'animate-enter-up enter-delay-1',
                ]"
            >
                {{ title }}
            </h1>
            <p
                class="mt-3 max-w-3xl text-base leading-relaxed text-[#bdd4c8]"
                :class="animate && 'animate-enter-up enter-delay-2'"
            >
                {{ description }}
            </p>
            <div v-if="$slots.actions" class="mt-6 flex flex-wrap gap-3">
                <slot name="actions" />
            </div>
        </PageContainer>
    </section>
</template>
