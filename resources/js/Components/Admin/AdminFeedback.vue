<script setup>
import { usePage } from "@inertiajs/vue3";
import { AlertTriangle, CheckCircle2, CircleAlert, ShieldQuestion, X } from "@lucide/vue";
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from "vue";
import { useAdminFeedback } from "@/composables/useAdminFeedback";

const page = usePage();
const { confirmation, closeConfirmation } = useAdminFeedback();
const notification = ref(null);
const confirmationButton = ref(null);
let notificationTimer;

const notificationIcon = computed(() => notification.value?.type === "error" ? CircleAlert : CheckCircle2);
const confirmationIcon = computed(() => confirmation.value?.tone === "warning" ? ShieldQuestion : AlertTriangle);

function tampilkanNotifikasi(message, type) {
    if (!message) {
        return;
    }

    notification.value = { message, type };
    window.clearTimeout(notificationTimer);
    notificationTimer = window.setTimeout(() => {
        notification.value = null;
    }, 5000);
}

watch(
    () => [page.props.flash?.success, page.props.flash?.error],
    ([success, error]) => {
        if (success) {
            tampilkanNotifikasi(success, "success");
        } else if (error) {
            tampilkanNotifikasi(error, "error");
        }
    },
    { immediate: true },
);

watch(() => confirmation.value, async (value) => {
    if (value) {
        await nextTick();
        confirmationButton.value?.focus();
    }
});

function handleKeydown(event) {
    if (event.key === "Escape" && confirmation.value) {
        closeConfirmation(false);
    }
}

onMounted(() => window.addEventListener("keydown", handleKeydown));
onBeforeUnmount(() => {
    window.removeEventListener("keydown", handleKeydown);
    window.clearTimeout(notificationTimer);
});
</script>

<template>
    <Teleport to="body">
        <Transition name="admin-toast">
            <div
                v-if="notification"
                class="fixed right-4 top-4 z-[120] flex w-[min(25rem,calc(100vw-2rem))] items-start gap-3 rounded-2xl border bg-white p-4 shadow-[0_16px_50px_rgba(18,49,34,.2)] sm:right-6 sm:top-6"
                :class="notification.type === 'error' ? 'border-[#f1c8c4]' : 'border-[#cfe5d5]'"
                :role="notification.type === 'error' ? 'alert' : 'status'"
                aria-live="polite"
            >
                <component
                    :is="notificationIcon"
                    class="mt-0.5 h-5 w-5 shrink-0"
                    :class="notification.type === 'error' ? 'text-[#b33d34]' : 'text-[#23804d]'"
                />
                <p class="flex-1 text-sm font-semibold leading-relaxed text-[#214b36]">{{ notification.message }}</p>
                <button
                    type="button"
                    class="rounded-lg p-1 text-[#819087] transition hover:bg-[#f2f6f3] hover:text-[#214b36]"
                    aria-label="Tutup notifikasi"
                    @click="notification = null"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
        </Transition>

        <Transition name="admin-confirm">
            <div
                v-if="confirmation"
                class="fixed inset-0 z-[110] grid place-items-center bg-[#103d2b]/45 p-4 backdrop-blur-sm"
                @click.self="closeConfirmation(false)"
            >
                <section
                    class="admin-confirm-panel w-full max-w-md overflow-hidden rounded-[26px] border border-white/70 bg-white p-6 shadow-[0_24px_80px_rgba(9,35,22,.3)] sm:p-7"
                    role="alertdialog"
                    aria-modal="true"
                    aria-labelledby="admin-confirm-title"
                    aria-describedby="admin-confirm-message"
                >
                    <div class="flex items-start gap-4">
                        <span
                            class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl"
                            :class="confirmation.tone === 'warning' ? 'bg-[#fff1d7] text-[#a9680c]' : 'bg-[#fff0ee] text-[#b33d34]'"
                        >
                            <component :is="confirmationIcon" class="h-6 w-6" />
                        </span>
                        <div class="pt-1">
                            <h2 id="admin-confirm-title" class="font-heading text-xl font-bold text-[#143d2b]">
                                {{ confirmation.title }}
                            </h2>
                            <p id="admin-confirm-message" class="mt-2 text-sm leading-relaxed text-[#64766b]">
                                {{ confirmation.message }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            class="min-h-11 rounded-xl border border-[#d7e2da] px-5 text-sm font-semibold text-[#456453] transition hover:bg-[#f5f8f5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#789182]"
                            @click="closeConfirmation(false)"
                        >
                            {{ confirmation.cancelLabel }}
                        </button>
                        <button
                            ref="confirmationButton"
                            type="button"
                            class="min-h-11 rounded-xl px-5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2"
                            :class="confirmation.tone === 'warning' ? 'bg-[#bd7b16] hover:bg-[#a9680c] focus-visible:outline-[#bd7b16]' : 'bg-[#b33d34] hover:bg-[#982f29] focus-visible:outline-[#b33d34]'"
                            @click="closeConfirmation(true)"
                        >
                            {{ confirmation.confirmLabel }}
                        </button>
                    </div>
                </section>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.admin-toast-enter-active,
.admin-toast-leave-active {
    transition: opacity 220ms ease, transform 220ms ease;
}

.admin-toast-enter-from,
.admin-toast-leave-to {
    opacity: 0;
    transform: translate3d(0, -12px, 0) scale(.98);
}

.admin-confirm-enter-active,
.admin-confirm-leave-active {
    transition: opacity 220ms ease;
}

.admin-confirm-enter-active .admin-confirm-panel,
.admin-confirm-leave-active .admin-confirm-panel {
    transition: opacity 220ms ease, transform 220ms cubic-bezier(.2, .8, .2, 1);
}

.admin-confirm-enter-from,
.admin-confirm-leave-to {
    opacity: 0;
}

.admin-confirm-enter-from .admin-confirm-panel,
.admin-confirm-leave-to .admin-confirm-panel {
    opacity: 0;
    transform: translate3d(0, 14px, 0) scale(.96);
}

@media (prefers-reduced-motion: reduce) {
    .admin-toast-enter-active,
    .admin-toast-leave-active,
    .admin-confirm-enter-active,
    .admin-confirm-leave-active,
    .admin-confirm-enter-active .admin-confirm-panel,
    .admin-confirm-leave-active .admin-confirm-panel {
        transition-duration: 1ms;
    }
}
</style>
