<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
    },
});

const classes = computed(() =>
    props.active
        ? 'block w-full rounded-md px-4 py-2 text-start text-base font-medium text-gray-700 shadow-md transition duration-150 ease-in-out'
        : 'block w-full rounded-md px-4 py-2 text-start text-base font-medium text-gray-700 transition duration-150 ease-in-out hover:shadow-md focus:shadow-md',
);
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
