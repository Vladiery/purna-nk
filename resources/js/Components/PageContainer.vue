<script setup>
defineProps({
    wide: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div
        class="mx-auto"
        :class="wide
            ? 'w-[min(1224px,calc(100%-56px))] max-md:w-[calc(100%-36px)]'
            : 'w-[min(1180px,calc(100%-72px))] max-md:w-[calc(100%-36px)]'"
    >
        <slot />
    </div>
</template>
